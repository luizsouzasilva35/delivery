<?php
include '../config.php';
// Verifica Permissão
if (!isset($_SESSION['admin']) || $_SESSION['usuario_cargo'] != 'admin') die(include 'negado.php');

// CRIA A PASTA UPLOADS SE NÃO EXISTIR
if (!is_dir('../uploads')) {
    mkdir('../uploads', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Processa Banners
    // Pega os que já existiam (que vieram do input hidden)
    $listaBanners = isset($_POST['banners_atuais']) ? $_POST['banners_atuais'] : [];
    
    // Processa novos uploads
    if (isset($_FILES['novos_banners'])) {
        $arqs = $_FILES['novos_banners'];
        // Loop pelos arquivos enviados
        for ($i = 0; $i < count($arqs['name']); $i++) {
            // Se não houve erro no upload
            if ($arqs['error'][$i] == 0) {
                $ext = strtolower(pathinfo($arqs['name'][$i], PATHINFO_EXTENSION));
                // Só aceita imagens
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $novoNome = 'ban_' . time() . $i . '.' . $ext;
                    $destino = '../uploads/' . $novoNome;
                    
                    if (move_uploaded_file($arqs['tmp_name'][$i], $destino)) {
                        $listaBanners[] = 'uploads/' . $novoNome;
                    }
                }
            }
        }
    }

    // 2. Processa Fundo
    $fundo = isset($_POST['fundo_atual']) ? $_POST['fundo_atual'] : '';
    if (isset($_POST['remover_fundo'])) $fundo = '';
    
    if (isset($_FILES['arquivo_fundo']) && $_FILES['arquivo_fundo']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['arquivo_fundo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $novoNome = 'bg_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['arquivo_fundo']['tmp_name'], '../uploads/' . $novoNome)) {
                $fundo = 'uploads/' . $novoNome;
            }
        }
    }

    // 3. Salva Configurações
    $cfg = [
        'nome' => $_POST['nome'],
        'whatsapp' => preg_replace('/[^0-9]/', '', $_POST['whatsapp']),
        'cor_tema' => $_POST['cor_tema'],
        'cor_fundo' => $_POST['cor_fundo'],
        'cor_texto' => $_POST['cor_texto'],
        'fundo_img' => $fundo,
        'banners' => $listaBanners,
        'status' => $_POST['status'],
        'aviso' => $_POST['aviso'],
        'rodape' => $_POST['rodape']
    ];
    
    salvarJson('loja_config', $cfg);
    header('Location: loja.php?ok=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Configurações</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .thumb-banner { display: inline-block; margin: 5px; position: relative; }
        .btn-del { position: absolute; top: -8px; right: -8px; border-radius: 50%; width: 20px; height: 20px; padding: 0; font-size: 10px; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body class="bg-light pb-5">
    
    <?php include 'menu.php'; ?>

    <div class="container" style="max-width: 800px;">
        
        <?php if(isset($_GET['ok'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                ✅ Dados salvos com sucesso!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="card shadow border-0 p-4">
            <h4 class="mb-4">⚙️ Configurações da Loja</h4>

            <div class="row g-3">
                <div class="col-12 bg-white p-3 border rounded shadow-sm">
                    <label class="fw-bold d-block mb-2">Status de Funcionamento:</label>
                    <div class="d-flex gap-4">
                        <label class="form-check-label text-success fw-bold cursor-pointer">
                            <input class="form-check-input" type="radio" name="status" value="aberto" <?php echo ($loja['status']=='aberto')?'checked':''; ?>> 
                            🟢 Loja Aberta
                        </label>
                        <label class="form-check-label text-danger fw-bold cursor-pointer">
                            <input class="form-check-input" type="radio" name="status" value="fechado" <?php echo ($loja['status']=='fechado')?'checked':''; ?>> 
                            🔴 Loja Fechada
                        </label>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">NOME DA LOJA</label>
                    <input type="text" name="nome" class="form-control" value="<?php echo $loja['nome']; ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">COR DO MENU</label>
                    <input type="color" name="cor_tema" class="form-control form-control-color w-100" value="<?php echo $loja['cor_tema']; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">COR DE FUNDO</label>
                    <input type="color" name="cor_fundo" class="form-control form-control-color w-100" value="<?php echo isset($loja['cor_fundo']) ? $loja['cor_fundo'] : '#f8f9fa'; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">COR DO TEXTO</label>
                    <input type="color" name="cor_texto" class="form-control form-control-color w-100" value="<?php echo isset($loja['cor_texto']) ? $loja['cor_texto'] : '#212529'; ?>">
                </div>
                
                <div class="col-12"><hr></div>

                <div class="col-12">
                    <label class="form-label fw-bold">📸 Banners (Carrossel)</label>
                    <input type="file" name="novos_banners[]" class="form-control mb-2" multiple accept="image/*">
                    <div class="form-text mb-2">Selecione várias imagens de uma vez se quiser.</div>
                    
                    <div class="bg-light p-3 rounded border">
                        <small class="d-block mb-2 fw-bold text-muted">Banners Ativos:</small>
                        <?php if(!empty($loja['banners'])): ?>
                            <?php foreach($loja['banners'] as $idx => $img): ?>
                                <div class="thumb-banner" id="bx<?php echo $idx; ?>">
                                    <img src="../<?php echo $img; ?>" height="80" class="rounded border shadow-sm">
                                    <input type="hidden" name="banners_atuais[]" value="<?php echo $img; ?>">
                                    <button type="button" class="btn btn-danger btn-del shadow" onclick="document.getElementById('bx<?php echo $idx; ?>').remove()">X</button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="text-muted small fst-italic">Nenhum banner cadastrado.</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <label class="form-label fw-bold">🖼️ Imagem de Fundo (Opcional)</label>
                    <div class="input-group">
                        <input type="file" name="arquivo_fundo" class="form-control" accept="image/*">
                        <?php if(!empty($loja['fundo_img'])): ?>
                            <div class="input-group-text bg-white">
                                <input class="form-check-input mt-0 me-1" type="checkbox" name="remover_fundo" value="1"> Remover atual
                            </div>
                        <?php endif; ?>
                    </div>
                    <input type="hidden" name="fundo_atual" value="<?php echo $loja['fundo_img']; ?>">
                </div>

                <div class="col-12"><hr></div>

                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">WHATSAPP (Só números)</label>
                    <input type="text" name="whatsapp" class="form-control" value="<?php echo $loja['whatsapp']; ?>" placeholder="5511999998888">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">MENSAGEM (Quando fechado)</label>
                    <input type="text" name="aviso" class="form-control" value="<?php echo $loja['aviso']; ?>">
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">RODAPÉ DO SITE</label>
                    <textarea name="rodape" class="form-control" rows="2"><?php echo $loja['rodape']; ?></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <a href="backup.php" class="btn btn-outline-dark btn-sm">📦 Baixar Backup</a>
                <button type="submit" class="btn btn-primary fw-bold px-5">💾 Salvar Alterações</button>
            </div>
        </form>
    </div>
</body>
</html>