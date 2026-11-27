<?php
require __DIR__ . '/../inc/ui.php';
exigirPerfil('admin');

function nomeDeCategoriaInvalido($nome, $ignorarId = 0)
{
    if (strlen($nome) < 3 || strlen($nome) > 60) {
        return true;
    }
    foreach (listarTodasCategorias() as $c) {
        if ($c['id'] !== $ignorarId && strcasecmp($c['nome'], $nome) === 0) {
            return true;
        }
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    if ($acao === 'nova') {
        if (nomeDeCategoriaInvalido($nome)) {
            avisar('Informe um nome novo, de 3 a 60 caracteres.', 'erro');
        } else {
            criarCategoria($nome);
            avisar('Categoria criada.');
        }
    } elseif ($acao === 'editar') {
        if (nomeDeCategoriaInvalido($nome, $id)) {
            avisar('Informe um nome novo, de 3 a 60 caracteres.', 'erro');
        } else {
            atualizarItem('categorias', $id, ['nome' => $nome]);
            avisar('Categoria atualizada.');
        }
    } elseif ($acao === 'ativar') {
        foreach (listarTodasCategorias() as $c) {
            if ($c['id'] === $id) {
                atualizarItem('categorias', $id, ['ativa' => !$c['ativa']]);
                avisar($c['ativa'] ? 'Categoria desativada.' : 'Categoria reativada.');
            }
        }
    }
    header('Location: categorias.php');
    exit;
}

cabecalho('Gerenciar categorias', '../');
?>
<main class="contido">
    <div class="painel-topo">
        <div>
            <h1>Categorias</h1>
            <p>Crie, renomeie e desative as categorias de evento.</p>
        </div>
        <a class="botao claro" href="painel.php">Voltar ao painel</a>
    </div>

    <div class="secao-topo"><h2>Nova categoria</h2></div>
    <form class="nova-categoria" method="post">
        <input type="hidden" name="acao" value="nova">
        <input name="nome" placeholder="Nome da categoria" aria-label="Nome da nova categoria" maxlength="60">
        <button class="botao escuro">Adicionar</button>
    </form>

    <div class="secao-topo"><h2>Todas as categorias</h2></div>
    <div class="lista">
        <?php foreach (listarTodasCategorias() as $c): ?>
            <div class="linha">
                <form class="nova-categoria" method="post">
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <input name="nome" value="<?= e($c['nome']) ?>" aria-label="Nome da categoria" maxlength="60" class="<?= $c['ativa'] ? '' : 'inativo' ?>">
                    <button class="botao claro pequeno">Salvar nome</button>
                </form>
                <form method="post">
                    <input type="hidden" name="acao" value="ativar">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button class="botao claro pequeno"><?= $c['ativa'] ? 'Desativar' : 'Reativar' ?></button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php rodape(); ?>
