<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle       = 'Loja Oficial — Merchandising & Equipamentos';
$pageDescription = 'Loja oficial do Grupo Desportivo de Vialonga em parceria com a SAK Project. Equipamentos de jogo, treino e saída da época 2026/27.';

$productsFile = dirname(__DIR__) . '/data/products.json';
$allProducts  = file_exists($productsFile) ? json_decode(file_get_contents($productsFile), true) : [];

$categories = [
    'all'         => 'Todos os Artigos',
    'camisola'    => 'Camisolas',
    'kit'         => 'Kits Completos',
    'fato-treino' => 'Fatos de Treino',
    'agasalho'    => 'Casacos & Kispos',
    'polo'        => 'Polos & T-shirts',
    'acessorio'   => 'Mochilas & Acessórios',
    'meias'       => 'Meias de Jogo',
];

$activeCat = $_GET['cat'] ?? 'all';
if (!array_key_exists($activeCat, $categories)) {
    $activeCat = 'all';
}

$filteredProducts = $allProducts;
if ($activeCat !== 'all') {
    $filteredProducts = array_values(array_filter($allProducts, function($p) use ($activeCat) {
        if ($activeCat === 'polo') {
            return in_array($p['type'], ['polo', 'equipamento']) && stripos($p['title'], 't-shirt') !== false || $p['type'] === 'polo';
        }
        if ($activeCat === 'agasalho') {
            return in_array($p['type'], ['agasalho']) || stripos($p['title'], 'kispo') !== false || stripos($p['title'], 'corta vento') !== false;
        }
        return ($p['type'] ?? '') === $activeCat;
    }));
}

require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero-inner">
        <nav class="breadcrumb">
            <a href="<?= url() ?>">Início</a>
            <span class="breadcrumb-sep">/</span>
            <span>Loja Oficial</span>
        </nav>
        <h1>Loja Oficial GDV</h1>
        <p>Veste as cores de Vialonga. Coleção oficial de jogo, treino e saída da época 2026/27 produzida pela SAK Project.</p>
    </div>
</section>

<!-- Partner Notice Banner -->
<section class="store-partner-banner">
    <div class="container store-partner-inner">
        <div class="store-partner-copy">
            <span class="store-partner-label">Parceiro Oficial</span>
            <span class="store-partner-description">Produção &amp; Encomendas geridas através da plataforma oficial <strong>SAK Project</strong></span>
        </div>
        <a href="https://sakproject.com/product-tag/gdvialonga/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-white store-partner-link">
            Ver Catálogo na SAK Project &nearr;
        </a>
    </div>
</section>

<!-- Filter Navigation -->
<section class="section section-white store-filter-section">
    <div class="container">
        <div class="filter-bar store-filter-bar">
            <?php foreach ($categories as $catKey => $catLabel): ?>
            <a href="<?= $catKey === 'all' ? url('loja') : url('loja?cat=' . urlencode($catKey)) ?>"
               class="filter-btn <?= $activeCat===$catKey ? 'active' : '' ?>">
                <?= htmlspecialchars($catLabel) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Product Grid Section -->
<section class="section section-gray">
    <div class="container">
        <div class="store-heading-row">
            <div>
                <h2 class="store-heading">
                    <?= htmlspecialchars($categories[$activeCat]) ?>
                </h2>
                <p class="store-count">
                    <?= count($filteredProducts) ?> artigo(s) disponível(eis) para encomenda online
                </p>
            </div>
            <div class="store-delivery">
                Entregas ao domicílio ou levantamento de encomendas
            </div>
        </div>

        <?php if (empty($filteredProducts)): ?>
        <div style="background:#fff;padding:3rem 2rem;border-radius:var(--radius-md);text-align:center;color:var(--gray-500)">
            <p>Não foram encontrados produtos nesta categoria.</p>
            <a href="<?= url('loja') ?>" class="btn btn-primary" style="margin-top:1rem">Ver Todos os Produtos</a>
        </div>
        <?php else: ?>
        <div class="store-grid">
            <?php foreach ($filteredProducts as $item): 
                $imgSrc = !empty($item['local_image']) ? url($item['local_image']) : $item['image'];
            ?>
            <div class="store-card">
                <div class="store-card-image">
                    <img src="<?= htmlspecialchars($imgSrc) ?>"
                         alt="<?= htmlspecialchars($item['title']) ?>"
                         loading="lazy">
                    <?php if (stripos($item['title'], '75 Anos') !== false): ?>
                    <span class="store-badge store-badge-special">
                        Edição Especial
                    </span>
                    <?php elseif (stripos($item['title'], '26/27') !== false): ?>
                    <span class="store-badge store-badge-season">
                        Época 2026/27
                    </span>
                    <?php endif; ?>
                </div>
                <div class="store-card-content">
                    <div>
                        <span class="store-card-vendor">SAK x GD Vialonga</span>
                        <h3 class="store-card-title">
                            <?= htmlspecialchars($item['title']) ?>
                        </h3>
                    </div>
                    <div class="store-card-footer">
                        <span class="store-price">
                            <?= htmlspecialchars($item['price']) ?>
                        </span>
                        <a href="<?= htmlspecialchars($item['url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="btn btn-primary store-buy-btn">
                            <span>Comprar</span>
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Information / FAQ Strip -->
        <div class="store-info-grid">
            <div>
                <div class="store-info-icon">👕</div>
                <h4 class="store-info-title">Personalização de Camisolas</h4>
                <p class="store-info-text">Na página de encomenda da SAK Project podes escolher o tamanho e personalizar o equipamento oficial com número e nome à escolha.</p>
            </div>
            <div>
                <div class="store-info-icon">🚚</div>
                <h4 class="store-info-title">Envio &amp; Levantamento</h4>
                <p class="store-info-text">As encomendas são enviadas por transportadora diretamente para a tua morada, com tracking e suporte da equipa da SAK Project.</p>
            </div>
            <div>
                <div class="store-info-icon">🛡️</div>
                <h4 class="store-info-title">Material Oficial Licenciado</h4>
                <p class="store-info-text">Todos os artigos são desenvolvidos com tecnologia têxtil de alto rendimento, respirabilidade e resistência homologada pelo clube.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
