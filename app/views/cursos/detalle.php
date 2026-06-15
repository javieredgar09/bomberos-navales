<?php require APPROOT . '/views/layouts/header.php'; ?>

<?php
$curso = $data['curso'];
?>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/ultra-realistic-8k-cinematic-video-of-a-profession.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mono-font text-silver opacity-50 mb-0" style="font-size: 0.75rem;">
                <li class="breadcrumb-item"><a href="<?= URLROOT ?>" class="text-decoration-none text-silver">Inicio</a></li>
                <li class="breadcrumb-item"><a href="<?= URLROOT ?>/cursos" class="text-decoration-none text-silver">Cursos</a></li>
                <li class="breadcrumb-item active text-primary-red" aria-current="page"><?= $curso->code ?></li>
            </ol>
        </nav>
        <span class="section-label"><?= $curso->categoria_nombre ?></span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-0" style="font-size: clamp(1.6rem, 3.5vw, 2.2rem); line-height: 1.2;"><?= $curso->titulo ?></h1>
    </div>
</section>

<!-- Content -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-5">
            <!-- Left: Description and Media -->
            <div class="col-lg-8">
                <!-- Course Video / Banner -->
                <div class="titanium-card p-0 overflow-hidden mb-5 border-secondary border-opacity-20 position-relative">
                    <?php if (!empty($curso->video)): ?>
                        <!-- HTML5 Video Player -->
                        <video controls poster="<?= URLROOT ?>/images/<?= $curso->imagen ?>" class="w-100 object-fit-cover" style="max-height: 440px;">
                            <source src="<?= URLROOT ?>/media_videos/<?= basename($curso->video) ?>" type="video/mp4">
                            Su navegador no soporta reproducción de video.
                        </video>
                    <?php else: ?>
                        <img src="<?= URLROOT ?>/images/<?= $curso->imagen ?>" alt="<?= $curso->titulo ?>" class="w-100 object-fit-cover" style="max-height: 440px;">
                    <?php endif; ?>
                </div>

                <h3 class="text-white font-display fw-bold mb-4" style="font-size: 1.4rem; border-left: 3px solid var(--primary-red); padding-left: 0.75rem;">DESCRIPCIÓN DEL CURSO</h3>
                <div class="text-silver opacity-85 leading-relaxed mb-5" style="font-size: 1.05rem;">
                    <?= nl2br($curso->descripcion) ?>
                </div>
            </div>

            <!-- Right: Metadata & Contact CTA -->
            <div class="col-lg-4">
                <div class="titanium-card p-4 glass-panel mb-4">
                    <h4 class="text-white font-display fw-bold mb-4" style="font-size: 1.1rem; border-bottom: 1px solid var(--border-grey); padding-bottom: 0.75rem;">FICHA TÉCNICA</h4>
                    
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mono-font text-silver opacity-50" style="font-size: 0.75rem;">CÓDIGO CURSO</span>
                            <span class="mono-font text-primary-red fw-bold"><?= $curso->code ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mono-font text-silver opacity-50" style="font-size: 0.75rem;">DURACIÓN</span>
                            <span class="text-white fw-bold"><?= $curso->duracion ?> horas académicas</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mono-font text-silver opacity-50" style="font-size: 0.75rem;">INSTRUCTOR PRINCIPAL</span>
                            <span class="text-white fw-bold"><?= $curso->tutor_name ?? 'Comando de Instructores' ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mono-font text-silver opacity-50" style="font-size: 0.75rem;">HOMOLOGACIÓN</span>
                            <span class="text-white fw-bold">NFPA / IMO / OSHA</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mono-font text-silver opacity-50" style="font-size: 0.75rem;">MODALIDAD</span>
                            <span class="text-white fw-bold">Teórico-Práctico (Presencial)</span>
                        </div>
                    </div>

                    <a href="<?= URLROOT ?>/#contacto" class="btn-tactical-primary w-100 text-center d-block text-decoration-none mt-4 tactical-glow">Solicitar Cotización</a>
                </div>

                <div class="titanium-card p-4 border-danger border-opacity-10" style="background-color: rgba(229, 28, 35, 0.02);">
                    <h5 class="text-white font-display fw-bold mb-3" style="font-size: 1rem;">ACREDITACIÓN NAVAL</h5>
                    <p class="text-silver opacity-75 m-0" style="font-size: 0.85rem;">
                        Al completar con éxito las evaluaciones teóricas y prácticas, el alumno recibirá un certificado digital homologado con código único de verificación registrable en nuestra base de datos nacional.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Courses -->
<?php if (!empty($data['relacionados'])): ?>
<section class="py-5 bg-titanium-grey border-top border-secondary border-opacity-10 scroll-reveal">
    <div class="container px-3 px-md-5">
        <h3 class="text-white font-display fw-bold mb-5" style="font-size: 1.5rem; letter-spacing: 0.05em;">CURSOS RELACIONADOS</h3>
        
        <div class="row g-4">
            <?php foreach ($data['relacionados'] as $rel): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="titanium-card h-100 p-0 overflow-hidden d-flex flex-column justify-content-between" style="background-color: var(--carbon-black);">
                        <div>
                            <div class="position-relative overflow-hidden" style="height: 180px;">
                                <img src="<?= URLROOT ?>/images/<?= $rel->imagen ?>" alt="<?= $rel->titulo ?>" class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute w-100 h-100" style="background: linear-gradient(to top, var(--carbon-black) 5%, transparent 95%); top:0; left:0;"></div>
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 text-silver opacity-50" style="font-size: 0.75rem;">
                                    <span class="mono-font"><?= $rel->code ?></span>
                                    <span><?= $rel->duracion ?> horas</span>
                                </div>
                                <h4 class="text-white font-display fw-bold mb-0" style="font-size: 1.05rem; line-height: 1.2; height: 2.5rem; overflow: hidden;"><?= $rel->titulo ?></h4>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <a href="<?= URLROOT ?>/cursos/detalle/<?= $rel->slug ?>" class="btn-tactical-secondary w-100 text-center d-block text-decoration-none">Ver Detalles</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
