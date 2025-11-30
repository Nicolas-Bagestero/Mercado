<?php
// Iniciar sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Processar requisições AJAX para salvar cookies
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_field') {
    if (isset($_POST['field_name']) && isset($_POST['field_value'])) {
        $fieldName = $_POST['field_name'];
        $fieldValue = $_POST['field_value'];
        
        // Validar qual campo está sendo salvo
        $allowedFields = ['txNome', 'txEmail', 'txCpf'];
        if (in_array($fieldName, $allowedFields)) {
            $cookieName = str_replace('tx', '', strtolower($fieldName));
            setcookie($cookieName, $fieldValue, time() + (30 * 24 * 60 * 60), '/');
            echo "success";
            exit;
        }
    }
    echo "error";
    exit;
}

// Processar o formulário de cadastro quando enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txNome'])) {
    // Salvar os dados em cookies (mesmo se a validação falhar depois)
    setcookie('nome', $_POST['txNome'], time() + (30 * 24 * 60 * 60), '/');
    setcookie('email', $_POST['txEmail'], time() + (30 * 24 * 60 * 60), '/');
    setcookie('cpf', $_POST['txCpf'], time() + (30 * 24 * 60 * 60), '/');
    
    // Se chegou aqui, o JavaScript validou e permitiu o envio
    // Redirecionar para inserir_contato.php com os dados
    header('Location: inserir_contato.php?' . http_build_query([
        'txNome' => $_POST['txNome'],
        'txEmail' => $_POST['txEmail'],
        'txCpf' => $_POST['txCpf'],
        'txSenha' => $_POST['txSenha']
    ]));
    exit;
}

// Recuperar valores dos cookies para preencher os campos
$Nome = isset($_COOKIE['nome']) ? htmlspecialchars($_COOKIE['nome']) : '';
$Email = isset($_COOKIE['email']) ? htmlspecialchars($_COOKIE['email']) : '';
$Cpf = isset($_COOKIE['cpf']) ? htmlspecialchars($_COOKIE['cpf']) : '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Cadastro</title>
            <link rel="stylesheet" href="css/styleHeader.css">
            <link rel="stylesheet" href="css/styleFooter.css">
    <link rel="stylesheet" href="css/styleCadastroUsuario.css">

</head>
<body class="body">

<header>
<nav class="navbar" >
 
  <div class="logo">
    <a href="index.php">
      <img href="index.php" src="images/logo.png">
    </a>
  </div>
  
</nav>
</header>

    <section class="Container-">
        <section class="Login">
            <div class="flexLogin">
                <div class="Container0">
                    <div>
                        <h2> Cadastra-se de forma rápida e facil em poucos segundos</h2>
                        <p> Digite suas informações nos campos ao lado para poder se cadastrar e ter acesso a todos os nossos serviços.</p>
                    </div>

                        <div class="ou">
                            <div class="linha"></div>
                            <h1>OU</h1>
                            <div class="linha"></div>
                        </div>

                        <div class="insert4">
                            <a href="#"><img src="images/google.png" alt="Google"> Google</a>
                        </div>
                        
                        <div class="insert4">
                            <a href="#"><img src="images/facebook2.png" alt="Facebook"> Facebook</a>
                        </div>
                </div>

            <div class="Container">
                
                <div>
                    <h2>Crie Sua Conta</h2>
          
                </div>
            
                <form method="post" action="cadastroUsuario.php">
                    <div class="insert0">
                        <label><img src="images/perfil.png" alt="Ícone de perfil"></label>
                        <input class="insert" type="text" id="nome" name="txNome" placeholder="Nome (máx. 50 caracteres)" 
                               value="<?= $Nome ?>" maxlength="50" required>
                    </div>
                
                    <div class="insert0">
                        <label><img src="images/email.png" alt="Ícone de email"></label>
                        <input class="insert" type="email" name="txEmail" placeholder="E-mail (máx. 80 caracteres)" 
                               value="<?= $Email ?>" maxlength="80" required>
                    </div>
                    
                    <div class="insert0">
                        <label><img src="images/cpf.png" alt="Ícone de CPF"></label>
                        <input class="insert" type="text" name="txCpf" placeholder="CPF (000.000.000-00)" 
                               value="<?= $Cpf ?>" maxlength="14" required>
                    </div>
                    
                    <div class="insert0">
                        <label><img src="images/senha.png" alt="Ícone de senha"></label>
                        <input class="insert" type="password" name="txSenha" placeholder="Senha (máx. 15 caracteres)" 
                               maxlength="15" required>
                    </div>

                    <div class="botao">
                        <input type="submit" value="Criar Conta">
                    </div>

                    <h4>Já tem uma Conta? <a href="loginUsuario.php">Entre</a></h4> 

                    <h3>Ao se inscrever, você concorda com as políticas de 
                        <a href="#">Termos de Uso</a> & <a href="#">Política de Privacidade</a>
                    </h3>
                </form>
            </div>
            </div>                                              
        </section>
    </section>
    
<footer>
         <?php include("footer.php"); ?>
</footer>

<script src="js/scriptCadastro.js"></script>
</body>
</html>