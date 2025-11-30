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
        $allowedFields = ['txEmail'];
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

// Processar o formulário de login quando enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txEmail'])) {
    // Salvar o email em cookie (mesmo se a validação falhar depois)
    setcookie('email', $_POST['txEmail'], time() + (30 * 24 * 60 * 60), '/');
    
    // Se chegou aqui, o JavaScript validou e permitiu o envio
    // Redirecionar para index.php com os dados
    header('Location: index.php?' . http_build_query([
        'txEmail' => $_POST['txEmail'],
        'txSenha' => $_POST['txSenha']
    ]));
    exit;
}

// Recuperar valores dos cookies para preencher o campo de email
$Email = isset($_COOKIE['email']) ? htmlspecialchars($_COOKIE['email']) : '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/styleHeader.css">
    <link rel="stylesheet" href="css/styleFooter.css">
    <link rel="stylesheet" href="css/styleLogin.css">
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
                        <h2>Digite seu e-mail ou telefone para iniciar sessão</h2>
                        <p>Faça login para acessar sua conta e continuar de onde parou. Suas configurações e preferências estão esperando por você.</p>
                    </div>

                    <h4>Não tem uma Conta? <a href="cadastroUsuario.php">Cadastre-se</a></h4> 

                </div>

                <div class="Container">
                    <div>
                        <h2>Faça Login</h2>
                    </div>
                
                    <form method="post" action="loginUsuario.php">
                        <div class="insert0">
                            <label><img src="images/email.png" alt="Ícone de email"></label>
                            <input class="insert" type="email" name="txEmail" placeholder="E-mail (máx. 40 caracteres)" 
                                   value="<?= $Email ?>" maxlength="40" required>
                        </div>
                        
                        <div class="insert0">
                            <label><img src="images/senha.png" alt="Ícone de senha"></label>
                            <input class="insert" type="password" name="txSenha" placeholder="Senha (máx. 15 caracteres)" 
                                   maxlength="15" required>
                        </div>

                        <div class="botao">
                            <input type="submit" value="Entrar">
                        </div>

                        <div class="ou">
                            <div class="linha"></div>
                            <h1>OU</h1>
                            <div class="linha"></div>
                        </div>

                        <div class="insert3">
                            <a href="#"><img src="images/google.png" alt="Google"> Google</a>
                        </div>
                        
                        <div class="insert3">
                            <a href="#"><img src="images/facebook2.png" alt="Facebook"> Facebook</a>
                        </div>

                        <h3>
                            <a href="esqueci_senha.php">Esqueci minha senha</a>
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