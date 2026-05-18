<?php
require_once 'funcoes.php';
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = limpar($_POST['nome']);
    $email = limpar($_POST['email']);
    $senha = limpar($_POST['senha']);

    if ($nome == '' || $email == '' || $senha == '') {
        $mensagem = 'Preencha todos os campos.';
    } elseif (buscarUsuarioPorEmail($email) != null) {
        $mensagem = 'Este e-mail já está cadastrado.';
    } else {
        $id = count($_SESSION['usuarios']) + 1;
        $_SESSION['usuarios'][] = array(
    'id' => $id,
'nome' => $nome,
 'email' => $email,
'senha' => $senha
        );
 $mensagem = 'Usuário cadastrado com sucesso.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<main class="container">
<section class="card">
<h2>Cadastro de Usuário</h2>
 <?php if ($mensagem != '') { echo '<p class="mensagem">' . $mensagem . '</p>'; } ?>
<form method="post">
 <label>Nome</label>
    <input type="text" name="nome" required>

<label>E-mail</label>
 <input type="email" name="email" required>

     <label>Senha</label>
<input type="password" name="senha" required>

<button type="submit">Cadastrar</button>
 </form>
    </section>
</main>
</body>
</html>
