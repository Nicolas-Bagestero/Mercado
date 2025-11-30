<?php

    include("conexao.php"); 

    $nome = $_POST['txNome'];
    $valor = $_POST['txValor'];
    $estoque = $_POST['txEstoque'];
    $fabricante = $_POST['txFabricante'];

    $stmt = $pdo->prepare("insert into 
            tbproduto values
            (null,'$nome','$valor','$estoque','$fabricante');");	

    $stmt ->execute();

    header('location:tbProduto2.php');

?>