<?php
include("conexao.php"); 

// Receber os dados via GET (que vieram do cadastroUsuario.php)
$nome = $_GET['txNome'];
$email = $_GET['txEmail'];
$cpf = $_GET['txCpf'];
$password = $_GET['txSenha'];

$stmt = $pdo->prepare("insert into tbcliente values (null,?,?,?,?)");	
$stmt->execute([$nome, $cpf, $email, $password]);

header('location:index.php');
?>