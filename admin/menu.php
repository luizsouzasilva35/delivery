<?php
// Detecta a página atual
$pagAtual = basename($_SERVER['PHP_SELF']);

// Títulos
$titulos = [
    'dashboard.php'    => '📊 CEO',
    'index.php'        => '🛵 Pedidos',
    'estoque.php'      => '📦 Estoque',
    'produtos.php'     => '🍔 Produtos',
    'categorias.php'   => '📂 Categorias',
    'bairros.php'      => '📍 Taxas',
    'clientes.php'     => '👥 Clientes',
    'funcionarios.php' => '🆔 Equipe',
    'loja.php'         => '⚙️ Loja'
];
$tituloNav = $titulos[$pagAtual] ?? 'Painel Admin';

// Função estilo botão
function classeBtn($arquivo, $atual) {
    // Botão Sólido se ativo, Transparente se inativo
    if ($arquivo == $atual) {
        return 'btn btn-sm btn-primary fw-bold px-3';
    } else {
        return 'btn btn-sm btn-outline-light opacity-75';
    }
}
?>

<nav class="navbar navbar-dark bg-dark mb-4 shadow sticky-top border-bottom border-secondary w-100 p-2">
    
    <div class="container-fluid d-flex justify-content-between align-items-center">
        
        <div class="d-flex align-items-center">
            <span class="navbar-brand fw-bold m-0 fs-5">
                <?php echo $tituloNav; ?>
            </span>
        </div>

        <div class="d-flex gap-1 flex-wrap justify-content-end">
            
            <?php if(isset($_SESSION['usuario_cargo']) && $_SESSION['usuario_cargo'] == 'admin'): ?>
                <a href="dashboard.php" class="<?php echo classeBtn('dashboard.php', $pagAtual); ?>">📊 CEO</a>
            <?php endif; ?>

            <a href="index.php" class="<?php echo classeBtn('index.php', $pagAtual); ?>">🛵 Pedidos</a>
            <a href="estoque.php" class="<?php echo classeBtn('estoque.php', $pagAtual); ?>">📦 Estoque</a>
            <a href="produtos.php" class="<?php echo classeBtn('produtos.php', $pagAtual); ?>">🍔 Prod.</a>
            <a href="categorias.php" class="<?php echo classeBtn('categorias.php', $pagAtual); ?>">📂 Cat.</a>
            <a href="bairros.php" class="<?php echo classeBtn('bairros.php', $pagAtual); ?>">📍 Taxas</a>
            <a href="clientes.php" class="<?php echo classeBtn('clientes.php', $pagAtual); ?>">👥 Clientes</a>
            
            <?php if(isset($_SESSION['usuario_cargo']) && $_SESSION['usuario_cargo'] == 'admin'): ?>
                <div class="vr bg-secondary mx-1" style="width: 1px;"></div>
                
                <a href="funcionarios.php" class="<?php echo classeBtn('funcionarios.php', $pagAtual); ?>">🆔 Equipe</a>
                <a href="loja.php" class="<?php echo classeBtn('loja.php', $pagAtual); ?>">⚙️ Loja</a>
            <?php endif; ?>

            <a href="logout.php" class="btn btn-danger btn-sm fw-bold ms-1">🚪 Sair</a>
        </div>
    </div>

    <?php if($pagAtual == 'index.php'): ?>
        <div class="progress position-absolute bottom-0 start-0 w-100" style="height: 3px; border-radius: 0;">
            <div id="barra-tempo" class="progress-bar bg-info" style="width: 0%"></div>
        </div>
    <?php endif; ?>
</nav>