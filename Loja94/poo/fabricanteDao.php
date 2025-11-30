<?php
class Fabricante{
    
    private $codFabricante;
    private $nomeFabricante; 
    private $emailFabricante; 
    private $telefoneFabricante; 
    private $enderecoFabricante; 

    public function setFabricante($codFabricante, $nomeFabricante, $emailFabricante, $telefoneFabricante, $enderecoFabricante){
        $this->codFabricante = $codFabricante;
        $this->nomeFabricante = $nomeFabricante;
        $this->emailFabricante = $emailFabricante;
        $this->telefoneFabricante = $telefoneFabricante;
        $this->enderecoFabricante = $enderecoFabricante;
    }

    public function listarFabricante(){
        echo "<td> $this->nomeFabricante </td>";
        echo "<td> $this->emailFabricante </td>";
        echo "<td> $this->telefoneFabricante </td>";
        echo "<td> $this->enderecoFabricante </td>";

        echo 
        "<td> 
            <div class='containerCrudButtonFabricante'>
            <form class='formCrudButtonFabricante' action='listaFabricante.php' method='post'>
             <div class='listaFabricanteBotao'>
                <input type='hidden' name='confirmDelete' value='{$this->codFabricante}'>
                <button class='drop' type='submit'> <img src='images/drop.png'> <span> Remover </span> </button> 
                </div>
            </form>

            <form class='formCrudButtonFabricante' action='listaFabricante.php' method='post'>
             <div class='listaFabricanteBotao'>
                <input type='hidden' name='editbyid' value='{$this->codFabricante}'>
                <button type='submit'> <img src='images/edit.png'> <span> Editar </span> </button>
             </div> 
            </form>
            </div>
        </td>";
    }

    public function deletarFabricante($pdo, $codFabricante){
        $stmtDELETE = $pdo->prepare("DELETE FROM tbfabricante WHERE codFabricante = ?");
        $stmtDELETE->execute([$codFabricante]);
    }

    public function editarFabricante($pdo, $editId, $newNome, $newEmail, $newTelefone, $newEndereco){
        $stmtUPDATE = $pdo->prepare("UPDATE tbfabricante SET 
            nomeFabricante = ?,
            emailFabricante = ?,
            telefoneFabricante = ?,
            enderecoFabricante = ?
            WHERE codFabricante = ?");
        $stmtUPDATE->execute([$newNome, $newEmail, $newTelefone, $newEndereco, $editId]);
    }

    public function inserirFabricante($pdo, $nome, $email, $telefone, $endereco){
        $stmtINSERT = $pdo->prepare("INSERT INTO tbfabricante (nomeFabricante, emailFabricante, telefoneFabricante, enderecoFabricante) VALUES (?, ?, ?, ?)");
        $stmtINSERT->execute([$nome, $email, $telefone, $endereco]);
    }

    public function mostrarFormulario($formId){ 
        echo 
        "
        <div class='formCrudBlurFabricante'></div>

        <section class='ContainerFabricante'>

            <section class='CadastroFabricante'>

                <div class='ContainerFormFabricante'>

                    <form method='post' action='listaFabricante.php'>

                    <input type='hidden' name='editId' value='$formId'>

                        <label> Editar Fabricante ID: $formId </label>

                        <div class='insert0Fabricante'>
                            <label> <img src='images/perfil.png'> </label>
                            <input class='insertFabricante' type='text' name='txNome' placeholder='Nome do Fabricante' required/>
                        </div>
                        <div class='insert0Fabricante'>
                            <label> <img src='images/email.png'> </label>
                            <input class='insertFabricante' type='email' name='txEmail' placeholder='E-mail' required/>
                        </div>
                        <div class='insert0Fabricante'>
                            <label> <img src='images/telefone.png'> </label>
                            <input class='insertFabricante' type='text' name='txTelefone' placeholder='Telefone' required/>
                        </div>
                        <div class='insert0Fabricante'>
                            <label> <img src='images/endereco.png'> </label>
                            <input class='insertFabricante' type='text' name='txEndereco' placeholder='Endereço' required/>
                        </div>
                        <div class='botaoFabricante'>
                            <button type='button' onclick='window.location.href=\"listaFabricante.php\"'>Cancelar</button>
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
        <div class='formCrudBlurFabricante'></div>

        <section class='ContainerFabricante'>

            <section class='CadastroFabricante'>

                <div class='ContainerFormFabricante'>

                    <form method='post' action='listaFabricante.php'>

                    <input type='hidden' name='insertFabricante' value='1'>

                        <label> Inserir Novo Fabricante </label>

                        <div class='insert0Fabricante'>
                            <label> <img src='images/perfil.png'> </label>
                            <input class='insertFabricante' type='text' name='txNome' placeholder='Nome do Fabricante' required/>
                        </div>
                        <div class='insert0Fabricante'>
                            <label> <img src='images/email.png'> </label>
                            <input class='insertFabricante' type='email' name='txEmail' placeholder='E-mail' required/>
                        </div>
                        <div class='insert0Fabricante'>
                            <label> <img src='images/telefone.png'> </label>
                            <input class='insertFabricante' type='text' name='txTelefone' placeholder='Telefone' required/>
                        </div>
                        <div class='insert0Fabricante'>
                            <label> <img src='images/endereco.png'> </label>
                            <input class='insertFabricante' type='text' name='txEndereco' placeholder='Endereço' required/>
                        </div>
                        <div class='botaoFabricante'>
                            <button type='button' onclick='window.location.href=\"listaFabricante.php\"'>Cancelar</button>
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
        <div class='formCrudBlurFabricante'></div>

        <section class='ContainerFabricante'>

            <section class='CadastroFabricante'>

                <div class='ContainerFormFabricante'>

                    <form method='post' action='listaFabricante.php'>

                    <input type='hidden' name='deletebyid' value='$deleteId'>

                        <label> Confirmar Exclusão </label>
                        
                        <div class='mensagem-confirmacao-fabricante'>
                            <p>
                                Tem certeza que deseja excluir este fabricante?
                            </p>
                            <p>
                                Esta ação não pode ser desfeita.
                            </p>
                        </div>

                        <div class='botaoExclusaoFabricante'>
                            <button type='button' onclick='window.location.href=\"listaFabricante.php\"'>Cancelar</button>
                            <input type='submit' value='Confirmar Exclusão' />
                        </div>

                    </form>

                </div>

            </section>

        </section>
        ";
    }

}
?>