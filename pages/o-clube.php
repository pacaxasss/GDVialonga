<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle       = 'O Clube';
$pageDescription = 'História do GD Vialonga desde 1952 — fundado a 30 de junho de 1952, com génese no Grupo Desportivo da Casa do Povo de Vialonga (Vila Franca de Xira).';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero-inner">
        <nav class="breadcrumb">
            <a href="<?= url() ?>">Início</a>
            <span class="breadcrumb-sep">/</span>
            <span>O Clube</span>
        </nav>
        <h1>O GDV — um clube de Vialonga</h1>
        <p>Fundado a 30 de junho de 1952 com génese no Grupo Desportivo da Casa do Povo de Vialonga. Cresceu com a terra e com as pessoas que aqui vivem.</p>
    </div>
</section>

<!-- Numbers strip -->
<div class="club-numbers">
    <div class="club-number-item">
        <div class="club-number-val">1952</div>
        <div class="club-number-label">Ano de fundação</div>
    </div>
    <div class="club-number-item">
        <div class="club-number-val blue">412</div>
        <div class="club-number-label">Sócios inscritos</div>
    </div>
    <div class="club-number-item">
        <div class="club-number-val">289</div>
        <div class="club-number-label">Atletas esta época</div>
    </div>
    <div class="club-number-item">
        <div class="club-number-val red">7</div>
        <div class="club-number-label">Escalões de formação</div>
    </div>
</div>

