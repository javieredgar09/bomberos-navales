<?php require APPROOT . '/views/layouts/admin_header.php'; ?>

<div class="row g-4">
    <!-- Left: List -->
    <div class="col-lg-12">
        <div class="titanium-card p-4 bg-opacity-40">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-white font-display fw-bold m-0" style="font-size: 1rem;">NOTICIAS PUBLICADAS</h4>
                <button type="button" class="btn btn-tactical-primary py-2 px-3 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#noticiaModal">
                    <span class="material-symbols-outlined" style="font-size: 1.15rem;">add</span>
                    <span>Nueva Noticia</span>
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle">
                    <thead>
                        <tr>
                            <th>FECHA</th>
                            <th>TÍTULO</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['noticias'] as $n): ?>
                            <tr>
                                <td class="mono-font text-silver"><?= date('d/m/Y', strtotime($n->fecha_publicacion)) ?></td>
                                <td class="text-white fw-semibold"><?= htmlspecialchars($n->titulo) ?></td>
                                <td>
                                    <span class="badge-tactical <?= $n->estado === 'publicado' ? 'badge-tactical-success' : 'bg-secondary text-white' ?>">
                                        <?= strtoupper($n->estado) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= URLROOT ?>/admin/noticias/edit/<?= $n->id ?>" class="btn btn-sm btn-tactical-outline py-1 px-2 d-flex align-items-center justify-content-center">
                                            <span class="material-symbols-outlined" style="font-size: 0.95rem;">edit</span>
                                        </a>
                                        <button onclick="confirmDelete(<?= $n->id ?>)" class="btn btn-sm btn-tactical-primary bg-danger py-1 px-2 d-flex align-items-center justify-content-center">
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
<div class="modal fade" id="noticiaModal" tabindex="-1" aria-labelledby="noticiaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
            <?php 
            $isEditing = !is_null($data['editing_id']);
            $formAction = $isEditing ? URLROOT . '/admin/noticias/edit/' . $data['editing_id'] : URLROOT . '/admin/noticias/add';
            $nEdit = $data['noticia_editing'];
            ?>
            <div class="modal-header admin-top-bar d-flex justify-content-between align-items-center py-3 px-4">
                <h5 class="modal-title font-display fw-bold text-dark" id="noticiaModalLabel">
                    <?= $isEditing ? 'EDITAR ARTÍCULO' : 'PUBLICAR NUEVA NOTICIA' ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Título del Artículo *</label>
                        <input type="text" name="titulo" value="<?= $isEditing ? htmlspecialchars($nEdit->titulo) : '' ?>" placeholder="Ej. Simulacro de Incendio en el Callao" class="form-control form-tactical-control mt-1" required>
                    </div>
                    
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Imagen de Portada</label>
                        <input type="file" name="imagen" class="form-control form-tactical-control mt-1" accept="image/*">
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Estado de Publicación</label>
                        <select name="estado" class="form-select form-tactical-control mt-1">
                            <option value="publicado" <?= ($isEditing && $nEdit->estado === 'publicado') ? 'selected' : '' ?>>Publicado (Visible)</option>
                            <option value="borrador" <?= ($isEditing && $nEdit->estado === 'borrador') ? 'selected' : '' ?>>Borrador (Oculto)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs mb-1">Cuerpo / Contenido del Artículo *</label>
                        <textarea name="contenido" id="editor-ck" rows="8" class="form-control form-tactical-control" placeholder="Redacte el cuerpo de la noticia aquí..."><?= $isEditing ? htmlspecialchars($nEdit->contenido) : '' ?></textarea>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-tactical-primary w-100 py-2.5">
                            <?= $isEditing ? 'GUARDAR CAMBIOS' : 'PUBLICAR ARTÍCULO' ?>
                        </button>
                        <?php if ($isEditing): ?>
                            <a href="<?= URLROOT ?>/admin/noticias" class="btn btn-tactical-secondary w-100 py-2.5 text-center d-flex align-items-center justify-content-center">CANCELAR</a>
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
    var myModal = new bootstrap.Modal(document.getElementById('noticiaModal'));
    myModal.show();
});
</script>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: '¿Está seguro de eliminar esta noticia?',
        text: "Esta acción eliminará de forma permanente el artículo del blog corporativo.",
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
            window.location.href = "<?= URLROOT ?>/admin/noticias/delete/" + id;
        }
    });
}
</script>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>
