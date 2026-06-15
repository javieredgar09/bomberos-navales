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

<?php if (isset($_SESSION['flash_warning'])): ?>
    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 8px; background-color: #fef9c3; color: #854d0e; font-weight: 500;">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 1.25rem;">warning</span>
            <span><?= $_SESSION['flash_warning'] ?></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['flash_warning']); ?>
<?php endif; ?>

<div class="row g-4">
    <!-- Left: List -->
    <div class="col-lg-12">
        <div class="titanium-card p-4 bg-opacity-40">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <h4 class="text-white font-display fw-bold m-0" style="font-size: 1rem;">CERTIFICACIONES EMITIDAS</h4>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= URLROOT ?>/admin/firmas" class="btn btn-tactical-outline py-2 px-3 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="font-size: 1.15rem;">draw</span>
                        <span>Configurar Firmas</span>
                    </a>
                    <button type="button" class="btn btn-tactical-outline py-2 px-3 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#importarModal">
                        <span class="material-symbols-outlined" style="font-size: 1.15rem;">upload_file</span>
                        <span>Importar Participantes</span>
                    </button>
                    <button type="button" class="btn btn-tactical-primary py-2 px-3 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#certificadoModal">
                        <span class="material-symbols-outlined" style="font-size: 1.15rem;">add</span>
                        <span>Emitir Certificado</span>
                    </button>
                </div>
            </div>
            
            <!-- Panel de Filtros Tácticos -->
            <div class="p-3 mb-4 rounded bg-dark bg-opacity-30 border border-secondary border-opacity-10">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="mono-font text-silver uppercase mb-1 d-block" style="font-size: 0.7rem; letter-spacing: 0.05em; color: #94a3b8;">Filtrar por Curso</label>
                        <select id="filterCurso" class="form-select form-tactical-control">
                            <option value="">-- Todos los Cursos --</option>
                            <?php 
                            $cursosUnicos = [];
                            foreach ($data['certificados'] as $c) {
                                if (!empty($c->curso)) $cursosUnicos[trim($c->curso)] = true;
                            }
                            ksort($cursosUnicos);
                            foreach (array_keys($cursosUnicos) as $curso): 
                            ?>
                                <option value="<?= htmlspecialchars($curso) ?>"><?= htmlspecialchars($curso) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="mono-font text-silver uppercase mb-1 d-block" style="font-size: 0.7rem; letter-spacing: 0.05em; color: #94a3b8;">Filtrar por Empresa</label>
                        <select id="filterEmpresa" class="form-select form-tactical-control">
                            <option value="">-- Todas las Empresas --</option>
                            <?php 
                            $empresasUnicas = [];
                            foreach ($data['certificados'] as $c) {
                                if (!empty($c->empresa)) $empresasUnicas[trim($c->empresa)] = true;
                            }
                            ksort($empresasUnicas);
                            foreach (array_keys($empresasUnicas) as $empresa): 
                            ?>
                                <option value="<?= htmlspecialchars($empresa) ?>"><?= htmlspecialchars($empresa) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="mono-font text-silver uppercase mb-1 d-block" style="font-size: 0.7rem; letter-spacing: 0.05em; color: #94a3b8;">Buscar Participante (Nombre o DNI)</label>
                        <div class="position-relative">
                            <input type="text" id="filterSearch" placeholder="Escriba nombre o DNI..." class="form-control form-tactical-control">
                            <span class="material-symbols-outlined position-absolute end-0 top-50 translate-middle-y me-3 text-silver opacity-40" style="font-size: 1.1rem;">search</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle" data-custom-dt="true">
                    <thead>
                        <tr>
                            <th>N° CERT.</th>
                            <th>PARTICIPANTE / DNI</th>
                            <th>CURSO</th>
                            <th>EMPRESA</th>
                            <th>PDF</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['certificados'] as $c): ?>
                            <tr>
                                <td class="mono-font text-primary-red fw-bold"><?= $c->codigo ?></td>
                                <td class="text-white fw-semibold">
                                    <?= htmlspecialchars($c->nombres) ?>
                                    <span class="mono-font text-silver opacity-50 d-block" style="font-size:0.7rem;">DNI: <?= $c->dni ?></span>
                                </td>
                                <td class="text-silver"><?= htmlspecialchars($c->curso) ?></td>
                                <td class="text-silver"><?= htmlspecialchars($c->empresa ?: 'Particular') ?></td>
                                <td>
                                    <?php if (!empty($c->pdf)): ?>
                                        <a href="<?= URLROOT ?>/public/<?= $c->pdf ?>" target="_blank" class="btn btn-sm btn-tactical-outline py-1 px-2 d-inline-flex align-items-center gap-1">
                                            <span class="material-symbols-outlined text-danger" style="font-size: 1rem;">picture_as_pdf</span>
                                            <span style="font-size: 0.72rem;">Descargar</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 0.75rem;">Sin PDF</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge-tactical <?= $c->estado === 'vigente' ? 'badge-tactical-success' : 'badge-tactical-error' ?>">
                                        <?= strtoupper($c->estado) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= URLROOT ?>/admin/certificados/edit/<?= $c->id ?>" class="btn btn-sm btn-tactical-outline py-1 px-2 d-flex align-items-center justify-content-center">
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
<div class="modal fade" id="certificadoModal" tabindex="-1" aria-labelledby="certificadoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
            <?php 
            $isEditing = !is_null($data['editing_id']);
            $formAction = $isEditing ? URLROOT . '/admin/certificados/edit/' . $data['editing_id'] : URLROOT . '/admin/certificados/add';
            $cEdit = $data['cert_editing'];
            ?>
            <div class="modal-header admin-top-bar d-flex justify-content-between align-items-center py-3 px-4">
                <h5 class="modal-title font-display fw-bold text-dark" id="certificadoModalLabel">
                    <?= $isEditing ? 'EDITAR CERTIFICADO: ' . $cEdit->codigo : 'EMITIR NUEVA ACREDITACIÓN' ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Código Registro *</label>
                        <input type="text" name="codigo" value="<?= $isEditing ? $cEdit->codigo : 'BNP-' . date('Y') . '-' . rand(10000, 99999) ?>" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">DNI del Alumno *</label>
                        <input type="text" name="dni" value="<?= $isEditing ? $cEdit->dni : '' ?>" placeholder="Ej. 12345678" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Nombres Completos *</label>
                        <input type="text" name="nombres" value="<?= $isEditing ? htmlspecialchars($cEdit->nombres) : '' ?>" placeholder="Nombres del Acreditado" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Empresa Cliente *</label>
                        <input type="text" name="empresa" value="<?= $isEditing ? htmlspecialchars($cEdit->empresa) : '' ?>" placeholder="Ej. Petroperú S.A." class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Curso Dictado *</label>
                        <select name="curso" class="form-select form-tactical-control mt-1" required>
                            <option value="">-- Seleccione un Curso --</option>
                            <?php foreach ($data['cursos'] as $cursoObj): ?>
                                <option value="<?= htmlspecialchars($cursoObj->titulo) ?>" <?= ($isEditing && $cEdit->curso === $cursoObj->titulo) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cursoObj->titulo) ?>
                                </option>
                            <?php endforeach; ?>
                            <?php 
                            $foundActive = false;
                            foreach ($data['cursos'] as $cursoObj) {
                                if ($isEditing && $cEdit->curso === $cursoObj->titulo) {
                                    $foundActive = true;
                                }
                            }
                            if ($isEditing && !$foundActive && !empty($cEdit->curso)): ?>
                                <option value="<?= htmlspecialchars($cEdit->curso) ?>" selected>
                                    <?= htmlspecialchars($cEdit->curso) ?> (Inactivo/No listado)
                                </option>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="mono-font text-silver uppercase text-xs">Nota Teórica</label>
                        <input type="number" step="0.01" name="nota_teorica" value="<?= $isEditing ? $cEdit->nota_teorica : '' ?>" placeholder="18.00" class="form-control form-tactical-control mt-1">
                    </div>
                    <div class="col-md-4">
                        <label class="mono-font text-silver uppercase text-xs">Nota Práctica</label>
                        <input type="number" step="0.01" name="nota_practica" value="<?= $isEditing ? $cEdit->nota_practica : '' ?>" placeholder="19.00" class="form-control form-tactical-control mt-1">
                    </div>
                    <div class="col-md-4">
                        <label class="mono-font text-silver uppercase text-xs">Nota Final *</label>
                        <input type="number" step="0.01" name="nota_final" value="<?= $isEditing ? $cEdit->nota_final : '' ?>" placeholder="18.50" class="form-control form-tactical-control mt-1" required>
                    </div>

                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Horas Académicas *</label>
                        <input type="number" name="horas_academicas" value="<?= $isEditing ? $cEdit->horas_academicas : '' ?>" placeholder="40" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs" style="color: #94a3b8;">Documento de Acreditación PDF</label>
                        <input type="text" class="form-control form-tactical-control mt-1" value="Se generará automáticamente al guardar" disabled style="opacity: 0.6; cursor: not-allowed; background: #f1f5f9; color: #475569;">
                    </div>

                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Fecha del Curso *</label>
                        <input type="date" name="fecha_curso" value="<?= $isEditing ? $cEdit->fecha_curso : '' ?>" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Vencimiento Acreditación *</label>
                        <input type="date" name="fecha_vigencia" value="<?= $isEditing ? $cEdit->fecha_vigencia : '' ?>" class="form-control form-tactical-control mt-1" required>
                    </div>

                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Firma General / Representante *</label>
                        <select name="firma_director_id" class="form-select form-tactical-control mt-1" required>
                            <option value="">-- Seleccione un Firmante --</option>
                            <?php foreach ($data['directores'] as $d): ?>
                                <option value="<?= $d->id ?>" <?= ($isEditing && $cEdit->firma_director_id == $d->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($d->nombre) ?> (<?= htmlspecialchars($d->cargo) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-silver uppercase text-xs">Firma del Instructor / Tutor *</label>
                        <select name="firma_instructor_id" class="form-select form-tactical-control mt-1" required>
                            <option value="">-- Seleccione un Firmante --</option>
                            <?php foreach ($data['instructores'] as $inst): ?>
                                <option value="<?= $inst->id ?>" <?= ($isEditing && $cEdit->firma_instructor_id == $inst->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($inst->nombre) ?> (<?= htmlspecialchars($inst->cargo) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-silver uppercase text-xs">Estado Acreditación</label>
                        <select name="estado" class="form-select form-tactical-control mt-1">
                            <option value="vigente" <?= ($isEditing && $cEdit->estado === 'vigente') ? 'selected' : '' ?>>Vigente</option>
                            <option value="vencido" <?= ($isEditing && $cEdit->estado === 'vencido') ? 'selected' : '' ?>>Vencido</option>
                            <option value="anulado" <?= ($isEditing && $cEdit->estado === 'anulado') ? 'selected' : '' ?>>Anulado / De baja</option>
                        </select>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-tactical-primary w-100 py-2.5">
                            <?= $isEditing ? 'GUARDAR CAMBIOS' : 'EMITIR ACREDITACIÓN' ?>
                        </button>
                        <?php if ($isEditing): ?>
                            <a href="<?= URLROOT ?>/admin/certificados" class="btn btn-tactical-secondary w-100 py-2.5 text-center d-flex align-items-center justify-content-center">CANCELAR</a>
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
    var myModal = new bootstrap.Modal(document.getElementById('certificadoModal'));
    myModal.show();
});
</script>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: '¿Está seguro de anular/eliminar esta certificación?',
        text: "Esta acción no se puede deshacer y eliminará permanentemente la acreditación del alumno de las consultas públicas.",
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
            window.location.href = "<?= URLROOT ?>/admin/certificados/delete/" + id;
        }
    });
}
</script>

