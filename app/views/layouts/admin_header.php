<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? $data['title'] . ' | Admin Command' : 'Admin Panel' ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Hanken+Grotesk:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="<?= URLROOT ?>/css/style.css">
    <!-- Dedicated Admin Clean Styles -->
    <link rel="stylesheet" href="<?= URLROOT ?>/css/admin.css">

    <!-- CDNs de Dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
</head>
<body class="admin-body overflow-x-hidden">

<?php 
$active = $data['activePage'] ?? 'admin_dashboard'; 
?>

<!-- Top bar -->
<div class="flex-shrink-0 admin-top-bar d-flex justify-content-between align-items-center px-4" style="height: 64px;">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-danger text-white p-2 d-flex align-items-center justify-content-center" style="border-radius: 4px; width: 34px; height: 34px; box-shadow: 0 0 10px rgba(229, 28, 35, 0.2);">
            <span class="material-symbols-outlined text-white" style="font-size: 1.15rem; font-variation-settings: 'FILL' 1;">shield</span>
        </div>
        <div>
            <div class="font-display fw-bold text-dark text-uppercase" style="font-size: 0.85rem; letter-spacing: 0.05em; line-height: 1.1;">Panel de Control</div>
            <div class="mono-font text-primary-red" style="font-size: 0.65rem; letter-spacing: 0.05em; line-height: 1;">BOMBEROS NAVALES — v2026.1</div>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="d-none d-md-flex align-items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success" style="width: 8px; height: 8px; display: inline-block;"></span>
            <span class="text-secondary" style="font-size: 0.8rem;"><?= $_SESSION['user_correo'] ?></span>
        </div>
        <a href="<?= URLROOT ?>" class="btn-tactical-outline d-flex align-items-center gap-2 py-1.5 px-3" style="font-size: 0.75rem;">
            <span class="material-symbols-outlined" style="font-size: 1rem;">visibility</span>
            <span>Ver Portal</span>
        </a>
        <a href="<?= URLROOT ?>/campus/logout" class="btn-tactical-primary d-flex align-items-center gap-2 py-1.5 px-3" style="font-size: 0.75rem;">
            <span class="material-symbols-outlined" style="font-size: 1rem;">logout</span>
            <span>Salir</span>
        </a>
    </div>
</div>

<div class="container-fluid p-0">
    <div class="d-flex">
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar d-flex flex-column" style="width: 250px; flex-shrink: 0; min-height: calc(100vh - 64px);">
            <nav class="nav flex-column py-3 gap-1 flex-grow-1">
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_dashboard' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/dashboard">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_cursos' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/cursos">
                    <span class="material-symbols-outlined">school</span>
                    <span>Cursos</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_categorias' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/categorias">
                    <span class="material-symbols-outlined">category</span>
                    <span>Categorías</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_certificados' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/certificados">
                    <span class="material-symbols-outlined">verified</span>
                    <span>Certificados</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_firmas' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/firmas">
                    <span class="material-symbols-outlined">draw</span>
                    <span>Firmas Digitales</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_noticias' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/noticias">
                    <span class="material-symbols-outlined">newspaper</span>
                    <span>Noticias (Blog)</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_galeria' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/galeria">
                    <span class="material-symbols-outlined">image</span>
                    <span>Galería (Fotos)</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_videos' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/videos">
                    <span class="material-symbols-outlined">video_library</span>
                    <span>Videos</span>
                </a>
                <a class="nav-link d-flex align-items-center gap-3 <?= $active === 'admin_logs' ? 'active' : '' ?>" href="<?= URLROOT ?>/admin/logs">
                    <span class="material-symbols-outlined">history</span>
                    <span>Bitácora (Logs)</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-grow-1 p-4 p-md-5" style="max-height: calc(100vh - 64px); overflow-y: auto;">
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb m-0" style="font-size: 0.82rem;">
                    <li class="breadcrumb-item"><a href="<?= URLROOT ?>/admin/dashboard">Administración</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Panel' ?></li>
                </ol>
            </nav>
