<?php
include '../config.php';

// 1. SEGURANÇA: Só Admin entra aqui
if (!isset($_SESSION['admin']) || $_SESSION['usuario_cargo'] != 'admin') {
    die(include 'negado.php'); // Chama a tela de bloqueio se não for admin
}

$usuarios = lerJson('usuarios');

// SALVAR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $id = $_POST['id'] ?: time();
    $senha = $_POST['senha'];
    
    // Mantém senha antiga se não digitou nada
    $hashSenha = (isset($usuarios[$id]) && empty($senha)) ? $usuarios[$id]['senha'] : password_hash($senha, PASSWORD_DEFAULT);

    $usuarios[$id] = [
        'id' => $id,
        'nome' => $_POST['nome'],
        'login' => $_POST['login'],
        'senha' => $hashSenha,
        'cargo' => $_POST['cargo']
    ];
    salvarJson('usuarios', $usuarios);
    header('Location: funcionarios.php'); exit;
}

// EXCLUIR
if (isset($_GET['del'])) {
    if ($_GET['del'] != $_SESSION['usuario_id']) { // Não pode se auto-excluir
        unset($usuarios[$_GET['del']]);
        salvarJson('usuarios', $usuarios);
    }
    header('Location: funcionarios.php'); exit;
}

// EDITAR
$edit_id = ''; $edit_nome = ''; $edit_login = ''; $edit_cargo = 'funcionario';
if (isset($_GET['editar']) && isset($usuarios[$_GET['editar']])) {
    $u = $usuarios[$_GET['editar']];
    $edit_id = $u['id']; $edit_nome = $u['nome']; $edit_login = $u['login']; $edit_cargo = $u['cargo'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Equipe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">


        <div class="container-fluid px-4">
            <?php include 'menu.php'; ?>
        </div>
    

    <div class="container" style="max-width: 800px;">
        <div class="card p-4 mb-4 shadow border-0">
            <h5 class="mb-3"><?php echo $edit_id ? '✏️ Editar Usuário' : '➕ Novo Membro da Equipe'; ?></h5>
            <form method="POST" class="row g-3">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <div class="col-md-4"><label>Nome</label><input type="text" name="nome" class="form-control" value="<?php echo $edit_nome; ?>" required></div>
                <div class="col-md-3"><label>Login</label><input type="text" name="login" class="form-control" value="<?php echo $edit_login; ?>" required></div>
                <div class="col-md-3"><label>Senha</label><input type="password" name="senha" class="form-control" placeholder="<?php echo $edit_id ? 'Manter' : 'Senha'; ?>" <?php echo $edit_id ? '' : 'required'; ?>></div>
                <div class="col-md-2"><label>Cargo</label>
                    <select name="cargo" class="form-select">
                        <option value="funcionario" <?php echo ($edit_cargo=='funcionario')?'selected':''; ?>>Básico</option>
                        <option value="admin" <?php echo ($edit_cargo=='admin')?'selected':''; ?>>Admin</option>
                    </select>
                </div>
                <div class="col-12 text-end">
                    <?php if($edit_id): ?><a href="funcionarios.php" class="btn btn-light me-2">Cancelar</a><?php endif; ?>
                    <button class="btn btn-success fw-bold">Salvar</button>
                </div>
            </form>
        </div>

        <div class="card shadow border-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light"><tr><th>Nome</th><th>Login</th><th>Cargo</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                    <?php foreach($usuarios as $id => $u): ?>
                    <tr>
                        <td class="fw-bold"><?php echo $u['nome']; ?></td>
                        <td><?php echo $u['login']; ?></td>
                        <td>
                            <?php if($u['cargo'] == 'admin'): ?><span class="badge bg-dark">ADMIN</span>
                            <?php else: ?><span class="badge bg-info text-dark">Funcionário</span><?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="?editar=<?php echo $id; ?>" class="btn btn-sm btn-primary">✏️</a>
                            <?php if($id != $_SESSION['usuario_id']): ?>
                                <a href="?del=<?php echo $id; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir?')">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>