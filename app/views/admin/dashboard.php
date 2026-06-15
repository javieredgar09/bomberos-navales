<?php require APPROOT . '/views/layouts/admin_header.php'; ?>

<!-- KPIs Grid -->
<div class="row g-4 mb-5">
    <div class="col-6 col-xl-3">
        <div class="titanium-card p-4 d-flex align-items-center justify-content-between bg-opacity-40">
            <div>
                <span class="mono-font text-silver opacity-50 d-block" style="font-size: 0.65rem; letter-spacing: 0.1em;">CURSOS EN CATÁLOGO</span>
                <span class="font-display fw-extrabold text-primary-red" style="font-size: 2rem; line-height: 1.1;"><?= $data['total_cursos'] ?></span>
            </div>
            <span class="material-symbols-outlined text-primary-red" style="font-size: 2.5rem;">school</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="titanium-card p-4 d-flex align-items-center justify-content-between bg-opacity-40">
            <div>
                <span class="mono-font text-silver opacity-50 d-block" style="font-size: 0.65rem; letter-spacing: 0.1em;">CERTIFICADOS EMITIDOS</span>
                <span class="font-display fw-extrabold text-primary-red" style="font-size: 2rem; line-height: 1.1;"><?= $data['total_certificados'] ?></span>
            </div>
            <span class="material-symbols-outlined text-primary-red" style="font-size: 2.5rem;">verified</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="titanium-card p-4 d-flex align-items-center justify-content-between bg-opacity-40">
            <div>
                <span class="mono-font text-silver opacity-50 d-block" style="font-size: 0.65rem; letter-spacing: 0.1em;">MENSAJES RECIBIDOS</span>
                <span class="font-display fw-extrabold text-primary-red" style="font-size: 2rem; line-height: 1.1;"><?= $data['total_contactos'] ?></span>
            </div>
            <span class="material-symbols-outlined text-primary-red" style="font-size: 2.5rem;">mail</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="titanium-card p-4 d-flex align-items-center justify-content-between bg-opacity-40">
            <div>
                <span class="mono-font text-silver opacity-50 d-block" style="font-size: 0.65rem; letter-spacing: 0.1em;">NOTICIAS PUBLICADAS</span>
                <span class="font-display fw-extrabold text-primary-red" style="font-size: 2rem; line-height: 1.1;"><?= $data['total_noticias'] ?></span>
            </div>
            <span class="material-symbols-outlined text-primary-red" style="font-size: 2.5rem;">newspaper</span>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-5">
    <div class="col-lg-8">
        <div class="titanium-card p-4 h-100 bg-opacity-45">
            <h4 class="text-white font-display fw-bold mb-4" style="font-size: 0.95rem; letter-spacing: 0.05em;">CERTIFICACIONES EMITIDAS POR MES (2026)</h4>
            <div style="height: 280px; position: relative;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="titanium-card p-4 h-100 bg-opacity-45">
            <h4 class="text-white font-display fw-bold mb-4" style="font-size: 0.95rem; letter-spacing: 0.05em;">DISTRIBUCIÓN DE CURSOS POR CATEGORÍA</h4>
            <div style="height: 280px; position: relative;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Logs Table -->
<div class="titanium-card p-4 bg-opacity-40 mb-5">
    <h4 class="text-white font-display fw-bold mb-4" style="font-size: 0.95rem; letter-spacing: 0.05em;">ACTIVIDAD RECIENTE DEL SISTEMA (LOGS)</h4>
    <div class="table-responsive">
        <table class="table table-tactical table-bordered border-secondary border-opacity-10 align-middle">
            <thead>
                <tr>
                    <th>FECHA</th>
                    <th>EVENTO / EVENT DETAIL</th>
                    <th>TIPO</th>
                    <th>IP</th>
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
                        <td class="text-silver opacity-75"><?= date('d/m/Y H:i:s', strtotime($log->fecha)) ?></td>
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

<script>
document.addEventListener("DOMContentLoaded", () => {
    // 1. Gráfico Mensual (Bar Chart)
    const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctxMonthly, {
        type: 'bar',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
            datasets: [{
                label: 'Certificados',
                data: [12, 18, 14, 25, 30, 28],
                backgroundColor: 'rgba(229, 28, 35, 0.45)',
                borderColor: '#e51c23',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(15, 23, 42, 0.05)' },
                    ticks: { color: '#64748b' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#64748b' }
                }
            }
        }
    });

    // 2. Gráfico Categorías (Pie Chart)
    const ctxCategory = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCategory, {
        type: 'doughnut',
        data: {
            labels: ['Incendios', 'Rescate', 'HAZMAT', 'Marítimo', 'Auxilios'],
            datasets: [{
                data: [35, 25, 15, 15, 10],
                backgroundColor: ['#E51C23', '#B31317', '#FF4D53', '#94A3B8', '#CBD5E1'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#64748b', boxWidth: 12, font: { family: 'Hanken Grotesk' } }
                }
            }
        }
    });
});
</script>

<?php require APPROOT . '/views/layouts/admin_footer.php'; ?>
