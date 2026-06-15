<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/ultra-realistic-8k-cinematic-video-of-a-profession.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4 text-center">
        <span class="section-label">— Archivo Fotográfico</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Galería de Imágenes</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Registros fotográficos reales de nuestras simulaciones y entrenamientos prácticos.
        </p>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-4 justify-content-center">
            <?php foreach ($data['fotos'] as $foto): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="titanium-card p-0 position-relative overflow-hidden group cursor-pointer border-secondary border-opacity-20" style="height: 260px;" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="<?= URLROOT ?>/images/<?= $foto->imagen ?>" data-img-title="<?= $foto->titulo ?>" data-img-desc="<?= $foto->descripcion ?>">
                        <img src="<?= URLROOT ?>/images/<?= $foto->imagen ?>" alt="<?= $foto->titulo ?>" class="w-100 h-100 object-fit-cover transition-all" style="transition: transform 0.6s ease;">
                        <div class="position-absolute w-100 h-100 d-flex flex-column justify-content-end p-3" style="background: linear-gradient(to top, rgba(11,11,13,0.95), transparent); top:0; left:0; opacity: 0; transition: opacity 0.3s ease;">
                            <h4 class="text-white font-display fw-bold mb-1" style="font-size: 0.9rem;"><?= $foto->titulo ?></h4>
                            <p class="text-silver opacity-75 m-0" style="font-size: 0.75rem;"><?= $foto->album ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bootstrap Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-titanium-grey border-secondary border-opacity-20 text-white rounded">
            <div class="modal-header border-secondary border-opacity-10 py-2">
                <h5 class="modal-title font-display fw-bold text-sm" id="imageModalLabel">Detalle de Maniobra</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-carbon-black">
                <img id="modalImage" src="" alt="Vista Previa" class="img-fluid w-100 object-fit-contain" style="max-height: 580px;">
            </div>
            <div class="modal-footer border-secondary border-opacity-10 justify-content-start flex-column align-items-start">
                <h4 id="modalTitle" class="text-primary-red font-display fw-bold m-0" style="font-size: 1.1rem;"></h4>
                <p id="modalDesc" class="text-silver opacity-75 m-0 mt-1 text-start" style="font-size: 0.85rem;"></p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Hover effects JS fallback
    const galleryItems = document.querySelectorAll(".group");
    galleryItems.forEach(item => {
        item.addEventListener("mouseenter", () => {
            const overlay = item.querySelector("div");
            overlay.style.opacity = "1";
            item.querySelector("img").style.transform = "scale(1.05)";
        });
        item.addEventListener("mouseleave", () => {
            const overlay = item.querySelector("div");
            overlay.style.opacity = "0";
            item.querySelector("img").style.transform = "scale(1)";
        });
    });

    // Populate Bootstrap Modal values
    const imageModal = document.getElementById('imageModal');
    imageModal.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const imgSrc = trigger.getAttribute('data-img-src');
        const imgTitle = trigger.getAttribute('data-img-title');
        const imgDesc = trigger.getAttribute('data-img-desc');

        document.getElementById('modalImage').src = imgSrc;
        document.getElementById('modalTitle').innerText = imgTitle;
        document.getElementById('modalDesc').innerText = imgDesc || 'Registro oficial de simulación práctica.';
    });
});
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
