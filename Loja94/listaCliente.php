<?php       
    include("poo/clienteDao.php");
    include("conexao.php"); 

    $stmtSELECT = $pdo->prepare("select * from tbcliente");
    $stmtSELECT ->execute();

    $c = new Cliente();

    if (isset($_POST['deletebyid'])) {
        $deletedId = $_POST['deletebyid'];
        $c->deletarCliente($pdo, $deletedId);
        header("Location: listaCliente.php");
        exit;
    }

    if (isset($_POST['editId'])) {
        $editId = $_POST['editId'];
        $newNome = $_POST['txNome'];
        $newEmail = $_POST['txEmail'];
        $newCpf = $_POST['txCpf'];
        $newPassword = $_POST['txSenha'];
        $c->editarCliente($pdo, $editId, $newNome, $newCpf, $newEmail, $newPassword);
        header("Location: listaCliente.php");
        exit;
    }

    if (isset($_POST['editbyid'])) {
        $editId = $_POST['editbyid'];
        $c->mostrarFormulario($editId);
    }

    if (isset($_POST['insertCliente'])) {
        $newNome = $_POST['txNome'];
        $newEmail = $_POST['txEmail'];
        $newCpf = $_POST['txCpf'];
        $newPassword = $_POST['txSenha'];
        $c->inserirCliente($pdo, $newNome, $newCpf, $newEmail, $newPassword);
        header("Location: listaCliente.php");
        exit;
    }

    if (isset($_POST['showInsertForm'])) {
        $c->mostrarFormularioInsert();
    }

    if (isset($_POST['confirmDelete'])) {
        $deleteId = $_POST['confirmDelete'];
        $c->mostrarConfirmacaoDelete($deleteId);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
  
    <link rel="stylesheet" href="css/styleListaCliente.css">

    
    <link rel="shortcut icon" type="imagex/png" href="images/icon.png">

</head>
<body>

    <header>
        <?php include("header.php"); ?>

        <div class="headerLinks">
            <a href='database.php'><img src="images/menu.png" > </a> 
            <p> bdLoja > tbCliente </p>
        </div>
    </header>

    <div class="MainContainer">
        <div class="containerListaCliente">
            <div class="containerHeaderListaCliente">
                <h3> Tabela de Clientes  </h3>
                <div class="listaClienteBotao">
                    <form action="listaCliente.php" method="post">
                        <input type="hidden" name="showInsertForm" value="1">
                        <button type="submit"> 
                            <img src='images/create.png'> 
                            <span>Inserir Clientes</span> 
                        </button>
                    </form>
                </div>
            </div>

            <table class="listaCliente">
                <tr>
                    <th> Nome</th>
                    <th> CPF</th>
                    <th> Email </th>
                    <th> Senha </th>
                    <th> </th>
                </tr>
                <?php
                    while($row = $stmtSELECT ->fetch(PDO::FETCH_BOTH)){
                        $c->setCliente($id = $row[0], $nome = $row[1], $cpf = $row[2], $email = $row[3], $senha = $row[4]);
                ?>
                <tr>
                    <?php $c->listarCliente(); ?>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    
    <script src="js/listaCliente.js"></script>
</body>
</html>