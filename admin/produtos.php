<?php
include '../config.php';
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

$produtos = lerJson('produtos');
$categorias = lerJson('categorias');

// Variáveis de Edição
$edit_id = ''; $edit_nome = ''; $edit_preco = ''; $edit_img = ''; $edit_cat = ''; $edit_estoque = 10;

if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    if (isset($produtos[$id])) {
        $p = $produtos[$id];
        $edit_id = $p['id'];
        $edit_nome = $p['nome'];
        $edit_preco = number_format($p['preco'], 2, ',', '');
        $edit_img = $p['img'];
        $edit_cat = isset($p['categoria']) ? $p['categoria'] : '';
        $edit_estoque = isset($p['estoque']) ? $p['estoque'] : 10; // Carrega estoque atual
    }
}

// SALVAR
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?: time();
    $imgFinal = $_POST['img_atual'];

    if (isset($_FILES['arquivo_img']) && $_FILES['arquivo_img']['error'] == 0) {
        $ext = pathinfo($_FILES['arquivo_img']['name'], PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), ['jpg','jpeg','png','webp'])) {
            $nomeArq = 'prod_' . $id . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['arquivo_img']['tmp_name'], '../uploads/' . $nomeArq)) {
                $imgFinal = 'uploads/' . $nomeArq;
            }
        }
    } elseif (!empty($_POST['img_texto'])) {
        $imgFinal = $_POST['img_texto'];
    }

    $produtos[$id] = [
        'id' => $id,
        'nome' => $_POST['nome'],
        'preco' => (float)str_replace(',', '.', $_POST['preco']),
        'categoria' => $_POST['categoria'],
        'estoque' => (int)$_POST['estoque'], // SALVA ESTOQUE
        'img' => $imgFinal
    ];
    salvarJson('produtos', $produtos);
    header('Location: produtos.php'); exit;
}

if (isset($_GET['del'])) {
    unset($produtos[$_GET['del']]);
    salvarJson('produtos', $produtos);
    header('Location: produtos.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">
    

        <div class="container-fluid px-4">
           <?php include 'menu.php'; ?>
        </div>
    

    <div class="container" style="max-width: 900px;">
        
        <div class="card p-4 mb-4 shadow border-0">
            <h5 class="mb-3"><?php echo $edit_id ? '✏️ Editando Produto' : '➕ Novo Produto'; ?></h5>
            <form method="POST" enctype="multipart/form-data" class="row g-2">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <input type="hidden" name="img_atual" value="<?php echo $edit_img; ?>">
                
                <div class="col-md-4">
                    <label class="small text-muted">Nome</label>
                    <input type="text" name="nome" class="form-control" value="<?php echo $edit_nome; ?>" required>
                </div>
                
                <div class="col-md-2">
                    <label class="small text-muted">Categoria</label>
                    <select name="categoria" class="form-select">
                        <option value="">Geral</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_cat == $cat['id'])?'selected':''; ?>>
                                <?php echo $cat['nome']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="small text-muted">Preço</label>
                    <input type="text" name="preco" class="form-control" value="<?php echo $edit_preco; ?>" required>
                </div>

                <div class="col-md-2">
                    <label class="small text-muted">Estoque</label>
                    <input type="number" name="estoque" class="form-control" value="<?php echo $edit_estoque; ?>" required>
                </div>

                <div class="col-md-2">
                    <label class="small text-muted">Imagem</label>
                    <div class="input-group">
                        <input type="file" name="arquivo_img" class="form-control" accept="image/*">
                        <input type="text" name="img_texto" class="form-control" placeholder="🍔" style="max-width: 40px;">
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-success w-100 fw-bold">Salvar Produto</button>
                </div>
            </form>
        </div>

        <div class="card shadow border-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>Img</th><th>Produto</th><th>Estoque</th><th>Preço</th><th class="text-end">Ações</th></tr>
                </thead>
                <tbody>
                    <?php if(empty($produtos)): ?>
                        <tr><td colspan="5" class="text-center p-4">Nenhum produto.</td></tr>
                    <?php else: ?>
                        <?php foreach($produtos as $id => $p): 
                            $qtd = isset($p['estoque']) ? $p['estoque'] : 0;
                            $corEstoque = ($qtd <= 5) ? 'text-danger fw-bold' : 'text-dark';
                        ?>
                        <tr class="<?php echo ($edit_id == $id) ? 'table-warning' : ''; ?>">
                            <td class="text-center" width="60">
                                <?php if(strpos($p['img'], 'uploads/') !== false) {
                                    echo "<img src='../{$p['img']}' class='rounded' width='40' height='40'>";
                                } else { echo "<span class='fs-4'>{$p['img']}</span>"; } ?>
                            </td>
                            <td class="fw-bold"><?php echo $p['nome']; ?></td>
                            <td class="<?php echo $corEstoque; ?>"><?php echo $qtd; ?> un.</td>
                            <td class="text-success fw-bold"><?php echo formataPreco($p['preco']); ?></td>
                            <td class="text-end">
                                <a href="?editar=<?php echo $id; ?>" class="btn btn-sm btn-primary me-1">✏️</a>
                                <a href="?del=<?php echo $id; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir?')">🗑️</a>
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