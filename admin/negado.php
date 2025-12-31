<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Acesso Negado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="text-center p-5 shadow rounded bg-white">
        <h1 class="display-1 fw-bold text-danger">403</h1>
        <h2 class="mb-3">Acesso Restrito</h2>
        <p class="text-muted mb-4">
            Olá <b><?php echo $_SESSION['usuario_nome']; ?></b>!<br>
            Seu perfil de <b>Funcionário</b> não tem permissão para acessar esta área.<br>
            Apenas Administradores podem mexer aqui.
        </p>
        <a href="index.php" class="btn btn-dark fw-bold px-4">Voltar aos Pedidos</a>
    </div>
</body>
</html>