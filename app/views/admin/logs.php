<?php require APPROOT . '/views/layouts/admin_header.php'; ?>

<div class="titanium-card p-4 bg-opacity-40 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-white font-display fw-bold m-0" style="font-size: 1rem;">BITÁCORA TOTAL DE EVENTOS Y SEGURIDAD</h4>
        <span class="mono-font text-primary-red" style="font-size: 0.75rem;">AUDITORÍA DE ACCESOS Y SEGURIDAD</span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle">
            <thead>
                <tr>
                    <th>FECHA / HORA</th>
                    <th>EVENTO / EVENT DETAIL</th>
                    <th>NIVEL / TIPO</th>
                    <th>DIRECCIÓN IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['logs'] as $log): ?>
                    <?php
                    $badge = 'badge-tactical-success';
                    if ($log->tipo === 'warning') $badge = 'badge-tactical-warning';
                    if ($log->tipo === 'info') $badge = 'bg-primary text-white';
                    ?>
                    <tr>
                        <td class="text-silver opacity-75 mono-font" style="font-size: 0.8rem;"><?= date('d/m/Y H:i:s', strtotime($log->fecha)) ?></td>
                        <td class="text-white fw-semibold"><?= htmlspecialchars($log->evento) ?></td>
                        <td>
                            <span class="badge-tactical <?= $badge ?>"><?= strtoupper($log->tipo) ?></span>
                        </td>
                        <td class="mono-font text-silver opacity-75"><?= $log->ip ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>
