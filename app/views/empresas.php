<?php
// Scan and categorize client logos
$clientDir = APPROOT . '/../public/images/clients';
$publicClients = [];
$privateClients = [];

if (is_dir($clientDir)) {
    $files = scandir($clientDir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $filePath = $clientDir . '/' . $file;
        if (is_file($filePath)) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'])) {
                // Public Sector: ends with -1.jpg
                if (strpos($file, '-1.jpg') !== false) {
                    preg_match('/(\d+)-1\.jpg/', $file, $matches);
                    $num = isset($matches[1]) ? (int)$matches[1] : 999;
                    $publicClients[$num] = $file;
                } else {
                    // Private Sector
                    if (preg_match('/^(\d+)\.(jpg|png|webp|jpeg)$/', $file, $matches)) {
                        $num = (int)$matches[1];
                        $privateClients[$num] = $file;
                    } else {
                        // Premium brands (like BCP, alicorp, etc.)
                        $privateClients[$file] = $file;
                    }
                }
            }
        }
    }
    // Sort keys
    ksort($publicClients);
    ksort($privateClients);
    
    // Group private sector logos: named brands first, then numbered ones
    $privateNamed = [];
    $privateNumbered = [];
    foreach ($privateClients as $k => $v) {
        if (is_numeric($k)) {
            $privateNumbered[$k] = $v;
        } else {
            $privateNamed[$k] = $v;
        }
    }
    ksort($privateNumbered);
    $finalPrivateClients = array_merge($privateNamed, $privateNumbered);
} else {
    $publicClients = [];
    $finalPrivateClients = [];
}

require APPROOT . '/views/layouts/header.php';
?>

<style>
/* Custom Tabs/Pills Styling */
.client-tabs .nav-pills {
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    padding-bottom: 1rem;
}

.client-tabs .nav-link {
    background: rgba(19, 27, 46, 0.4) !important;
    border: 1px solid rgba(255, 255, 255, 0.06) !important;
    color: var(--text-muted) !important;
    font-family: var(--font-display) !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.08em !important;
    padding: 0.9rem 2.2rem !important;
    border-radius: var(--radius-md) !important;
    transition: all var(--duration-normal) var(--ease-smooth) !important;
}

.client-tabs .nav-link:hover {
    color: var(--text-white) !important;
    border-color: rgba(198, 40, 40, 0.4) !important;
    background: rgba(19, 27, 46, 0.7) !important;
    box-shadow: 0 0 15px rgba(198, 40, 40, 0.05);
}

.client-tabs .nav-link.active {
    background: var(--primary-red) !important;
    color: var(--text-white) !important;
    border-color: var(--primary-red) !important;
    box-shadow: 0 0 25px rgba(198, 40, 40, 0.35) !important;
}

/* Client Logo Card */
.client-logo-card {
    background: rgba(19, 27, 46, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: var(--radius-md);
    height: 105px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.25rem;
    transition: all var(--duration-normal) var(--ease-smooth);
    position: relative;
    overflow: hidden;
}

.client-logo-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: var(--radius-md);
    background: radial-gradient(800px circle at var(--x, 0px) var(--y, 0px), rgba(198, 40, 40, 0.06), transparent 40%);
    opacity: 0;
    transition: opacity var(--duration-normal) var(--ease-smooth);
    pointer-events: none;
}

.client-logo-card:hover::before {
    opacity: 1;
}

.client-logo-card:hover {
    background: rgba(19, 27, 46, 0.65);
    border-color: rgba(198, 40, 40, 0.45);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3), 0 0 12px rgba(198, 40, 40, 0.08);
    transform: translateY(-2px);
}

.client-logo-card img {
    max-height: 48px;
    max-width: 90%;
    object-fit: contain;
    filter: grayscale(100%) opacity(0.55) brightness(0.95);
    transition: all 0.35s var(--ease-smooth);
}

.client-logo-card:hover img {
    filter: grayscale(0%) opacity(0.95) brightness(1.05);
}
</style>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/ultra-realistic-8k-cinematic-video-of-a-profession.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4 text-center">
        <span class="section-label">— Respaldo Corporativo Nacional</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Empresas y Clientes</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Conozca las instituciones públicas y privadas que eligen certificar a sus brigadas con nosotros.
        </p>
    </div>
