<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/Rescate_industrial_Industrial.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4 text-center">
        <span class="section-label">— Bitácora de Actualidad</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Blog y Noticias</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Entérese de los comunicados oficiales, artículos técnicos y novedades de la escuela.
        </p>
    </div>
</section>

<!-- Blog Cards List -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-4 grid-reveal">
            <?php foreach ($data['noticias'] as $not): ?>
                <div class="col-lg-6">
                    <div class="titanium-card p-0 overflow-hidden h-100 border-secondary border-opacity-20 flex-column justify-content-between d-flex">
                        <div>
                            <div class="position-relative overflow-hidden" style="height: 240px;">
                                <img src="<?= URLROOT ?>/images/<?= $not->imagen ?>" alt="<?= $not->titulo ?>" class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute w-100 h-100" style="background: linear-gradient(to top, var(--titanium-grey) 5%, transparent 95%); top:0; left:0;"></div>
                            </div>
                            <div class="p-4 p-md-5">
                                <span class="mono-font text-primary-red" style="font-size: 0.7rem; letter-spacing: 0.1em; display:block; margin-bottom: 8px;">
                                    <?= date('d M, Y', strtotime($not->fecha_publicacion)) ?>
                                </span>
                                <h3 class="text-white font-display fw-bold mb-3" style="font-size: 1.25rem; line-height: 1.3;"><?= $not->titulo ?></h3>
                                <div class="text-silver opacity-75 mb-0 text-truncate-3" style="font-size: 0.9rem; height: 3.8rem; overflow: hidden;">
                                    <?= strip_tags($not->contenido) ?>
                                </div>
                            </div>
                        </div>
                        <div class="px-4 pb-4 px-md-5 pb-md-5">
                            <a href="<?= URLROOT ?>/blog/detalle/<?= $not->slug ?>" class="btn-tactical-primary w-100 text-center d-block text-decoration-none">Leer Artículo Completo</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
