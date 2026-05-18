<?php
require_once 'funcoes.php';
protegerPagina();
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$titulo = limpar($_POST['titulo']);
 $descricao = limpar($_POST['descricao']);
$data_limite = limpar($_POST['data_limite']);
$responsavel_id = intval($_POST['responsavel_id']);

if ($titulo == '' || $descricao == '' || $data_limite == '' || $responsavel_id == 0) {
 $mensagem = 'Preencha todos os campos.';
    } else {
     $id = count($_SESSION['tarefas']) + 1;
     $_SESSION['tarefas'][] = array(
  'id' => $id,
 'titulo' => $titulo,
     'descricao' => $descricao,
 'data_limite' => $data_limite,
 'status' => 'pendente',
     'criador_id' => $_SESSION['usuario_logado']['id'],
    'responsavel_id' => $responsavel_id
        );
 registrarHistorico($id, 'Tarefa cadastrada.');
     $mensagem = 'Tarefa adicionada com sucesso.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <title>Adicionar Tarefa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<main class="container">
    <section class="card">
 <h2>Adicionar Tarefa</h2>
 <?php if ($mensagem != '') { echo '<p class="mensagem">' . $mensagem . '</p>'; } ?>
 <form method="post">
     <label>Título</label>
          <input type="text" name="titulo" required>

    <label>Descrição</label>
     <textarea name="descricao" required></textarea>

 <label>Data limite</label>
 <input type="date" name="data_limite" required>

  <label>Responsável</label>
 <select name="responsavel_id" required>
 <option value="">Selecione</option>
    <?php foreach ($_SESSION['usuarios'] as $usuario) { ?>
  <option value="<?php echo $usuario['id']; ?>"><?php echo $usuario['nome']; ?></option>
    <?php } ?>
     </select>

 <button type="submit">Salvar Tarefa</button>
</form>
    </section>
</main>
</body>
</html>
