<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/Rescate_industrial_Industrial.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4 text-center">
        <span class="section-label">— Archivo Audiovisual</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Vídeos e Instrucciones</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Observa las maniobras tácticas de nuestros instructores y alumnos en incendios y rescate marítimo.
        </p>
    </div>
</section>

<!-- Videos Grid -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-4 justify-content-center">
            <?php foreach ($data['videos'] as $vid): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="titanium-card p-0 overflow-hidden h-100 border-secondary border-opacity-20 flex-column justify-content-between d-flex">
                        <div>
                            <!-- Video Thumbnail / Play btn overlay -->
                            <div class="position-relative overflow-hidden cursor-pointer group" style="height: 220px;" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-id="<?= $vid->youtube_id ?>" data-video-title="<?= $vid->titulo ?>">
                                <img src="<?= URLROOT ?>/images/<?= $vid->miniatura ?>" alt="<?= $vid->titulo ?>" class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute inset-0 bg-dark bg-opacity-40 d-flex align-items-center justify-content-center transition-all group-hover:bg-opacity-20" style="top:0; left:0; width:100%; height:100%;">
                                    <div class="bg-primary-red text-white p-3 rounded-full d-flex align-items-center justify-content-center tactical-glow" style="width: 58px; height: 58px; border-radius: 50%;">
                                        <span class="material-symbols-outlined" style="font-size: 2rem; font-variation-settings: 'FILL' 1;">play_arrow</span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-white font-display fw-bold mb-0" style="font-size: 1.1rem; line-height: 1.3;"><?= $vid->titulo ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Video Play Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-titanium-grey border-secondary border-opacity-20 text-white rounded">
            <div class="modal-header border-secondary border-opacity-10 py-2">
                <h5 class="modal-title font-display fw-bold text-sm" id="videoModalLabel">Vídeo de Entrenamiento</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btnCloseVideoModal"></button>
            </div>
            <div class="modal-body p-0 bg-black">
                <div class="ratio ratio-16x9">
                    <iframe id="videoIframe" src="" title="Reproductor de Video" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const videoModal = document.getElementById('videoModal');
    const iframe = document.getElementById('videoIframe');

    // Cargar video al abrir modal
    videoModal.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const videoId = trigger.getAttribute('data-video-id');
        const videoTitle = trigger.getAttribute('data-video-title');

        document.getElementById('videoModalLabel').innerText = videoTitle;
        iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
    });

    // Detener video al cerrar modal (limpiar src)
    videoModal.addEventListener('hide.bs.modal', function () {
        iframe.src = "";
    });
});
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
