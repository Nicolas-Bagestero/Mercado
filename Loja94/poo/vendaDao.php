<?php
class Venda{
    
    private $codVenda;
    private $valorVenda; 
    private $qtdItens; 
    private $nomeCliente; 
    private $descricaoProduto; 

    public function setVenda($codVenda, $valorVenda, $qtdItens, $nomeCliente, $descricaoProduto){
        $this->codVenda = $codVenda;
        $this->valorVenda = $valorVenda;
        $this->qtdItens = $qtdItens;
        $this->nomeCliente = $nomeCliente;
        $this->descricaoProduto = $descricaoProduto;
    }

    public function listarVenda(){
        echo "<td> R$ " . number_format($this->valorVenda, 2, ',', '.') . "</td>";
        echo "<td> $this->qtdItens </td>";
        echo "<td> $this->nomeCliente </td>";
        echo "<td> $this->descricaoProduto </td>";

        echo 
        "<td> 
            <div class='containerCrudButtonVenda'>
            <form class='formCrudButtonVenda' action='listaVenda.php' method='post'>
             <div class='listaVendaBotao'>
                <input type='hidden' name='confirmDelete' value='{$this->codVenda}'>
                <button class='drop' type='submit'> <img src='images/drop.png'> <span> Remover </span> </button> 
                </div>
            </form>

            <form class='formCrudButtonVenda' action='listaVenda.php' method='post'>
             <div class='listaVendaBotao'>
                <input type='hidden' name='editbyid' value='{$this->codVenda}'>
                <button type='submit'> <img src='images/edit.png'> <span> Editar </span> </button>
             </div> 
            </form>
            </div>
        </td>";
    }

    public function deletarVenda($pdo, $codVenda){
        $stmtDELETE = $pdo->prepare("DELETE FROM tbvenda WHERE codVenda = ?");
        $stmtDELETE->execute([$codVenda]);
    }

