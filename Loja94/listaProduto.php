<?php       
    include("poo/ProdutoDao.php");
    include("conexao.php"); 

    $stmtSELECT = $pdo->prepare("SELECT * FROM tbproduto");
    $stmtSELECT->execute();

    $p = new Produto();

    if (isset($_POST['deletebyid'])) {
        $deletedId = $_POST['deletebyid'];
        $p->deletarProduto($pdo, $deletedId);
        header("Location: listaProduto.php");
        exit;
    }

    if (isset($_POST['editId'])) {
        $editId = $_POST['editId'];
        $newDescricao = $_POST['txDescricao'];
        $newValor = $_POST['txValor'];
        $newQuantidade = $_POST['txQuantidade'];
        $newFabricante = $_POST['txFabricante'];
        $p->editarProduto($pdo, $editId, $newDescricao, $newValor, $newQuantidade, $newFabricante);
        header("Location: listaProduto.php");
        exit;
    }

    if (isset($_POST['editbyid'])) {
        $editId = $_POST['editbyid'];
        $p->mostrarFormulario($editId);
    }

    if (isset($_POST['insertProduto'])) {
        $newDescricao = $_POST['txDescricao'];
        $newValor = $_POST['txValor'];
        $newQuantidade = $_POST['txQuantidade'];
        $newFabricante = $_POST['txFabricante'];
        $p->inserirProduto($pdo, $newDescricao, $newValor, $newQuantidade, $newFabricante);
        header("Location: listaProduto.php");
        exit;
    }

    if (isset($_POST['showInsertForm'])) {
        $p->mostrarFormularioInsert();
    }

    if (isset($_POST['confirmDelete'])) {
        $deleteId = $_POST['confirmDelete'];
        $p->mostrarConfirmacaoDelete($deleteId);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="css/styleListaProduto.css">
</head>
<body>

    <header>
        <?php include("header.php"); ?>

        <div class="headerLinks">
            <a href='database.php'><img src="images/menu.png" > </a> 
            <p> bdLoja > tbProduto </p>
        </div>
    </header>

    <div class="MainContainer">
        <div class="containerListaProduto">
            <div class="containerHeaderListaProduto">
                <h3> Tabela de Produtos </h3>
                <div class="listaProdutoBotao">
                    <form action="listaProduto.php" method="post">
                        <input type="hidden" name="showInsertForm" value="1">
                        <button type="submit"> 
                            <img src='images/create.png'> 
                            <span>Inserir Produto</span> 
                        </button>
                    </form>
                </div>
            </div>

            <table class="listaProduto">
                <tr>
                    <th> Descrição</th>
                    <th> Valor</th>
                    <th> Quantidade </th>
                    <th> Fabricante </th>
                    <th> </th>
                </tr>
                <?php
                    while($row = $stmtSELECT->fetch(PDO::FETCH_BOTH)){
                        $p->setProduto(
                            $codProduto = $row[0], 
                            $descricaoProduto = $row[1], 
                            $valorProduto = $row[2], 
                            $quantidadeProduto = $row[3], 
                            $nomeFabricante = $row[4]
                        );
                ?>
                <tr>
                    <?php $p->listarProduto(); ?>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    
    <script src="js/listaProduto.js"></script>
</body>
</html>