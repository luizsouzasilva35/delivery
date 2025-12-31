<?php
include '../config.php';
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

$produtos = lerJson('produtos');

// ATUALIZAR ESTOQUE (Via POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_POST['nova_qtd'])) {
    $id = $_POST['id'];
    if (isset($produtos[$id])) {
        $produtos[$id]['estoque'] = (int)$_POST['nova_qtd'];
        salvarJson('produtos', $produtos);
    }
    header('Location: estoque.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">

    
        <div class="container-fluid px-4">
            <?php include 'menu.php'; ?>
        </div>
    

    <div class="container" style="max-width: 900px;">
        
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Gerenciamento Rápido</h5>
                <span class="badge bg-info text-dark">Atualização Imediata</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produto</th>
                            <th class="text-center">Atual</th>
                            <th class="text-center" width="200">Ajustar Estoque</th>
                            <th class="text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($produtos)): ?>
                            <tr><td colspan="4" class="text-center p-4">Nenhum produto cadastrado.</td></tr>
                        <?php else: ?>
                            <?php foreach($produtos as $id => $p): 
                                $qtd = isset($p['estoque']) ? (int)$p['estoque'] : 0;
                                
                                // Define cor do status
                                if ($qtd == 0) { $status = '<span class="badge bg-danger">Esgotado</span>'; $bg = 'table-danger'; }
                                elseif ($qtd <= 5) { $status = '<span class="badge bg-warning text-dark">Baixo</span>'; $bg = ''; }
                                else { $status = '<span class="badge bg-success">OK</span>'; $bg = ''; }
                            ?>
                            <tr class="<?php echo $bg; ?>">
                                <td>
                                    <div class="fw-bold"><?php echo $p['nome']; ?></div>
                                    <small class="text-muted">ID: <?php echo $id; ?></small>
                                </td>
                                <td class="text-center fw-bold fs-5"><?php echo $qtd; ?></td>
                                <td>
                                    <form method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <input type="number" name="nova_qtd" class="form-control form-control-sm text-center fw-bold" value="<?php echo $qtd; ?>" min="0">
                                        <button class="btn btn-sm btn-dark">💾</button>
                                    </form>
                                </td>
                                <td class="text-end"><?php echo $status; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>