<?php
include 'config.php';

// 1. BLOQUEIO DE LOJA FECHADA (CRÍTICO)
// Se a loja estiver fechada, bloqueia tudo imediatamente.
if (isset($loja['status']) && $loja['status'] == 'fechado') {
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Loja Fechada</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light d-flex align-items-center justify-content-center vh-100">
        <div class="text-center p-4">
            <div class="alert alert-danger shadow p-5">
                <h1 class="fw-bold display-4">🚫 Loja Fechada</h1>
                <p class="fs-4 mt-3"><?php echo $loja['aviso']; ?></p>
                <hr>
                <p>Desculpe, não conseguimos receber seu pedido agora.</p>
                <a href="index.php" class="btn btn-dark btn-lg mt-3">Voltar para a Loja</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit; // Encerra o script aqui. Nenhuma linha abaixo será executada.
}

// 2. VERIFICA SE TEM ITENS
if (empty($_SESSION['carrinho'])) {
    header('Location: index.php');
    exit;
}

// 3. PROCESSAMENTO DO FORMULÁRIO (QUANDO CLICA EM ENVIAR)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
    $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_STRING);
    $pagamento = filter_input(INPUT_POST, 'pagamento', FILTER_SANITIZE_STRING);
    
    // Carrega produtos para calcular totais e nomes
    $produtos_db = lerJson('produtos');
    $itens_pedido = [];
    $total_pedido = 0;
    
    foreach ($produtos_db as $p) {
        if (isset($_SESSION['carrinho'][$p['id']])) {
            $qtd = $_SESSION['carrinho'][$p['id']];
            $itens_pedido[] = [
                'nome' => $p['nome'],
                'quantidade' => $qtd,
                'preco' => $p['preco']
            ];
            $total_pedido += ($p['preco'] * $qtd);
        }
    }

    // Cria o Pedido
    $todos_pedidos = lerJson('pedidos');
    $novo_id = count($todos_pedidos) + 1; // ID simples: 1, 2, 3...
    
    $novo_pedido = [
        'id' => $novo_id,
        'data' => date('d/m/Y H:i'),
        'cliente' => $nome,
        'telefone' => $telefone,
        'endereco' => $endereco,
        'pagamento' => $pagamento,
        'status' => 'Pendente',
        'itens' => $itens_pedido,
        'total' => $total_pedido
    ];

    // Salva no JSON (Aparece no Dashboard)
    $todos_pedidos[] = $novo_pedido;
    salvarJson('pedidos', $todos_pedidos);

    // Limpa o Carrinho
    unset($_SESSION['carrinho']);

    // --- GERA LINK DO WHATSAPP ---
    $msg = "*NOVO PEDIDO #$novo_id*\n";
    $msg .= "👤 Cliente: $nome\n";
    $msg .= "📍 Endereço: $endereco\n";
    $msg .= "----------------------\n";
    foreach ($itens_pedido as $item) {
        $msg .= "{$item['quantidade']}x {$item['nome']}\n";
    }
    $msg .= "----------------------\n";
    $msg .= "*Total: R$ " . number_format($total_pedido, 2, ',', '.') . "*\n";
    $msg .= "Pagamento: $pagamento";

    $link_zap = "https://wa.me/55SEU_NUMERO_AQUI?text=" . urlencode($msg);
    
    // Redireciona para o WhatsApp
    header("Location: $link_zap");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white text-center py-3">
                    <h3 class="mb-0 fw-bold">✅ Finalizar Pedido</h3>
                </div>
                <div class="card-body p-4">
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Seu Nome:</label>
                            <input type="text" name="nome" class="form-control" required placeholder="Ex: João Silva">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Seu WhatsApp:</label>
                            <input type="tel" name="telefone" class="form-control" required placeholder="(00) 00000-0000">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Endereço de Entrega:</label>
                            <textarea name="endereco" class="form-control" rows="3" required placeholder="Rua, Número, Bairro e Referência"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Forma de Pagamento:</label>
                            <select name="pagamento" class="form-select" required>
                                <option value="PIX">PIX</option>
                                <option value="Dinheiro (Precisa de Troco)">Dinheiro</option>
                                <option value="Cartão na Entrega">Cartão na Entrega</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg fw-bold">
                                🚀 Enviar Pedido no WhatsApp
                            </button>
                            <a href="carrinho.php" class="btn btn-outline-secondary">Voltar ao Carrinho</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>