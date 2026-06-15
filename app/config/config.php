<?php
// ==========================================
// CONFIGURACIÓN GLOBAL BOMBEROS NAVALES
// ==========================================

// Directorio raíz de la aplicación
define('APPROOT', dirname(dirname(__FILE__)));

// URL raíz (Ajustada para XAMPP local)
define('URLROOT', 'http://localhost/bomberos-navales');

// Nombre del sitio
define('SITENAME', 'Bomberos Navales del Perú');

// Credenciales de la Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bomberos_navales');

// Habilitar modo depuración (mostrar errores)
define('DEBUG_MODE', true);
if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
