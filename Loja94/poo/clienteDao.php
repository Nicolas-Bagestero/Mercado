<?php
class Cliente{
    
    private $id;
    private $nome; 
    private $cpf; 
    private $email; 
    private $senha; 

    public function setCliente($id, $nome, $cpf, $email, $senha){
        $this -> id = $id;
        $this -> nome = $nome;
        $this -> cpf = $cpf;
        $this -> email = $email;
        $this -> senha = $senha;
    }

    public function listarCliente(){
        echo "<td> $this->nome </td>";
        echo "<td> $this->cpf </td>";
        echo "<td> $this->email </td>";
        echo "<td> $this->senha </td>";

        echo 
        "<td> 
            <div class='containerCrudButton'>
            <form class='formCrudButton' action='listaCliente.php' method='post'>
             <div class='listaClienteBotao'>
                <input type='hidden' name='confirmDelete' value='{$this->id}'>
                <button class='drop' type='submit'> <img src='images/drop.png'> <span> Remover </span> </button> 
                </div>
            </form>

            <form class='formCrudButton' action='listaCliente.php' method='post'>
             <div class='listaClienteBotao'>
                <input type='hidden' name='editbyid' value='{$this->id}'>
                <button type='submit'> <img src='images/edit.png'> <span> Editar </span> </button>
             </div> 
            </form>
            </div>
        </td>";
    }

    public function deletarCliente($pdo, $id){
        $stmtDELETE = $pdo->prepare("delete from tbcliente where `tbcliente`.`codCliente` = $id");
        $stmtDELETE ->execute();
    }

    public function editarCliente($pdo, $editId, $newNome, $newCpf, $newEmail, $newPassword){
        $stmtUPDATE = $pdo->prepare("update tbcliente set 
            nomeCliente = '$newNome',
            cpfCliente = '$newCpf',
            emailCliente = '$newEmail',
            senhaCliente = '$newPassword'
            where `tbcliente`.`codCliente` = $editId;");
        $stmtUPDATE ->execute();
    }

    public function inserirCliente($pdo, $nome, $cpf, $email, $senha){
        $stmtINSERT = $pdo->prepare("insert into tbcliente (nomeCliente, cpfCliente, emailCliente, senhaCliente) values ('$nome', '$cpf', '$email', '$senha')");
        $stmtINSERT->execute();
    }

    public function mostrarFormulario($formId){ 
        echo 
        "
        <div class='formCrudBlur'></div>

        <section class='Container-'>

            <section class='Cadastro'>

                <div class='Container'>

                    <form method='post' action='listaCliente.php'>

                    <input type='hidden' name='editId' value='$formId'>

                        <label> Editar Cliente ID: $formId </label>

                        <div class='insert0'>
                            <label> <img src='images/perfil.png'> </label>
                            <input class='insert' type='text' id='nome' name='txNome' placeholder='Nome' required/>
                        </div>
                        <div class='insert0'>
                            <label> <img src='images/email.png'> </label>
                            <input class='insert' type='text' name='txEmail' placeholder='E-mail' required/>
                        </div>
                        <div class='insert0'>
                            <label> <img src='images/cpf.png'> </label>
                            <input class='insert' type='text' name='txCpf' placeholder='Cpf' required/>
                        </div>
                        <div class='insert0'>
                            <label> <img src='images/senha.png'> </label>
                            <input class='insert' type='password' name='txSenha' placeholder='Senha' required/>
                        </div>
                        <div class='botao'>
                            <button type='button' onclick='window.location.href=\"listaCliente.php\"'>Cancelar</button>
                            <input type='submit' value='Confirmar' />
                        </div>

                    </form>

                </div>

            </section>

        </section>
        ";
    }

    public function mostrarFormularioInsert(){ 
        echo 
        "
        <div class='formCrudBlur'></div>

        <section class='Container-'>

            <section class='Cadastro'>

                <div class='Container'>

                    <form method='post' action='listaCliente.php'>

                    <input type='hidden' name='insertCliente' value='1'>

                        <label> Inserir Novo Cliente </label>

                        <div class='insert0'>
                            <label> <img src='images/perfil.png'> </label>
                            <input class='insert' type='text' id='nome' name='txNome' placeholder='Nome' required/>
                        </div>
                        <div class='insert0'>
                            <label> <img src='images/email.png'> </label>
                            <input class='insert' type='text' name='txEmail' placeholder='E-mail' required/>
                        </div>
                        <div class='insert0'>
                            <label> <img src='images/cpf.png'> </label>
                            <input class='insert' type='text' name='txCpf' placeholder='Cpf' required/>
                        </div>
                        <div class='insert0'>
                            <label> <img src='images/senha.png'> </label>
                            <input class='insert' type='password' name='txSenha' placeholder='Senha' required/>
                        </div>
                        <div class='botao'>
                            <button type='button' onclick='window.location.href=\"listaCliente.php\"'>Cancelar</button>
                            <input type='submit' value='Confirmar' />
                        </div>

                    </form>

                </div>

            </section>

        </section>
        ";
    }

    public function mostrarConfirmacaoDelete($deleteId){ 
        echo 
        "
        <div class='formCrudBlur'></div>

        <section class='Container-'>

            <section class='Cadastro'>

                <div class='Container'>

                    <form method='post' action='listaCliente.php'>

                    <input type='hidden' name='deletebyid' value='$deleteId'>

                        <label> Confirmar Exclusão </label>
                        
                        <div style='text-align: center; margin: 20px 0;'>
                            <p style='font-size: 16px; color: #333;'>
                                Tem certeza que deseja excluir este cliente?
                            </p>
                            <p style='font-size: 14px; color: #666; margin-top: 10px;'>
                                Esta ação não pode ser desfeita.
                            </p>
                        </div>

                        <div class='botaoExclusao' style='margin-top: 30px;'>
                            <button type='button' onclick='window.location.href=\"listaCliente.php\"' style='background-color: #6c757d;'>Cancelar</button>
                            <input type='submit' value='Confirmar Exclusão' style='background-color: #dc3545;'/>
                        </div>

                    </form>

                </div>

            </section>

        </section>
        ";
    }

}
?>