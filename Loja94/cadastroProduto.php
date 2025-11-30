<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="css/styleCadastro.css">
</head>
<body class="body">

   <header>
        <?php include("header.php"); ?>
    </header>

    <section class="Container-">

    <section class="Cadastro produto">
    
    <div class="flex">

        <div class="Container0">
            <img src="images/dinheiro.png">
            <h2> Cometemos a uma expêriencia de vendas comfortável! </h2>
            <h3> </h3>
        </div>

        <div class="Container produto1">

            <div>
                <h2> Venda seu Produto </h2>
            </div>
        
            <form method="post" action="inserir_produto.php">
                <div class="insert0">
                    <label> <img src="images/compras.png"> </label>
                    <input class="insert" type="text" id="nome" name="txNome" placeholder="Nome" required/>
                </div>

                <div class="insert0">
                    <label> <img src="images/estoque.png"> </label>
                    <input class="insert" type="number" name="txEstoque" placeholder="Em Estoque" required/>
                </div>
                <div class="insert0">
                    <label> <img src="images/perfil.png"> </label>
                    <input class="insert" type="text" name="txFabricante" placeholder="Fabricante" required/>
                </div> 
                <div class="insert0">
                    <label> <img src="images/dinheiro.png"> </label>
                    <input class="insert" type="number" name="txValor" placeholder="Preço" required/>
                </div>
                <div class="botao ">
                    <input class="Enviar" type="submit" value="Enviar" />
                </div>
            </form>

        </div>
    
    </div>
    
    </section>

    </section>


</body>
</html>