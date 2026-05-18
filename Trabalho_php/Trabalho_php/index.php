<?php
// Felipe Borges de Lima - RGM: 38020181
// Andrei Filipe Fernandes Raniowski - RGM: 38858541
// João Vitor Baptista - RGM: 39015467
require_once 'funcoes.php';
protegerPagina();

$filtro_usuario = isset($_GET['usuario']) ? $_GET['usuario'] : '';
$filtro_status = isset($_GET['status']) ? $_GET['status'] : '';
$filtro_data = isset($_GET['data']) ? $_GET['data'] : '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tarefas</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<main class="container">
    <section class="card">
 <h2>Lista de Tarefas</h2>
 <p>Usuário logado: <strong><?php echo $_SESSION['usuario_logado']['nome']; ?></strong></p>

 <form method="get" class="filtros">
<select name="usuario">
<option value="">Todos os usuários</option>
<?php foreach ($_SESSION['usuarios'] as $usuario) { ?>
    <option value="<?php echo $usuario['id']; ?>" <?php if ($filtro_usuario == $usuario['id']) echo 'selected'; ?>>
    <?php echo $usuario['nome']; ?>
     </option>
    <?php } ?>
     </select>

<select name="status">
    <option value="">Todos os status</option>
    <option value="pendente" <?php if ($filtro_status == 'pendente') echo 'selected'; ?>>Pendente</option>
    <option value="em andamento" <?php if ($filtro_status == 'em andamento') echo 'selected'; ?>>Em andamento</option>
      <option value="concluída" <?php if ($filtro_status == 'concluída') echo 'selected'; ?>>Concluída</option>
     </select>

    <input type="date" name="data" value="<?php echo $filtro_data; ?>">
    <button type="submit">Filtrar</button>
     <a class="botao-secundario" href="index.php">Limpar</a>
 </form>

     <table>
     <thead>
     <tr>
        <th>Título</th>
        <th>Responsável</th>
        <th>Status</th>
        <th>Data limite</th>
     <th>Ações</th>
             </tr>
        </thead>
    <tbody>
    <?php
     $temTarefa = false;
     foreach ($_SESSION['tarefas'] as $tarefa) {
    if ($filtro_usuario != '' && $tarefa['responsavel_id'] != $filtro_usuario) continue;
    if ($filtro_status != '' && $tarefa['status'] != $filtro_status) continue;
    if ($filtro_data != '' && $tarefa['data_limite'] != $filtro_data) continue;
     $temTarefa = true;
            ?>
                <tr>
      <td><?php echo $tarefa['titulo']; ?></td>
  <td><?php echo nomeUsuario($tarefa['responsavel_id']); ?></td>
     <td><?php echo $tarefa['status']; ?></td>
     <td><?php echo date('d/m/Y', strtotime($tarefa['data_limite'])); ?></td>
     <td><a href="tarefa.php?id=<?php echo $tarefa['id']; ?>">Ver</a></td>
     </tr>
    <?php } ?>
            <?php if (!$temTarefa) { ?>
    <tr><td colspan="5">Nenhuma tarefa encontrada.</td></tr>
 <?php } ?>
 </tbody>
        </table>
    </section>
 </main>
 </body>
 </html>
