<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- ═══════════════════════════════════════════
     1. HERO — Fullscreen Immersive Video
     ═══════════════════════════════════════════ -->
<section class="hero-section">
    <!-- Background Video -->
    <video autoplay loop muted playsinline class="hero-video-bg" poster="<?= URLROOT ?>/images/LUCHA-CONTRA-INCENDIOS-1-scaled.jpg">
        <source src="<?= URLROOT ?>/media_videos/ultra-realistic-8k-cinematic-video-of-a-profession.mp4" type="video/mp4">
    </video>

    <!-- Gradient Overlay -->
    <div class="hero-overlay"></div>

    <!-- Hero Content -->
    <div class="container px-3 px-md-5 hero-content" style="padding-top: 100px;">
        <div class="row align-items-center g-5">
            <!-- Text -->
            <div class="col-lg-7">
                <div class="hero-badge mb-4">
                    <span class="pulse-dot"></span>
                    <span>Centro de Entrenamiento Naval y Profesional</span>
                </div>

                <h1 class="hero-title">
                    Formamos a quienes<br>
                    <span class="highlight">salvan vidas</span>
                </h1>

                <p class="hero-subtitle mb-5">
                    Capacitación especializada y entrenamiento técnico del más alto nivel en lucha contra incendios, rescate industrial y emergencias marítimas en el Perú.
                </p>

                <div class="hero-buttons d-flex flex-wrap gap-3">
                    <a href="<?= URLROOT ?>/cursos" class="btn-primary-red">
                        <span>Explorar Cursos</span>
                        <span class="material-symbols-outlined" style="font-size: 1.1rem;">arrow_forward</span>
                    </a>
                    <a href="<?= URLROOT ?>/certificaciones" class="btn-outline-light-custom">
                        <span class="material-symbols-outlined" style="font-size: 1.1rem; font-variation-settings: 'FILL' 1;">verified</span>
                        <span>Validar DNI</span>
                    </a>
                    <a href="#contacto" class="btn-outline-light-custom">
                        <span>Solicitar Información</span>
                    </a>
                </div>
            </div>

            <!-- Hero Carousel -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-slider-frame">
                    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active h-100">
                                <img src="<?= URLROOT ?>/images/LUCHA-CONTRA-INCENDIOS-1-scaled.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Lucha contra incendios" loading="eager">
                                <div class="carousel-caption">
                                    <span class="badge-tactical badge-tactical-error mb-1">Módulo de Acreditación</span>
                                    <h5 class="text-white font-display fw-bold mb-0" style="font-size: 1rem;">Lucha Contra Incendios</h5>
                                </div>
                            </div>
                            <div class="carousel-item h-100">
                                <img src="<?= URLROOT ?>/images/CONTROL-DE-DERRAME-scaled.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Control de derrames" loading="lazy">
                                <div class="carousel-caption">
                                    <span class="badge-tactical badge-tactical-error mb-1">Módulo de Acreditación</span>
                                    <h5 class="text-white font-display fw-bold mb-0" style="font-size: 1rem;">Control de Derrames Químicos</h5>
                                </div>
                            </div>
                            <div class="carousel-item h-100">
                                <img src="<?= URLROOT ?>/images/RESCATE-EN-ALTURA_Mesa-de-trabajo-1-copia-2.png" class="d-block w-100 h-100 object-fit-cover" alt="Rescate en altura" loading="lazy">
                                <div class="carousel-caption">
                                    <span class="badge-tactical badge-tactical-error mb-1">Módulo de Acreditación</span>
                                    <h5 class="text-white font-display fw-bold mb-0" style="font-size: 1rem;">Rescate Técnico en Altura</h5>
                                </div>
                            </div>
                            <div class="carousel-item h-100">
                                <img src="<?= URLROOT ?>/images/HOMBRE-AL-AGUA_Mesa-de-trabajo-1-copia-5.png" class="d-block w-100 h-100 object-fit-cover" alt="Rescate marítimo" loading="lazy">
                                <div class="carousel-caption">
                                    <span class="badge-tactical badge-tactical-error mb-1">Módulo de Acreditación</span>
                                    <h5 class="text-white font-display fw-bold mb-0" style="font-size: 1rem;">Supervivencia y Rescate Marítimo</h5>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     2. STATISTICS — Animated Counters
     ═══════════════════════════════════════════ -->
