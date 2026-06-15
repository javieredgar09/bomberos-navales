<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- ═══════════════════════════════════════════
     PAGE HEADER — Validar Certificado / DNI
     ═══════════════════════════════════════════ -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/Bombero_táctico_profesional_ca.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>

    <div class="container px-3 px-md-5 py-4 text-center print-exclude">
        <span class="section-label">— Control de Acreditaciones</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Validar Certificado</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Verifique al instante la autenticidad y vigencia de las acreditaciones del personal capacitado por los Bomberos Navales.
        </p>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     VALIDATION FORM
     ═══════════════════════════════════════════ -->
<section class="py-5 my-4 scroll-reveal">
    <div class="container px-3 px-md-5">
        <div class="row g-5 justify-content-center">
            <div class="col-lg-8">
                <!-- Search Card -->
                <div class="glass-panel p-4 p-md-5 mb-4" style="border-radius: var(--radius-lg);">
                    <h2 class="text-white font-display fw-bold mb-4 d-flex align-items-center gap-2" style="font-size: 1.4rem;">
                        <span class="material-symbols-outlined text-primary-red" style="font-size: 1.5rem;">fact_check</span>
                        <span>Validar DNI</span>
                    </h2>
                    
                    <form id="certificateQueryForm" class="row g-3 align-items-end">
                        <div class="col-md-9">
                            <label class="mono-font text-silver uppercase mb-2 d-block" style="font-size: 0.7rem; letter-spacing: 0.06em;">Ingrese DNI del Alumno</label>
                            <div class="validation-input-group">
                                <span class="material-symbols-outlined px-2" style="color: var(--text-dim); font-size: 1.2rem;">badge</span>
                                <input type="text" id="inputDni" name="dni" value="<?= isset($_GET['dni']) ? htmlspecialchars($_GET['dni']) : '' ?>" placeholder="Ej. 12345678" maxlength="15" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" id="btnSubmitQuery" class="btn-primary-red w-100 py-3 justify-content-center">
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">search</span>
                                <span>Validar</span>
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4 p-3 d-flex align-items-center gap-2" style="background: var(--navy-deep); border: 1px solid var(--navy-border); border-radius: var(--radius-md); font-size: 0.8rem;">
                        <span class="material-symbols-outlined" style="color: var(--gold); font-variation-settings: 'FILL' 1; font-size: 1.1rem;">info</span>
                        <span class="text-silver" style="opacity: 0.75;">Ingrese los 8 dígitos del DNI tal como figuran en el documento de identidad.</span>
                    </div>
                </div>

                <!-- Loader -->
                <div id="validationLoader" class="d-none text-center py-5">
                    <span class="material-symbols-outlined text-primary-red animate-spin" style="font-size: 3rem;">sync</span>
                    <p class="mono-font text-silver mt-3" style="font-size: 0.8rem; opacity: 0.5;">Consultando base de datos nacional...</p>
                </div>

                <!-- Not Found -->
                <div id="validationNotFound" class="d-none text-center py-5" style="border: 1px solid rgba(239,68,68,0.15); border-radius: var(--radius-lg); background: var(--danger-subtle);">
                    <span class="material-symbols-outlined text-primary-red mb-3" style="font-size: 3rem;">cancel</span>
                    <h4 class="text-white font-display fw-bold mb-2">Acreditación No Registrada</h4>
                    <p class="text-silver mx-auto mb-0" style="max-width: 480px; font-size: 0.9rem; opacity: 0.75;">
                        No se encontraron registros para el DNI ingresado. Revise el número de documento.
                    </p>
                </div>

                <!-- Results Container -->
                <div id="validationResults" class="d-none d-flex flex-column gap-4">
                    <div class="p-3 d-flex align-items-center justify-content-between" style="background: var(--success-subtle); border: 1px solid rgba(34,197,94,0.25); border-radius: var(--radius-md);">
                        <div class="d-flex align-items-center gap-2" style="color: var(--success); font-size: 0.85rem; font-weight: 700;">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            <span>Registros Encontrados</span>
                        </div>
                        <span class="mono-font text-silver" style="font-size: 0.7rem; opacity: 0.5;" id="resultsCount">0 Certificados</span>
                    </div>
                    <div id="certificatesResultsList" class="d-flex flex-column gap-4"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("certificateQueryForm");
    const btnSubmit = document.getElementById("btnSubmitQuery");
    const inputDni = document.getElementById("inputDni");
    const loader = document.getElementById("validationLoader");
    const notFound = document.getElementById("validationNotFound");
    const resultsContainer = document.getElementById("validationResults");
    const listContainer = document.getElementById("certificatesResultsList");
    const countLabel = document.getElementById("resultsCount");

    form.addEventListener("submit", (e) => {
        e.preventDefault();
        performValidation();
    });

    // Auto-validate if DNI in URL
    if(inputDni.value.trim() !== "") {
        performValidation();
    }

    function performValidation() {
        const dni = inputDni.value.trim();
        if(!dni) return;

        resultsContainer.classList.add("d-none");
        notFound.classList.add("d-none");
        loader.classList.remove("d-none");
        btnSubmit.disabled = true;

        const formData = new FormData();
        formData.append("dni", dni);

        fetch("<?= URLROOT ?>/certificado/validar", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(res => {
            loader.classList.add("d-none");
            btnSubmit.disabled = false;

            if(res.status === 'success') {
                const certs = res.data;
                countLabel.innerText = `${certs.length} Certificado(s)`;
                listContainer.innerHTML = "";

                certs.forEach(c => {
                    const statusBadge = (c.estado === 'vigente') 
                        ? `<span class="badge-tactical badge-tactical-success"><span style="width:6px;height:6px;background:var(--success);border-radius:50%;display:inline-block;"></span>Vigente</span>` 
                        : `<span class="badge-tactical badge-tactical-error">Vencido</span>`;

                    let fechaCurso = 'Verificar con Administración';
                    if (c.fecha_curso && c.fecha_curso !== '') {
                        const dateCurso = new Date(c.fecha_curso);
                        if (!isNaN(dateCurso.getTime())) {
                            fechaCurso = dateCurso.toLocaleDateString('es-ES', { day:'numeric', month:'long', year:'numeric' });
                        } else {
                            fechaCurso = c.fecha_curso;
                        }
                    }

                    let fechaVigencia = 'Vigente permanentemente';
                    if (c.fecha_vigencia && c.fecha_vigencia !== '') {
                        const dateVigencia = new Date(c.fecha_vigencia);
                        if (!isNaN(dateVigencia.getTime())) {
                            fechaVigencia = dateVigencia.toLocaleDateString('es-ES', { day:'numeric', month:'long', year:'numeric' });
                        } else {
                            fechaVigencia = c.fecha_vigencia;
                        }
                    }

                    const certEl = document.createElement("div");
                    certEl.className = "cert-result-card";
                    certEl.innerHTML = `
                        <div class="constancia-digital-card position-relative p-4 p-md-5 my-2" id="cert-card-${c.id}">
                            <!-- Header -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-4 mb-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= URLROOT ?>/images/LOGO-01.png" alt="Logo BNP" style="height: 45px; width: auto;">
                                    <div>
                                        <span class="text-muted fw-bold d-block" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em;">Bomberos Navales del Perú</span>
                                        <h4 class="font-display fw-bold m-0 uppercase" style="font-size: 1.05rem; color: #0f172a;">Constancia de Acreditación Digital</h4>
                                    </div>
                                </div>
                                <div class="print-exclude d-flex gap-2 mt-3 mt-md-0">
                                    <button onclick="printCertificate('cert-card-${c.id}')" class="btn-outline-red" style="padding: 0.5rem 1rem; font-size: 0.75rem;">
                                        <span class="material-symbols-outlined" style="font-size: 1rem;">print</span>
                                        <span>Imprimir</span>
                                    </button>
                                    ${c.pdf ? `
                                        <a href="<?= URLROOT ?>/public/${c.pdf}" target="_blank" class="btn-primary-red" style="padding: 0.5rem 1rem; font-size: 0.75rem;">
                                            <span class="material-symbols-outlined" style="font-size: 1rem;">download</span>
                                            <span>Descargar</span>
                                        </a>
                                    ` : ''}
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="row g-4 text-start">
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Código de Registro</span>
                                        <span class="fw-bold font-mono" style="font-size: 1.05rem; color: #1e293b;">${c.codigo}</span>
                                    </div>
                                    <div class="mb-4">
                                        <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Alumno Acreditado</span>
                                        <span class="font-display fw-bold" style="font-size: 1.4rem; color: #0f172a;">${c.nombres}</span>
                                    </div>
                                    <div class="mb-4">
                                        <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Curso Especializado</span>
                                        <span class="font-display fw-bold" style="font-size: 1.25rem; color: #C62828;">${c.curso}</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Empresa</span>
                                            <span class="fw-semibold" style="color: #1e293b;">${c.empresa || 'Particular'}</span>
                                        </div>
                                        <div class="col-6">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Horas Académicas</span>
                                            <span class="fw-semibold" style="color: #1e293b;">${c.horas_academicas || '0'} horas</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 border-start ps-md-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="mb-3">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Estado</span>
                                            ${statusBadge}
                                        </div>
                                        <div class="mb-3">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Calificación</span>
                                            <span class="fw-bold font-mono" style="font-size: 1.15rem; color: #0f172a;">${c.nota_final || 'APR'} / 20</span>
                                        </div>
                                        <div class="mb-3">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Fecha de Emisión</span>
                                            <span class="fw-semibold" style="color: #1e293b;">${fechaCurso}</span>
                                        </div>
                                        <div class="mb-3">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em;">Vencimiento</span>
                                            <span class="fw-semibold" style="color: #1e293b;">${fechaVigencia}</span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end mt-3">
                                        <div class="constancia-seal">
                                            <span class="material-symbols-outlined mb-1" style="font-size: 1.3rem; font-variation-settings: 'FILL' 1; color: var(--gold);">workspace_premium</span>
                                            <span>BNP Academy<br>Oficial</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    listContainer.appendChild(certEl);
                });

                resultsContainer.classList.remove("d-none");

                if (typeof gsap !== 'undefined') {
                    gsap.from(".cert-result-card", {
                        y: 30, opacity: 0, duration: 0.6, stagger: 0.12, ease: "power3.out"
                    });
                }
            } else {
                notFound.classList.remove("d-none");
            }
        })
        .catch(err => {
            loader.classList.add("d-none");
            btnSubmit.disabled = false;
            console.error("Error al validar certificado:", err);
            
            Swal.fire({
                icon: 'error',
                title: 'Error de Red',
                text: 'No se pudo conectar con la base de datos.',
                background: '#131B2E',
                color: '#F8FAFC',
                confirmButtonColor: '#C62828'
            });
        });
    }
});

function printCertificate(elId) {
    const card = document.getElementById(elId);
    card.classList.add("print-target");
    document.querySelectorAll("header, footer, section").forEach(el => {
        if (!el.contains(card)) el.classList.add("print-exclude");
    });
    window.print();
    card.classList.remove("print-target");
    document.querySelectorAll("header, footer, section").forEach(el => {
        el.classList.remove("print-exclude");
    });
}
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
