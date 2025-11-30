<?php
class Produto{
    
    private $codProduto;
    private $descricaoProduto; 
    private $valorProduto; 
    private $quantidadeProduto; 
    private $nomeFabricante; 

    public function setProduto($codProduto, $descricaoProduto, $valorProduto, $quantidadeProduto, $nomeFabricante){
        $this->codProduto = $codProduto;
        $this->descricaoProduto = $descricaoProduto;
        $this->valorProduto = $valorProduto;
        $this->quantidadeProduto = $quantidadeProduto;
        $this->nomeFabricante = $nomeFabricante;
    }

    public function listarProduto(){
        echo "<td> $this->descricaoProduto </td>";
        echo "<td> R$ " . number_format($this->valorProduto, 2, ',', '.') . "</td>";
        echo "<td> $this->quantidadeProduto </td>";
        echo "<td> $this->nomeFabricante </td>";

        echo 
        "<td> 
            <div class='containerCrudButtonProduto'>
            <form class='formCrudButtonProduto' action='listaProduto.php' method='post'>
             <div class='listaProdutoBotao'>
                <input type='hidden' name='confirmDelete' value='{$this->codProduto}'>
                <button class='drop' type='submit'> <img src='images/drop.png'> <span> Remover </span> </button> 
                </div>
            </form>

            <form class='formCrudButtonProduto' action='listaProduto.php' method='post'>
             <div class='listaProdutoBotao'>
                <input type='hidden' name='editbyid' value='{$this->codProduto}'>
                <button type='submit'> <img src='images/edit.png'> <span> Editar </span> </button>
             </div> 
            </form>
            </div>
        </td>";
    }

    public function deletarProduto($pdo, $codProduto){
        $stmtDELETE = $pdo->prepare("DELETE FROM tbproduto WHERE codProduto = ?");
        $stmtDELETE->execute([$codProduto]);
    }

    public function editarProduto($pdo, $editId, $newDescricao, $newValor, $newQuantidade, $newFabricante){
        $stmtUPDATE = $pdo->prepare("UPDATE tbproduto SET 
            descricaoProduto = ?,
            valorProduto = ?,
            quantidadeProduto = ?,
            nomeFabricante = ?
            WHERE codProduto = ?");
        $stmtUPDATE->execute([$newDescricao, $newValor, $newQuantidade, $newFabricante, $editId]);
    }

    public function inserirProduto($pdo, $descricao, $valor, $quantidade, $fabricante){
        $stmtINSERT = $pdo->prepare("INSERT INTO tbproduto (descricaoProduto, valorProduto, quantidadeProduto, nomeFabricante) VALUES (?, ?, ?, ?)");
        $stmtINSERT->execute([$descricao, $valor, $quantidade, $fabricante]);
    }

    public function mostrarFormulario($formId){ 
        echo 
        "
        <div class='formCrudBlurProduto'></div>

        <section class='ContainerProduto'>

            <section class='CadastroProduto'>

                <div class='ContainerFormProduto'>

                    <form method='post' action='listaProduto.php'>

                    <input type='hidden' name='editId' value='$formId'>

                        <label> Editar Produto ID: $formId </label>

                        <div class='insert0Produto'>
                            <label> <img src='images/estoque.png'> </label>
                            <input class='insertProduto' type='text' name='txDescricao' placeholder='Descrição do Produto' required/>
                        </div>
                        <div class='insert0Produto'>
                            <label> <img src='images/dinheiro.png'> </label>
                            <input class='insertProduto' type='number' step='0.01' name='txValor' placeholder='Valor' required/>
                        </div>
                        <div class='insert0Produto'>
                            <label> <img src='images/create.png'> </label>
                            <input class='insertProduto' type='number' name='txQuantidade' placeholder='Quantidade' required/>
                        </div>
                        <div class='insert0Produto'>
                            <label> <img src='images/perfil2.png'> </label>
                            <input class='insertProduto' type='text' name='txFabricante' placeholder='Fabricante' required/>
                        </div>
                        <div class='botaoProduto'>
                            <button type='button' onclick='window.location.href=\"listaProduto.php\"'>Cancelar</button>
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
        <div class='formCrudBlurProduto'></div>

        <section class='ContainerProduto'>

            <section class='CadastroProduto'>

                <div class='ContainerFormProduto'>

                    <form method='post' action='listaProduto.php'>

                    <input type='hidden' name='insertProduto' value='1'>

                        <label> Inserir Novo Produto </label>

                        <div class='insert0Produto'>
                            <label> <img src='images/estoque.png'> </label>
                            <input class='insertProduto' type='text' name='txDescricao' placeholder='Descrição do Produto' required/>
                        </div>
                        <div class='insert0Produto'>
                            <label> <img src='images/dinheiro.png'> </label>
                            <input class='insertProduto' type='number' step='0.01' name='txValor' placeholder='Valor' required/>
                        </div>
                        <div class='insert0Produto'>
                            <label> <img src='images/create.png'> </label>
                            <input class='insertProduto' type='number' name='txQuantidade' placeholder='Quantidade' required/>
                        </div>
                        <div class='insert0Produto'>
                            <label> <img src='images/perfil2.png'> </label>
                            <input class='insertProduto' type='text' name='txFabricante' placeholder='Fabricante' required/>
                        </div>
                        <div class='botaoProduto'>
                            <button type='button' onclick='window.location.href=\"listaProduto.php\"'>Cancelar</button>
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
        <div class='formCrudBlurProduto'></div>

        <section class='ContainerProduto'>

            <section class='CadastroProduto'>

                <div class='ContainerFormProduto'>

                    <form method='post' action='listaProduto.php'>

                    <input type='hidden' name='deletebyid' value='$deleteId'>

                        <label> Confirmar Exclusão </label>
                        
                        <div class='mensagem-confirmacao-produto'>
                            <p>
                                Tem certeza que deseja excluir este produto?
                            </p>
                            <p>
                                Esta ação não pode ser desfeita.
                            </p>
                        </div>

                        <div class='botaoExclusaoProduto'>
                            <button type='button' onclick='window.location.href=\"listaProduto.php\"'>Cancelar</button>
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