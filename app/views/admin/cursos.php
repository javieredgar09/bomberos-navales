<?php require APPROOT . '/views/layouts/admin_header.php'; ?>

<div class="row g-4">
    <!-- Left: List -->
    <div class="col-lg-12">
        <div class="titanium-card p-4 bg-opacity-40">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-white font-display fw-bold m-0" style="font-size: 1rem;">CURSOS REGISTRADOS</h4>
                <button type="button" class="btn btn-tactical-primary py-2 px-3 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#cursoModal">
                    <span class="material-symbols-outlined" style="font-size: 1.15rem;">add</span>
                    <span>Registrar Curso</span>
                </button>
            </div>
            <!-- Panel de Filtros Tácticos -->
            <div class="p-3 mb-4 rounded bg-dark bg-opacity-30 border border-secondary border-opacity-10">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase mb-1 d-block" style="font-size: 0.7rem; letter-spacing: 0.05em; color: #94a3b8;">Filtrar por Categoría</label>
                        <select id="filterCategoria" class="form-select form-tactical-control">
                            <option value="">-- Todas las Categorías --</option>
                            <?php foreach ($data['categorias'] as $cat): ?>
                                <option value="<?= htmlspecialchars($cat->nombre) ?>"><?= htmlspecialchars($cat->nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase mb-1 d-block" style="font-size: 0.7rem; letter-spacing: 0.05em; color: #94a3b8;">Buscar Curso</label>
                        <div class="position-relative">
                            <input type="text" id="filterSearch" placeholder="Escriba código o título del curso..." class="form-control form-tactical-control">
                            <span class="material-symbols-outlined position-absolute end-0 top-50 translate-middle-y me-3 text-silver opacity-40" style="font-size: 1.1rem;">search</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle" data-custom-dt="true">
                    <thead>
                        <tr>
                            <th>CÓDIGO</th>
                            <th>TÍTULO</th>
                            <th>CATEGORÍA</th>
                            <th>DURACIÓN</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['cursos'] as $c): ?>
                            <tr>
                                <td class="mono-font text-primary-red fw-bold"><?= $c->code ?></td>
                                <td class="text-white fw-semibold"><?= htmlspecialchars($c->titulo) ?></td>
                                <td class="text-silver fw-semibold"><?= htmlspecialchars($c->categoria_nombre ?: 'Sin Categoría') ?></td>
                                <td class="text-silver"><?= $c->duracion ?> hrs</td>
                                <td>
                                    <span class="badge-tactical <?= $c->estado === 'activo' ? 'badge-tactical-success' : 'badge-tactical-error' ?>">
                                        <?= strtoupper($c->estado) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= URLROOT ?>/admin/cursos/edit/<?= $c->id ?>" class="btn btn-sm btn-tactical-outline py-1 px-2 d-flex align-items-center justify-content-center">
                                            <span class="material-symbols-outlined" style="font-size: 0.95rem;">edit</span>
                                        </a>
                                        <button onclick="confirmDelete(<?= $c->id ?>)" class="btn btn-sm btn-tactical-primary bg-danger py-1 px-2 d-flex align-items-center justify-content-center">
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
<div class="modal fade" id="cursoModal" tabindex="-1" aria-labelledby="cursoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
            <?php 
            $isEditing = !is_null($data['editing_id']);
            $formAction = $isEditing ? URLROOT . '/admin/cursos/edit/' . $data['editing_id'] : URLROOT . '/admin/cursos/add';
            $cEdit = $data['curso_editing'];
            ?>
            <div class="modal-header admin-top-bar d-flex justify-content-between align-items-center py-3 px-4">
                <h5 class="modal-title font-display fw-bold text-dark" id="cursoModalLabel">
                    <?= $isEditing ? 'EDITAR CURSO: ' . $cEdit->code : 'REGISTRAR NUEVO CURSO' ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Código Institucional *</label>
                        <input type="text" name="code" value="<?= $isEditing ? $cEdit->code : '' ?>" placeholder="BEE-03" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Duración (Horas) *</label>
                        <input type="number" name="duracion" value="<?= $isEditing ? $cEdit->duracion : '' ?>" placeholder="40" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Título del Curso *</label>
                        <input type="text" name="titulo" value="<?= $isEditing ? htmlspecialchars($cEdit->titulo) : '' ?>" placeholder="Ej. Lucha Contra Incendios" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Categoría Principal *</label>
                        <select name="categoria_id" class="form-select form-tactical-control mt-1" required>
                            <option value="">Seleccione Categoría...</option>
                            <?php foreach ($data['categorias'] as $cat): ?>
                                <option value="<?= $cat->id ?>" <?= ($isEditing && $cEdit->categoria_id == $cat->id) ? 'selected' : '' ?>><?= $cat->nombre ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Instructor / Tutor</label>
                        <input type="text" name="tutor_name" value="<?= $isEditing ? htmlspecialchars($cEdit->tutor_name) : '' ?>" placeholder="Ej. Tnte. Coronel J. Castro" class="form-control form-tactical-control mt-1">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Imagen de Portada</label>
                        <input type="file" name="imagen" class="form-control form-tactical-control mt-1" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Video Demostrativo (.mp4)</label>
                        <input type="file" name="video" class="form-control form-tactical-control mt-1" accept="video/mp4">
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Estado del Curso</label>
                        <select name="estado" class="form-select form-tactical-control mt-1">
                            <option value="activo" <?= ($isEditing && $cEdit->estado === 'activo') ? 'selected' : '' ?>>Activo</option>
                            <option value="inactivo" <?= ($isEditing && $cEdit->estado === 'inactivo') ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs mb-1">Descripción del Curso</label>
                        <textarea name="descripcion" id="editor-ck" rows="5" class="form-control form-tactical-control" placeholder="Detalle los objetivos, módulos e instrucciones del curso..."><?= $isEditing ? htmlspecialchars($cEdit->descripcion) : '' ?></textarea>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-tactical-primary w-100 py-2.5">
                            <?= $isEditing ? 'GUARDAR CAMBIOS' : 'REGISTRAR CURSO' ?>
                        </button>
                        <?php if ($isEditing): ?>
                            <a href="<?= URLROOT ?>/admin/cursos" class="btn btn-tactical-secondary w-100 py-2.5 text-center d-flex align-items-center justify-content-center">CANCELAR</a>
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
    var myModal = new bootstrap.Modal(document.getElementById('cursoModal'));
    myModal.show();
});
</script>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: '¿Está seguro de eliminar este curso?',
        text: "Esta acción no se puede deshacer y puede afectar la integridad de las categorías asociadas.",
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
            window.location.href = "<?= URLROOT ?>/admin/cursos/delete/" + id;
        }
    });
}
</script>

<script>
$(document).ready(function() {
    // Inicializar DataTables de forma personalizada para cursos
    if ($('.table-tactical[data-custom-dt="true"]').length > 0) {
        var table = $('.table-tactical[data-custom-dt="true"]').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            pageLength: 10,
            ordering: true,
            dom: 'rtip'
        });

        // Filtrar por Categoría
        $('#filterCategoria').on('change', function() {
            var val = $(this).val();
            table.column(2).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
        });

        // Buscar Curso (Nombre o Código)
        $('#filterSearch').on('keyup change', function() {
            table.search(this.value).draw();
        });
    }
});
</script>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>
