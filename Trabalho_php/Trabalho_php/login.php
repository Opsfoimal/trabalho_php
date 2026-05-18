<?php
require_once 'funcoes.php';
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = limpar($_POST['email']);
    $senha = limpar($_POST['senha']);
    $usuario = buscarUsuarioPorEmail($email);

    if ($usuario != null && $usuario['senha'] == $senha) {
        $_SESSION['usuario_logado'] = $usuario;
        header('Location: index.php');
        exit;
    } else {
        $mensagem = 'E-mail ou senha incorretos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<main class="container">
    <section class="card">
 <h2>Login</h2>
 <?php if ($mensagem != '') { echo '<p class="mensagem">' . $mensagem . '</p>'; } ?>
 <form method="post">
  <label>E-mail</label>
 <input type="email" name="email" required>

     <label>Senha</label>
     <input type="password" name="senha" required>

     <button type="submit">Entrar</button>
 </form>
</section>
</main>
</body>
</html>
