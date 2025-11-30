<?php       
    include("poo/VendaDao.php");
    include("conexao.php"); 

    // Query com JOIN para buscar nomes em vez de códigos
    $stmtSELECT = $pdo->prepare("
        SELECT v.codVenda, v.valorVenda, v.qtdItens, c.nomeCliente, p.descricaoProduto 
        FROM tbvenda v 
        INNER JOIN tbcliente c ON v.codCliente = c.codCliente 
        INNER JOIN tbproduto p ON v.codProduto = p.codProduto
        ORDER BY v.codVenda
    ");
    $stmtSELECT->execute();

    $v = new Venda();

    if (isset($_POST['deletebyid'])) {
        $deletedId = $_POST['deletebyid'];
        $v->deletarVenda($pdo, $deletedId);
        header("Location: listaVenda.php");
        exit;
    }

    if (isset($_POST['editId'])) {
        $editId = $_POST['editId'];
        $newValor = $_POST['txValor'];
        $newQtdItens = $_POST['txQtdItens'];
        $newCliente = $_POST['txCliente'];
        $newProduto = $_POST['txProduto'];
        $v->editarVenda($pdo, $editId, $newValor, $newQtdItens, $newCliente, $newProduto);
        header("Location: listaVenda.php");
        exit;
    }

    if (isset($_POST['editbyid'])) {
        $editId = $_POST['editbyid'];
        $v->mostrarFormulario($editId, $pdo);
    }

    if (isset($_POST['insertVenda'])) {
        $newValor = $_POST['txValor'];
        $newQtdItens = $_POST['txQtdItens'];
        $newCliente = $_POST['txCliente'];
        $newProduto = $_POST['txProduto'];
        $v->inserirVenda($pdo, $newValor, $newQtdItens, $newCliente, $newProduto);
        header("Location: listaVenda.php");
        exit;
    }

    if (isset($_POST['showInsertForm'])) {
        $v->mostrarFormularioInsert($pdo);
    }

    if (isset($_POST['confirmDelete'])) {
        $deleteId = $_POST['confirmDelete'];
        $v->mostrarConfirmacaoDelete($deleteId);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Vendas</title>
    <link rel="stylesheet" href="css/styleListaVenda.css">
</head>
<body>

    <header>
        <?php include("header.php"); ?>

        <div class="headerLinks">
            <a href='database.php'><img src="images/menu.png" > </a> 
            <p> bdLoja > tbVenda </p>
        </div>
    </header>

    <div class="MainContainer">
        <div class="containerListaVenda">
            <div class="containerHeaderListaVenda">
                <h3> Tabela de Vendas </h3>
                <div class="listaVendaBotao">
                    <form action="listaVenda.php" method="post">
                        <input type="hidden" name="showInsertForm" value="1">
                        <button type="submit"> 
                            <img src='images/create.png'> 
                            <span>Nova Venda</span> 
                        </button>
                    </form>
                </div>
            </div>

            <table class="listaVenda">
                <tr>
                    <th> Valor</th>
                    <th> Quantidade Itens</th>
                    <th> Cliente </th>
                    <th> Produto </th>
                    <th> </th>
                </tr>
                <?php
                    while($row = $stmtSELECT->fetch(PDO::FETCH_BOTH)){
                        $v->setVenda(
                            $codVenda = $row[0], 
                            $valorVenda = $row[1], 
                            $qtdItens = $row[2], 
                            $nomeCliente = $row[3], 
                            $descricaoProduto = $row[4]
                        );
                ?>
                <tr>
                    <?php $v->listarVenda(); ?>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    
    <script src="js/listaVenda.js"></script>
</body>
</html>