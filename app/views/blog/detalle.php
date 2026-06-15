<?php require APPROOT . '/views/layouts/header.php'; ?>

<?php
$noticia = $data['noticia'];
?>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/Rescate_industrial_Industrial.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mono-font text-silver opacity-50 mb-0" style="font-size: 0.75rem;">
                <li class="breadcrumb-item"><a href="<?= URLROOT ?>" class="text-decoration-none text-silver">Inicio</a></li>
                <li class="breadcrumb-item"><a href="<?= URLROOT ?>/blog" class="text-decoration-none text-silver">Blog</a></li>
                <li class="breadcrumb-item active text-primary-red" aria-current="page">Artículo</li>
            </ol>
        </nav>
        <span class="section-label">
            Publicado el <?= date('d M, Y', strtotime($noticia->fecha_publicacion)) ?>
        </span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-0" style="font-size: clamp(1.6rem, 3.5vw, 2.2rem); line-height: 1.2;"><?= $noticia->titulo ?></h1>
    </div>
</section>

<!-- Content -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-5">
            <!-- Article Body -->
            <div class="col-lg-8">
                <!-- Cover Image -->
                <div class="titanium-card p-0 overflow-hidden mb-5 border-secondary border-opacity-20" style="height: 380px;">
                    <img src="<?= URLROOT ?>/images/<?= $noticia->imagen ?>" alt="<?= $noticia->titulo ?>" class="w-100 h-100 object-fit-cover">
                </div>

                <!-- Rich content -->
                <div class="text-silver opacity-85 leading-relaxed mb-5 rich-content" style="font-size: 1.05rem;">
                    <?= $noticia->contenido ?>
                </div>
            </div>

            <!-- Recent News Sidebar -->
            <div class="col-lg-4">
                <div class="titanium-card p-4 glass-panel mb-4">
                    <h4 class="text-white font-display fw-bold mb-4" style="font-size: 1.1rem; border-bottom: 1px solid var(--border-grey); padding-bottom: 0.75rem;">ARTÍCULOS RECIENTES</h4>
                    
                    <div class="d-flex flex-column gap-4">
                        <?php foreach ($data['recientes'] as $rec): ?>
                            <a href="<?= URLROOT ?>/blog/detalle/<?= $rec->slug ?>" class="text-decoration-none d-flex gap-3 group">
                                <div class="shrink-0 overflow-hidden" style="width: 80px; height: 80px; border-radius: 4px; border: 1px solid var(--border-grey);">
                                    <img src="<?= URLROOT ?>/images/<?= $rec->imagen ?>" alt="<?= $rec->titulo ?>" class="w-100 h-100 object-fit-cover">
                                </div>
                                <div>
                                    <span class="mono-font text-primary-red d-block mb-1" style="font-size: 0.65rem;">
                                        <?= date('d M, Y', strtotime($rec->fecha_publicacion)) ?>
                                    </span>
                                    <h5 class="text-white font-display fw-bold m-0 text-truncate-2 transition-all hover-red" style="font-size: 0.85rem; line-height:1.2;"><?= $rec->titulo ?></h5>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="titanium-card p-4 border-danger border-opacity-10" style="background-color: rgba(229, 28, 35, 0.02);">
                    <h5 class="text-white font-display fw-bold mb-3" style="font-size: 1rem;">SUSCRIPCIÓN A BOLETÍN</h5>
                    <p class="text-silver opacity-75 mb-3" style="font-size: 0.85rem;">
                        Reciba notificaciones oficiales sobre las fechas de simulacros e inicios de cursos.
                    </p>
                    <a href="<?= URLROOT ?>/contacto" class="btn-tactical-outline w-100 text-center d-block text-decoration-none" style="font-size: 0.8rem;">Suscribirme</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
