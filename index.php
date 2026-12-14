<?php
// ── Router / Front Controller (compatível com Railway, Nginx, Apache e PHP CLI) ──
$requestUri  = $_SERVER['REQUEST_URI'] ?? '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH) ?? '/';

// Assegura que $_GET tem os parâmetros mesmo quando reescrito por proxies
if (empty($_GET) && str_contains($requestUri, '?')) {
    $queryString = parse_url($requestUri, PHP_URL_QUERY) ?? '';
    if ($queryString !== '') {
        parse_str($queryString, $_GET);
    }
}

// Se o projeto estiver numa subpasta (ex: /gdvialonga-web/...), remove o prefixo da pasta
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$scriptDir  = rtrim(dirname($scriptName), '/');
if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($requestPath, $scriptDir)) {
    $requestPath = substr($requestPath, strlen($scriptDir));
}

$trimmedPath = trim($requestPath, '/');

// Se for pedido direto a uma página que não seja a homepage
if ($trimmedPath !== '' && $trimmedPath !== 'index.php' && $trimmedPath !== 'index') {
    $route = preg_replace('/\.php$/', '', $trimmedPath);

    // Se a rota começar por "pages/", remove o prefixo
    if (str_starts_with($route, 'pages/')) {
        $route = substr($route, 6);
    }

    // 1. Verifica se existe em pages/{route}.php
    $pageFile = __DIR__ . '/pages/' . $route . '.php';
    if (file_exists($pageFile)) {
        $currentPage = $route;
        require $pageFile;
        exit;
    }

    // 2. Rotas do Admin
    if ($route === 'admin') {
        $adminIndex = __DIR__ . '/admin/index.php';
        if (file_exists($adminIndex)) {
            $currentPage = 'admin';
            chdir(__DIR__ . '/admin');
            require $adminIndex;
            exit;
        }
    } elseif (str_starts_with($route, 'admin/')) {
        $adminSub = substr($route, 6);
        $adminFile = __DIR__ . '/admin/' . $adminSub . '.php';
        if (file_exists($adminFile)) {
            $currentPage = 'admin';
            chdir(__DIR__ . '/admin');
            require $adminFile;
            exit;
        }
    }

    // 3. Ficheiro estático inexistente devolve 404 limpo
    if (preg_match('/\.(css|js|png|jpg|jpeg|webp|gif|svg|ico|woff|woff2|ttf|eot)$/i', $trimmedPath)) {
        http_response_code(404);
        exit;
    }

    // 4. Página não encontrada (404 personalizado)
    http_response_code(404);
    $pageTitle = 'Página não encontrada';
    require_once __DIR__ . '/config.php';
    require_once __DIR__ . '/includes/functions.php';
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="section section-gray" style="min-height:55vh;display:flex;align-items:center;justify-content:center;text-align:center">
        <div class="container">
            <h1 style="font-family:var(--font-display);font-size:3.5rem;font-weight:900;color:var(--gdv-red);margin-bottom:.5rem">404</h1>
            <h2 style="font-family:var(--font-display);font-weight:800;color:var(--gray-900);margin-bottom:1rem">Página não encontrada</h2>
            <p style="color:var(--gray-500);margin-bottom:1.75rem;max-width:480px;margin-left:auto;margin-right:auto">
                A página que procura não existe ou foi alterada. Verifique o endereço ou regresse à página inicial.
            </p>
            <a href="' . url() . '" class="btn btn-primary btn-lg">Voltar à Página Inicial</a>
        </div>
    </section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

require_once 'config.php';
require_once 'includes/functions.php';
$pageTitle       = 'GD Vialonga — Orgulho de Vialonga desde 1952';
$pageDescription = 'Site oficial do GD Vialonga — resultados, noticias, planteis e inscricoes na formacao.';

$allStandings = getStandings('distrital-honra');
$gdvStanding  = array_values(array_filter($allStandings, static fn(array $row): bool => $row['is_gdv']))[0] ?? null;
$sponsors     = getSponsors();
$latestNews   = getNews('', 3);
$nextMatch    = getNextMatch();
$lastResult   = getLastResult();
$top5         = array_slice($allStandings, 0, 5);
$featured     = $latestNews[0] ?? null;
$secondary    = array_slice($latestNews, 1, 2);
$standings    = ['season' => SEASON, 'updated_at' => date('Y-m-d'), 'standings' => $allStandings];

require_once 'includes/header.php';
?>

<!-- HERO — full-bleed editorial, text anchored bottom -->
<section class="hero" aria-label="Banner principal">
    <div class="hero-bg" style="background-image: url('<?= url('assets/images/estadio-complexo-noite.jpg') ?>');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="container hero-inner">
            <div>
                <p class="hero-eyebrow">Grupo Desportivo de Vialonga &mdash; Fundado a 30 de junho de 1952</p>
                <h1 class="hero-title">
                    O nosso Clube,<br>
                    <strong>a nossa Terra.</strong>
                </h1>
                <p class="hero-tagline">
                    Desde 1952 que jogamos, crescemos e vivemos nesta terra.<br>O GDV não é só futebol — é o sítio onde Vialonga se encontra.
                </p>
                <div class="hero-actions">
                    <a href="<?= url('futebol') ?>" class="btn btn-primary btn-lg">Resultados &amp; Classificação</a>
                    <a href="<?= url('formacao#inscricao') ?>" class="btn btn-outline-white btn-lg">Inscrever na Formação</a>
                </div>
            </div>

            <!-- Match panel — right column -->
            <div class="hero-panel">
                <?php if ($lastResult): ?>
                <p class="hero-panel-label">Último Resultado</p>
                <div class="hero-match">
                    <p class="hero-match-comp">
                        <?= htmlspecialchars(FPF_COMPETITION_NAME) ?> &middot; J<?= $lastResult['round'] ?>
                    </p>
                    <div class="hero-teams">
                        <span class="hero-team <?= $lastResult['home_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                            <?= htmlspecialchars($lastResult['home_team']['name']) ?>
                        </span>
                        <span class="hero-score-display">
                            <?= $lastResult['home_score'] ?>&thinsp;–&thinsp;<?= $lastResult['away_score'] ?>
                        </span>
                        <span class="hero-team right <?= $lastResult['away_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                            <?= htmlspecialchars($lastResult['away_team']['name']) ?>
                        </span>
                    </div>
                    <p class="hero-match-meta">
                        <?php
                        $gdvH = $lastResult['home_team']['is_gdv'];
                        $gS   = $gdvH ? $lastResult['home_score'] : $lastResult['away_score'];
                        $oS   = $gdvH ? $lastResult['away_score'] : $lastResult['home_score'];
                        $res  = $gS > $oS ? 'Vitória' : ($gS === $oS ? 'Empate' : 'Derrota');
                        echo "<strong>$res</strong> &middot; " . formatDateLong($lastResult['date']);
                        ?>
                    </p>
                </div>
                <?php endif; ?>

                <?php if ($nextMatch): ?>
                <hr class="hero-sep">
                <p class="hero-panel-label">Próximo Jogo</p>
                <div class="hero-match">
                    <p class="hero-match-comp"><?= htmlspecialchars(FPF_COMPETITION_NAME) ?> &middot; J<?= $nextMatch['round'] ?></p>
                    <div class="hero-teams">
                        <span class="hero-team <?= $nextMatch['home_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                            <?= htmlspecialchars($nextMatch['home_team']['name']) ?>
                        </span>
                        <span class="hero-score-display vs">VS</span>
                        <span class="hero-team right <?= $nextMatch['away_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                            <?= htmlspecialchars($nextMatch['away_team']['name']) ?>
                        </span>
                    </div>
                    <p class="hero-match-meta">
                        <strong><?= formatDateLong($nextMatch['date']) ?><?= !empty($nextMatch['time']) ? ', ' . htmlspecialchars($nextMatch['time']) . 'h' : '' ?></strong><br>
                        <?= htmlspecialchars($nextMatch['venue']) ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <span class="hero-scroll" aria-hidden="true">Scroll</span>
</section>

<!-- NUMBERS — horizontal strip, not 4 identical boxes -->
<div class="club-numbers">
    <div class="club-number-item">
        <div class="club-number-val">1952</div>
        <div class="club-number-label">Ano de fundação</div>
    </div>
    <div class="club-number-item">
        <div class="club-number-val blue">289</div>
        <div class="club-number-label">Atletas inscritos<br>esta época</div>
    </div>
    <div class="club-number-item">
        <div class="club-number-val">7</div>
        <div class="club-number-label">Escalões de<br>formação ativos</div>
    </div>
    <div class="club-number-item">
        <div class="club-number-val red"><?= $gdvStanding ? (int)$gdvStanding['position'] . 'º' : '—' ?></div>
        <div class="club-number-label">Lugar — AF Lisboa<br>SABSEG</div>
    </div>
</div>

<!-- NOTÍCIAS — featured first article, rest in 2-col -->
<section class="section section-white">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem">
            <div>
                <span class="section-label">Do Clube</span>
                <h2 style="font-family:var(--font-display);font-weight:900;font-size:clamp(1.5rem,3.5vw,2.1rem);color:var(--gray-900);margin-top:.3rem">
                    O que se passa no GDV
                </h2>
            </div>
            <a href="<?= url('noticias') ?>" class="btn-ghost">
                Ver todas
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <?php if ($featured): ?>
        <!-- Featured article — full-width, editorial -->
        <a href="<?= url('noticia?slug=' . urlencode($featured['slug'])) ?>" class="news-featured" style="display:grid">
            <div class="news-featured-img">
                <img src="<?= htmlspecialchars(safeNewsImagePath($featured['cover_image']), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($featured['title']) ?>" loading="eager">
            </div>
            <div class="news-featured-body">
                <div class="news-featured-tag">
                    <span class="badge <?= categoryClass($featured['category']) ?>"><?= categoryLabel($featured['category']) ?></span>
                </div>
                <div class="news-featured-meta"><?= formatDateLong($featured['published_at']) ?> &middot; <?= htmlspecialchars($featured['author'] ?? '') ?></div>
                <h2 class="news-featured-title"><?= htmlspecialchars($featured['title']) ?></h2>
                <p class="news-featured-summary"><?= htmlspecialchars(truncate($featured['summary'], 160)) ?></p>
                <span class="btn-ghost" style="color:rgba(255,255,255,.65)">
                    Ler artigo
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>
        <?php endif; ?>

        <!-- Secondary articles — 2-col -->
        <?php if (!empty($secondary)): ?>
        <div class="news-secondary">
            <?php foreach ($secondary as $post): ?>
            <article class="news-card">
                <div class="news-card-img">
                    <img src="<?= htmlspecialchars(safeNewsImagePath($post['cover_image']), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
                    <div class="news-card-cat">
                        <span class="badge <?= categoryClass($post['category']) ?>"><?= categoryLabel($post['category']) ?></span>
                    </div>
                </div>
                <div class="news-card-body">
                    <div class="news-card-date"><?= formatDateLong($post['published_at']) ?></div>
                    <h3 class="news-card-title"><?= htmlspecialchars($post['title']) ?></h3>
                    <p class="news-card-summary"><?= htmlspecialchars(truncate($post['summary'], 100)) ?></p>
                    <div class="news-card-footer">
                        <a href="<?= url('noticia?slug=' . urlencode($post['slug'])) ?>" class="news-read-more">
                            Ler mais
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ÚLTIMO RESULTADO + PRÓXIMO JOGO — dark strip -->
<div class="match-strip">
    <div class="container">
        <div class="match-strip-inner">
            <?php if ($lastResult): ?>
            <div class="match-strip-section">
                <p class="match-strip-label">Último Resultado &middot; <?= htmlspecialchars(FPF_COMPETITION_NAME) ?></p>
                <div class="match-strip-teams">
                    <span class="match-strip-team <?= $lastResult['home_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                        <?= htmlspecialchars($lastResult['home_team']['name']) ?>
                    </span>
                    <span class="match-strip-score">
                        <?= $lastResult['home_score'] ?>&thinsp;–&thinsp;<?= $lastResult['away_score'] ?>
                    </span>
                    <span class="match-strip-team right <?= $lastResult['away_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                        <?= htmlspecialchars($lastResult['away_team']['name']) ?>
                    </span>
                </div>
                <p class="match-strip-meta">
                    <strong>J<?= $lastResult['round'] ?></strong> &middot;
                    <?= formatDateLong($lastResult['date']) ?>
                    <?php if (!empty($lastResult['scorers'])): ?>
                    &middot; <?= implode(', ', array_map('htmlspecialchars', array_slice($lastResult['scorers'], 0, 2))) ?>
                    <?php endif; ?>
                </p>
            </div>
            <?php endif; ?>

            <div class="match-strip-div"></div>

            <?php if ($nextMatch): ?>
            <div class="match-strip-section">
                <p class="match-strip-label">Próximo Jogo &middot; Em Casa</p>
                <div class="match-strip-teams">
                    <span class="match-strip-team <?= $nextMatch['home_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                        <?= htmlspecialchars($nextMatch['home_team']['name']) ?>
                    </span>
                    <span class="match-strip-score vs">VS</span>
                    <span class="match-strip-team right <?= $nextMatch['away_team']['is_gdv'] ? 'is-gdv' : '' ?>">
                        <?= htmlspecialchars($nextMatch['away_team']['name']) ?>
                    </span>
                </div>
                <p class="match-strip-meta">
                    <strong><?= formatDateLong($nextMatch['date']) ?><?= !empty($nextMatch['time']) ? ', ' . htmlspecialchars($nextMatch['time']) . 'h' : '' ?></strong> &middot;
                    <?= htmlspecialchars($nextMatch['venue']) ?>
                </p>
            </div>
            <?php else: ?>
            <div class="match-strip-section">
                <p class="match-strip-label">Próximo Jogo</p>
                <p style="color:rgba(255,255,255,.4);font-size:.88rem">Calendário a confirmar</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- CLASSIFICAÇÃO — top 5 -->
<section class="section section-gray">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem">
            <div>
                <span class="section-label">Tabela</span>
                <h2 style="font-family:var(--font-display);font-weight:900;font-size:clamp(1.4rem,3vw,2rem);color:var(--gray-900);margin-top:.3rem">
                    <?= htmlspecialchars(FPF_COMPETITION_NAME) ?>
                </h2>
                <p style="font-size:.8rem;color:var(--gray-400);margin-top:.25rem">Época <?= htmlspecialchars($standings['season'] ?? '2026/27') ?> &middot; Atualizado <?= formatDate($standings['updated_at'] ?? date('Y-m-d')) ?></p>
            </div>
            <a href="<?= url('futebol#classificacao') ?>" class="btn-ghost">
                Tabela completa
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="standings-wrap">
            <table class="standings-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="team-col">Clube</th>
                        <th title="Jogos">J</th>
                        <th title="Vitórias">V</th>
                        <th title="Empates">E</th>
                        <th title="Derrotas">D</th>
                        <th title="Diferença">DG</th>
                        <th class="team-form-col">Forma</th>
                        <th title="Pontos">PTS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top5 as $row):
                        $pos = $row['position'];
                        $posClass = $pos === 1 ? 'pos-promo' : ($pos === 2 ? 'pos-playoff' : '');
                    ?>
                    <tr class="<?= $row['is_gdv'] ? 'gdv-row' : '' ?>">
                        <td><span class="<?= $posClass ?>"><?= $pos ?></span></td>
                        <td class="team-name-cell">
                            <div class="team-cell">
                                <div class="team-avatar"><?= htmlspecialchars($row['short']) ?></div>
                                <span><?= htmlspecialchars($row['team']) ?></span>
                            </div>
                        </td>
                        <td><?= $row['played'] ?></td>
                        <td><?= $row['won'] ?></td>
                        <td><?= $row['drawn'] ?></td>
                        <td><?= $row['lost'] ?></td>
                        <td><?= ($row['goal_diff'] > 0 ? '+' : '') . $row['goal_diff'] ?></td>
                        <td class="team-form-col">
                            <div class="form-badges">
                                <?php foreach (array_slice($row['form'], -5) as $f): ?>
                                <span class="form-badge <?= formBadgeClass($f) ?>"><?= formBadgeText($f) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </td>
                        <td class="pts-cell"><?= $row['points'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FORMAÇÃO CTA — editorial, sem gradiente a cobrir tudo -->
<section class="formacao-cta">
    <div class="formacao-cta-inner container" style="max-width:100%;padding:0">
        <div class="formacao-cta-text" style="padding:4rem clamp(1rem,4vw,4rem)">
            <span style="font-family:var(--font-display);font-size:.7rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.45);display:block;margin-bottom:.85rem">Formação GDV</span>
            <h2 style="font-family:var(--font-display);font-size:clamp(1.75rem,4vw,2.5rem);font-weight:900;color:#fff;line-height:1.1;margin-bottom:.75rem">
                O teu filho<br>tem lugar aqui.
            </h2>
            <p style="color:rgba(255,255,255,.6);font-size:.95rem;line-height:1.75;margin-bottom:1.25rem">
                Não é preciso experiência. Não é preciso equipamento.<br>É preciso aparecer — e nós tratamos do resto.
            </p>
            <div class="escalao-tags">
                <span class="escalao-tag">Sub-7 Petizes</span>
                <span class="escalao-tag">Sub-9 Mini</span>
                <span class="escalao-tag">Sub-11 Traquinas</span>
                <span class="escalao-tag">Sub-13 Infantis</span>
                <span class="escalao-tag">Sub-15 Iniciados</span>
                <span class="escalao-tag">Sub-17 Juvenis</span>
                <span class="escalao-tag">Sub-19 Juniores</span>
            </div>
            <a href="<?= url('formacao#inscricao') ?>" class="btn btn-outline-white btn-lg">
                Inscrição gratuita
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="formacao-cta-image">
            <img src="<?= url('assets/images/player_silhouette.png') ?>" alt="Formação GD Vialonga">
        </div>
    </div>
<!-- LOJA OFICIAL SHOWCASE -->
<section class="section section-gray" style="padding:4rem 0">
    <div class="container">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1.5rem;margin-bottom:2.25rem">
            <div>
                <span style="font-family:var(--font-display);font-size:.7rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:var(--gdv-red);display:block;margin-bottom:.4rem">Merchandising Oficial</span>
                <h2 style="font-family:var(--font-display);font-size:clamp(1.5rem,3.5vw,2.2rem);font-weight:900;color:var(--gray-900);line-height:1.15">
                    Equipamentos GD Vialonga 2026/27
                </h2>
                <p style="font-size:.9rem;color:var(--gray-500);margin-top:.4rem;max-width:560px">
                    Veste as cores do clube. Camisolas oficiais, kits completos de jogo e agasalhos disponíveis na nossa loja online com a SAK Project.
                </p>
            </div>
            <a href="<?= url('loja') ?>" class="btn btn-primary">
                Ver Loja Completa &rarr;
            </a>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:1.5rem">
            <div class="store-card" style="background:#fff;border-radius:var(--radius-md);border:1px solid var(--gray-200);overflow:hidden;display:flex;flex-direction:column;transition:var(--transition)">
                <div style="background:#f8fafc;padding:1.25rem;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;overflow:hidden">
                    <img src="<?= url('assets/images/loja/camisola-75-anos-gd-vialonga.webp') ?>" alt="Camisola 75 Anos GD Vialonga" loading="lazy" style="max-width:100%;max-height:100%;object-fit:contain;transition:transform .3s ease">
                </div>
                <div style="padding:1.1rem;display:flex;flex-direction:column;flex-grow:1;justify-content:space-between">
                    <div>
                        <span style="font-size:.65rem;text-transform:uppercase;font-weight:700;color:var(--gray-400)">Edição Especial</span>
                        <h3 style="font-family:var(--font-display);font-size:.9rem;font-weight:700;color:var(--gray-900);margin-top:.2rem">Camisola 75 Anos GD Vialonga</h3>
                    </div>
                    <div style="margin-top:.75rem;display:flex;align-items:center;justify-content:space-between;padding-top:.75rem;border-top:1px solid var(--gray-100)">
                        <strong style="font-family:var(--font-display);color:var(--gdv-blue-darker);font-size:1.1rem">30,00 €</strong>
                        <a href="https://sakproject.com/product/camisola-75-anos-gd-vialonga/" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size:.72rem;padding:.35rem .75rem">Comprar</a>
                    </div>
                </div>
            </div>

            <div class="store-card" style="background:#fff;border-radius:var(--radius-md);border:1px solid var(--gray-200);overflow:hidden;display:flex;flex-direction:column;transition:var(--transition)">
                <div style="background:#f8fafc;padding:1.25rem;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;overflow:hidden">
                    <img src="<?= url('assets/images/loja/camisola-principal-gd-vialonga-2627.webp') ?>" alt="Camisola Principal GD Vialonga 26/27" loading="lazy" style="max-width:100%;max-height:100%;object-fit:contain;transition:transform .3s ease">
                </div>
                <div style="padding:1.1rem;display:flex;flex-direction:column;flex-grow:1;justify-content:space-between">
                    <div>
                        <span style="font-size:.65rem;text-transform:uppercase;font-weight:700;color:var(--gray-400)">Jogo 2026/27</span>
                        <h3 style="font-family:var(--font-display);font-size:.9rem;font-weight:700;color:var(--gray-900);margin-top:.2rem">Camisola Principal 26/27</h3>
                    </div>
                    <div style="margin-top:.75rem;display:flex;align-items:center;justify-content:space-between;padding-top:.75rem;border-top:1px solid var(--gray-100)">
                        <strong style="font-family:var(--font-display);color:var(--gdv-blue-darker);font-size:1.1rem">25,00 €</strong>
                        <a href="https://sakproject.com/product/camisola-principal-gd-vialonga-26-27/" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size:.72rem;padding:.35rem .75rem">Comprar</a>
                    </div>
                </div>
            </div>

            <div class="store-card" style="background:#fff;border-radius:var(--radius-md);border:1px solid var(--gray-200);overflow:hidden;display:flex;flex-direction:column;transition:var(--transition)">
                <div style="background:#f8fafc;padding:1.25rem;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;overflow:hidden">
                    <img src="<?= url('assets/images/loja/camisola-alternativo-gd-vialonga-2627.webp') ?>" alt="Camisola Alternativo GD Vialonga 26/27" loading="lazy" style="max-width:100%;max-height:100%;object-fit:contain;transition:transform .3s ease">
                </div>
                <div style="padding:1.1rem;display:flex;flex-direction:column;flex-grow:1;justify-content:space-between">
                    <div>
                        <span style="font-size:.65rem;text-transform:uppercase;font-weight:700;color:var(--gray-400)">Jogo 2026/27</span>
                        <h3 style="font-family:var(--font-display);font-size:.9rem;font-weight:700;color:var(--gray-900);margin-top:.2rem">Camisola Alternativa 26/27</h3>
                    </div>
                    <div style="margin-top:.75rem;display:flex;align-items:center;justify-content:space-between;padding-top:.75rem;border-top:1px solid var(--gray-100)">
                        <strong style="font-family:var(--font-display);color:var(--gdv-blue-darker);font-size:1.1rem">25,00 €</strong>
                        <a href="https://sakproject.com/product/camisola-alternativo-gd-vialonga-26-27/" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size:.72rem;padding:.35rem .75rem">Comprar</a>
                    </div>
                </div>
            </div>

            <div class="store-card" style="background:#fff;border-radius:var(--radius-md);border:1px solid var(--gray-200);overflow:hidden;display:flex;flex-direction:column;transition:var(--transition)">
                <div style="background:#f8fafc;padding:1.25rem;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;overflow:hidden">
                    <img src="<?= url('assets/images/loja/fato-de-treino-gd-vialonga.webp') ?>" alt="Fato de Treino GD Vialonga" loading="lazy" style="max-width:100%;max-height:100%;object-fit:contain;transition:transform .3s ease">
                </div>
                <div style="padding:1.1rem;display:flex;flex-direction:column;flex-grow:1;justify-content:space-between">
                    <div>
                        <span style="font-size:.65rem;text-transform:uppercase;font-weight:700;color:var(--gray-400)">Treino &amp; Saída</span>
                        <h3 style="font-family:var(--font-display);font-size:.9rem;font-weight:700;color:var(--gray-900);margin-top:.2rem">Fato de Treino GD Vialonga</h3>
                    </div>
                    <div style="margin-top:.75rem;display:flex;align-items:center;justify-content:space-between;padding-top:.75rem;border-top:1px solid var(--gray-100)">
                        <strong style="font-family:var(--font-display);color:var(--gdv-blue-darker);font-size:1.1rem">45,00 €</strong>
                        <a href="https://sakproject.com/product/fato-de-treino-gd-vialonga/" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size:.72rem;padding:.35rem .75rem">Comprar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PATROCINADORES -->
<section class="sponsors-section section-white">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem">
            <p style="font-family:var(--font-display);font-size:.68rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--gray-400);margin:0">Com o apoio de</p>
            <a href="<?= url('patrocinadores') ?>" style="font-size:.78rem;font-weight:700;color:var(--gdv-blue);display:inline-flex;align-items:center;gap:.3rem">
                <span>Ver Todos os Patrocinadores</span>
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="sponsors-track-wrap">
            <div class="sponsors-track">
                <?php foreach (array_merge($sponsors, $sponsors, $sponsors, $sponsors) as $s): ?>
                <a href="<?= url('patrocinadores') ?>" class="sponsor-item principal" style="text-decoration:none" title="<?= htmlspecialchars($s['name']) ?>">
                    <?php if (!empty($s['logo_image']) && file_exists(__DIR__ . '/' . $s['logo_image'])): ?>
                        <img src="<?= url(htmlspecialchars($s['logo_image'])) ?>" alt="<?= htmlspecialchars($s['short']) ?>" style="max-height:26px;max-width:115px;object-fit:contain;display:block">
                    <?php else: ?>
                        <?= htmlspecialchars($s['short']) ?>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