    public function editarVenda($pdo, $editId, $newValor, $newQtdItens, $newCliente, $newProduto){
        $stmtUPDATE = $pdo->prepare("UPDATE tbvenda SET 
            valorVenda = ?,
            qtdItens = ?,
            codCliente = ?,
            codProduto = ?
            WHERE codVenda = ?");
        $stmtUPDATE->execute([$newValor, $newQtdItens, $newCliente, $newProduto, $editId]);
    }

    public function inserirVenda($pdo, $valor, $qtdItens, $cliente, $produto){
        $stmtINSERT = $pdo->prepare("INSERT INTO tbvenda (valorVenda, qtdItens, codCliente, codProduto) VALUES (?, ?, ?, ?)");
        $stmtINSERT->execute([$valor, $qtdItens, $cliente, $produto]);
    }

    public function mostrarFormulario($formId, $pdo){ 
        // Buscar dados da venda atual
        $stmtVenda = $pdo->prepare("SELECT valorVenda, qtdItens, codCliente, codProduto FROM tbvenda WHERE codVenda = ?");
        $stmtVenda->execute([$formId]);
        $venda = $stmtVenda->fetch(PDO::FETCH_ASSOC);
        
        // Buscar produtos para o select
        $stmtProdutos = $pdo->prepare("SELECT codProduto, descricaoProduto, valorProduto FROM tbproduto");
        $stmtProdutos->execute();
        
        // Buscar clientes para o select
        $stmtClientes = $pdo->prepare("SELECT codCliente, nomeCliente FROM tbcliente");
        $stmtClientes->execute();
        
        echo 
        "
        <div class='formCrudBlurVenda'></div>

        <section class='ContainerVenda'>

            <section class='CadastroVenda'>

                <div class='ContainerFormVenda'>

                    <form method='post' action='listaVenda.php' id='editForm'>

                    <input type='hidden' name='editId' value='$formId'>

                        <label> Editar Venda ID: $formId </label>

                        <div class='insert0Venda'>
                            <label> <img src='images/estoque.png'> </label>
                            <select class='selectVenda' name='txProduto' id='txProduto' required>
                                <option value=''>Selecione um produto</option>";
                                while($produto = $stmtProdutos->fetch(PDO::FETCH_BOTH)){
                                    $selected = ($produto[0] == $venda['codProduto']) ? 'selected' : '';
                                    echo "<option value='{$produto[0]}' data-preco='{$produto[2]}' $selected>{$produto[1]} - R$ " . number_format($produto[2], 2, ',', '.') . "</option>";
                                }
                            echo "</select>
                        </div>
                        <div class='insert0Venda'>
                            <label> <img src='images/create.png'> </label>
                            <input class='insertVenda' type='number' name='txQtdItens' id='txQtdItens' placeholder='Quantidade de Itens' value='{$venda['qtdItens']}' min='1' required/>
                        </div>
                        <div class='insert0Venda'>
                            <label> <img src='images/perfil.png'> </label>
                            <select class='selectVenda' name='txCliente' id='txCliente' required>
                                <option value=''>Selecione um cliente</option>";
                                while($cliente = $stmtClientes->fetch(PDO::FETCH_BOTH)){
                                    $selected = ($cliente[0] == $venda['codCliente']) ? 'selected' : '';
                                    echo "<option value='{$cliente[0]}' $selected>{$cliente[1]}</option>";
                                }
                            echo "</select>
                        </div>
                        <div class='insert0Venda'>
                            <label> <img src='images/dinheiro.png'> </label>
                            <input class='insertVenda' type='number' step='0.01' name='txValor' id='txValor' placeholder='Valor total da venda' value='{$venda['valorVenda']}' required/>
                       
                        </div>
                        <div class='botaoVenda'>
                            <button type='button' onclick='window.location.href=\"listaVenda.php\"'>Cancelar</button>
                            <input type='submit' value='Confirmar' />
                        </div>

                    </form>

                </div>

            </section>

        </section>

        <script>
            // Calcular valor automaticamente
            function calcularValor() {
                const produtoSelect = document.getElementById('txProduto');
                const quantidadeInput = document.getElementById('txQtdItens');
                const valorInput = document.getElementById('txValor');
                
                const produtoSelecionado = produtoSelect.options[produtoSelect.selectedIndex];
                const precoUnitario = parseFloat(produtoSelecionado.getAttribute('data-preco')) || 0;
                const quantidade = parseInt(quantidadeInput.value) || 0;
                
                const valorTotal = precoUnitario * quantidade;
                
                // Só atualiza se o usuário não estiver editando manualmente
                if (!valorInput.dataset.manualEdit) {
                    valorInput.value = valorTotal.toFixed(2);
                }
            }
            
            // Marcar quando o usuário editar manualmente
            function marcarEdicaoManual() {
                const valorInput = document.getElementById('txValor');
                valorInput.dataset.manualEdit = 'true';
            }
            
            // Event listeners
            document.getElementById('txProduto').addEventListener('change', calcularValor);
            document.getElementById('txQtdItens').addEventListener('input', calcularValor);
            document.getElementById('txValor').addEventListener('input', marcarEdicaoManual);
            document.getElementById('txValor').addEventListener('focus', marcarEdicaoManual);
            
            // Calcular valor inicial
            calcularValor();
        </script>
        ";
    }

    public function mostrarFormularioInsert($pdo){ 
        // Buscar produtos para o select
        $stmtProdutos = $pdo->prepare("SELECT codProduto, descricaoProduto, valorProduto FROM tbproduto");
        $stmtProdutos->execute();
        
        // Buscar clientes para o select
        $stmtClientes = $pdo->prepare("SELECT codCliente, nomeCliente FROM tbcliente");
        $stmtClientes->execute();
        
        echo 
        "
        <div class='formCrudBlurVenda'></div>

        <section class='ContainerVenda'>

            <section class='CadastroVenda'>

                <div class='ContainerFormVenda'>

                    <form method='post' action='listaVenda.php' id='insertForm'>

                    <input type='hidden' name='insertVenda' value='1'>

                        <label> Nova Venda </label>

                        <div class='insert0Venda'>
                            <label> <img src='images/estoque.png'> </label>
                            <select class='selectVenda' name='txProduto' id='txProduto' required>
                                <option value=''>Selecione um produto</option>";
                                while($produto = $stmtProdutos->fetch(PDO::FETCH_BOTH)){
                                    echo "<option value='{$produto[0]}' data-preco='{$produto[2]}'>{$produto[1]} - R$ " . number_format($produto[2], 2, ',', '.') . "</option>";
                                }
                            echo "</select>
                        </div>
                        <div class='insert0Venda'>
                            <label> <img src='images/create.png'> </label>
                            <input class='insertVenda' type='number' name='txQtdItens' id='txQtdItens' placeholder='Quantidade de Itens' value='1' min='1' required/>
                        </div>
                        <div class='insert0Venda'>
                            <label> <img src='images/perfil.png'> </label>
                            <select class='selectVenda' name='txCliente' id='txCliente' required>
                                <option value=''>Selecione um cliente</option>";
                                while($cliente = $stmtClientes->fetch(PDO::FETCH_BOTH)){
                                    echo "<option value='{$cliente[0]}'>{$cliente[1]}</option>";
                                }
                            echo "</select>
                        </div>
                        <div class='insert0Venda'>
                            <label> <img src='images/dinheiro.png'> </label>
                            <input class='insertVenda' type='number' step='0.01' name='txValor' id='txValor' placeholder='Valor total da venda' required/>
                          
                        </div>
                        <div class='botaoVenda'>
                            <button type='button' onclick='window.location.href=\"listaVenda.php\"'>Cancelar</button>
                            <input type='submit' value='Confirmar' />
                        </div>

                    </form>

                </div>

            </section>

        </section>

        <script>
            // Calcular valor automaticamente
            function calcularValor() {
                const produtoSelect = document.getElementById('txProduto');
                const quantidadeInput = document.getElementById('txQtdItens');
                const valorInput = document.getElementById('txValor');
                
                const produtoSelecionado = produtoSelect.options[produtoSelect.selectedIndex];
                const precoUnitario = parseFloat(produtoSelecionado.getAttribute('data-preco')) || 0;
                const quantidade = parseInt(quantidadeInput.value) || 0;
                
                const valorTotal = precoUnitario * quantidade;
                
                // Só atualiza se o usuário não estiver editando manualmente
                if (!valorInput.dataset.manualEdit) {
                    valorInput.value = valorTotal.toFixed(2);
                }
            }
            
            // Marcar quando o usuário editar manualmente
            function marcarEdicaoManual() {
                const valorInput = document.getElementById('txValor');
                valorInput.dataset.manualEdit = 'true';
            }
            
            // Resetar edição manual quando produto ou quantidade mudar
            function resetarEdicaoManual() {
                const valorInput = document.getElementById('txValor');
                delete valorInput.dataset.manualEdit;
            }
            
            // Event listeners
            document.getElementById('txProduto').addEventListener('change', function() {
                resetarEdicaoManual();
                calcularValor();
            });
            
            document.getElementById('txQtdItens').addEventListener('input', function() {
                resetarEdicaoManual();
                calcularValor();
            });
            
            document.getElementById('txValor').addEventListener('input', marcarEdicaoManual);
            document.getElementById('txValor').addEventListener('focus', marcarEdicaoManual);
            
            // Calcular valor quando a página carregar
            document.addEventListener('DOMContentLoaded', function() {
                calcularValor();
            });
        </script>
        ";
    }

    public function mostrarConfirmacaoDelete($deleteId){ 
        echo 
        "
        <div class='formCrudBlurVenda'></div>

        <section class='ContainerVenda'>

            <section class='CadastroVenda'>

                <div class='ContainerFormVenda'>

                    <form method='post' action='listaVenda.php'>

                    <input type='hidden' name='deletebyid' value='$deleteId'>

                        <label> Confirmar Exclusão </label>
                        
                        <div class='mensagem-confirmacao-venda'>
                            <p>
                                Tem certeza que deseja excluir esta venda?
                            </p>
                            <p>
                                Esta ação não pode ser desfeita.
                            </p>
                        </div>

                        <div class='botaoExclusaoVenda'>
                            <button type='button' onclick='window.location.href=\"listaVenda.php\"'>Cancelar</button>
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