<?php
include '../config.php';

if (!isset($_GET['id'])) { die("ID não informado."); }

$id = $_GET['id'];
$pedidos = lerJson('pedidos');
$cardapio = lerJson('produtos'); // Carrega cardápio para consultar preços
$pedido = null;

foreach ($pedidos as $p) {
    if ($p['id'] == $id) {
        $pedido = $p;
        break;
    }
}

if (!$pedido) { die("Pedido não encontrado."); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cupom #<?php echo $pedido['id']; ?></title>
    <style>
        @media print { @page { margin: 0; } body { margin: 0; padding: 0; } }
        
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 58mm; /* Largura da bobina */
            margin: 0 auto;
            padding: 5px;
            font-size: 12px;
            background: #fff;
            color: #000;
        }

        .centralizado { text-align: center; }
        .linha { border-bottom: 1px dashed #000; margin: 5px 0; }
        .itens { width: 100%; border-collapse: collapse; }
        .itens td { padding: 2px 0; vertical-align: top; }
        .qtd { width: 15%; font-weight: bold; }
        .nome { width: 55%; }
        .valor { width: 30%; text-align: right; }
        
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="centralizado no-print" style="margin-bottom: 10px;">
        <button onclick="window.close()" style="padding: 5px;">Fechar</button>
    </div>

    <div class="centralizado">
        <strong style="font-size: 14px;"><?php echo NOME_LOJA; ?></strong><br>
        <small>WhatsApp: <?php echo WHATSAPP_LOJA; ?></small><br>
        <br>
        <strong>PEDIDO #<?php echo $pedido['id']; ?></strong><br>
        <?php echo $pedido['data']; ?>
    </div>

    <div class="linha"></div>

    <div>
        <strong>Cliente:</strong> <?php echo $pedido['cliente']; ?><br>
        <strong>Tel:</strong> <?php echo $pedido['telefone']; ?><br>
        <?php if(!empty($pedido['endereco'])): ?>
            <strong>End:</strong> <?php echo $pedido['endereco']; ?>
        <?php endif; ?>
    </div>

    <div class="linha"></div>

    <table class="itens">
        <thead>
            <tr style="font-size: 10px; border-bottom: 1px solid #000;">
                <td class="qtd">Qtd</td>
                <td class="nome">Item</td>
                <td class="valor">Total</td>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($pedido['itens'] as $item): 
            // LÓGICA PARA DESCOBRIR O PREÇO
            $precoUnitario = 0;

            // 1. Tenta pegar o preço salvo no pedido (Ideal para o futuro)
            if (isset($item['preco'])) {
                $precoUnitario = $item['preco'];
            } 
            // 2. Se não tiver, procura no cardápio pelo nome (Fallback para pedidos antigos)
            else {
                foreach($cardapio as $prod) {
                    if($prod['nome'] == $item['nome']) {
                        $precoUnitario = $prod['preco'];
                        break;
                    }
                }
            }

            $subtotal = $precoUnitario * $item['qtd'];
        ?>
        <tr>
            <td class="qtd"><?php echo $item['qtd']; ?>x</td>
            <td class="nome">
                <?php echo $item['nome']; ?>
                <br><span style="font-size: 10px;">(<?php echo number_format($precoUnitario, 2, ',', '.'); ?>)</span>
            </td>
            <td class="valor"><?php echo number_format($subtotal, 2, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="linha"></div>

    <div style="text-align: right;">
        <strong style="font-size: 14px;">TOTAL: <?php echo formataPreco($pedido['total']); ?></strong>
    </div>
    
    <div style="margin-top: 5px;">
        <strong>Pagamento:</strong> <?php echo $pedido['pagamento']; ?>
    </div>

    <div class="linha"></div>
    <div class="centralizado">
        <small>Obrigado pela preferência!</small>
    </div>
    <br> 
</body>
</html>