</section>

<!-- Company Logos Section with Tabs -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="text-center mb-5">
            <span class="section-label">NUESTRO PORTAFOLIO</span>
            <h2 class="text-white font-display fw-bold uppercase mt-1 mb-3" style="font-size: 1.8rem; letter-spacing: 0.05em;">CLIENTES QUE CONFÍAN EN NOSOTROS</h2>
            <div class="accent-line mx-auto"></div>
        </div>

        <div class="client-tabs">
            <!-- Nav tabs -->
            <ul class="nav nav-pills justify-content-center mb-5 gap-3" id="clientTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="public-tab" data-bs-toggle="pill" data-bs-target="#public-pane" type="button" role="tab" aria-controls="public-pane" aria-selected="true">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 1.25rem;">account_balance</span>
                            <span>Sector Público</span>
                        </div>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="private-tab" data-bs-toggle="pill" data-bs-target="#private-pane" type="button" role="tab" aria-controls="private-pane" aria-selected="false">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 1.25rem;">corporate_fare</span>
                            <span>Sector Privado</span>
                        </div>
                    </button>
                </li>
            </ul>

            <!-- Tab content -->
            <div class="tab-content" id="clientTabsContent">
                <!-- Public Sector Tab -->
                <div class="tab-pane fade show active" id="public-pane" role="tabpanel" aria-labelledby="public-tab" tabindex="0">
                    <?php if (!empty($publicClients)): ?>
                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3 justify-content-center">
                            <?php foreach ($publicClients as $logo): ?>
                                <div class="col">
                                    <div class="client-logo-card">
                                        <img src="<?= URLROOT ?>/images/clients/<?= $logo ?>" alt="Logotipo Cliente Público" loading="lazy">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-silver py-4">No se encontraron logotipos de clientes del sector público.</p>
                    <?php endif; ?>
                </div>

                <!-- Private Sector Tab -->
                <div class="tab-pane fade" id="private-pane" role="tabpanel" aria-labelledby="private-tab" tabindex="0">
                    <?php if (!empty($finalPrivateClients)): ?>
                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3 justify-content-center">
                            <?php foreach ($finalPrivateClients as $logo): ?>
                                <div class="col">
                                    <div class="client-logo-card">
                                        <img src="<?= URLROOT ?>/images/clients/<?= $logo ?>" alt="Logotipo Cliente Privado" loading="lazy">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-silver py-4">No se encontraron logotipos de clientes del sector privado.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="border-top border-secondary opacity-10 my-5"></div>

        <!-- Testimonials -->
        <h2 class="text-white font-display fw-bold uppercase text-center mb-5" style="font-size: 1.5rem; letter-spacing: 0.05em;">TESTIMONIOS DE ÉXITO CORPORATIVO</h2>
        
        <div class="row g-4 justify-content-center">
            <?php foreach ($data['testimonios'] as $t): ?>
                <div class="col-lg-6">
                    <div class="titanium-card p-4 p-md-5 glass-panel h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="material-symbols-outlined text-primary-red mb-3" style="font-size: 2.2rem;">format_quote</span>
                            <p class="text-silver opacity-90 italic mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                                "<?= htmlspecialchars($t->comentario) ?>"
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-3 border-top border-secondary border-opacity-10 pt-3 mt-3">
                            <div class="bg-secondary rounded-full overflow-hidden" style="width: 46px; height: 46px; border-radius: 50%;">
                                <img src="<?= URLROOT ?>/images/AYGroup.webp" alt="Avatar" class="w-100 h-100 object-fit-cover filter-grayscale">
                            </div>
                            <div>
                                <h5 class="text-white font-display fw-bold mb-0" style="font-size: 0.95rem;"><?= htmlspecialchars($t->nombre) ?></h5>
                                <span class="mono-font text-primary-red" style="font-size: 0.7rem; letter-spacing: 0.05em;"><?= htmlspecialchars($t->cargo) ?> — <?= htmlspecialchars($t->empresa) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Card Spotlight Spotlight effect script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.client-logo-card');
    cards.forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--x', `${x}px`);
            card.style.setProperty('--y', `${y}px`);
        });
    });
});
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
