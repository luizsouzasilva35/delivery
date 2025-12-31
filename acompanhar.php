<?php
include 'config.php';

$pedidosEncontrados = [];
$telBusca = '';

if (isset($_POST['telefone'])) {
    $telBusca = preg_replace('/[^0-9]/', '', $_POST['telefone']);
    $todos = lerJson('pedidos');
    foreach ($todos as $p) {
        if ($p['telefone'] == $telBusca) {
            $pedidosEncontrados[] = $p;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acompanhar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --cor-tema: <?php echo COR_TEMA; ?>; }
        .bg-tema { background-color: var(--cor-tema) !important; }
        .text-tema { color: var(--cor-tema) !important; }

        /* --- ESTILOS DINÂMICOS --- */
        body {
            background-color: <?php echo isset($loja['cor_fundo']) ? $loja['cor_fundo'] : '#f8f9fa'; ?> !important;
            color: <?php echo isset($loja['cor_texto']) ? $loja['cor_texto'] : '#212529'; ?> !important;
            <?php if(!empty($loja['fundo_img'])): ?>
                background-image: url('<?php echo $loja['fundo_img']; ?>');
                background-size: cover; background-attachment: fixed; background-position: center;
            <?php endif; ?>
        }
        h1, h2, h3, h4, h5, h6, .card-title, .text-dark {
             color: <?php echo isset($loja['cor_texto']) ? $loja['cor_texto'] : '#212529'; ?> !important;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-tema mb-4 shadow sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><?php echo NOME_LOJA; ?></a>
            <div class="d-flex align-items-center">
                <a href="acompanhar.php" class="btn btn-sm btn-light text-tema fw-bold me-2">🔍 Rastrear</a>
                <a href="carrinho.php" class="btn btn-outline-light btn-sm fw-bold">🛒 Carrinho</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5" style="max-width: 600px;">
        
        <div class="card shadow border-0 p-4 mb-4">
            <h4 class="text-center mb-3 fw-bold opacity-75">📍 Onde está meu pedido?</h4>
            <form method="POST">
                <label class="form-label opacity-75">Digite seu WhatsApp</label>
                <div class="input-group mb-3">
                    <input type="tel" name="telefone" class="form-control form-control-lg text-center" placeholder="Ex: 11999998888" value="<?php echo $telBusca; ?>" required>
                    <button class="btn btn-dark">Buscar</button>
                </div>
            </form>
        </div>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <?php if (empty($pedidosEncontrados)): ?>
                <div class="alert alert-warning text-center shadow-sm">
                    <h5>Nenhum pedido encontrado.</h5>
                    <p class="mb-0">Verifique o número digitado.</p>
                </div>
            <?php else: ?>
                <h5 class="mb-3 opacity-75">Histórico de Pedidos:</h5>
                <?php foreach($pedidosEncontrados as $p): 
                    $cor = match($p['status']) {
                        'Pendente' => 'bg-warning text-dark', 'Em Preparo' => 'bg-info text-white', 'Saiu para Entrega' => 'bg-primary text-white', 'Entregue' => 'bg-success text-white', default => 'bg-secondary text-white'
                    };
                ?>
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <strong class="text-dark">Pedido #<?php echo $p['id']; ?></strong>
                        <span class="badge rounded-pill <?php echo $cor; ?> fs-6"><?php echo $p['status']; ?></span>
                    </div>
                    <div class="card-body">
                        <small class="text-muted">Data: <?php echo $p['data']; ?></small>
                        <hr class="my-2">
                        <ul class="list-unstyled mb-2 text-dark">
                            <?php foreach($p['itens'] as $item): ?>
                            <li>• <?php echo $item['qtd']; ?>x <?php echo $item['nome']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="fw-bold text-end text-tema">Total: <?php echo formataPreco($p['total']); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="index.php" class="text-secondary text-decoration-none">← Voltar ao Cardápio</a>
        </div>

    </div>

    <?php include 'footer.php'; ?>
</body>
</html>