<?php
date_default_timezone_set('America/Campo_Grande');
session_start();
require __DIR__ . '/conexao.php';
require __DIR__ . '/regras.php';

const COLUNAS = [
    'usuarios' => ['nome' => 'nome', 'email' => 'email', 'perfil' => 'perfil', 'ativo' => 'ativo'],
    'categorias' => ['nome' => 'nome', 'ativa' => 'ativa'],
    'eventos' => ['status' => 'status', 'motivo' => 'motivo_reprovacao', 'curadorId' => 'curador_id', 'destaque' => 'destaque'],
];

function atualizarItem($tabela, $id, $campos)
{
    $trechos = [];
    $valores = [];
    foreach ($campos as $campo => $valor) {
        if (!isset(COLUNAS[$tabela][$campo])) {
            throw new InvalidArgumentException("Campo inválido: $tabela.$campo");
        }
        $trechos[] = '`' . COLUNAS[$tabela][$campo] . '` = ?';
        $valores[] = is_bool($valor) ? (int) $valor : $valor;
    }
    $valores[] = (int) $id;
    conectar()->prepare("UPDATE $tabela SET " . implode(', ', $trechos) . ' WHERE id = ?')->execute($valores);
}

function removerItem($tabela, $id)
{
    if (!isset(COLUNAS[$tabela])) {
        throw new InvalidArgumentException("Tabela inválida: $tabela");
    }
    conectar()->prepare("DELETE FROM $tabela WHERE id = ?")->execute([(int) $id]);
}

function categoriaDoBanco($linha)
{
    return ['id' => (int) $linha['id'], 'nome' => $linha['nome'], 'ativa' => (bool) $linha['ativa']];
}

function listarCategorias()
{
    $consulta = conectar()->query('SELECT * FROM categorias WHERE ativa = 1 ORDER BY id');
    return array_map('categoriaDoBanco', $consulta->fetchAll());
}

function listarTodasCategorias()
{
    $consulta = conectar()->query('SELECT * FROM categorias ORDER BY id');
    return array_map('categoriaDoBanco', $consulta->fetchAll());
}

function nomeDaCategoria($id)
{
    $consulta = conectar()->prepare('SELECT nome FROM categorias WHERE id = ?');
    $consulta->execute([(int) $id]);
    return $consulta->fetchColumn() ?: '';
}

function criarCategoria($nome)
{
    conectar()->prepare('INSERT INTO categorias (nome, ativa) VALUES (?, 1)')->execute([$nome]);
}

function eventoDoBanco($linha)
{
    return [
        'id' => (int) $linha['id'],
        'organizadorId' => (int) $linha['organizador_id'],
        'categoriaId' => (int) $linha['categoria_id'],
        'curadorId' => $linha['curador_id'] === null ? null : (int) $linha['curador_id'],
        'status' => $linha['status'],
        'motivo' => $linha['motivo_reprovacao'],
        'destaque' => (bool) $linha['destaque'],
        'nome' => $linha['nome'],
        'descricao' => $linha['descricao'],
        'inicio' => strtotime($linha['inicio']),
        'fim' => strtotime($linha['fim']),
        'local' => $linha['local'],
        'endereco' => $linha['endereco'],
        'imagens' => $linha['arquivos'] ? explode('|', $linha['arquivos']) : [],
        'ingresso' => ['tipo' => $linha['ingresso_tipo'], 'valor' => (float) $linha['ingresso_valor']],
    ];
}

function consultarEventos($condicao, $parametros, $ordem)
{
    $sql = "SELECT e.*, GROUP_CONCAT(i.arquivo ORDER BY i.ordem SEPARATOR '|') AS arquivos
            FROM eventos e
            LEFT JOIN imagens i ON i.evento_id = e.id
            $condicao
            GROUP BY e.id
            ORDER BY $ordem";
    $consulta = conectar()->prepare($sql);
    $consulta->execute($parametros);
    return array_map('eventoDoBanco', $consulta->fetchAll());
}

function listarEventosPublicos($filtros = [])
{
    $condicoes = ["e.status = 'aprovado'", 'e.fim >= ?'];
    $parametros = [date('Y-m-d H:i:s')];

    $busca = trim($filtros['busca'] ?? '');
    if ($busca !== '') {
        $condicoes[] = 'e.nome LIKE ?';
        $parametros[] = '%' . $busca . '%';
    }
    $categoria = (int) ($filtros['categoria'] ?? 0);
    if ($categoria) {
        $condicoes[] = 'e.categoria_id = ?';
        $parametros[] = $categoria;
    }
    $data = $filtros['data'] ?? '';
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
        $condicoes[] = 'DATE(e.inicio) <= ? AND DATE(e.fim) >= ?';
        $parametros[] = $data;
        $parametros[] = $data;
    }
    return consultarEventos('WHERE ' . implode(' AND ', $condicoes), $parametros, 'e.inicio');
}

function listarDestaques()
{
    return array_values(array_filter(listarEventosPublicos(), fn($e) => $e['destaque']));
}

function listarEventosDaSemana()
{
    $limite = strtotime('+7 days');
    return array_values(array_filter(listarEventosPublicos(), fn($e) => $e['inicio'] <= $limite));
}

function listarTodosEventos()
{
    return consultarEventos('', [], 'e.id DESC');
}

function eventosDoOrganizador($usuarioId)
{
    return consultarEventos('WHERE e.organizador_id = ?', [(int) $usuarioId], 'e.id DESC');
}

