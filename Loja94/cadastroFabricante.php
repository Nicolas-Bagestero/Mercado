<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="css/styleCadastro.css">
</head>
<body>

   <header>
        <?php include("header.php"); ?>
    </header>

    <section class="Container-">

    <section class="Cadastro">

        <div class="Container">

            <div>
                <h2> Cadastre um Fabricante </h2>
            </div>
        
            <form method="post" action="inserir_fabricante.php">
                <div class="insert0">
                    <label> <img src="images/perfil.png"> </label>
                    <input class="insert" type="text" id="nome" name="txNome" placeholder="Nome" required/>
                </div>
                <div class="insert0">
                    <label> <img src="images/email.png"> </label>
                    <input class="insert" type="text" name="txEmail" placeholder="E-mail" required/>
                </div>
                <div class="insert0">
                    <label> <img src="images/telefone.png"> </label>
                    <input class="insert" type="text" name="txTelefone" placeholder="Telefone" required/>
                </div>
                <div class="insert0">
                    <label> <img src="images/endereco.png"> </label>
                    <input class="insert" type="text" name="txEndereco" placeholder="Endereço" required/>
                </div>
                
                    <div class="ou">
                        <div class="linha"> </div>
                        <h1> - </h1>
                        <div class="linha"> </div>
                    </div>

                <div class="radio">
                    <div>
                        <input class="opcao" type="radio" id="pessoal" value="Pessoal" name="loja">
                        <label for="pessoal"> Loja Pessoal </label>
                    </div>
                    <div>
                        <input class="opcao" type="radio" id="empresarial" value="Empresarial" name="loja">
                        <label for="empresarial"> Loja Empresarial</label>
                    </div>
                </div>

                <div class="botao">
                    <input type="submit" value="Enviar" />
                </div>
            </form>

        </div>
    
    </section>

    </section>
    
</body>
</html>