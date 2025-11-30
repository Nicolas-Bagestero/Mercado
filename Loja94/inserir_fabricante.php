<?php

    include("conexao.php"); 

    $nome = $_POST['txNome'];
    $email = $_POST['txEmail'];
    $telefone = $_POST['txTelefone'];
    $endereco = $_POST['txEndereco'];

    $stmt = $pdo->prepare("insert into 
            tbfabricante values
            (null,'$nome','$email','$telefone','$endereco');");	

    $stmt ->execute();

    header('location:tbFabricante.php');

?>