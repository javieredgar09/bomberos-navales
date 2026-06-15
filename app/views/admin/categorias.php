<?php require APPROOT . '/views/layouts/admin_header.php'; ?>

<div class="row g-4">
    <!-- Left: List -->
    <div class="col-lg-12">
        <div class="titanium-card p-4 bg-opacity-40">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-white font-display fw-bold m-0" style="font-size: 1rem;">CATEGORÍAS DE CURSOS</h4>
                <button type="button" class="btn btn-tactical-primary py-2 px-3 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#categoriaModal">
                    <span class="material-symbols-outlined" style="font-size: 1.15rem;">add</span>
                    <span>Nueva Categoría</span>
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle">
                    <thead>
                        <tr>
                            <th>CÓDIGO</th>
                            <th>NOMBRE</th>
                            <th>SLUG</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['categorias'] as $cat): ?>
                            <tr>
                                <td class="mono-font text-primary-red fw-bold"><?= $cat->code ?></td>
                                <td class="text-white fw-semibold"><?= htmlspecialchars($cat->nombre) ?></td>
                                <td class="text-silver"><?= htmlspecialchars($cat->slug) ?></td>
                                <td>
                                    <span class="badge-tactical <?= $cat->estado === 'activo' ? 'badge-tactical-success' : 'badge-tactical-error' ?>">
                                        <?= strtoupper($cat->estado) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= URLROOT ?>/admin/categorias/edit/<?= $cat->id ?>" class="btn btn-sm btn-tactical-outline py-1 px-2 d-flex align-items-center justify-content-center">
                                            <span class="material-symbols-outlined" style="font-size: 0.95rem;">edit</span>
                                        </a>
                                        <button onclick="confirmDelete(<?= $cat->id ?>)" class="btn btn-sm btn-tactical-primary bg-danger py-1 px-2 d-flex align-items-center justify-content-center">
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
<div class="modal fade" id="categoriaModal" tabindex="-1" aria-labelledby="categoriaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
            <?php 
            $isEditing = !is_null($data['editing_id']);
            $formAction = $isEditing ? URLROOT . '/admin/categorias/edit/' . $data['editing_id'] : URLROOT . '/admin/categorias/add';
            $cEdit = $data['categoria_editing'];
            ?>
            <div class="modal-header admin-top-bar d-flex justify-content-between align-items-center py-3 px-4">
                <h5 class="modal-title font-display fw-bold text-dark" id="categoriaModalLabel">
                    <?= $isEditing ? 'EDITAR CATEGORÍA: ' . $cEdit->code : 'REGISTRAR NUEVA CATEGORÍA' ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-dark">
                <form action="<?= $formAction ?>" method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Código *</label>
                        <input type="text" name="code" value="<?= $isEditing ? $cEdit->code : '' ?>" placeholder="Ej. LCI" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Nombre Categoría *</label>
                        <input type="text" name="nombre" value="<?= $isEditing ? htmlspecialchars($cEdit->nombre) : '' ?>" placeholder="Ej. Lucha Contra Incendios" class="form-control form-tactical-control mt-1" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Categoría Padre (Opcional)</label>
                        <select name="parent_id" class="form-select form-tactical-control mt-1">
                            <option value="">Ninguna (Es categoría raíz)</option>
                            <?php foreach ($data['categorias'] as $parent): ?>
                                <?php if (!$isEditing || $parent->id != $data['editing_id']): ?>
                                    <option value="<?= $parent->id ?>" <?= ($isEditing && $cEdit->parent_id == $parent->id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($parent->nombre) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Estado</label>
                        <select name="estado" class="form-select form-tactical-control mt-1">
                            <option value="activo" <?= ($isEditing && $cEdit->estado === 'activo') ? 'selected' : '' ?>>Activo</option>
                            <option value="inactivo" <?= ($isEditing && $cEdit->estado === 'inactivo') ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-tactical-primary w-100 py-2.5">
                            <?= $isEditing ? 'GUARDAR CAMBIOS' : 'REGISTRAR CATEGORÍA' ?>
                        </button>
                        <?php if ($isEditing): ?>
                            <a href="<?= URLROOT ?>/admin/categorias" class="btn btn-tactical-secondary w-100 py-2.5 text-center d-flex align-items-center justify-content-center">CANCELAR</a>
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
    var myModal = new bootstrap.Modal(document.getElementById('categoriaModal'));
    myModal.show();
});
</script>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: '¿Está seguro de eliminar esta categoría?',
        text: "Esta acción eliminará la categoría y podría afectar a los cursos vinculados.",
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
            window.location.href = "<?= URLROOT ?>/admin/categorias/delete/" + id;
        }
    });
}
</script>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>
