<?php
require_once 'funcoes.php';
protegerPagina();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$indice = -1;

foreach ($_SESSION['tarefas'] as $chave => $tarefa) {
    if ($tarefa['id'] == $id) {
        $indice = $chave;
    }
}

if ($indice == -1) {
    echo 'Tarefa não encontrada.';
    exit;
}

$tarefa = $_SESSION['tarefas'][$indice];
$usuarioId = $_SESSION['usuario_logado']['id'];
$podeAlterar = ($usuarioId == $tarefa['criador_id'] || $usuarioId == $tarefa['responsavel_id']);
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['novo_status'])) {
    if ($podeAlterar) {
        $novo_status = limpar($_POST['novo_status']);
        $status_antigo = $_SESSION['tarefas'][$indice]['status'];
        $_SESSION['tarefas'][$indice]['status'] = $novo_status;
        registrarHistorico($id, 'Status alterado de ' . $status_antigo . ' para ' . $novo_status . '.');
        $mensagem = 'Status atualizado com sucesso.';
        $tarefa = $_SESSION['tarefas'][$indice];
    } else {
        $mensagem = 'Você não tem permissão para alterar esta tarefa.';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comentario'])) {
    $comentario = limpar($_POST['comentario']);
    if ($comentario != '') {
        $_SESSION['comentarios'][] = array(
            'tarefa_id' => $id,
            'usuario_id' => $usuarioId,
            'comentario' => $comentario,
            'data' => date('d/m/Y H:i')
        );
        registrarHistorico($id, 'Comentário adicionado.');
        $mensagem = 'Comentário adicionado com sucesso.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes da Tarefa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<main class="container">
    <section class="card">
        <h2><?php echo $tarefa['titulo']; ?></h2>
        <?php if ($mensagem != '') { echo '<p class="mensagem">' . $mensagem . '</p>'; } ?>
        <p><strong>Descrição:</strong> <?php echo $tarefa['descricao']; ?></p>
        <p><strong>Criador:</strong> <?php echo nomeUsuario($tarefa['criador_id']); ?></p>
        <p><strong>Responsável:</strong> <?php echo nomeUsuario($tarefa['responsavel_id']); ?></p>
        <p><strong>Data limite:</strong> <?php echo date('d/m/Y', strtotime($tarefa['data_limite'])); ?></p>
        <p><strong>Status:</strong> <?php echo $tarefa['status']; ?></p>

        <?php if ($podeAlterar) { ?>
            <form method="post">
                <label>Atualizar status</label>
                <select name="novo_status">
                    <option value="pendente" <?php if ($tarefa['status'] == 'pendente') echo 'selected'; ?>>Pendente</option>
                    <option value="em andamento" <?php if ($tarefa['status'] == 'em andamento') echo 'selected'; ?>>Em andamento</option>
                    <option value="concluída" <?php if ($tarefa['status'] == 'concluída') echo 'selected'; ?>>Concluída</option>
                </select>
                <button type="submit">Atualizar</button>
            </form>
        <?php } else { ?>
            <p class="aviso">Você pode visualizar, mas não pode alterar o status desta tarefa.</p>
        <?php } ?>
    </section>

    <section class="card">
        <h2>Comentários</h2>
        <form method="post">
            <label>Novo comentário</label>
            <textarea name="comentario" required></textarea>
            <button type="submit">Comentar</button>
        </form>

        <?php foreach ($_SESSION['comentarios'] as $comentario) { ?>
            <?php if ($comentario['tarefa_id'] == $id) { ?>
                <article class="item">
                    <p><?php echo $comentario['comentario']; ?></p>
                    <small><?php echo nomeUsuario($comentario['usuario_id']); ?> - <?php echo $comentario['data']; ?></small>
                </article>
            <?php } ?>
        <?php } ?>
    </section>

    <section class="card">
        <h2>Histórico de Alterações</h2>
        <?php foreach ($_SESSION['historico'] as $historico) { ?>
            <?php if ($historico['tarefa_id'] == $id) { ?>
                <article class="item">
                    <p><?php echo $historico['texto']; ?></p>
                    <small><?php echo nomeUsuario($historico['usuario_id']); ?> - <?php echo $historico['data']; ?></small>
                </article>
            <?php } ?>
        <?php } ?>
    </section>
</main>
</body>
</html>
