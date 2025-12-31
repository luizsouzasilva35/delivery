<?php 
include 'config.php'; 
$produtos = lerJson('produtos'); 
$categorias = lerJson('categorias');

// Organiza produtos por categoria
$produtosPorCat = [];
$semCategoria = [];
foreach ($produtos as $p) {
    if (!empty($p['categoria']) && isset($categorias[$p['categoria']])) {
        $produtosPorCat[$p['categoria']][] = $p;
    } else {
        $semCategoria[] = $p;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo NOME_LOJA; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --cor-tema: <?php echo COR_TEMA; ?>; }
        .bg-tema { background-color: var(--cor-tema) !important; }
        .btn-tema { background-color: var(--cor-tema); color: white; border: none; }
        .btn-tema:hover { filter: brightness(0.9); color: white; }
        .text-tema { color: var(--cor-tema) !important; }
        .btn-outline-tema { color: var(--cor-tema); border-color: var(--cor-tema); }
        .btn-outline-tema:hover { background-color: var(--cor-tema); color: white; }
        
        .carousel-item img { width: 100%; height: 250px; object-fit: cover; }
        @media (min-width: 768px) { .carousel-item img { height: 400px; } }

        /* ESTILOS DINÂMICOS */
        body {
            background-color: <?php echo isset($loja['cor_fundo']) ? $loja['cor_fundo'] : '#f8f9fa'; ?> !important;
            color: <?php echo isset($loja['cor_texto']) ? $loja['cor_texto'] : '#212529'; ?> !important;
            <?php if(!empty($loja['fundo_img'])): ?>
                background-image: url('<?php echo $loja['fundo_img']; ?>');
                background-size: cover; background-attachment: fixed; background-position: center;
            <?php endif; ?>
        }
        h1, h2, h3, h4, h5, h6, .card-title, .text-dark {
             color: <?php echo isset($loja['cor_texto']) ? $loja['cor_texto'] : '#212529'; ?> !important;
        }
        
        .cat-title { 
            border-left: 5px solid var(--cor-tema); 
            padding-left: 15px; margin-top: 30px; margin-bottom: 20px;
            text-transform: uppercase; font-size: 1.5rem;
        }

        /* Animação para estoque baixo */
        @keyframes blink { 50% { opacity: 0.5; } }
        .blink { animation: blink 1.5s infinite; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    
    <nav class="navbar navbar-dark bg-tema mb-4 shadow sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><?php echo NOME_LOJA; ?></a>
            <div class="d-flex align-items-center">
                <a href="acompanhar.php" class="btn btn-sm btn-outline-light me-2 text-decoration-none">🔍 Rastrear</a>
                <a href="carrinho.php" class="btn btn-light text-tema btn-sm fw-bold shadow-sm position-relative">
                    🛒 Carrinho
                    <?php 
                    $qtdItens = isset($_SESSION['carrinho']) ? array_sum($_SESSION['carrinho']) : 0;
                    if ($qtdItens > 0): 
                    ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark"><?php echo $qtdItens; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <div class="container mb-4">
        
        <?php if($loja['status'] == 'fechado'): ?>
            <div class="alert alert-danger text-center shadow p-4 mb-5">
                <h2 class="fw-bold">🔴 LOJA FECHADA</h2>
                <p class="fs-5"><?php echo $loja['aviso']; ?></p>
            </div>
        <?php else: ?>

            <?php if(!empty($loja['banners'])): ?>
                <div id="bannerCarousel" class="carousel slide mb-5 shadow rounded overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach($loja['banners'] as $index => $banner): ?>
                            <div class="carousel-item <?php echo $index===0?'active':''; ?>">
                                <img src="<?php echo $banner; ?>" class="d-block w-100" alt="Banner">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(empty($produtos)): ?>
                <div class="alert alert-info text-center">Nenhum produto cadastrado.</div>
            <?php else: ?>

                <?php function exibirCardProduto($p) { 
                    $qtdEstoque = isset($p['estoque']) ? (int)$p['estoque'] : 0;
                    $esgotado = ($qtdEstoque <= 0);
                ?>
                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                        <div class="card h-100 shadow-sm border-0 <?php echo $esgotado ? 'opacity-75' : ''; ?>">
                            <div class="card-body text-center d-flex flex-column">
                                <div class="mb-3" style="font-size: 3rem;">
                                    <?php 
                                    $estiloImg = $esgotado ? 'filter: grayscale(100%);' : '';
                                    if (strpos($p['img'], 'uploads/') !== false || strpos($p['img'], 'http') !== false) {
                                        echo "<img src='{$p['img']}' class='img-fluid rounded' style='max-height: 120px; $estiloImg'>";
                                    } else { echo $p['img']; } 
                                    ?>
                                </div>
                                <h5 class="card-title"><?php echo $p['nome']; ?></h5>
                                
                                <?php if($esgotado): ?>
                                    <h4 class="text-danger fw-bold my-2">ESGOTADO</h4>
                                    <div class="mt-auto w-100">
                                        <button class="btn btn-secondary w-100 fw-bold disabled">Indisponível</button>
                                    </div>
                                <?php else: ?>
                                    <h4 class="text-tema fw-bold my-2"><?php echo formataPreco($p['preco']); ?></h4>
                                    
                                    <?php if($qtdEstoque < 5): ?>
                                        <small class="text-danger fw-bold blink d-block mb-2">Restam apenas <?php echo $qtdEstoque; ?>!</small>
                                    <?php endif; ?>

                                    <div class="mt-auto w-100">
                                        <a href="carrinho.php?acao=add&id=<?php echo $p['id']; ?>" class="btn btn-outline-tema w-100 fw-bold">+ Adicionar</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <?php foreach($categorias as $idCat => $cat): 
                    if (!isset($produtosPorCat[$idCat])) continue;
                ?>
                    <h3 class="fw-bold cat-title"><?php echo $cat['nome']; ?></h3>
                    <div class="row">
                        <?php foreach($produtosPorCat[$idCat] as $p): exibirCardProduto($p); endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <?php if(!empty($semCategoria)): ?>
                    <h3 class="fw-bold cat-title">Outros</h3>
                    <div class="row">
                        <?php foreach($semCategoria as $p): exibirCardProduto($p); endforeach; ?>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>