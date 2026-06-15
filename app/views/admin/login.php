<?php require APPROOT . '/views/layouts/header.php'; ?>
<link rel="stylesheet" href="<?= URLROOT ?>/css/admin.css">
<script>document.body.classList.add('admin-body');</script>

<!-- Content Section -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5 py-4">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <!-- Login Terminal Card -->
                <div class="admin-login-card p-4 p-md-5 bg-white">
                    
                    <!-- Top header symbol -->
                    <div class="text-center mb-4">
                        <div class="bg-danger text-white p-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px; border-radius: 8px;">
                            <span class="material-symbols-outlined" style="font-size: 1.8rem; font-variation-settings: 'FILL' 1;">shield</span>
                        </div>
                        <h2 class="text-dark font-display fw-bold mb-1" style="font-size: 1.35rem;">PANEL DE CONTROL</h2>
                        <span class="mono-font text-primary-red" style="font-size: 0.65rem; letter-spacing: 0.1em; text-transform: uppercase;">Acceso Administrativo</span>
                    </div>

                    <?php if (!empty($data['error'])): ?>
                        <div class="alert alert-danger border-danger border-opacity-20 bg-danger bg-opacity-5 text-danger d-flex align-items-center gap-2 p-3 mb-4" style="border-radius: 8px; font-size: 0.85rem;">
                            <span class="material-symbols-outlined" style="font-size: 1.25rem;">error</span>
                            <span><?= $data['error'] ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="<?= URLROOT ?>/admin/login" method="POST" class="row g-3">
                        <div class="col-12">
                            <label class="mono-font text-secondary uppercase mb-1" style="font-size: 0.72rem; font-weight:600; letter-spacing: 0.05em;">Usuario / Correo Electrónico</label>
                            <input type="email" name="correo" placeholder="admin@bnav.edu.pe" class="form-control form-tactical-control" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="mono-font text-secondary uppercase mb-1" style="font-size: 0.72rem; font-weight:600; letter-spacing: 0.05em;">Contraseña / Clave de Acceso</label>
                            <input type="password" name="password" placeholder="••••••••••••" class="form-control form-tactical-control" required>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-tactical-primary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">verified_user</span>
                                <span>INICIAR SESIÓN</span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-10 text-center" style="font-size: 0.78rem;">
                        <span class="text-muted">Demo: </span>
                        <span class="mono-font text-primary-red">admin@bnav.edu.pe</span>
                        <span class="text-muted"> / </span>
                        <span class="mono-font text-primary-red">admin123</span>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