<section class="py-5 bg-navy-surface scroll-reveal" style="border-bottom: 1px solid var(--navy-border);">
    <div class="container px-3 px-md-5">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number stats-ticker" data-target="15" data-suffix="+">0+</div>
                    <div class="stat-label">Años de Trayectoria</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number stats-ticker" data-target="87">0</div>
                    <div class="stat-label">Empresas Clientes</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number stats-ticker" data-target="1900" data-prefix="+">+0</div>
                    <div class="stat-label">Acreditados Validados</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number stats-ticker" data-target="142" data-suffix="h">0h</div>
                    <div class="stat-label">Horas Acumuladas Cadete</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     3. FEATURED COURSES
     ═══════════════════════════════════════════ -->
<section class="py-5 my-4">
    <div class="container px-3 px-md-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 scroll-reveal">
            <div>
                <span class="section-label">— Entrenamiento Operativo</span>
                <h2 class="section-title">Cursos Destacados</h2>
            </div>
            <a href="<?= URLROOT ?>/cursos" class="btn-outline-red mt-3 mt-md-0">
                <span>Ver Todos los Cursos</span>
                <span class="material-symbols-outlined" style="font-size: 1rem;">arrow_forward</span>
            </a>
        </div>

        <div class="row g-4 grid-reveal">
            <?php foreach ($data['cursos'] as $curso): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="bn-card h-100 d-flex flex-column">
                        <div class="position-relative overflow-hidden">
                            <img src="<?= URLROOT ?>/images/<?= $curso->imagen ?>" alt="<?= $curso->titulo ?>" class="bn-card-img" loading="lazy">
                            <div class="position-absolute" style="bottom: 0; left: 0; right: 0; height: 60%; background: linear-gradient(to top, var(--navy-card), transparent);"></div>
                            <span class="position-absolute badge-tactical badge-tactical-success" style="top: 12px; right: 12px;">Activo</span>
                        </div>
                        <div class="bn-card-body d-flex flex-column flex-grow-1">
                            <div class="bn-card-meta">
                                <span><?= $curso->code ?></span>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined" style="font-size: 0.85rem;">schedule</span>
                                    <?= $curso->duracion ?> horas
                                </span>
                            </div>
                            <h3 class="bn-card-title"><?= $curso->titulo ?></h3>
                            <p class="bn-card-desc flex-grow-1"><?= $curso->descripcion ?></p>
                            <a href="<?= URLROOT ?>/cursos/detalle/<?= $curso->slug ?>" class="btn-primary-red w-100 justify-content-center mt-auto">Ver Detalles</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     4. DNI VALIDATION BANNER
     ═══════════════════════════════════════════ -->
<section class="validation-banner py-5 my-4 scroll-reveal">
    <div class="container px-3 px-md-5 py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="section-label">— Auditoría de Seguridad</span>
                <h2 class="text-white font-display fw-bold uppercase mt-2 mb-3" style="font-size: 1.7rem;">¿Requiere Validar a su Personal?</h2>
                <p class="text-silver mb-0" style="opacity: 0.75; max-width: 580px; font-size: 0.95rem;">
                    Consulte de forma rápida las acreditaciones de sus operarios y contratistas ingresando el DNI. Cumpla con las exigencias normativas.
                </p>
            </div>
            <div class="col-lg-5">
                <form action="<?= URLROOT ?>/certificaciones" method="GET">
                    <div class="validation-input-group">
                        <span class="material-symbols-outlined px-2" style="color: var(--text-dim); font-size: 1.2rem;">badge</span>
                        <input type="text" name="dni" placeholder="Ingrese DNI..." maxlength="15" required>
                        <button type="submit" class="btn-primary-red" style="white-space: nowrap; padding: 0.65rem 1.2rem;">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">search</span>
                            <span>Validar DNI</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- SwiperJS Library (Dynamic Load for Home Page Video Coverflow) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
