<?php
session_start();

if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = array();}

if (!isset($_SESSION['tarefas'])) {
$_SESSION['tarefas'] = array();
}
if (!isset($_SESSION['comentarios'])) {
$_SESSION['comentarios'] = array();
}
if (!isset($_SESSION['historico'])) {
$_SESSION['historico'] = array();
}
function limpar($texto) {
return trim(htmlspecialchars($texto));
}
function usuarioLogado() {
return isset($_SESSION['usuario_logado']);
}
function protegerPagina() {
    if (!usuarioLogado()) {
header('Location: login.php');
 exit;
    }}
function buscarUsuarioPorEmail($email) {
foreach ($_SESSION['usuarios'] as $usuario) {
if ($usuario['email'] == $email) {
 return $usuario;
        }    }
 return null;
}
function buscarUsuarioPorId($id) {
    foreach ($_SESSION['usuarios'] as $usuario) {
if ($usuario['id'] == $id) {
return $usuario;
        }    }
  return null;
}
function nomeUsuario($id) {
    $usuario = buscarUsuarioPorId($id);
if ($usuario != null) {
        return $usuario['nome'];
    }
return 'Usuário não encontrado';
}
function registrarHistorico($tarefaId, $texto) {
$_SESSION['historico'][] = array(
'tarefa_id' => $tarefaId,
'usuario_id' => $_SESSION['usuario_logado']['id'],
 'texto' => $texto,
'data' => date('d/m/Y H:i')
    );
}
?>
