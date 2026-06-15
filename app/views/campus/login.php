<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Content Section -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5 py-4">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <!-- Login Terminal Card -->
                <div class="titanium-card p-4 p-md-5 glass-panel border border-secondary border-opacity-30">
                    
                    <!-- Top header symbol -->
                    <div class="text-center mb-4">
                        <div class="bg-primary-red text-white p-3 d-inline-flex align-items-center justify-content-center mb-3 tactical-glow" style="width: 60px; height: 60px; border-radius: 4px;">
                            <span class="material-symbols-outlined" style="font-size: 2rem; font-variation-settings: 'FILL' 1;">terminal</span>
                        </div>
                        <h2 class="text-white font-display fw-bold mb-1" style="font-size: 1.4rem;">NAV-FIRE COMMAND</h2>
                        <span class="mono-font text-primary-red" style="font-size: 0.65rem; letter-spacing: 0.15em;">CONEXIÓN DE ACCESO SEGURO</span>
                    </div>

                    <?php if (!empty($data['error'])): ?>
                        <div class="alert alert-danger border-danger border-opacity-20 bg-danger bg-opacity-5 text-danger d-flex align-items-center gap-2 p-3" style="border-radius: 4px; font-size: 0.85rem;">
                            <span class="material-symbols-outlined" style="font-size: 1.25rem;">error</span>
                            <span><?= $data['error'] ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="<?= URLROOT ?>/campus/login" method="POST" class="row g-3">
                        <div class="col-12">
                            <label class="mono-font text-silver uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Correo Institucional</label>
                            <div class="d-flex align-items-center gap-2 p-2 bg-carbon-black border border-secondary border-opacity-35 rounded mt-1" style="border-radius: 4px;">
                                <span class="material-symbols-outlined text-silver opacity-40 px-2" style="font-size: 1.15rem;">mail</span>
                                <input type="email" name="correo" placeholder="cadete@bnav.edu.pe" class="form-control bg-transparent border-0 text-white font-mono p-1" style="font-size: 0.85rem; outline: none; box-shadow: none;" required>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="mono-font text-silver uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Contraseña de Seguridad</label>
                            </div>
                            <div class="d-flex align-items-center gap-2 p-2 bg-carbon-black border border-secondary border-opacity-35 rounded mt-1" style="border-radius: 4px;">
                                <span class="material-symbols-outlined text-silver opacity-40 px-2" style="font-size: 1.15rem;">lock</span>
                                <input type="password" name="password" placeholder="••••••••••••" class="form-control bg-transparent border-0 text-white font-mono p-1" style="font-size: 0.85rem; outline: none; box-shadow: none;" required>
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-tactical-primary w-100 py-3 d-flex align-items-center justify-content-center gap-2 tactical-glow">
                                <span class="material-symbols-outlined">key</span>
                                <span>VERIFICAR Y ENTRAR</span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-10 text-center" style="font-size: 0.75rem;">
                        <span class="text-silver opacity-50">Demo: correo: </span>
                        <span class="mono-font text-primary-red">cadete@bnav.edu.pe</span>
                        <span class="text-silver opacity-50"> y clave: </span>
                        <span class="mono-font text-primary-red">admin123</span>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