/* Swiper Coverflow Customization */
.community-swiper {
    width: 100%;
    padding-top: 1.5rem;
    padding-bottom: 3rem;
    position: relative;
}
.community-slide {
    background-position: center;
    background-size: cover;
    width: 320px !important;
    height: 180px;
    border-radius: var(--radius-md);
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.08);
    background-color: var(--navy-card);
}
.community-card-image {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    position: relative;
    transition: transform 0.5s ease;
}
.community-slide:hover .community-card-image {
    transform: scale(1.05);
}
.community-play-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(19, 27, 46, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}
.community-slide:hover .community-play-overlay {
    background: rgba(19, 27, 46, 0.2);
}
.play-icon-btn {
    font-size: 3rem !important;
    color: #ffffff;
    background: var(--primary-red);
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 20px rgba(198, 40, 40, 0.6);
    transition: all 0.3s ease;
    font-variation-settings: 'FILL' 1;
}
.community-slide:hover .play-icon-btn {
    transform: scale(1.1);
    background: #ffffff;
    color: var(--primary-red);
    box-shadow: 0 0 30px rgba(255, 255, 255, 0.8);
}
.community-swiper-pagination .swiper-pagination-bullet {
    background: #ffffff;
    opacity: 0.3;
}
.community-swiper-pagination .swiper-pagination-bullet-active {
    background: var(--primary-red) !important;
    opacity: 1;
}
.community-swiper-button-next, .community-swiper-button-prev {
    color: #ffffff !important;
    width: 44px;
    height: 44px;
    background: rgba(19, 27, 46, 0.8);
    border: 1px solid var(--navy-border);
    border-radius: 50%;
    transition: all 0.3s ease;
}
.community-swiper-button-next:after, .community-swiper-button-prev:after {
    font-size: 1.1rem !important;
    font-weight: bold;
}
.community-swiper-button-next:hover, .community-swiper-button-prev:hover {
    background: var(--primary-red);
    border-color: var(--primary-red);
}
.community-swiper-button-next {
    right: 10px !important;
}
.community-swiper-button-prev {
    left: 10px !important;
}
</style>

<!-- ═══════════════════════════════════════════
     5. COMMUNITY VIDEOS (Coverflow Swiper)
     ═══════════════════════════════════════════ -->
<section class="py-5 bg-navy-surface scroll-reveal" style="border-top: 1px solid var(--navy-border); border-bottom: 1px solid var(--navy-border);">
    <div class="container px-3 px-md-5">
        <div class="text-center mb-5">
            <span class="section-label">— Compromiso e Impacto Nacional</span>
            <h2 class="section-title text-center m-0 mt-2">BOMBEROS NAVALES AL SERVICIO DE LA COMUNIDAD</h2>
        </div>

        <div class="swiper community-swiper">
            <div class="swiper-wrapper">
                <?php foreach ($data['videos'] ?? [] as $vid): ?>
                    <!-- Slide -->
                    <div class="swiper-slide community-slide">
                        <a href="javascript:void(0)" class="play-community-video" data-video-id="<?= htmlspecialchars($vid->youtube_id) ?>" data-video-title="<?= htmlspecialchars($vid->titulo) ?>">
                            <div class="community-card-image" style="background-image: url('<?= URLROOT ?>/images/<?= htmlspecialchars($vid->miniatura) ?>');">
                                <div class="community-play-overlay">
                                    <span class="material-symbols-outlined play-icon-btn">play_arrow</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- Swiper Elements -->
            <div class="swiper-pagination community-swiper-pagination"></div>
            <div class="swiper-button-next community-swiper-button-next"></div>
            <div class="swiper-button-prev community-swiper-button-prev"></div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     6. GALLERY & VIDEOS PREVIEW
     ═══════════════════════════════════════════ -->
<section class="py-5 my-4 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <span class="section-label">— Material Multimedia</span>
                <h2 class="section-title">Galería de Entrenamiento</h2>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="<?= URLROOT ?>/galeria" class="btn-outline-light-custom" style="padding: 0.6rem 1.2rem; font-size: 0.8rem;">Ver Fotos</a>
                <a href="<?= URLROOT ?>/videos" class="btn-outline-red" style="padding: 0.6rem 1.2rem; font-size: 0.8rem;">Ver Vídeos</a>
            </div>
        </div>

        <div class="row g-3 grid-reveal">
            <?php foreach (array_slice($data['fotos'], 0, 4) as $foto): ?>
                <div class="col-lg-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="<?= URLROOT ?>/images/<?= $foto->imagen ?>" alt="<?= $foto->titulo ?>" loading="lazy">
                        <div class="gallery-item-overlay">
                            <h4 class="text-white font-display fw-bold mb-1" style="font-size: 0.9rem;"><?= $foto->titulo ?></h4>
                            <p class="text-silver m-0" style="font-size: 0.75rem; opacity: 0.75;"><?= $foto->album ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     6. COMPANIES & TESTIMONIALS
     ═══════════════════════════════════════════ -->
