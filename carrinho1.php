<?php
include 'config.php';

// Bloqueio se loja estiver fechada
if($loja['status'] == 'fechado'): ?>
            <div class="alert alert-danger text-center shadow p-4 mb-5">
                <h2 class="fw-bold">🔴 LOJA FECHADA</h2>
                <p class="fs-5"><?php echo $loja['aviso']; ?></p>
            </div>
     
}

$cardapio = lerJson('produtos');
$bairros = lerJson('bairros');

// --- LÓGICA DO CARRINHO (CORRIGIDA) ---
if (isset($_GET['acao'])) {
    $id = (int)$_GET['id'];
    
    // AÇÃO: ADICIONAR (+1)
    if ($_GET['acao'] == 'add' && isset($cardapio[$id])) {
        $qtdAtual = $_SESSION['carrinho'][$id] ?? 0;
        $estoqueDisponivel = isset($cardapio[$id]['estoque']) ? (int)$cardapio[$id]['estoque'] : 0;

        // VERIFICAÇÃO DE ESTOQUE: Só adiciona se tiver saldo
        if ($qtdAtual < $estoqueDisponivel) {
            $_SESSION['carrinho'][$id] = $qtdAtual + 1;
        }
    }
    
    // AÇÃO: DIMINUIR (-1)
    if ($_GET['acao'] == 'dec' && isset($_SESSION['carrinho'][$id])) { 
        if ($_SESSION['carrinho'][$id] > 1) {
            $_SESSION['carrinho'][$id]--; 
        }
    }

    // AÇÃO: REMOVER
    if ($_GET['acao'] == 'del') { 
        unset($_SESSION['carrinho'][$id]); 
    }
    
    header('Location: carrinho.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --cor-tema: <?php echo COR_TEMA; ?>; }
        .bg-tema { background-color: var(--cor-tema) !important; }
        .text-tema { color: var(--cor-tema) !important; }
        .btn-tema { background-color: var(--cor-tema); color: white; }
        .btn-tema:hover { filter: brightness(0.9); color: white; }
        
        /* ESTILOS DINÂMICOS */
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
            <div class="d-flex align-items-center"><a href="carrinho.php" class="btn btn-light text-tema btn-sm fw-bold">🛒 Carrinho</a></div>
        </div>
    </nav>

    <div class="container mb-5" style="max-width: 800px;">
        <h3 class="mb-3 fw-bold opacity-75">Finalizar Pedido</h3>

        <?php if (empty($_SESSION['carrinho'])): ?>
            <div class="alert alert-light text-center shadow-sm p-5">
                <p>Seu carrinho está vazio.</p>
                <a href="index.php" class="btn btn-tema fw-bold">Voltar ao Cardápio</a>
            </div>
        <?php else: ?>
            
            <div class="card shadow-sm border-0 mb-4">
                <ul class="list-group list-group-flush">
                    <?php 
                    $subtotal = 0; 
                    foreach ($_SESSION['carrinho'] as $id => $qtd): 
                        if(!isset($cardapio[$id])) continue;
                        $p = $cardapio[$id]; 
                        
                        // Garante que o item tenha estoque definido
                        $estoqueMax = isset($p['estoque']) ? (int)$p['estoque'] : 0;
                        
                        // Se a sessão tiver mais que o estoque (ex: estoque baixou enquanto navegava), ajusta visualmente
                        if ($qtd > $estoqueMax) $qtd = $estoqueMax;

                        $valItem = $p['preco'] * $qtd; 
                        $subtotal += $valItem; 
                        
                        // Define se o botão + deve ser bloqueado
                        $bloquearMais = ($qtd >= $estoqueMax) ? 'disabled btn-secondary' : 'btn-outline-secondary';
                    ?>
                    <li class="list-group-item">
                        <div class="row align-items-center">
                            
                            <div class="col-5">
                                <strong><?php echo $p['nome']; ?></strong>
                                <br>
                                <small class="text-muted"><?php echo formataPreco($p['preco']); ?></small>
                                <?php if($qtd >= $estoqueMax): ?>
                                    <br><span class="badge bg-danger" style="font-size: 0.65rem;">MÁXIMO ATINGIDO</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-4 text-center">
                                <div class="input-group input-group-sm">
                                    <a href="?acao=dec&id=<?php echo $id; ?>" class="btn btn-outline-secondary">-</a>
                                    
                                    <input type="text" class="form-control text-center" value="<?php echo $qtd; ?>" readonly>
                                    
                                    <a href="?acao=add&id=<?php echo $id; ?>" class="btn <?php echo $bloquearMais; ?>">+</a>
                                </div>
                            </div>
                            
                            <div class="col-3 text-end">
                                <span class="fw-bold text-dark"><?php echo formataPreco($valItem); ?></span>
                                <a href="?acao=del&id=<?php echo $id; ?>" class="text-danger ms-2">🗑️</a>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                    
                    <li class="list-group-item bg-light text-center">
                        <a href="index.php" class="text-decoration-none fw-bold text-tema">➕ Adicionar mais itens</a>
                    </li>
                </ul>
            </div>

            <div class="card shadow-sm border-0 p-4">
                <h4 class="mb-3">Entrega e Pagamento</h4>
                <form action="finalizar.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6"><label>Nome</label><input type="text" name="nome" class="form-control" required></div>
                        <div class="col-md-6"><label>WhatsApp</label><input type="tel" name="telefone" class="form-control" required placeholder="Apenas números"></div>

                        <div class="col-12">
                            <label class="fw-bold text-primary">Bairro de Entrega</label>
                            <select name="bairro_id" id="selectBairro" class="form-select form-select-lg" required onchange="calcularTotal()">
                                <option value="" data-taxa="0">Selecione seu bairro...</option>
                                <?php foreach($bairros as $b): ?>
                                    <option value="<?php echo $b['id']; ?>" data-taxa="<?php echo $b['taxa']; ?>">
                                        <?php echo $b['nome']; ?> (+ <?php echo formataPreco($b['taxa']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12"><label>Endereço (Rua, Nº, Complemento)</label><input type="text" name="rua_numero" class="form-control" required></div>
                        
                        <div class="col-md-12">
                            <label>Pagamento</label>
                            <select name="pagamento" id="pagamento" class="form-select" onchange="verificarTroco(this)">
                                <option>Pix</option><option>Cartão de Crédito</option><option>Cartão de Débito</option><option value="Dinheiro">Dinheiro</option>
                            </select>
                        </div>
                        <div class="col-md-12" id="divTroco" style="display: none;"><label class="text-success fw-bold">Troco para quanto?</label><input type="text" name="troco" class="form-control"></div>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded border">
                        <div class="d-flex justify-content-between mb-1 text-dark"><span>Subtotal:</span><span><?php echo formataPreco($subtotal); ?></span></div>
                        <div class="d-flex justify-content-between mb-1 text-danger"><span>Taxa de Entrega:</span><span id="valorTaxa">R$ 0,00</span></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-4 fw-bold text-dark"><span>TOTAL:</span><span id="valorTotal" class="text-success"><?php echo formataPreco($subtotal); ?></span></div>
                    </div>
                    
                    <button type="submit" class="btn btn-tema btn-lg w-100 mt-3 fw-bold shadow">✅ Finalizar Pedido</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        var subtotal = <?php echo $subtotal; ?>;
        function calcularTotal() {
            var select = document.getElementById('selectBairro');
            var taxa = parseFloat(select.options[select.selectedIndex].getAttribute('data-taxa')) || 0;
            var totalFinal = subtotal + taxa;
            document.getElementById('valorTaxa').innerText = taxa.toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});
            document.getElementById('valorTotal').innerText = totalFinal.toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});
        }
        function verificarTroco(select) { document.getElementById('divTroco').style.display = (select.value === 'Dinheiro') ? 'block' : 'none'; }
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>