<!-- História + Missão -->
<section class="section section-white">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem" class="about-grid">

            <!-- Timeline -->
            <div>
                <span class="section-label">A Nossa História</span>
                <h2 style="font-family:var(--font-display);font-weight:900;font-size:clamp(1.5rem,3vw,2rem);color:var(--gray-900);margin-top:.4rem;margin-bottom:2rem">
                    Mais de 70 anos de história
                </h2>
                <div class="history-timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">1952</div>
                        <p class="timeline-text">A <strong>30 de junho de 1952</strong> nasce oficialmente o clube, tendo como génese o <strong>Grupo Desportivo da Casa do Povo de Vialonga</strong>, fundado no concelho de Vila Franca de Xira pela vontade dos trabalhadores e da comunidade local em promover o desporto e a união na terra.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">Anos 70</div>
                        <p class="timeline-text">O clube cresceu com o bairro. As camisolas azuis e brancas tornaram-se conhecidas por toda a região. O campo de jogos era o ponto de encontro ao fim de semana.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">1985</div>
                        <p class="timeline-text">Os seniores chegaram pela primeira vez à <strong>Primeira Divisão Distrital da AF Lisboa</strong>. Na sede, ainda há uma fotografia desse plantel pregada na parede.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">Anos 90</div>
                        <p class="timeline-text">Pais que tinham jogado aqui nos anos 70 começaram a trazer os filhos. O clube passou a ter escalões organizados, treinadores com formação, e cada vez mais famílias ligadas ao GDV.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2010</div>
                        <p class="timeline-text">Com o apoio da Câmara e da Junta de Freguesia, o Complexo Desportivo foi renovado. Novos balneários, campo sintético e melhores condições para todos.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">Hoje</div>
                        <p class="timeline-text">O GDV compete na <strong>1.ª Divisão da AF Lisboa</strong> e continua a ser o lugar onde os miúdos de Vialonga aprendem a jogar à bola — e onde as famílias se encontram.</p>
                    </div>
                </div>
            </div>

            <!-- Missão + Valores — sem linguagem corporativa -->
            <div>
                <span class="section-label">O Que Somos</span>
                <h2 style="font-family:var(--font-display);font-weight:900;font-size:clamp(1.5rem,3vw,2rem);color:var(--gray-900);margin-top:.4rem;margin-bottom:1.75rem">
                    Para que serve o GDV?
                </h2>

                <p style="font-size:1rem;color:var(--gray-600);line-height:1.8;margin-bottom:1.5rem">
                    Para os miúdos que precisam de um lugar para jogar. Para os pais que querem que os filhos façam desporto em boa companhia. Para quem já aqui jogou e quer continuar ligado. Para Vialonga.
                </p>

                <div style="background:var(--gray-50);border-left:4px solid var(--gdv-blue);padding:1.5rem 1.75rem;margin-bottom:1.5rem">
                    <h3 style="font-family:var(--font-display);font-weight:800;font-size:1rem;color:var(--gray-900);margin-bottom:.6rem">O que queremos ser</h3>
                    <p style="color:var(--gray-600);font-size:.9rem;line-height:1.75">
                        Queremos continuar a crescer com Vialonga. Um clube com uma formação de referência no distrito, com uma equipa sénior competitiva, e onde qualquer pessoa da terra se sinta em casa.
                    </p>
                </div>

                <!-- Identidade Oficial -->
                <div style="background:#fff;border:1px solid var(--gray-200);border-radius:var(--radius-md);padding:1.25rem 1.5rem;margin-bottom:1.5rem;box-shadow:var(--shadow-sm)">
                    <h3 style="font-family:var(--font-display);font-weight:800;font-size:.82rem;color:var(--gdv-blue);margin-bottom:.85rem;text-transform:uppercase;letter-spacing:.1em">Identidade do Clube</h3>
                    <div style="display:grid;grid-template-columns:1fr;gap:.65rem;font-size:.88rem">
                        <div style="display:flex;flex-wrap:wrap;gap:.4rem"><strong style="color:var(--gray-900);min-width:140px">Data de Fundação:</strong> <span style="color:var(--gray-700)">30 de junho de 1952</span></div>
                        <div style="display:flex;flex-wrap:wrap;gap:.4rem"><strong style="color:var(--gray-900);min-width:140px">Génese:</strong> <span style="color:var(--gray-700)">Grupo Desportivo da Casa do Povo de Vialonga</span></div>
                        <div style="display:flex;flex-wrap:wrap;gap:.4rem"><strong style="color:var(--gray-900);min-width:140px">Localização:</strong> <span style="color:var(--gray-700)">Vialonga, concelho de Vila Franca de Xira</span></div>
                    </div>
                </div>

                <h3 style="font-family:var(--font-display);font-weight:700;font-size:.85rem;color:var(--gray-700);margin-bottom:.85rem">No dia a dia, somos:</h3>
                <div style="display:flex;flex-wrap:wrap;gap:.5rem">
                    <?php foreach(['Respeito pelo adversário','Trabalho nos treinos','Paixão pelo jogo','Família e comunidade','Porta aberta para todos'] as $v): ?>
                    <span style="background:var(--gray-100);border:1px solid var(--gray-200);color:var(--gray-600);padding:.3rem .85rem;font-size:.78rem;font-weight:600;font-family:var(--font-display)"><?= $v ?></span>
                    <?php endforeach; ?>
                </div>

                <!-- Instalações -->
                <div style="margin-top:2.5rem">
                    <h3 style="font-family:var(--font-display);font-weight:800;font-size:1rem;color:var(--gray-900);margin-bottom:1rem;border-bottom:1px solid var(--gray-100);padding-bottom:.5rem">
                        O Complexo Desportivo
                    </h3>
                    <?php
                    $facilities = [
                        ['Campo Principal','Relvado natural de 105×68m com iluminação. Bancadas para ~800 pessoas.'],
                        ['Campo de Treino','Campo sintético onde a formação treina. Aberto todos os dias da semana.'],
                        ['Balneários','Renovados em 2010. Vestiário para visitantes e zona de fisioterapia.'],
                        ['Sede e Bar','Aberto nos dias de jogo e noites de treino — onde as conversas importantes do clube acontecem.'],
                    ];
                    foreach ($facilities as $f): ?>
                    <div style="display:flex;gap:1rem;padding:.75rem 0;border-bottom:1px solid var(--gray-100)">
                        <div style="width:3px;background:var(--gdv-blue);border-radius:2px;flex-shrink:0;margin:3px 0"></div>
                        <div>
                            <strong style="font-family:var(--font-display);font-size:.85rem;color:var(--gray-900)"><?= $f[0] ?></strong>
                            <p style="font-size:.8rem;color:var(--gray-500);margin-top:.2rem;line-height:1.5"><?= $f[1] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div style="margin-top:1.5rem;border-radius:var(--radius-md);overflow:hidden;border:1px solid var(--gray-200);box-shadow:var(--shadow-sm);position:relative">
                        <img src="<?= url('assets/images/estadio-complexo-noite.jpg') ?>" alt="Complexo Desportivo GD Vialonga" style="width:100%;height:200px;object-fit:cover;display:block">
                        <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top, rgba(10,26,46,.85) 0%, transparent 100%);padding:.75rem 1rem;color:#fff;font-size:.78rem;font-weight:600">
                            Complexo Desportivo &middot; &ldquo;O Nosso Clube, A Nossa Terra&rdquo;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Galeria da Vila e do Clube -->
