<?php
session_start();

// --- CONFIGURAÇÃO DE SEGURANÇA ---
// ⚠️ MUDE ESTA SENHA IMEDIATAMENTE!
$senha_acesso = 'admin123'; 

// Nome deste arquivo (para evitar auto-edição acidental)
$self = basename(__FILE__);

// --- SISTEMA DE LOGIN ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: $self"); exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login_pass'])) {
    if ($_POST['login_pass'] === $senha_acesso) {
        $_SESSION['gerenciador_logado'] = true;
        header("Location: $self"); exit;
    } else {
        $erro_login = "Senha incorreta!";
    }
}

if (!isset($_SESSION['gerenciador_logado'])) {
?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Login - Gerenciador</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-dark d-flex align-items-center justify-content-center min-vh-100">
        <div class="card p-4 shadow" style="width: 350px;">
            <h4 class="text-center mb-3">🔒 Acesso Restrito</h4>
            <?php if(isset($erro_login)) echo "<div class='alert alert-danger py-1'>$erro_login</div>"; ?>
            <form method="POST">
                <input type="password" name="login_pass" class="form-control mb-3" placeholder="Digite a senha..." required autofocus>
                <button class="btn btn-primary w-100 fw-bold">Entrar</button>
            </form>
        </div>
    </body>
    </html>
<?php
    exit;
}

// --- LÓGICA DO GERENCIADOR ---
$msg = '';
$diretorio = __DIR__; // Gerencia a pasta atual

// 1. EXCLUIR ARQUIVO
if (isset($_GET['del'])) {
    $arq = basename($_GET['del']);
    if ($arq != $self && file_exists($diretorio . '/' . $arq)) {
        unlink($diretorio . '/' . $arq);
        header("Location: $self?msg=del_ok"); exit;
    }
}

// 2. SALVAR (CRIAR OU EDITAR)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'salvar') {
    $nomeArquivo = basename($_POST['nome_arquivo']);
    $conteudo = $_POST['conteudo'];
    
    // Adiciona extensão .php se não tiver (segurança básica)
    if (strpos($nomeArquivo, '.') === false) $nomeArquivo .= '.php';

    if ($nomeArquivo != $self) {
        file_put_contents($diretorio . '/' . $nomeArquivo, $conteudo);
        header("Location: $self?editar=$nomeArquivo&msg=salvo"); exit;
    } else {
        $msg = "Você não pode editar o próprio gerenciador por aqui.";
    }
}

// 3. MODO EDIÇÃO (CARREGAR ARQUIVO)
$editando = false;
$conteudoAtual = '';
$nomeAtual = '';

if (isset($_GET['editar'])) {
    $nomeAtual = basename($_GET['editar']);
    if (file_exists($diretorio . '/' . $nomeAtual)) {
        $conteudoAtual = file_get_contents($diretorio . '/' . $nomeAtual);
        $editando = true;
    }
}

// 4. MENSAGENS
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'del_ok') $msg = "Arquivo excluído com sucesso!";
    if ($_GET['msg'] == 'salvo') $msg = "Arquivo salvo com sucesso!";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Arquivos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Editor simples com fonte monoespaçada */
        textarea.editor { 
            font-family: 'Consolas', 'Courier New', monospace; 
            font-size: 14px; 
            background: #2d2d2d; 
            color: #f8f8f2;
            min-height: 500px;
        }
    </style>
</head>
<body class="bg-light pb-5">

    <nav class="navbar navbar-dark bg-dark mb-4 shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?php echo $self; ?>">📂 Gerenciador PHP</a>
            <div class="d-flex gap-2">
                <a href="<?php echo $self; ?>" class="btn btn-sm btn-outline-light">📄 Novo Arquivo</a>
                <a href="?logout=true" class="btn btn-sm btn-danger fw-bold">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">Arquivos na Pasta</div>
                    <div class="list-group list-group-flush" style="max-height: 80vh; overflow-y: auto;">
                        <?php
                        $arquivos = scandir($diretorio);
                        foreach ($arquivos as $arq):
                            if ($arq == '.' || $arq == '..') continue;
                            $ativo = ($nomeAtual == $arq) ? 'active' : '';
                        ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center <?php echo $ativo; ?>">
                                <a href="?editar=<?php echo $arq; ?>" class="text-decoration-none text-truncate w-75 <?php echo $ativo ? 'text-white' : 'text-dark'; ?>">
                                    <?php echo (is_dir($arq) ? '📁 ' : '📄 ') . $arq; ?>
                                </a>
                                <?php if($arq != $self && !is_dir($arq)): ?>
                                    <a href="?del=<?php echo $arq; ?>" class="text-danger fw-bold text-decoration-none" onclick="return confirm('Tem certeza que quer apagar <?php echo $arq; ?>?')" title="Excluir">×</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <?php if($msg): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <?php echo $editando ? "✏️ Editando: <b>$nomeAtual</b>" : "➕ Criando Novo Arquivo"; ?>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <form method="POST">
                            <input type="hidden" name="acao" value="salvar">
                            
                            <div class="p-3 bg-light border-bottom">
                                <label class="fw-bold">Nome do Arquivo:</label>
                                <input type="text" name="nome_arquivo" class="form-control" value="<?php echo $nomeAtual; ?>" required placeholder="exemplo: novo_arquivo.php">
                            </div>

                            <textarea name="conteudo" class="form-control editor border-0 p-3" spellcheck="false"><?php echo htmlspecialchars($conteudoAtual); ?></textarea>
                            
                            <div class="p-3 bg-light border-top text-end">
                                <a href="<?php echo $self; ?>" class="btn btn-secondary me-2">Cancelar</a>
                                <button class="btn btn-success fw-bold px-4">💾 Salvar Arquivo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>