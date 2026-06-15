<?php
namespace App\controllers;

use App\core\Controller;

class CertificadoController extends Controller {
    private $certificadoModel;

    public function __construct() {
        $this->certificadoModel = $this->model('Certificado');
    }

    // Cargar interfaz de validación pública
    public function index() {
        $data = [
            'title' => 'Centro de Validación de Certificados',
            'activePage' => 'certificaciones'
        ];
        $this->view('certificados/index', $data);
    }

    // Validar DNI via AJAX
    public function validar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Método no permitido'], 405);
        }

        $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';

        // Sanitización básica del DNI
        $dni = preg_replace('/[^0-9]/', '', $dni);

        if (empty($dni)) {
            $this->json(['error' => 'Debe ingresar un número de DNI válido.'], 400);
        }

        // Buscar certificados asociados al DNI en la base de datos
        $certificados = $this->certificadoModel->getByDni($dni);

        if (empty($certificados)) {
            $this->json(['status' => 'not-found', 'message' => 'No se encontraron certificados para el DNI ingresado.'], 200);
        }

        $this->json([
            'status' => 'success',
            'data' => $certificados
        ]);
    }
}
