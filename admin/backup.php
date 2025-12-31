<?php
include '../config.php';

// SEGURANÇA MÁXIMA
if (!isset($_SESSION['admin']) || $_SESSION['usuario_cargo'] != 'admin') {
    die(include 'negado.php');
}

// Cria um ZIP com a pasta 'dados' e 'uploads'
$zipname = 'backup_' . date('d-m-Y_H-i') . '.zip';
$zip = new ZipArchive;
if ($zip->open($zipname, ZipArchive::CREATE) === TRUE) {
    
    // Adiciona pasta dados
    $arquivosDados = glob('../dados/*.json');
    foreach ($arquivosDados as $file) {
        $zip->addFile($file, 'dados/' . basename($file));
    }
    
    // Adiciona imagens (opcional, pode ficar pesado)
    // $arquivosImg = glob('../uploads/*');
    // foreach ($arquivosImg as $file) { $zip->addFile($file, 'uploads/' . basename($file)); }

    $zip->close();

    // Força o download
    header('Content-Type: application/zip');
    header('Content-disposition: attachment; filename='.$zipname);
    header('Content-Length: ' . filesize($zipname));
    readfile($zipname);
    
    // Apaga o arquivo zip do servidor depois de baixar
    unlink($zipname);
    exit;
} else {
    echo "Erro ao criar arquivo Zip. Verifique permissões da pasta ou se a extensão ZipArchive está ativa.";
}
?>