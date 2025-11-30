<link rel="stylesheet" href="css/styleHeader.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

<style>
  .nunito-<uniquifier> {
  font-family: "Nunito", sans-serif;
  font-optical-sizing: auto;
  font-weight: <weight>;
  font-style: normal;
}

</style>

<div class="header">

<nav class="navbar" >
 
  <div class="logo">
    <a href="index.php">
      <img href="index.php" src="images/logo.png">
    </a>
  </div>

  

  <form class="search">
    <input type="search" placeholder="O que você está procurando?"/>
    <button type="submit">

      <img src="images/search.png">
    </button>
  </form>

  <div class="lado">

  
    <div class="botao2">
    <div class="headerContainer">
      <button class="conta">
        <a href="cadastroUsuario.php"> Criar Conta </a> <span class="headerLinha">|</span> <a href="loginUsuario.php"> Iniciar Sessão </a>
      </button>
    </div>
    </div>


    <div class="botao1">
      <button class="conta">          
        <a href="cadastroProduto.php"> <h3> Vender agora </h3> </a>
      </button>
    </div>

    
    <div class="botao responsivo pesq">
      <button> <img src="images/search.png"> </button>
    </div>

    <div class="botao">
      <button> <img src="images/compras.png"> </button>
    </div>

    <div class="botao responsivo menu">
      <button> <img src="images/menu.png"> </button>
      <div class="dropdown">
                <div class="flecha"> </div>
        <div class="sidebar">
            <div class="dropdowntxt">
              <img src="images/perfil.png"/> 
              <a href="cadastroUsuario.php">Criar Conta</a>
            </div>
            <div class="dropdowntxt">
              <img src="images/compras.png"/>
              <a href="cadastroProduto.php"> Vender Produtos</a>
            </div>
            <div class="dropdowntxt">
              <img src="images/estoque.png"/>
              <a href="cadastroProduto.php"> Banco de dados </a>
            </div>
        </div>
      </div>
    </div>

    
  </div>

</nav>


<div class="links">

    <a href="requisitos.php"> <h3> ☑ Requisitos </h3> </a>
    <a href="cadastroFabricante.php"> <h3> Central do Fabricante </h3> </a>
    <a href="DataBase.php"> <h3> Banco de Dados </h3> </a> 
    <a href="cadastroProduto.php"> <h3> Vender </h3> </a> 
    <a href="#"> <h3> Fale Conosco </h3> </a>


</div>

<div class="bottom"> </div>

</div>
