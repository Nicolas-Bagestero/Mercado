<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Banco de Dados</title>
    <link rel="stylesheet" href="css/styleDataBase.css">
    
    <!-- Google Charts -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawCharts);

        function drawCharts() {
            // Fazer requisição para buscar dados do PHP
            fetch('getChartData.php')
                .then(response => response.json())
                .then(data => {
                    // Gráfico de Produtos Mais Vendidos
                    var produtosData = new google.visualization.DataTable();
                    produtosData.addColumn('string', 'Produto');
                    produtosData.addColumn('number', 'Vendas');
                    
                    data.produtos.forEach(item => {
                        produtosData.addRow([item.nome, parseInt(item.total_vendas)]);
                    });

                    // Gráfico de Top Fabricantes
                    var fabricantesData = new google.visualization.DataTable();
                    fabricantesData.addColumn('string', 'Fabricante');
                    fabricantesData.addColumn('number', 'Vendas');
                    
                    data.fabricantes.forEach(item => {
                        fabricantesData.addRow([item.nome, parseInt(item.total_vendas)]);
                    });

                    var produtosOptions = {
                        title: 'Produtos Mais Vendidos',
                        titleTextStyle: {
                            fontSize: 14,
                            bold: true,
                            color: '#2d3748'
                        },
                        backgroundColor: 'transparent',
                        colors: ['#4299e1', '#48bb78', '#ed8936', '#9f7aea', '#f56565', '#38b2ac', '#ecc94b'],
                        legend: {
                            position: 'right',
                            textStyle: {
                                color: '#4a5568',
                                fontSize: 10
                            }
                        },
                        pieHole: 0.4,
                        pieSliceText: 'percentage',
                        chartArea: {
                            left: 10,
                            top: 50,
                            width: '80%',
                            height: '80%'
                        },
                        fontSize: 10,
                        pieSliceTextStyle: {
                            fontSize: 10
                        },
                        tooltip: {
                            textStyle: {
                                fontSize: 11
                            }
                        }
                    };

                    var fabricantesOptions = {
                        title: 'Top Fabricantes',
                        titleTextStyle: {
                            fontSize: 14,
                            bold: true,
                            color: '#2d3748'
                        },
                        backgroundColor: 'transparent',
                        colors: ['#4299e1'],
                        legend: { position: 'none' },
                        hAxis: {
                            title: 'Vendas',
                            titleTextStyle: {
                                color: '#4a5568',
                                italic: false,
                                fontSize: 10
                            },
                            textStyle: {
                                color: '#4a5568',
                                fontSize: 9
                            },
                            minValue: 0
                        },
                        vAxis: {
                            title: '',
                            textStyle: {
                                color: '#4a5568',
                                fontSize: 10
                            }
                        },
                        chartArea: {
                            left: 70,
                            top: 40,
                            width: '75%',
                            height: '80%'
                        },
                        bar: { groupWidth: '60%' },
                        fontSize: 10
                    };

                    var produtosChart = new google.visualization.PieChart(document.getElementById('produtos_chart'));
                    var fabricantesChart = new google.visualization.BarChart(document.getElementById('fabricantes_chart'));

                    produtosChart.draw(produtosData, produtosOptions);
                    fabricantesChart.draw(fabricantesData, fabricantesOptions);
                })
                .catch(error => {
                    console.error('Erro ao carregar dados:', error);
                    document.getElementById('produtos_chart').innerHTML = '<div class="chart-loading">Erro ao carregar dados</div>';
                    document.getElementById('fabricantes_chart').innerHTML = '<div class="chart-loading">Erro ao carregar dados</div>';
                });
        }

        // Redimensionar gráficos quando a janela for redimensionada
        window.addEventListener('resize', drawCharts);
    </script>
</head>
<body>

    <header>
        <?php include("header.php"); ?>
    </header>

    <div class="main-content">
        <section class="Container3-">
            <div class="Container3">
                <h2> Banco de dados</h2>
                <div class="linksDatabase">
                    <a href="listaCliente.php"> Cliente </a>
                    <a href="listaProduto.php"> Produto </a>
                    <a href="listaFabricante.php"> Fabricante </a>
                    <a href="listaVenda.php"> Vendas </a>
                </div>
            </div>
        </section>

        <!-- Seção dos Gráficos -->
        <section class="charts-section">
            <div class="charts-container">
                <div class="chart-card">
                    <div id="produtos_chart" class="chart">
          
                    </div>
                </div>
                <div class="chart-card">
                    <div id="fabricantes_chart" class="chart">

                    </div>
                </div>
            </div>
        </section>
    </div>
    
</body>
</html>