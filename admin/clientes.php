<?php
include '../config.php';
// Segurança
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

$clientes = lerJson('clientes');

// Variáveis para o Formulário (Vazias por padrão)
$edit_antigo_tel = ''; 
$edit_nome = ''; 
$edit_tel = ''; 
$edit_end = '';

// 1. MODO EDIÇÃO (Preenche o formulário)
if (isset($_GET['editar'])) {
    $tel = $_GET['editar'];
    if (isset($clientes[$tel])) {
        $edit_antigo_tel = $tel; // Guarda o ID antigo caso mude o número
        $edit_nome = $clientes[$tel]['nome'];
        $edit_tel = $tel;
        $edit_end = $clientes[$tel]['endereco'];
    }
}

// 2. SALVAR (Cadastrar ou Editar)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $novoNome = $_POST['nome'];
    $novoTel = preg_replace('/[^0-9]/', '', $_POST['telefone']); // Limpa telefone
    $novoEnd = $_POST['endereco'];
    $antigoTel = $_POST['antigo_telefone'];

    // Se estiver editando e mudou o número do telefone, apaga o antigo
    if (!empty($antigoTel) && $antigoTel != $novoTel) {
        unset($clientes[$antigoTel]);
    }

    // Preserva dados antigos se existirem (ex: data do ultimo pedido)
    $dadosAntigos = isset($clientes[$antigoTel]) ? $clientes[$antigoTel] : [];
    
    // Atualiza/Cria o cliente
    $clientes[$novoTel] = array_merge($dadosAntigos, [
        'nome' => $novoNome,
        'endereco' => $novoEnd,
        // Se for novo, não tem data ainda
        'ultimo_pedido' => isset($dadosAntigos['ultimo_pedido']) ? $dadosAntigos['ultimo_pedido'] : '-'
    ]);

    salvarJson('clientes', $clientes);
    header('Location: clientes.php'); exit;
}

// 3. EXCLUIR
if (isset($_GET['del'])) {
    $tel = $_GET['del'];
    unset($clientes[$tel]);
    salvarJson('clientes', $clientes);
    header('Location: clientes.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">

 
        <div class="container-fluid px-4">
           <?php include 'menu.php'; ?>
        </div>
    

    <div class="container" style="max-width: 900px;">

        <div class="card p-4 mb-4 shadow border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <?php echo $edit_antigo_tel ? '✏️ Editando Cliente' : '➕ Novo Cliente Manual'; ?>
                </h5>
                <?php if($edit_antigo_tel): ?>
                    <a href="clientes.php" class="btn btn-sm btn-outline-secondary">Cancelar Edição</a>
                <?php endif; ?>
            </div>

            <form method="POST" class="row g-3">
                <input type="hidden" name="antigo_telefone" value="<?php echo $edit_antigo_tel; ?>">

                <div class="col-md-4">
                    <label class="small text-muted">Nome do Cliente</label>
                    <input type="text" name="nome" class="form-control" value="<?php echo $edit_nome; ?>" required placeholder="Ex: João da Silva">
                </div>
                
                <div class="col-md-3">
                    <label class="small text-muted">WhatsApp (Só números)</label>
                    <input type="tel" name="telefone" class="form-control" value="<?php echo $edit_tel; ?>" required placeholder="11999998888">
                </div>

                <div class="col-md-5">
                    <label class="small text-muted">Endereço Completo</label>
                    <input type="text" name="endereco" class="form-control" value="<?php echo $edit_end; ?>" required placeholder="Rua, Número, Bairro...">
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn <?php echo $edit_antigo_tel ? 'btn-warning' : 'btn-success'; ?> fw-bold">
                        <?php echo $edit_antigo_tel ? '💾 Salvar Alterações' : '➕ Cadastrar'; ?>
                    </button>
                </div>
            </form>
        </div>

        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Base de Clientes (<?php echo count($clientes); ?>)</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nome</th>
                            <th>Telefone</th>
                            <th>Endereço</th>
                            <th>Último Pedido</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($clientes)): ?>
                            <tr><td colspan="5" class="text-center p-4">Nenhum cliente registrado ainda.</td></tr>
                        <?php else: ?>
                            <?php foreach($clientes as $tel => $c): ?>
                            <tr class="<?php echo ($edit_antigo_tel == $tel) ? 'table-warning' : ''; ?>">
                                <td class="fw-bold"><?php echo $c['nome']; ?></td>
                                <td>
                                    <a href="https://wa.me/<?php echo $tel; ?>" target="_blank" class="text-decoration-none text-success fw-bold">
                                        📱 <?php echo $tel; ?>
                                    </a>
                                </td>
                                <td class="small text-muted"><?php echo $c['endereco']; ?></td>
                                <td><?php echo isset($c['ultimo_pedido']) ? $c['ultimo_pedido'] : '-'; ?></td>
                                <td class="text-end">
                                    <a href="?editar=<?php echo $tel; ?>" class="btn btn-sm btn-primary me-1" title="Editar">✏️</a>
                                    <a href="?del=<?php echo $tel; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja excluir este cliente? O histórico de pedidos dele permanecerá, mas os dados de contato sumirão.')" title="Excluir">🗑️</a>
                                </td>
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