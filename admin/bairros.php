<?php
include '../config.php';
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

$bairros = lerJson('bairros');

// ADICIONAR BAIRRO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nome'])) {
    $taxaFormatada = str_replace(['R$', ' ', ','], ['', '', '.'], $_POST['taxa']);
    
    $novoBairro = [
        'id' => time(),
        'nome' => $_POST['nome'],
        'taxa' => (float)$taxaFormatada
    ];
    
    $bairros[] = $novoBairro;
    
    // Ordena por nome (A-Z)
    usort($bairros, function($a, $b) { return strcmp($a['nome'], $b['nome']); });
    
    salvarJson('bairros', $bairros);
    header('Location: bairros.php'); exit;
}

// EXCLUIR BAIRRO
if (isset($_GET['del'])) {
    foreach ($bairros as $key => $b) {
        if ($b['id'] == $_GET['del']) { unset($bairros[$key]); break; }
    }
    salvarJson('bairros', array_values($bairros));
    header('Location: bairros.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Taxas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">


        <div class="container-fluid px-4">
            <?php include 'menu.php'; ?>
        </div>
    

    <div class="container" style="max-width: 800px;">
        
        <div class="card p-4 shadow border-0 mb-4">
            <h5 class="mb-3">Cadastrar Novo Bairro/Região</h5>
            <form method="POST" class="row g-2">
                <div class="col-md-6">
                    <label class="small text-muted">Nome do Bairro</label>
                    <input type="text" name="nome" class="form-control" placeholder="Ex: Centro" required>
                </div>
                <div class="col-md-3">
                    <label class="small text-muted">Valor da Taxa</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="text" name="taxa" class="form-control" placeholder="0,00" required>
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-success w-100 fw-bold">Salvar</button>
                </div>
            </form>
        </div>

        <div class="card shadow border-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Bairro</th>
                        <th>Taxa de Entrega</th>
                        <th class="text-end">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($bairros)): ?>
                        <tr><td colspan="3" class="text-center p-4 text-muted">Nenhum bairro cadastrado. A entrega será grátis ou a combinar.</td></tr>
                    <?php else: ?>
                        <?php foreach($bairros as $b): ?>
                        <tr>
                            <td class="fw-bold"><?php echo $b['nome']; ?></td>
                            <td class="text-success fw-bold"><?php echo formataPreco($b['taxa']); ?></td>
                            <td class="text-end">
                                <a href="?del=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir este bairro?')">🗑️</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>