<!-- Firmas Modal removed since signatures management is handled via the new admin/firmas CRUD view -->

<!-- Modal for Mass CSV Import -->
<div class="modal fade" id="importarModal" tabindex="-1" aria-labelledby="importarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
            <div class="modal-header admin-top-bar d-flex justify-content-between align-items-center py-3 px-4">
                <h5 class="modal-title font-display fw-bold text-dark" id="importarModalLabel">
                    IMPORTACIÓN MASIVA DE PARTICIPANTES (CSV)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-dark">
                <form action="<?= URLROOT ?>/admin/certificados/import" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-12">
                        <label class="mono-font text-secondary uppercase text-xs">Curso al que se asocian *</label>
                        <select name="curso" class="form-select form-tactical-control mt-1" required>
                            <option value="">-- Seleccione el Curso --</option>
                            <?php foreach ($data['cursos'] as $cursoObj): ?>
                                <option value="<?= htmlspecialchars($cursoObj->titulo) ?>">
                                    <?= htmlspecialchars($cursoObj->titulo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="mono-font text-secondary uppercase text-xs">Horas Académicas por Defecto *</label>
                        <input type="number" name="horas_academicas" value="40" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="mono-font text-secondary uppercase text-xs">Fecha Curso por Defecto *</label>
                        <input type="date" name="fecha_curso" class="form-control form-tactical-control mt-1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="mono-font text-secondary uppercase text-xs">Vencimiento por Defecto *</label>
                        <input type="date" name="fecha_vigencia" class="form-control form-tactical-control mt-1" required>
                    </div>

                    <div class="col-12">
                        <label class="mono-font text-secondary uppercase text-xs">Cargar Archivo CSV *</label>
                        <input type="file" name="csv_file" accept=".csv" class="form-control form-tactical-control mt-1" required>
                    </div>

                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Firma del Director / Representante *</label>
                        <select name="firma_director_id" class="form-select form-tactical-control mt-1" required>
                            <option value="">-- Seleccione un Firmante --</option>
                            <?php foreach ($data['directores'] as $d): ?>
                                <option value="<?= $d->id ?>">
                                    <?= htmlspecialchars($d->nombre) ?> (<?= htmlspecialchars($d->cargo) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="mono-font text-secondary uppercase text-xs">Firma del Instructor / Tutor *</label>
                        <select name="firma_instructor_id" class="form-select form-tactical-control mt-1" required>
                            <option value="">-- Seleccione un Firmante --</option>
                            <?php foreach ($data['instructores'] as $inst): ?>
                                <option value="<?= $inst->id ?>">
                                    <?= htmlspecialchars($inst->nombre) ?> (<?= htmlspecialchars($inst->cargo) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <div class="alert alert-secondary bg-light border border-secondary border-opacity-10 text-dark p-3 rounded mb-0" style="font-size: 0.8rem;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="material-symbols-outlined text-danger" style="font-size: 1.2rem;">info</span>
                                <strong class="uppercase font-display" style="font-size: 0.75rem;">Estructura del Archivo CSV</strong>
                            </div>
                            <p class="mb-1">El archivo debe contener cabecera y estar separado por comas (<code>,</code>) o puntos y comas (<code>;</code>).</p>
                            <div class="bg-dark bg-opacity-5 p-2 rounded mono-font mb-2 text-muted" style="font-size: 0.7rem; overflow-x: auto;">
                                DNI; Nombres Completos; Empresa; Nota Teórica; Nota Práctica; Nota Final; [Opcional: Horas]; [Opcional: Fecha Curso]; [Opcional: Vencimiento]
                            </div>
                            <ul class="mb-0 ps-3">
                                <li><strong>Campos Obligatorios</strong>: DNI, Nombres, Empresa (dejar vacío para Particular) y Nota Final. Las demás notas son opcionales.</li>
                                <li><strong>Opcionales</strong>: Horas, Fecha Curso (AAAA-MM-DD), Vencimiento (AAAA-MM-DD). Si se omiten, se usarán los valores por defecto del formulario.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-tactical-primary w-100 py-2.5">INICIAR IMPORTACIÓN MASIVA</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>

<script>
$(document).ready(function() {
    // Inicializar DataTables de forma personalizada para certificados
    if ($('.table-tactical[data-custom-dt="true"]').length > 0) {
        var table = $('.table-tactical[data-custom-dt="true"]').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            pageLength: 10,
            ordering: true,
            dom: 'rtip' // Oculta el buscador por defecto para usar nuestros filtros premium
        });

        // Filtrar por Curso
        $('#filterCurso').on('change', function() {
            var val = $(this).val();
            // Buscar coincidencia exacta
            table.column(2).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
        });

        // Filtrar por Empresa
        $('#filterEmpresa').on('change', function() {
            var val = $(this).val();
            // Buscar coincidencia exacta
            table.column(3).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
        });

        // Buscar por DNI o Nombre (Búsqueda global responsiva)
        $('#filterSearch').on('keyup change', function() {
            table.search(this.value).draw();
        });
    }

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

    let directorSign = null;
    let instructorSign = null;

    const firmasModalEl = document.getElementById('firmasModal');
    if (firmasModalEl) {
        firmasModalEl.addEventListener('shown.bs.modal', function () {
            directorSign = initCanvas('canvasDirector', 'clearDirector', 'canvasDirectorInput');
            instructorSign = initCanvas('canvasInstructor', 'clearInstructor', 'canvasInstructorInput');
        });
    }

    const firmasForm = document.getElementById('firmasForm');
    if (firmasForm) {
        firmasForm.addEventListener('submit', function(e) {
            if (directorSign && directorSign.hasDrawn()) {
                document.getElementById('canvasDirectorInput').value = directorSign.getData();
            }
            if (instructorSign && instructorSign.hasDrawn()) {
                document.getElementById('canvasInstructorInput').value = instructorSign.getData();
            }
        });
    }
});
</script>
