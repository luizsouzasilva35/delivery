<?php
include '../config.php';

// Se já estiver logado, manda pro painel
if (isset($_SESSION['admin'])) { header('Location: index.php'); exit; }

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $senha = $_POST['senha'];

    $usuarios = lerJson('usuarios');

    // --- CRIA USUÁRIO PADRÃO SE NÃO EXISTIR NINGUÉM ---
    if (empty($usuarios)) {
        // Se for o primeiro acesso, cria o admin padrão
        if ($login == 'admin' && $senha == 'admin') {
            // Cria o primeiro usuário no sistema
            $id = time();
            $usuarios[$id] = [
                'id' => $id, 'nome' => 'Administrador', 'login' => 'admin',
                'senha' => password_hash('admin', PASSWORD_DEFAULT), 'cargo' => 'admin'
            ];
            salvarJson('usuarios', $usuarios);
            
            $_SESSION['admin'] = true;
            $_SESSION['usuario_id'] = $id;
            $_SESSION['usuario_nome'] = 'Administrador';
            $_SESSION['usuario_cargo'] = 'admin';
            header('Location: index.php'); exit;
        } else {
            $erro = "Primeiro acesso? Use Login: <b>admin</b> e Senha: <b>admin</b>";
        }
    } 
    // --- VERIFICAÇÃO NORMAL DE LOGIN ---
    else {
        $encontrou = false;
        foreach ($usuarios as $u) {
            if ($u['login'] == $login && password_verify($senha, $u['senha'])) {
                $_SESSION['admin'] = true;
                $_SESSION['usuario_id'] = $u['id'];
                $_SESSION['usuario_nome'] = $u['nome'];
                $_SESSION['usuario_cargo'] = $u['cargo'];
                header('Location: index.php'); exit;
            }
        }
        $erro = "Login ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - <?php echo NOME_LOJA; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-login { width: 100%; max-width: 350px; }
    </style>
</head>
<body>
    <div class="card card-login shadow border-0">
        <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-4"><?php echo NOME_LOJA; ?></h4>
            
            <?php if($erro): ?>
                <div class="alert alert-danger text-center py-2 mb-3"><?php echo $erro; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Usuário</label>
                    <input type="text" name="login" class="form-control form-control-lg" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control form-control-lg" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold mt-2">Entrar</button>
            </form>
            <div class="text-center mt-3 small text-muted">Sistema de Delivery v5.0</div>
        </div>
    </div>
</body>
</html>