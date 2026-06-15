<?php require APPROOT . '/views/layouts/admin_header.php'; ?>

<div class="row g-4">
    <!-- Left: List -->
    <div class="col-lg-12">
        <div class="titanium-card p-4 bg-opacity-40">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-white font-display fw-bold m-0" style="font-size: 1rem;">IMÁGENES REGISTRADAS</h4>
                <button type="button" class="btn btn-tactical-primary py-2 px-3 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#galeriaModal">
                    <span class="material-symbols-outlined" style="font-size: 1.15rem;">add</span>
                    <span>Registrar Foto</span>
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle">
                    <thead>
                        <tr>
                            <th>MINIATURA</th>
                            <th>TÍTULO</th>
                            <th>ÁLBUM</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['fotos'] as $f): ?>
                            <tr>
                                <td>
                                    <img src="<?= URLROOT ?>/images/<?= $f->imagen ?>" alt="<?= $f->titulo ?>" style="width: 60px; height: 40px; object-fit: cover; border-radius: 2px; border: 1px solid var(--border-grey);">
                                </td>
                                <td class="text-white fw-semibold"><?= htmlspecialchars($f->titulo) ?></td>
                                <td class="mono-font text-silver text-xs"><?= htmlspecialchars($f->album) ?></td>
                                <td>
                                    <span class="badge-tactical <?= $f->estado === 'activo' ? 'badge-tactical-success' : 'badge-tactical-error' ?>">
                                        <?= strtoupper($f->estado) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= URLROOT ?>/admin/galeria/edit/<?= $f->id ?>" class="btn btn-sm btn-tactical-outline py-1 px-2 d-flex align-items-center justify-content-center">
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
<div class="modal fade" id="galeriaModal" tabindex="-1" aria-labelledby="galeriaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
            <?php 
            $isEditing = !is_null($data['editing_id']);
            $formAction = $isEditing ? URLROOT . '/admin/galeria/edit/' . $data['editing_id'] : URLROOT . '/admin/galeria/add';
            $fEdit = $data['foto_editing'];
            ?>
            <div class="modal-header admin-top-bar d-flex justify-content-between align-items-center py-3 px-4">
                <h5 class="modal-title font-display fw-bold text-dark" id="galeriaModalLabel">
                    <?= $isEditing ? 'EDITAR FOTO' : 'REGISTRAR NUEVA FOTO' ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Título de la Foto *</label>
                        <input type="text" name="titulo" value="<?= $isEditing ? htmlspecialchars($fEdit->titulo) : '' ?>" placeholder="Ej. Prácticas contra incendios" class="form-control form-tactical-control mt-1" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Álbum / Categoría *</label>
                        <input type="text" name="album" value="<?= $isEditing ? htmlspecialchars($fEdit->album) : 'Entrenamientos' ?>" placeholder="Incendios, Rescate, HAZMAT..." class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Subir Archivo de Imagen <?= $isEditing ? '' : '*' ?></label>
                        <input type="file" name="imagen" class="form-control form-tactical-control mt-1" accept="image/*" <?= $isEditing ? '' : 'required' ?>>
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Estado</label>
                        <select name="estado" class="form-select form-tactical-control mt-1">
                            <option value="activo" <?= ($isEditing && $fEdit->estado === 'activo') ? 'selected' : '' ?>>Activo (Visible)</option>
                            <option value="inactivo" <?= ($isEditing && $fEdit->estado === 'inactivo') ? 'selected' : '' ?>>Inactivo (Oculto)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs mb-1">Descripción / Notas de la Maniobra</label>
                        <textarea name="descripcion" rows="4" class="form-control form-tactical-control" placeholder="Escriba detalles breves del entrenamiento o simulacro..."><?= $isEditing ? htmlspecialchars($fEdit->descripcion) : '' ?></textarea>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-tactical-primary w-100 py-2.5">
                            <?= $isEditing ? 'GUARDAR CAMBIOS' : 'SUBIR FOTO' ?>
                        </button>
                        <?php if ($isEditing): ?>
                            <a href="<?= URLROOT ?>/admin/galeria" class="btn btn-tactical-secondary w-100 py-2.5 text-center d-flex align-items-center justify-content-center">CANCELAR</a>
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
    var myModal = new bootstrap.Modal(document.getElementById('galeriaModal'));
    myModal.show();
});
</script>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: '¿Está seguro de eliminar esta fotografía?',
        text: "Esta acción eliminará de forma permanente el recurso multimedia del portal.",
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
            window.location.href = "<?= URLROOT ?>/admin/galeria/delete/" + id;
        }
    });
}
</script>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>
