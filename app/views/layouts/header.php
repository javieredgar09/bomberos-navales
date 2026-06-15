<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? $data['title'] . ' | ' . SITENAME : SITENAME ?></title>
    
    <!-- Meta SEO -->
    <meta name="description" content="Centro de Entrenamiento Especializado en Emergencias, Rescate y Seguridad Industrial — Bomberos Navales del Perú. Más de 15 años formando profesionales.">
    <meta name="author" content="Bomberos Navales del Perú">
    <link rel="canonical" href="<?= URLROOT ?>">

    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    
    <!-- Google Fonts (Optimized) -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Hanken+Grotesk:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Custom Design System -->
    <link rel="stylesheet" href="<?= URLROOT ?>/css/style.css">

    <!-- Preload hero video for fast LCP -->
    <?php if (($data['activePage'] ?? '') === 'home'): ?>
    <link rel="preload" as="video" href="<?= URLROOT ?>/media_videos/ultra-realistic-8k-cinematic-video-of-a-profession.mp4">
    <?php endif; ?>
</head>
<body>

<?php $active = $data['activePage'] ?? 'home'; ?>

<!-- Premium Fixed Navbar -->
<header class="bn-navbar" id="mainHeader">
    <nav class="navbar navbar-expand-xl navbar-dark">
        <div class="container-fluid px-3 px-md-5">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= URLROOT ?>">
                <img src="<?= URLROOT ?>/images/logo-nuevo-blanco-06.png" alt="Bomberos Navales del Perú" loading="eager">
            </a>

            <!-- Mobile Toggler -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Menú de navegación">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-xl-0 gap-0 gap-xl-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= URLROOT ?>">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'nosotros' ? 'active' : '' ?>" href="<?= URLROOT ?>/nosotros">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'cursos' ? 'active' : '' ?>" href="<?= URLROOT ?>/cursos">Cursos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'certificaciones' ? 'active' : '' ?>" href="<?= URLROOT ?>/certificaciones">Certificaciones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'galeria' ? 'active' : '' ?>" href="<?= URLROOT ?>/galeria">Galería</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'videos' ? 'active' : '' ?>" href="<?= URLROOT ?>/videos">Videos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'empresas' ? 'active' : '' ?>" href="<?= URLROOT ?>/empresas">Empresas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'blog' ? 'active' : '' ?>" href="<?= URLROOT ?>/blog">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'contacto' ? 'active' : '' ?>" href="<?= URLROOT ?>/contacto">Contacto</a>
                    </li>
                </ul>
                
                <!-- CTA Actions -->
                <div class="d-flex align-items-center gap-2">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?= URLROOT ?>/campus" class="btn-outline-red d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">dashboard</span>
                            <span>Campus</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= URLROOT ?>/campus" class="nav-link d-flex align-items-center gap-1 px-2" style="font-size: 0.82rem;">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">lock</span>
                            <span>Campus</span>
                        </a>
                    <?php endif; ?>
                    <a href="<?= URLROOT ?>/certificaciones" class="btn-primary-red d-none d-xl-flex align-items-center gap-2" style="padding: 0.6rem 1.2rem; font-size: 0.78rem;">
                        <span class="material-symbols-outlined" style="font-size: 1rem; font-variation-settings: 'FILL' 1;">verified</span>
                        <span>Validar DNI</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
