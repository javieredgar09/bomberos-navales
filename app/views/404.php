<?php require APPROOT . '/views/layouts/header.php'; ?>

<section class="py-5 my-5">
    <div class="container px-3 px-md-5 py-5 text-center">
        <div class="display-1 font-display fw-extrabold text-primary-red mb-3">404</div>
        <span class="material-symbols-outlined text-warning mb-4" style="font-size: 4rem;">warning</span>
        <h2 class="text-white font-display fw-bold mb-3">PÁGINA NO ENCONTRADA</h2>
        <p class="text-silver opacity-75 mx-auto mb-5" style="max-w: 480px;">
            El recurso solicitado no existe o ha sido trasladado de forma permanente. Verifique el enlace de destino e intente nuevamente.
        </p>
        <a href="<?= URLROOT ?>" class="btn-tactical-primary px-5 py-3 d-inline-flex align-items-center gap-2 tactical-glow">
            <span class="material-symbols-outlined">home</span>
            <span>VOLVER AL INICIO</span>
        </a>
    </div>
</section>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
