<?php
namespace App\controllers;

use App\core\Controller;

class CampusController extends Controller {
    private $usuarioModel;
    private $certificadoModel;

    public function __construct() {
        $this->usuarioModel = $this->model('Usuario');
        $this->certificadoModel = $this->model('Certificado');
    }

    // Ruta de Entrada (Login o Redirección al Dashboard)
    public function index() {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/campus/dashboard');
            exit;
        }

        $data = [
            'title' => 'Ingreso al Campus Virtual',
            'activePage' => 'campus',
            'error' => ''
        ];
        
        $this->view('campus/login', $data);
    }

    // Procesar Login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/campus');
            exit;
        }

        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';

        if (empty($correo) || empty($password)) {
            $data = [
                'title' => 'Ingreso al Campus Virtual',
                'activePage' => 'campus',
                'error' => 'Por favor complete todos los campos.'
            ];
            $this->view('campus/login', $data);
            exit;
        }

        // Validar credenciales
        $loggedUser = $this->usuarioModel->login($correo, $password);

        if ($loggedUser === 'inactivo') {
            $data = [
                'title' => 'Ingreso al Campus Virtual',
                'activePage' => 'campus',
                'error' => 'Su cuenta está inactiva. Contacte al administrador.'
            ];
            $this->view('campus/login', $data);
            exit;
        } elseif ($loggedUser) {
            // Iniciar sesión
            $_SESSION['user_id'] = $loggedUser->id;
            $_SESSION['user_nombre'] = $loggedUser->nombre;
            $_SESSION['user_correo'] = $loggedUser->correo;
            $_SESSION['user_rol'] = $loggedUser->rol;

            header('Location: ' . URLROOT . '/campus/dashboard');
            exit;
        } else {
            $data = [
                'title' => 'Ingreso al Campus Virtual',
                'activePage' => 'campus',
                'error' => 'Correo electrónico o contraseña incorrectos.'
            ];
            $this->view('campus/login', $data);
            exit;
        }
    }

    // Panel del Alumno (Dashboard Cadete)
    public function dashboard() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/campus');
            exit;
        }

        // Buscar certificados asociados al DNI (si el usuario es cadete)
        // Usamos datos de muestra para el cadete
        // En una app real, el cadete tiene un campo 'dni' en usuarios. 
        // Para esta demo vinculamos al cadete con el DNI demo '12345678'
        $certificados = $this->certificadoModel->getByDni('12345678');

        $data = [
            'title' => 'NAV-FIRE COMMAND | Dashboard Cadete',
            'activePage' => 'campus',
            'user_nombre' => $_SESSION['user_nombre'],
            'certificados' => $certificados
        ];

        $this->view('campus/dashboard', $data);
    }

    // Cerrar Sesión
    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_nombre']);
        unset($_SESSION['user_correo']);
        unset($_SESSION['user_rol']);
        session_destroy();
        
        header('Location: ' . URLROOT . '/campus');
        exit;
    }
}
