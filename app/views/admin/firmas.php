<?php require APPROOT . '/views/layouts/admin_header.php'; ?>

<!-- Output Flash Messages here -->
<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 8px; background-color: #dcfce7; color: #166534; font-weight: 500;">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 1.25rem;">check_circle</span>
            <span><?= $_SESSION['flash_success'] ?></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 8px; background-color: #fee2e2; color: #991b1b; font-weight: 500;">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 1.25rem;">error</span>
            <span><?= $_SESSION['flash_error'] ?></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<div class="row g-4">
    <!-- Left: List -->
    <div class="col-lg-12">
        <div class="titanium-card p-4 bg-opacity-40">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-white font-display fw-bold m-0" style="font-size: 1rem;">FIRMAS DIGITALES REGISTRADAS</h4>
                <button type="button" class="btn btn-tactical-primary py-2 px-3 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#firmaModal">
                    <span class="material-symbols-outlined" style="font-size: 1.15rem;">add</span>
                    <span>Registrar Firmante</span>
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle">
                    <thead>
                        <tr>
                            <th>FIRMANTE / CARGO</th>
                            <th>TIPO ROL</th>
                            <th>VISTA PREVIA</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['firmas'] as $f): ?>
                            <tr>
                                <td>
                                    <div class="text-white fw-semibold"><?= htmlspecialchars($f->nombre) ?></div>
                                    <div class="text-silver uppercase text-xs" style="font-size: 0.72rem; color: #94a3b8;"><?= htmlspecialchars($f->cargo) ?></div>
                                </td>
                                <td>
                                    <span class="badge-tactical <?= $f->tipo === 'director' ? 'badge-tactical-success' : 'badge-tactical-warning' ?>">
                                        <?= strtoupper($f->tipo === 'director' ? 'DIRECTOR / REP' : 'INSTRUCTOR') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($f->firma_path) && file_exists(APPROOT . '/../public/' . $f->firma_path)): ?>
                                        <img src="<?= URLROOT ?>/public/<?= $f->firma_path ?>?t=<?= time() ?>" style="max-height: 50px; max-width: 150px; background: rgba(0,0,0,0.03); padding: 4px; border-radius: 4px;" alt="Firma">
                                    <?php else: ?>
                                        <span class="text-muted text-xs">Sin firma física</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= URLROOT ?>/admin/firmas/edit/<?= $f->id ?>" class="btn btn-sm btn-tactical-outline py-1 px-2 d-flex align-items-center justify-content-center">
                                            <span class="material-symbols-outlined" style="font-size: 0.95rem;">edit</span>
                                        </a>
                                        <button onclick="confirmDelete(<?= $f->id ?>)" class="btn btn-sm btn-tactical-primary bg-danger py-1 px-2 d-flex align-items-center justify-content-center">
                                            <span class="material-symbols-outlined" style="font-size: 0.95rem;">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Add/Edit Form -->
