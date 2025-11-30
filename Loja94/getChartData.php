<?php
include("conexao.php");

header('Content-Type: application/json; charset=utf-8');

try {
    // Query para produtos mais vendidos
    $queryProdutos = "
        SELECT 
            p.descricaoProduto as nome,
            SUM(v.qtdItens) as total_vendas
        FROM tbvenda v
        INNER JOIN tbproduto p ON v.codProduto = p.codProduto
        GROUP BY p.codProduto, p.descricaoProduto
        ORDER BY total_vendas DESC
        LIMIT 7
    ";
    
    $stmtProdutos = $pdo->prepare($queryProdutos);
    $stmtProdutos->execute();
    $produtos = $stmtProdutos->fetchAll(PDO::FETCH_ASSOC);

    // Query para fabricantes mais vendidos
    $queryFabricantes = "
        SELECT 
            p.nomeFabricante as nome,
            SUM(v.qtdItens) as total_vendas
        FROM tbvenda v
        INNER JOIN tbproduto p ON v.codProduto = p.codProduto
        GROUP BY p.nomeFabricante
        ORDER BY total_vendas DESC
        LIMIT 7
    ";
    
    $stmtFabricantes = $pdo->prepare($queryFabricantes);
    $stmtFabricantes->execute();
    $fabricantes = $stmtFabricantes->fetchAll(PDO::FETCH_ASSOC);

    // Retornar dados em JSON
    echo json_encode([
        'produtos' => $produtos,
        'fabricantes' => $fabricantes
    ]);

} catch (PDOException $e) {
    // Em caso de erro, retornar dados vazios
    echo json_encode([
        'produtos' => [],
        'fabricantes' => []
    ]);
}
?>