<section class="py-5 bg-navy-surface my-4 scroll-reveal" style="border-top: 1px solid var(--navy-border); border-bottom: 1px solid var(--navy-border);">
    <div class="container px-3 px-md-5">
        <h2 class="text-white font-display fw-bold uppercase text-center mb-5" style="font-size: 1.3rem; letter-spacing: 0.06em;">Empresas que Confían en Nosotros</h2>
        
        <!-- Client Logos Marquee -->
        <div class="overflow-hidden mb-5" style="mask-image: linear-gradient(90deg, transparent, black 15%, black 85%, transparent); -webkit-mask-image: linear-gradient(90deg, transparent, black 15%, black 85%, transparent);">
            <div class="clients-track">
                <?php for($i = 1; $i <= 30; $i++): ?>
                    <img src="<?= URLROOT ?>/images/clients/<?= $i ?>.jpg" alt="Cliente <?= $i ?>" loading="lazy">
                <?php endfor; ?>
                <!-- Duplicate for infinite loop -->
                <?php for($i = 1; $i <= 30; $i++): ?>
                    <img src="<?= URLROOT ?>/images/clients/<?= $i ?>.jpg" alt="Cliente <?= $i ?>" loading="lazy">
                <?php endfor; ?>
            </div>
        </div>

        <!-- Testimonial -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="testimonial-card">
                    <span class="material-symbols-outlined text-primary-red d-block text-center mb-3" style="font-size: 2.5rem;">format_quote</span>
                    <p class="testimonial-text">
                        "La capacitación técnica brindada a nuestras brigadas elevó los índices de respuesta a emergencias a un nivel de primer orden. Los procesos de entrenamiento se ejecutaron con absoluta rigurosidad táctica."
                    </p>
                    <h5 class="text-white font-display fw-bold mb-1" style="font-size: 1rem;">Ing. Roberto Salazar</h5>
                    <span class="mono-font text-primary-red" style="font-size: 0.72rem; letter-spacing: 0.08em;">Gerente de Seguridad Industrial — Shougang Hierro Perú</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     7. CONTACT FORM
     ═══════════════════════════════════════════ -->
