<?php
// ==========================================
// FRONT CONTROLLER - ENTRY POINT
// ==========================================

// Iniciar sesión global
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargar cargador automático de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Cargar archivos de configuración
require_once __DIR__ . '/../app/config/config.php';

// Inicializar el núcleo de la aplicación (Enrutador)
use App\core\App;
$init = new App();
