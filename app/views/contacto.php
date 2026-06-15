<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/Bombero_táctico_profesional_ca.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4 text-center">
        <span class="section-label">— Comunicación Oficial</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Contacto</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Póngase en contacto con nuestra Comandancia para cotizar capacitaciones a medida, consultorías o soporte técnico.
        </p>
    </div>
</section>

<!-- Form Section -->
<section class="py-5 my-5 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-5 align-items-center">
            <!-- Left Info -->
            <div class="col-lg-5">
                <span class="mono-font text-primary-red uppercase" style="font-size: 0.7rem; letter-spacing: 0.15em;">— ATENCIÓN CORPORATIVA</span>
                <h2 class="text-white font-display fw-extrabold uppercase mt-2 mb-4" style="font-size: 2rem;">¿CÓMO PODEMOS AYUDARLE?</h2>
                <p class="text-silver opacity-75 mb-4">
                    Nuestras capacitaciones se diseñan de manera modular y personalizada de acuerdo a las características específicas de su industria (minas, puertos, almacenes químicos, etc.).
                </p>
                <div class="d-flex flex-column gap-3 text-silver">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-titanium-grey p-2 border border-secondary border-opacity-20 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 4px;">
                            <span class="material-symbols-outlined text-primary-red">mail</span>
                        </div>
                        <div>
                            <span class="d-block text-white fw-bold">Correo Principal</span>
                            <span class="opacity-75">contacto@bomberosnavales.edu.pe</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-titanium-grey p-2 border border-secondary border-opacity-20 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 4px;">
                            <span class="material-symbols-outlined text-primary-red">phone</span>
                        </div>
                        <div>
                            <span class="d-block text-white fw-bold">Línea Telefónica</span>
                            <span class="opacity-75">+51 987 654 321</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-titanium-grey p-2 border border-secondary border-opacity-20 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 4px;">
                            <span class="material-symbols-outlined text-primary-red">location_on</span>
                        </div>
                        <div>
                            <span class="d-block text-white fw-bold">Ubicación Escuela</span>
                            <span class="opacity-75">Av. Almirante Grau, Callao, Perú</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form -->
            <div class="col-lg-7">
                <div class="titanium-card p-4 p-md-5 glass-panel">
                    <form id="contactoFormPage" class="row g-3">
                        <div class="col-md-6">
                            <label class="mono-font text-silver uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Nombre Completo *</label>
                            <input type="text" name="nombre" class="form-control form-tactical-control mt-1" placeholder="Ej. Carlos Mendoza" required>
                        </div>
                        <div class="col-md-6">
                            <label class="mono-font text-silver uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Correo Electrónico *</label>
                            <input type="email" name="correo" class="form-control form-tactical-control mt-1" placeholder="carlos@empresa.com" required>
                        </div>
                        <div class="col-12">
                            <label class="mono-font text-silver uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Número de Teléfono</label>
                            <input type="text" name="telefono" class="form-control form-tactical-control mt-1" placeholder="Ej. 987654321">
                        </div>
                        <div class="col-12">
                            <label class="mono-font text-silver uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Mensaje de Consulta *</label>
                            <textarea name="mensaje" rows="4" class="form-control form-tactical-control mt-1" placeholder="Detalle los requerimientos de formación de su corporación..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" id="btnSubmitContactoPage" class="btn-tactical-primary w-100 py-3 d-flex align-items-center justify-content-center gap-2 tactical-glow">
                                <span class="material-symbols-outlined">send</span>
                                <span>ENVIAR MENSAJE</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contactoFormPage");
    const btnSubmit = document.getElementById("btnSubmitContactoPage");

    if(form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault();
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span><span>Enviando...</span>';

            const formData = new FormData(form);

            fetch("<?= URLROOT ?>/contacto/enviar", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<span class="material-symbols-outlined">send</span><span>ENVIAR MENSAJE</span>';

                if(data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Mensaje Registrado',
                        text: data.message,
                        background: '#1a1a1f',
                        color: '#f5f5f5',
                        confirmButtonColor: '#e51c23'
                    });
                    form.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Validación',
                        text: data.error,
                        background: '#1a1a1f',
                        color: '#f5f5f5',
                        confirmButtonColor: '#e51c23'
                    });
                }
            })
            .catch(err => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<span class="material-symbols-outlined">send</span><span>ENVIAR MENSAJE</span>';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Hubo un error inesperado al procesar la solicitud.',
                    background: '#131B2E',
                    color: '#F8FAFC',
                    confirmButtonColor: '#C62828'
                });
            });
        });
    }
});
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
