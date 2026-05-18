<header class="topo">
<h1>Gerenciador de Tarefas Colaborativo</h1>
<nav>
<?php if (usuarioLogado()) { ?>
  <a href="index.php">Tarefas</a>
<a href="nova_tarefa.php">Adicionar Tarefa</a>
<a href="logout.php">Sair</a>
<?php } else { ?>
  <a href="login.php">Login</a>
 <a href="cadastro.php">Cadastro</a>
<?php } ?>
 </nav>
</header>
