<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Page Header with Video Background -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/Rescate_industrial_Industrial.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4 text-center">
        <span class="section-label">— Nuestro Compromiso</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Quienes Somos</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Conoce la historia, estructura y políticas de calidad que rigen a la Escuela de Bomberos Navales del Perú.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-5 my-4 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <span class="section-label">— Historia Institucional</span>
                <h2 class="section-title mt-2 mb-4">Academia Militar de Prevención</h2>
                <p class="text-silver mb-4" style="opacity: 0.75; line-height: 1.7;">
                    La Escuela de Bomberos Navales del Perú fue fundada con el propósito de centralizar y profesionalizar el adiestramiento táctico-operativo en el control de incendios y salvamento a bordo de unidades navales y terminales marítimos del país.
                </p>
                <p class="text-silver mb-0" style="opacity: 0.75; line-height: 1.7;">
                    A lo largo de los años, hemos expandido nuestras operaciones al sector industrial terrestre, portuario y minero, adaptando los rigurosos estándares militares y marítimos internacionales (normas NFPA, IMO y OSHA) para formar brigadas empresariales de respuesta rápida preparadas para actuar en escenarios de alto riesgo.
                </p>
            </div>
            <div class="col-lg-6">
                <!-- Video card con logo de Bomberos Navales superpuesto -->
                <div class="video-feature-card">
                    <video autoplay loop muted playsinline>
                        <source src="<?= URLROOT ?>/media_videos/Bombero_táctico_profesional_ca.mp4" type="video/mp4">
                    </video>
                    <div class="video-logo-overlay">
                        <img src="<?= URLROOT ?>/images/logo-nuevo-blanco-06.png" alt="Logo Bomberos Navales del Perú">
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="titanium-card p-4 h-100 glass-panel">
                    <span class="material-symbols-outlined text-primary-red mb-3" style="font-size: 2.2rem;">military_tech</span>
                    <h3 class="text-white font-display fw-bold mb-3" style="font-size: 1.25rem;">Nuestra Misión</h3>
                    <p class="text-silver opacity-75 m-0" style="font-size: 0.95rem;">
                        Formar especialistas y certificar brigadas industriales con capacidades tácticas superiores bajo exigentes estándares de disciplina, seguridad, y rapidez de respuesta frente a emergencias tecnológicas e incendios.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="titanium-card p-4 h-100 glass-panel">
                    <span class="material-symbols-outlined text-primary-red mb-3" style="font-size: 2.2rem;">visibility</span>
                    <h3 class="text-white font-display fw-bold mb-3" style="font-size: 1.25rem;">Nuestra Visión</h3>
                    <p class="text-silver opacity-75 m-0" style="font-size: 0.95rem;">
                        Convertirse en el centro internacional de simulación de emergencias industriales y marítimas líder en Latinoamérica, reconocido por su innovación tecnológica y el prestigio de sus oficiales instructores.
                    </p>
                </div>
            </div>
        </div>

        <!-- Official PDFs Downloads -->
        <div class="titanium-card p-4 p-md-5 mt-5" style="border: 1px solid rgba(198,40,40,0.12); background: rgba(198,40,40,0.03);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h3 class="text-white font-display fw-bold uppercase mb-2" style="font-size: 1.4rem;">Política de Seguridad y Salud en el Trabajo</h3>
                    <p class="text-silver opacity-75 m-0" style="font-size: 0.95rem;">
                        Descargue los documentos oficiales que rigen los reglamentos, políticas de SST e instrucciones institucionales del Sistema Integrado de Gestión (SIG).
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-column gap-2">
                        <a href="<?= URLROOT ?>/document/BN-SIG-PO1-Politica-SST-Bomberos-navales.pdf" target="_blank" class="btn-outline-red d-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 1.1rem;">download</span>
                            <span>Descargar Política SST (PDF)</span>
                        </a>
                        <a href="<?= URLROOT ?>/document/CAS-N-001-2025-GANADOR.pdf" target="_blank" class="btn-outline-light-custom d-flex align-items-center justify-content-center gap-2" style="font-size: 0.8rem; padding: 0.5rem 1rem;">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">download</span>
                            <span>Resultados Convocatoria CAS (PDF)</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