<div class="modal fade" id="firmaModal" tabindex="-1" aria-labelledby="firmaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
            <?php 
            $isEditing = !is_null($data['editing_id']);
            $formAction = $isEditing ? URLROOT . '/admin/firmas/edit/' . $data['editing_id'] : URLROOT . '/admin/firmas/add';
            $fEdit = $data['firma_editing'];
            ?>
            <div class="modal-header admin-top-bar d-flex justify-content-between align-items-center py-3 px-4">
                <h5 class="modal-title font-display fw-bold text-dark" id="firmaModalLabel">
                    <?= $isEditing ? 'EDITAR FIRMA: ' . htmlspecialchars($fEdit->nombre) : 'REGISTRAR NUEVA FIRMA DIGITAL' ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-dark">
                <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" id="firmaForm" class="row g-3">
                    <input type="hidden" name="canvas_firma" id="canvasFirmaInput">

                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Nombre Completo *</label>
                        <input type="text" name="nombre" value="<?= $isEditing ? htmlspecialchars($fEdit->nombre) : '' ?>" placeholder="Ej. Jerson García" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Cargo / Título Profesional *</label>
                        <input type="text" name="cargo" value="<?= $isEditing ? htmlspecialchars($fEdit->cargo) : '' ?>" placeholder="Ej. Director General / Instructor Acreditado" class="form-control form-tactical-control mt-1" required>
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-secondary uppercase text-xs">Rol en Certificados *</label>
                        <select name="tipo" class="form-select form-tactical-control mt-1" required>
                            <option value="instructor" <?= ($isEditing && $fEdit->tipo === 'instructor') ? 'selected' : '' ?>>Instructor / Acreditado de Empresa</option>
                            <option value="director" <?= ($isEditing && $fEdit->tipo === 'director') ? 'selected' : '' ?>>Director General / Representante Bomberos Navales</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <div class="card bg-light border border-secondary border-opacity-10 rounded-3 p-3 text-center mb-3">
                            <label class="mono-font uppercase text-xs text-secondary d-block mb-2">Dibujar Firma en Canvas</label>
                            <div class="signature-canvas-container" style="background: #ffffff; border: 1.5px dashed #cbd5e1; border-radius: 8px; width: 100%; height: 200px; position: relative;">
                                <canvas id="canvasFirma" style="position: absolute; left: 0; top: 0; width: 100%; height: 100%; cursor: crosshair;"></canvas>
                            </div>
                            <div class="d-flex justify-content-center gap-2 mt-2">
                                <button type="button" class="btn btn-sm btn-tactical-secondary" id="clearFirma">Limpiar Lienzo</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light border border-secondary border-opacity-10 rounded-3 p-3 text-center h-100 d-flex flex-column justify-content-center">
                            <label class="mono-font uppercase text-xs text-secondary d-block mb-3">O Subir Archivo Imagen PNG</label>
                            <input type="file" name="file_firma" accept="image/png" class="form-control form-tactical-control">
                            <span class="text-muted d-block mt-2" style="font-size: 0.75rem;">Suba una firma PNG con fondo transparente preferentemente.</span>
                            <?php if ($isEditing && !empty($fEdit->firma_path) && file_exists(APPROOT . '/../public/' . $fEdit->firma_path)): ?>
                                <div class="mt-3">
                                    <span class="text-success fw-semibold d-block" style="font-size: 0.8rem;">Firma actual:</span>
                                    <img src="<?= URLROOT ?>/public/<?= $fEdit->firma_path ?>?t=<?= time() ?>" style="max-height: 65px; max-width: 150px; background: rgba(0,0,0,0.05); padding: 4px; border-radius: 4px;" alt="Firma Actual">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-tactical-primary w-100 py-2.5">
                            <?= $isEditing ? 'GUARDAR CAMBIOS' : 'REGISTRAR FIRMA' ?>
                        </button>
                        <?php if ($isEditing): ?>
                            <a href="<?= URLROOT ?>/admin/firmas" class="btn btn-tactical-secondary w-100 py-2.5 text-center d-flex align-items-center justify-content-center">CANCELAR</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if ($isEditing): ?>
<script>
window.addEventListener('load', function() {
    var myModal = new bootstrap.Modal(document.getElementById('firmaModal'));
    myModal.show();
});
</script>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: '¿Está seguro de eliminar este firmante?',
        text: "Esta acción no se puede deshacer y desvinculará esta firma de los certificados emitidos.",
        icon: 'warning',
        showCancelButton: true,
        background: '#ffffff',
        color: '#1e293b',
        confirmButtonColor: '#c62828',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'ELIMINAR',
        cancelButtonText: 'CANCELAR'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "<?= URLROOT ?>/admin/firmas/delete/" + id;
        }
    });
}
</script>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>

<script>
$(document).ready(function() {
    // Canvas drawing initialization function
    function initCanvas(canvasId, clearBtnId, hiddenInputId) {
        const canvas = document.getElementById(canvasId);
        const clearBtn = document.getElementById(clearBtnId);
        if (!canvas) return null;
        
        const ctx = canvas.getContext('2d');
        
        // Adjust width & height dynamically to avoid line scaling
        canvas.width = canvas.parentElement.clientWidth;
        canvas.height = canvas.parentElement.clientHeight || 200;
        
        ctx.strokeStyle = '#0f172a'; // dark brush color
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        
        let drawing = false;
        let hasDrawn = false;
        
        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: clientX - rect.left,
                y: clientY - rect.top
            };
        }
        
        function startDrawing(e) {
            drawing = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            e.preventDefault();
        }
        
        function draw(e) {
            if (!drawing) return;
            const pos = getPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            hasDrawn = true;
            e.preventDefault();
        }
        
        function stopDrawing() {
            drawing = false;
        }
        
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        window.addEventListener('mouseup', stopDrawing);
        
        canvas.addEventListener('touchstart', startDrawing, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        window.addEventListener('touchend', stopDrawing);
        
        clearBtn.addEventListener('click', function() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasDrawn = false;
            document.getElementById(hiddenInputId).value = '';
        });
        
        return {
            canvas,
            hasDrawn: () => hasDrawn,
            getData: () => canvas.toDataURL('image/png')
        };
    }

    let signPad = null;
    const firmaModalEl = document.getElementById('firmaModal');
    if (firmaModalEl) {
        firmaModalEl.addEventListener('shown.bs.modal', function () {
            signPad = initCanvas('canvasFirma', 'clearFirma', 'canvasFirmaInput');
        });
    }

    const firmaForm = document.getElementById('firmaForm');
    if (firmaForm) {
        firmaForm.addEventListener('submit', function(e) {
            if (signPad && signPad.hasDrawn()) {
                document.getElementById('canvasFirmaInput').value = signPad.getData();
            }
        });
    }
});
</script>
