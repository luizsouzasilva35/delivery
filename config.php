<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');

function getArquivo($nome) {
    $pasta = __DIR__ . '/dados';
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);
    return $pasta . '/' . $nome . '.json';
}

function lerJson($nome) {
    $arquivo = getArquivo($nome);
    if (!file_exists($arquivo)) return [];
    $json = file_get_contents($arquivo);
    return json_decode($json, true) ?? [];
}

function salvarJson($nome, $dados) {
    file_put_contents(getArquivo($nome), json_encode($dados, JSON_PRETTY_PRINT));
}

function formataPreco($v) { return 'R$ ' . number_format($v, 2, ',', '.'); }

// --- CONFIGURAÇÕES ---
$configPadrao = [
    'nome' => 'Minha Lanchonete',
    'whatsapp' => '5511999999999',
    'cor_tema' => '#dc3545',
    'cor_fundo' => '#f8f9fa', // NOVA: Cor do fundo (padrão cinza claro)
    'cor_texto' => '#212529',
    'fundo_img' => '',         // NOVA: Imagem de fundo
    'banners' => [],
    'status' => 'aberto',
    'aviso' => 'Estamos fechados no momento.',
    'senha_admin' => 'admin123',
    'rodape' => ''
];

$loja = array_merge($configPadrao, lerJson('loja_config'));

// Compatibilidade
if (isset($loja['banner']) && !empty($loja['banner']) && empty($loja['banners'])) {
    $loja['banners'] = [$loja['banner']];
}

define('NOME_LOJA', $loja['nome']);
define('WHATSAPP_LOJA', $loja['whatsapp']);
define('COR_TEMA', $loja['cor_tema']);
define('COR_FUNDO', $loja['cor_fundo']); // Define constante para facilitar
?>