<section id="contacto" class="py-5 my-4 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="section-label">— Canal Directo</span>
                <h2 class="section-title mb-4">Solicitar Información</h2>
                <p class="text-silver mb-4" style="opacity: 0.75; font-size: 0.95rem;">
                    Complete el formulario y un Oficial de Comando se pondrá en contacto en menos de 24 horas para cotizar las capacitaciones requeridas.
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: var(--navy-surface); border: 1px solid var(--navy-border); border-radius: var(--radius-sm);">
                            <span class="material-symbols-outlined text-primary-red" style="font-size: 1.1rem;">mail</span>
                        </div>
                        <div>
                            <span class="d-block text-white fw-bold" style="font-size: 0.88rem;">Correo de Operaciones</span>
                            <span class="text-silver" style="font-size: 0.85rem; opacity: 0.75;">contacto@bomberosnavales.edu.pe</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: var(--navy-surface); border: 1px solid var(--navy-border); border-radius: var(--radius-sm);">
                            <span class="material-symbols-outlined text-primary-red" style="font-size: 1.1rem;">phone</span>
                        </div>
                        <div>
                            <span class="d-block text-white fw-bold" style="font-size: 0.88rem;">Teléfono de Contacto</span>
                            <span class="text-silver" style="font-size: 0.85rem; opacity: 0.75;">+51 987 654 321</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="glass-panel p-4 p-md-5" style="border-radius: var(--radius-lg);">
                    <form id="contactForm" class="row g-3">
                        <div class="col-md-6">
                            <label class="mono-font text-silver uppercase mb-2 d-block" style="font-size: 0.7rem; letter-spacing: 0.06em;">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control form-tactical-control" placeholder="Ej. Carlos Mendoza" required>
                        </div>
                        <div class="col-md-6">
                            <label class="mono-font text-silver uppercase mb-2 d-block" style="font-size: 0.7rem; letter-spacing: 0.06em;">Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control form-tactical-control" placeholder="carlos@empresa.com" required>
                        </div>
                        <div class="col-12">
                            <label class="mono-font text-silver uppercase mb-2 d-block" style="font-size: 0.7rem; letter-spacing: 0.06em;">Teléfono de Contacto</label>
                            <input type="text" name="telefono" class="form-control form-tactical-control" placeholder="Ej. 987654321">
                        </div>
                        <div class="col-12">
                            <label class="mono-font text-silver uppercase mb-2 d-block" style="font-size: 0.7rem; letter-spacing: 0.06em;">Mensaje de Consulta</label>
                            <textarea name="mensaje" rows="4" class="form-control form-tactical-control" placeholder="Describa el curso o servicio requerido..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" id="btnSubmitContact" class="btn-primary-red w-100 justify-content-center py-3">
                                <span class="material-symbols-outlined">send</span>
                                <span>Enviar Solicitud</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form AJAX Handler -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contactForm");
    const btnSubmit = document.getElementById("btnSubmitContact");

    if(form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault();
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span><span>Procesando...</span>';

            const formData = new FormData(form);

            fetch("<?= URLROOT ?>/contacto/enviar", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<span class="material-symbols-outlined">send</span><span>Enviar Solicitud</span>';

                if(data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Mensaje Enviado',
                        text: data.message,
                        background: '#131B2E',
                        color: '#F8FAFC',
                        confirmButtonColor: '#C62828'
                    });
                    form.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Envío',
                        text: data.error,
                        background: '#131B2E',
                        color: '#F8FAFC',
                        confirmButtonColor: '#C62828'
                    });
                }
            })
            .catch(err => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<span class="material-symbols-outlined">send</span><span>Enviar Solicitud</span>';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error del Servidor',
                    text: 'Hubo un error al conectar con el servidor.',
                    background: '#131B2E',
                    color: '#F8FAFC',
                    confirmButtonColor: '#C62828'
                });
            });
        });
    }

    // Swiper Coverflow Initialization
    if (typeof Swiper !== 'undefined') {
        const communitySwiper = new Swiper('.community-swiper', {
            effect: 'coverflow',
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 'auto',
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            coverflowEffect: {
                rotate: 20,
                stretch: 0,
                depth: 100,
                modifier: 1,
                slideShadows: true,
            },
            pagination: {
                el: '.community-swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.community-swiper-button-next',
                prevEl: '.community-swiper-button-prev',
            },
        });
    }

    // Modal play video triggers
    const playCommunityTriggers = document.querySelectorAll('.play-community-video');
    const homeVideoModal = document.getElementById('homeVideoModal');
    const homeVideoIframe = document.getElementById('homeVideoIframe');

    if(homeVideoModal && homeVideoIframe) {
        playCommunityTriggers.forEach(trigger => {
            trigger.addEventListener('click', function() {
                const videoId = this.getAttribute('data-video-id');
                const videoTitle = this.getAttribute('data-video-title');
                document.getElementById('homeVideoModalLabel').innerText = videoTitle;
                homeVideoIframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
                
                // Show modal using Bootstrap instance
                const modalInstance = new bootstrap.Modal(homeVideoModal);
                modalInstance.show();
            });
        });

        // Clear src when modal hidden
        homeVideoModal.addEventListener('hidden.bs.modal', function () {
            homeVideoIframe.src = "";
        });
    }
});
</script>

<!-- Home Video Play Modal -->
<div class="modal fade" id="homeVideoModal" tabindex="-1" aria-labelledby="homeVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-titanium-grey border-secondary border-opacity-20 text-white rounded" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header border-secondary border-opacity-10 py-2">
                <h5 class="modal-title font-display fw-bold text-sm" id="homeVideoModalLabel">Vídeo de Entrenamiento</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-black">
                <div class="ratio ratio-16x9">
                    <iframe id="homeVideoIframe" src="" title="Reproductor de Video" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