<section class="section section-gray" style="padding:3.5rem 0;border-top:1px solid var(--gray-200);border-bottom:1px solid var(--gray-200)">
    <div class="container">
        <div style="text-align:center;max-width:650px;margin:0 auto 2.5rem">
            <span class="section-label">A Nossa Gente</span>
            <h2 style="font-family:var(--font-display);font-weight:900;font-size:clamp(1.5rem,3.5vw,2.2rem);color:var(--gray-900);margin-top:.3rem">
                Mais do que futebol, uma família
            </h2>
            <p style="font-size:.9rem;color:var(--gray-500);margin-top:.4rem">
                As bancadas cheias ao fim de semana, o apoio incondicional à equipa e a paixão que passa de pais para filhos.
            </p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:1.5rem">
            <div style="border-radius:var(--radius-md);overflow:hidden;background:#fff;border:1px solid var(--gray-200);box-shadow:var(--shadow-sm)">
                <div style="height:220px;overflow:hidden">
                    <img src="<?= url('assets/images/estadio-bancada-adeptos.jpg') ?>" alt="Adeptos do GD Vialonga nas bancadas" style="width:100%;height:100%;object-fit:cover">
                </div>
                <div style="padding:1rem 1.25rem">
                    <strong style="font-family:var(--font-display);font-size:.92rem;color:var(--gray-900);display:block">A Nossa Força</strong>
                    <span style="font-size:.78rem;color:var(--gray-500)">Adeptos e famílias a apoiar o clube nas bancadas</span>
                </div>
            </div>
            <div style="border-radius:var(--radius-md);overflow:hidden;background:#fff;border:1px solid var(--gray-200);box-shadow:var(--shadow-sm)">
                <div style="height:220px;overflow:hidden">
                    <img src="<?= url('assets/images/entrada-em-campo.jpg') ?>" alt="Entrada das equipas em campo" style="width:100%;height:100%;object-fit:cover">
                </div>
                <div style="padding:1rem 1.25rem">
                    <strong style="font-family:var(--font-display);font-size:.92rem;color:var(--gray-900);display:block">Dia de Jogo</strong>
                    <span style="font-size:.78rem;color:var(--gray-500)">O momento de entrar em campo com o apoio do público</span>
                </div>
            </div>
            <div style="border-radius:var(--radius-md);overflow:hidden;background:#fff;border:1px solid var(--gray-200);box-shadow:var(--shadow-sm)">
                <div style="height:220px;overflow:hidden">
                    <img src="<?= url('assets/images/jogo-em-campo.jpg') ?>" alt="Ação de jogo no relvado" style="width:100%;height:100%;object-fit:cover">
                </div>
                <div style="padding:1rem 1.25rem">
                    <strong style="font-family:var(--font-display);font-size:.92rem;color:var(--gray-900);display:block">Paixão pelo Jogo</strong>
                    <span style="font-size:.78rem;color:var(--gray-500)">Competitividade e raça em cada lance da partida</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Direção — lista editorial, não grid de cards iguais -->
<section class="section section-white">
    <div class="container">
        <div style="display:grid;grid-template-columns:260px 1fr;gap:4rem;align-items:start" class="board-layout">
            <div>
                <span class="section-label">As Pessoas</span>
                <h2 style="font-family:var(--font-display);font-weight:900;font-size:clamp(1.3rem,3vw,1.75rem);color:var(--gray-900);margin-top:.4rem;margin-bottom:.85rem">
                    Quem dirige o clube
                </h2>
                <p style="font-size:.88rem;color:var(--gray-500);line-height:1.7">
                    As pessoas que trabalham (muitas vezes em silêncio) para o GDV funcionar todos os dias.
                </p>
            </div>
            <div>
                <?php
                $board = [
                    ['initials'=>'AC','name'=>'António Correia','role'=>'Presidente','note'=>'Sócio desde 1988'],
                    ['initials'=>'MF','name'=>'Manuela Figueira','role'=>'Vice-Presidente','note'=>'Coordenadora de Formação'],
                    ['initials'=>'JS','name'=>'João Severino','role'=>'Secretário-Geral','note'=>'No clube há 22 anos'],
                    ['initials'=>'PC','name'=>'Paulo Cardoso','role'=>'Tesoureiro','note'=>''],
                    ['initials'=>'RL','name'=>'Rita Loureiro','role'=>'Vogal — Formação','note'=>'Mãe de 3 atletas do GDV'],
                    ['initials'=>'NP','name'=>'Nuno Próspero','role'=>'Vogal — Comunicação','note'=>''],
                    ['initials'=>'IS','name'=>'Isaura Soares','role'=>'Presidente da Assembleia Geral','note'=>''],
                    ['initials'=>'LM','name'=>'Luís Montoiro','role'=>'Conselho Fiscal','note'=>''],
                ];
                ?>
                <div class="board-2col">
                    <?php foreach ($board as $m): ?>
                    <div class="board-item">
                        <div class="board-item-initials"><?= $m['initials'] ?></div>
                        <div>
                            <div class="board-item-name"><?= htmlspecialchars($m['name']) ?></div>
                            <div class="board-item-role"><?= htmlspecialchars($m['role']) ?></div>
                            <?php if ($m['note']): ?>
                            <div class="board-item-note"><?= htmlspecialchars($m['note']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width: 900px) {
    .about-grid, .board-layout { grid-template-columns: 1fr !important; gap: 2.5rem !important; }
}
</style>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
