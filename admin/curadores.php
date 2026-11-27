<?php
require __DIR__ . '/../inc/ui.php';
exigirPerfil('admin');

$erros = [];
$editando = (int) ($_GET['editar'] ?? $_POST['id'] ?? 0);
$curador = null;
foreach (listarUsuarios() as $u) {
    if ($u['id'] === $editando && $u['perfil'] === 'curador') {
        $curador = $u;
    }
}
$v = ['nome' => $curador['nome'] ?? '', 'email' => $curador['email'] ?? ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'ativar') {
        if ($curador) {
            atualizarItem('usuarios', $curador['id'], ['ativo' => !$curador['ativo']]);
            avisar($curador['ativo'] ? 'Curador desativado.' : 'Curador reativado.');
        }
        header('Location: curadores.php');
        exit;
    }

    $v['nome'] = trim($_POST['nome'] ?? '');
    $v['email'] = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma'] ?? '';

    if (strlen($v['nome']) < 3) {
        $erros['nome'] = 'Informe o nome com ao menos 3 letras.';
    }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Informe um e-mail válido.';
    } else {
        $outro = buscarUsuarioPorEmail($v['email']);
        if ($outro && (!$curador || $outro['id'] !== $curador['id'])) {
            $erros['email'] = 'Este e-mail já tem conta.';
        }
    }
    if ($acao === 'cadastrar') {
        if (strlen($senha) < 6) {
            $erros['senha'] = 'A senha precisa ter ao menos 6 caracteres.';
        }
        if ($senha !== $confirma) {
            $erros['confirma'] = 'As senhas não conferem.';
        }
    }

    if (!$erros) {
        if ($acao === 'cadastrar') {
            criarUsuario($v['nome'], $v['email'], $senha, 'curador');
            avisar('Curador cadastrado.');
        } elseif ($acao === 'editar' && $curador) {
            atualizarItem('usuarios', $curador['id'], ['nome' => $v['nome'], 'email' => $v['email']]);
            avisar('Curador atualizado.');
        }
        header('Location: curadores.php');
        exit;
    }
}

$curadores = array_values(array_filter(listarUsuarios(), fn($u) => $u['perfil'] === 'curador'));
cabecalho('Gerenciar curadores', '../');
?>
<main class="contido">
    <div class="painel-topo">
        <div>
            <h1>Curadores</h1>
            <p>Só o administrador cadastra e gerencia curadores.</p>
        </div>
        <a class="botao claro" href="painel.php">Voltar ao painel</a>
    </div>

    <div class="secao-topo"><h2><?= $curador ? 'Editar curador' : 'Cadastrar curador' ?></h2></div>
    <form method="post" novalidate style="max-width:30rem">
        <input type="hidden" name="acao" value="<?= $curador ? 'editar' : 'cadastrar' ?>">
        <?php if ($curador): ?><input type="hidden" name="id" value="<?= $curador['id'] ?>"><?php endif; ?>
        <?= campoTexto('nome', 'Nome', $v['nome'], $erros) ?>
        <?= campoTexto('email', 'E-mail', $v['email'], $erros, 'email') ?>
        <?php if (!$curador): ?>
            <?= campoTexto('senha', 'Senha', '', $erros, 'password') ?>
            <?= campoTexto('confirma', 'Confirmar senha', '', $erros, 'password') ?>
        <?php endif; ?>
        <button class="botao escuro"><?= $curador ? 'Salvar alterações' : 'Cadastrar curador' ?></button>
        <?php if ($curador): ?><a class="botao claro" href="curadores.php">Cancelar</a><?php endif; ?>
    </form>

    <div class="secao-topo"><h2>Curadores cadastrados</h2></div>
    <div class="lista">
        <?php foreach ($curadores as $c): ?>
            <div class="linha">
                <div class="<?= $c['ativo'] ? '' : 'inativo' ?>">
                    <h3><?= e($c['nome']) ?></h3>
                    <p><?= e($c['email']) ?><?= $c['ativo'] ? '' : ' · desativado' ?></p>
                </div>
                <div class="acoes">
                    <a class="botao claro pequeno" href="curadores.php?editar=<?= $c['id'] ?>">Editar</a>
                    <form method="post">
                        <input type="hidden" name="acao" value="ativar">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button class="botao claro pequeno"><?= $c['ativo'] ? 'Desativar' : 'Reativar' ?></button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$curadores): ?><div class="vazio">Nenhum curador cadastrado.</div><?php endif; ?>
    </div>
</main>
<?php rodape(); ?>
