<?php
include '../config.php';
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

// LÓGICA DE STATUS
if (isset($_GET['id']) && isset($_GET['st'])) {
    $pedidos = lerJson('pedidos');
    foreach ($pedidos as &$p) {
        if ($p['id'] == $_GET['id']) {
            if ($p['status'] == 'Entregue') break; 
            $p['status'] = $_GET['st']; break;
        }
    }
    salvarJson('pedidos', $pedidos);
    header('Location: index.php'); exit;
}

$todosPedidos = lerJson('pedidos');
$pedidos = array_slice($todosPedidos, 0, 50);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.btn-status { min-width: 90px; font-size: 0.85rem; } #barra-tempo { transition: width 1s linear; }</style>
</head>
<body class="bg-light pb-5">

    
        <?php include 'menu.php'; ?>
  

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0 text-secondary">Fila de Pedidos</h3>
            <div><span class="badge bg-secondary me-2" id="contador">Atualiza em 30s</span><a href="index.php" class="btn btn-sm btn-dark">🔄 Agora</a></div>
        </div>

        <?php if (empty($pedidos)): ?>
            <div class="alert alert-secondary text-center p-5"><h4>Nenhum pedido na fila.</h4></div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($pedidos as $p): 
                    $cor = match($p['status']) { 'Pendente'=>'warning', 'Em Preparo'=>'info', 'Saiu para Entrega'=>'primary', 'Entregue'=>'success', default=>'secondary' };
                    $zap = preg_replace('/[^0-9]/', '', $p['telefone']);
                    $linkZap = "https://api.whatsapp.com/send?phone=55{$zap}&text=" . urlencode("Olá {$p['cliente']}, sobre seu pedido #{$p['id']}...");
                ?>
                <div class="col-lg-6 mb-4">
                    <div class="card shadow border-<?php echo $cor; ?> h-100">
                        <div class="card-header bg-<?php echo $cor; ?> <?php echo ($p['status']=='Pendente'||$p['status']=='Em Preparo')?'text-dark':'text-white'; ?> d-flex justify-content-between">
                            <strong>#<?php echo $p['id']; ?> - <?php echo $p['cliente']; ?></strong>
                            <span class="badge bg-light text-dark border"><?php echo $p['status']; ?></span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2"><span class="small text-muted"><?php echo $p['data']; ?></span><a href="<?php echo $linkZap; ?>" target="_blank" class="fw-bold text-success no-dec">📱 WhatsApp</a></div>
                            <div class="alert alert-light border py-2 px-3 mb-2 small">📍 <?php echo $p['endereco']; ?></div>
                            <ul class="list-unstyled mb-2 bg-light p-2 rounded border-start border-4 border-<?php echo $cor; ?>">
                                <?php foreach($p['itens'] as $item): ?><li class="d-flex justify-content-between border-bottom pb-1 mb-1"><span><?php echo $item['qtd']; ?>x <?php echo $item['nome']; ?></span></li><?php endforeach; ?>
                                <li class="text-end fw-bold pt-1 text-success">Total: <?php echo formataPreco($p['total']); ?></li>
                            </ul>
                            <div class="d-flex gap-2 mb-3">
                                <a href="<?php echo $linkZap; ?>" target="_blank" class="btn btn-success fw-bold btn-sm flex-grow-1">🔔 Avisar</a>
                                <button onclick="window.open('imprimir.php?id=<?php echo $p['id']; ?>', 'Cupom', 'width=400,height=600')" class="btn btn-dark btn-sm">🖨️</button>
                            </div>
                            <?php if ($p['status'] == 'Entregue'): ?>
                                <div class="alert alert-success text-center py-2 mb-0 fw-bold border-success bg-opacity-25">✅ Finalizado</div>
                            <?php else: ?>
                                <div class="d-flex gap-1 flex-wrap justify-content-center">
                                    <a href="?id=<?php echo $p['id']; ?>&st=Pendente" class="btn btn-sm btn-outline-warning btn-status">⏳ Pendente</a>
                                    <a href="?id=<?php echo $p['id']; ?>&st=Em Preparo" class="btn btn-sm btn-outline-info btn-status">🍳 Preparar</a>
                                    <a href="?id=<?php echo $p['id']; ?>&st=Saiu para Entrega" class="btn btn-sm btn-outline-primary btn-status">🛵 Saiu</a>
                                    <a href="?id=<?php echo $p['id']; ?>&st=Entregue" class="btn btn-sm btn-outline-success btn-status" onclick="return confirm('Finalizar?')">✅ Entregue</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        var tempo = 30; var contadorDiv = document.getElementById('contador'); var barra = document.getElementById('barra-tempo'); var largura = 0;
        function tocarSom() { new Audio('ding.mp3').play().catch(e => console.log("Som bloqueado")); }
        setInterval(function() {
            tempo--; largura += (100 / 30);
            if(barra) barra.style.width = largura + '%';
            if(contadorDiv) contadorDiv.innerText = "Atualiza em " + tempo + "s";
            if (tempo <= 0) window.location.reload();
        }, 1000);
    </script>
</body>
</html>