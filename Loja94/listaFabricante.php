<?php       
    include("poo/FabricanteDao.php");
    include("conexao.php"); 

    $stmtSELECT = $pdo->prepare("SELECT * FROM tbfabricante");
    $stmtSELECT->execute();

    $f = new Fabricante();

    if (isset($_POST['deletebyid'])) {
        $deletedId = $_POST['deletebyid'];
        $f->deletarFabricante($pdo, $deletedId);
        header("Location: listaFabricante.php");
        exit;
    }

    if (isset($_POST['editId'])) {
        $editId = $_POST['editId'];
        $newNome = $_POST['txNome'];
        $newEmail = $_POST['txEmail'];
        $newTelefone = $_POST['txTelefone'];
        $newEndereco = $_POST['txEndereco'];
        $f->editarFabricante($pdo, $editId, $newNome, $newEmail, $newTelefone, $newEndereco);
        header("Location: listaFabricante.php");
        exit;
    }

    if (isset($_POST['editbyid'])) {
        $editId = $_POST['editbyid'];
        $f->mostrarFormulario($editId);
    }

    if (isset($_POST['insertFabricante'])) {
        $newNome = $_POST['txNome'];
        $newEmail = $_POST['txEmail'];
        $newTelefone = $_POST['txTelefone'];
        $newEndereco = $_POST['txEndereco'];
        $f->inserirFabricante($pdo, $newNome, $newEmail, $newTelefone, $newEndereco);
        header("Location: listaFabricante.php");
        exit;
    }

    if (isset($_POST['showInsertForm'])) {
        $f->mostrarFormularioInsert();
    }

    if (isset($_POST['confirmDelete'])) {
        $deleteId = $_POST['confirmDelete'];
        $f->mostrarConfirmacaoDelete($deleteId);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Fabricantes</title>
    <link rel="stylesheet" href="css/styleListaFabricante.css">
</head>
<body>

    <header>
        <?php include("header.php"); ?>

        <div class="headerLinks">
            <a href='database.php'><img src="images/menu.png" > </a> 
            <p> bdLoja > tbFabricante </p>
        </div>
    </header>

    <div class="MainContainer">
        <div class="containerListaFabricante">
            <div class="containerHeaderListaFabricante">
                <h3> Tabela de Fabricantes </h3>
                <div class="listaFabricanteBotao">
                    <form action="listaFabricante.php" method="post">
                        <input type="hidden" name="showInsertForm" value="1">
                        <button type="submit"> 
                            <img src='images/create.png'> 
                            <span>Inserir Fabricante</span> 
                        </button>
                    </form>
                </div>
            </div>

            <table class="listaFabricante">
                <tr>
                    <th> Nome</th>
                    <th> Email</th>
                    <th> Telefone </th>
                    <th> Endereço </th>
                    <th> </th>
                </tr>
                <?php
                    while($row = $stmtSELECT->fetch(PDO::FETCH_BOTH)){
                        $f->setFabricante(
                            $codFabricante = $row[0], 
                            $nomeFabricante = $row[1], 
                            $emailFabricante = $row[2], 
                            $telefoneFabricante = $row[3], 
                            $enderecoFabricante = $row[4]
                        );
                ?>
                <tr>
                    <?php $f->listarFabricante(); ?>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    
    <script src="js/listaFabricante.js"></script>
</body>
</html>