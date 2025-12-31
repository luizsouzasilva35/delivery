<?php
include '../config.php';
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

$categorias = lerJson('categorias');

// ADICIONAR / EDITAR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nome'])) {
    $id = $_POST['id'] ?: time(); // Se tiver ID edita, se não cria novo
    
    // Mantém a ordem se já existir, senão coloca no fim
    $ordem = isset($_POST['ordem']) ? (int)$_POST['ordem'] : 99;

    $categorias[$id] = [
        'id' => $id,
        'nome' => $_POST['nome'],
        'ordem' => $ordem
    ];

    // Ordena pela 'ordem' definida
    uasort($categorias, function($a, $b) {
        return $a['ordem'] <=> $b['ordem'];
    });
    
    salvarJson('categorias', $categorias);
    header('Location: categorias.php'); exit;
}

// EXCLUIR
if (isset($_GET['del'])) {
    unset($categorias[$_GET['del']]);
    salvarJson('categorias', $categorias);
    header('Location: categorias.php'); exit;
}

// Variáveis de Edição
$edit_id = ''; $edit_nome = ''; $edit_ordem = '';
if (isset($_GET['editar']) && isset($categorias[$_GET['editar']])) {
    $c = $categorias[$_GET['editar']];
    $edit_id = $c['id'];
    $edit_nome = $c['nome'];
    $edit_ordem = $c['ordem'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Categorias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">


        <div class="container-fluid px-4">
            <?php include 'menu.php'; ?>
        </div>
    

    <div class="container" style="max-width: 700px;">
        
        <div class="card p-4 mb-4 shadow border-0">
            <h5 class="mb-3"><?php echo $edit_id ? '✏️ Editar Categoria' : '➕ Nova Categoria'; ?></h5>
            <form method="POST" class="row g-2">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                
                <div class="col-md-2">
                    <input type="number" name="ordem" class="form-control" placeholder="Ordem" value="<?php echo $edit_ordem; ?>" title="Número para ordenar (1 aparece primeiro)">
                </div>
                <div class="col-md-7">
                    <input type="text" name="nome" class="form-control" placeholder="Nome (Ex: Bebidas)" value="<?php echo $edit_nome; ?>" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100 fw-bold">Salvar</button>
                </div>
                <?php if($edit_id): ?>
                    <div class="col-12 text-end"><a href="categorias.php" class="small text-muted">Cancelar Edição</a></div>
                <?php endif; ?>
            </form>
        </div>

        <div class="card shadow border-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">Ord</th>
                        <th>Nome da Categoria</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($categorias)): ?>
                        <tr><td colspan="3" class="text-center p-4">Nenhuma categoria cadastrada.</td></tr>
                    <?php else: ?>
                        <?php foreach($categorias as $c): ?>
                        <tr>
                            <td class="text-muted text-center"><?php echo $c['ordem']; ?></td>
                            <td class="fw-bold"><?php echo $c['nome']; ?></td>
                            <td class="text-end">
                                <a href="?editar=<?php echo $c['id']; ?>" class="btn btn-sm btn-primary me-1">✏️</a>
                                <a href="?del=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir?')">🗑️</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="alert alert-info mt-3 small">
            <i class="me-1">💡</i> A <b>"Ordem"</b> define quem aparece primeiro no cardápio. Menor número = Mais no topo.
        </div>
    </div>
</body>
</html>