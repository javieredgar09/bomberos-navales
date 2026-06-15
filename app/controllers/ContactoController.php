<?php
namespace App\controllers;

use App\core\Controller;

class ContactoController extends Controller {
    private $contactoModel;

    public function __construct() {
        $this->contactoModel = $this->model('Contacto');
    }

    public function index() {
        $data = [
            'title' => 'Contacto y Solicitud de Información',
            'activePage' => 'contacto'
        ];
        $this->view('contacto', $data);
    }

    // Procesar formulario de contacto por AJAX
    public function enviar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Método no permitido'], 405);
        }

        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
        $mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

        // Validaciones básicas
        if (empty($nombre) || empty($correo) || empty($mensaje)) {
            $this->json(['error' => 'Por favor complete todos los campos obligatorios (Nombre, Correo, Mensaje).'], 400);
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->json(['error' => 'El correo electrónico ingresado no es válido.'], 400);
        }

        $formData = [
            'nombre' => htmlspecialchars($nombre),
            'correo' => htmlspecialchars($correo),
            'telefono' => htmlspecialchars($telefono),
            'mensaje' => htmlspecialchars($mensaje)
        ];

        if ($this->contactoModel->add($formData)) {
            $this->json([
                'status' => 'success',
                'message' => 'Su mensaje ha sido enviado con éxito. Un oficial se pondrá en contacto pronto.'
            ]);
        } else {
            $this->json(['error' => 'Hubo un error al procesar el mensaje. Por favor intente más tarde.'], 500);
        }
    }
}