function eventosPorStatus($status)
{
    return consultarEventos('WHERE e.status = ?', [$status], 'e.inicio');
}

function buscarEvento($id)
{
    $lista = consultarEventos('WHERE e.id = ?', [(int) $id], 'e.id');
    return $lista[0] ?? null;
}

function salvarEvento($campos, $id = 0)
{
    $valores = [
        'organizador_id' => $campos['organizadorId'],
        'categoria_id' => $campos['categoriaId'],
        'curador_id' => $campos['curadorId'] ?? null,
        'nome' => $campos['nome'],
        'descricao' => $campos['descricao'],
        'inicio' => date('Y-m-d H:i:s', $campos['inicio']),
        'fim' => date('Y-m-d H:i:s', $campos['fim']),
        'local' => $campos['local'],
        'endereco' => $campos['endereco'],
        'ingresso_tipo' => $campos['ingresso']['tipo'],
        'ingresso_valor' => $campos['ingresso']['valor'],
        'status' => $campos['status'],
        'motivo_reprovacao' => $campos['motivo'],
        'destaque' => (int) $campos['destaque'],
    ];

    $pdo = conectar();
    $pdo->beginTransaction();
    try {
        if ($id) {
            $trechos = implode(', ', array_map(fn($coluna) => "`$coluna` = ?", array_keys($valores)));
            $pdo->prepare("UPDATE eventos SET $trechos WHERE id = ?")->execute([...array_values($valores), (int) $id]);
        } else {
            $colunas = implode(', ', array_map(fn($coluna) => "`$coluna`", array_keys($valores)));
            $marcas = implode(', ', array_fill(0, count($valores), '?'));
            $pdo->prepare("INSERT INTO eventos ($colunas) VALUES ($marcas)")->execute(array_values($valores));
            $id = (int) $pdo->lastInsertId();
        }

        $pdo->prepare('DELETE FROM imagens WHERE evento_id = ?')->execute([$id]);
        $inserir = $pdo->prepare('INSERT INTO imagens (evento_id, arquivo, ordem) VALUES (?, ?, ?)');
        foreach (array_values($campos['imagens']) as $posicao => $arquivo) {
            $inserir->execute([$id, $arquivo, $posicao + 1]);
        }
        $pdo->commit();
    } catch (Throwable $erro) {
        $pdo->rollBack();
        throw $erro;
    }
    return (int) $id;
}

function salvarImagens($arquivos)
{
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $salvas = [];
    foreach (array_slice(array_keys($arquivos['name']), 0, 4) as $i) {
        if ($arquivos['error'][$i] !== UPLOAD_ERR_OK || $arquivos['size'][$i] > 3 * 1024 * 1024) {
            continue;
        }
        $info = @getimagesize($arquivos['tmp_name'][$i]);
        if (!$info || !isset($tipos[$info['mime']])) {
            continue;
        }
        $nome = 'ev' . uniqid() . '.' . $tipos[$info['mime']];
        if (move_uploaded_file($arquivos['tmp_name'][$i], __DIR__ . '/../img/' . $nome)) {
            $salvas[] = $nome;
        }
    }
    return $salvas;
}

function usuarioDoBanco($linha)
{
    return [
        'id' => (int) $linha['id'],
        'nome' => $linha['nome'],
        'email' => $linha['email'],
        'senha' => $linha['senha'],
        'perfil' => $linha['perfil'],
        'ativo' => (bool) $linha['ativo'],
    ];
}

function listarUsuarios()
{
    $consulta = conectar()->query('SELECT * FROM usuarios ORDER BY id');
    return array_map('usuarioDoBanco', $consulta->fetchAll());
}

function nomeDoUsuario($id)
{
    $consulta = conectar()->prepare('SELECT nome FROM usuarios WHERE id = ?');
    $consulta->execute([(int) $id]);
    return $consulta->fetchColumn() ?: 'Agenda Cultural CG';
}

function buscarUsuarioPorEmail($email)
{
    $consulta = conectar()->prepare('SELECT * FROM usuarios WHERE email = ?');
    $consulta->execute([$email]);
    $linha = $consulta->fetch();
    return $linha ? usuarioDoBanco($linha) : null;
}

function criarUsuario($nome, $email, $senha, $perfil)
{
    $consulta = conectar()->prepare('INSERT INTO usuarios (nome, email, senha, perfil, ativo) VALUES (?, ?, ?, ?, 1)');
    $consulta->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $perfil]);
    return (int) conectar()->lastInsertId();
}

function fazerLogin($email, $senha)
{
    $usuario = buscarUsuarioPorEmail($email);
    if ($usuario && $usuario['ativo'] && password_verify($senha, $usuario['senha'])) {
        return $usuario;
    }
    return null;
}

function usuarioAtual()
{
    $id = $_SESSION['usuarioId'] ?? null;
    if (!$id) {
        return null;
    }
    $consulta = conectar()->prepare('SELECT * FROM usuarios WHERE id = ? AND ativo = 1');
    $consulta->execute([(int) $id]);
    $linha = $consulta->fetch();
    return $linha ? usuarioDoBanco($linha) : null;
}

function exigirPerfil($perfil)
{
    $usuario = usuarioAtual();
    if (!$usuario || $usuario['perfil'] !== $perfil) {
        header('Location: ../' . ($usuario ? PAINEIS[$usuario['perfil']] : 'login.php'));
        exit;
    }
    return $usuario;
}
