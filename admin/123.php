<?php
// Ativa exibição de erros para debug (pode remover depois)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config.php';

// 1. SEGURANÇA
if (!isset($_SESSION['admin']) || $_SESSION['usuario_cargo'] != 'admin') {
    die(include 'negado.php'); // Ou redireciona: header('Location: index.php');
}

// 2. CARREGAMENTO DE DADOS
$pedidos = lerJson('pedidos');
$clientes = lerJson('clientes');
$produtos = lerJson('produtos');

// 3. INICIALIZAÇÃO DE VARIÁVEIS (Para não dar erro se estiver vazio)
$fatTotal = 0;
$pedHoje = 0;
$hoje = date('d/m/Y'); // Formato deve bater com o salvo no JSON

// Prepara array dos últimos 7 dias para o gráfico (Keys = "01/01")
$dadosG = []; 
$labelsG = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('d/m', strtotime("-$i days"));
    $dadosG[$d] = 0;
    $labelsG[] = $d;
}

$statsBairros = [];

// 4. PROCESSAMENTO (Só roda se tiver pedidos)
if (!empty($pedidos)) {
    foreach ($pedidos as $p) {
        // Soma Faturamento
        $fatTotal += $p['total'];
        
        // Extrai data pura (remove hora se houver)
        // Ex: "30/12/2025 14:30" vira "30/12/2025"
        $dataPedido = explode(' ', $p['data'])[0]; 

        // Conta Pedidos de Hoje
        if ($dataPedido == $hoje) {
            $pedHoje++;
        }

        // Popula Gráfico (Dia/Mês)
        $diaMes = substr($dataPedido, 0, 5); // Pega "30/12"
        if (isset($dadosG[$diaMes])) {
            $dadosG[$diaMes] += $p['total'];
        }

        // Estatística de Bairros
        $bairro = 'Retirada/Outro';
        if (strpos($p['endereco'], 'Bairro:') !== false) {
            $parts = explode('Bairro:', $p['endereco']);
            $bairro = trim(end($parts));
        }
        if (!isset($statsBairros[$bairro])) {
            $statsBairros[$bairro] = 0;
        }
        $statsBairros[$bairro]++;
    }
}

// Ordena bairros (Mais pedidos primeiro)
arsort($statsBairros);

// Prepara dados para o JS do Chart.js
$jsonLabels = json_encode(array_values($labelsG));
$jsonValores = json_encode(array_values($dadosG));
$jsonBairrosLabels = json_encode(array_keys($statsBairros));
$jsonBairrosValores = json_encode(array_values($statsBairros));

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard CEO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light pb-5">

    <?php include 'menu.php'; ?>

    <div class="container-fluid px-4">
        
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card bg-success text-white p-3 shadow-sm border-0 h-100">
                    <h3 class="fw-bold mb-0"><?php echo formataPreco($fatTotal); ?></h3>
                    <small class="opacity-75">Faturamento Total</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-primary text-white p-3 shadow-sm border-0 h-100">
                    <h3 class="fw-bold mb-0"><?php echo $pedHoje; ?></h3>
                    <small class="opacity-75">Pedidos Hoje</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark p-3 shadow-sm border-0 h-100">
                    <h3 class="fw-bold mb-0"><?php echo count($clientes); ?></h3>
                    <small class="opacity-75">Clientes na Base</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-secondary text-white p-3 shadow-sm border-0 h-100">
                    <h3 class="fw-bold mb-0"><?php echo count($produtos); ?></h3>
                    <small class="opacity-75">Produtos Ativos</small>
                </div>
            </div>
        </div>

        <?php if(empty($pedidos)): ?>
            <div class="alert alert-info text-center py-5 shadow-sm">
                <h4>Nenhum dado para exibir ainda.</h4>
                <p>Faça alguns pedidos de teste na loja para ver os gráficos funcionarem!</p>
                <a href="../index.php" target="_blank" class="btn btn-primary fw-bold">Ir para a Loja</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow border-0 h-100">
                        <div class="card-header bg-white fw-bold py-3">📈 Faturamento (Últimos 7 dias)</div>
                        <div class="card-body">
                            <canvas id="grafVendas" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card shadow border-0 h-100">
                        <div class="card-header bg-white fw-bold py-3">📍 Pedidos por Bairro</div>
                        <div class="card-body">
                            <canvas id="grafBairros" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <?php if(!empty($pedidos)): ?>
    <script>
        // 1. Gráfico de Vendas
        new Chart(document.getElementById('grafVendas'), {
            type: 'bar',
            data: {
                labels: <?php echo $jsonLabels; ?>,
                datasets: [{
                    label: 'Vendas (R$)',
                    data: <?php echo $jsonValores; ?>,
                    backgroundColor: '#198754',
                    borderRadius: 5
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        // 2. Gráfico de Bairros
        new Chart(document.getElementById('grafBairros'), {
            type: 'doughnut',
            data: {
                labels: <?php echo $jsonBairrosLabels; ?>,
                datasets: [{
                    data: <?php echo $jsonBairrosValores; ?>,
                    backgroundColor: [
                        '#0d6efd', '#6610f2', '#d63384', '#fd7e14', 
                        '#ffc107', '#198754', '#20c997', '#0dcaf0'
                    ],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, cutout: '60%' }
        });
    </script>
    <?php endif; ?>

</body>
</html>