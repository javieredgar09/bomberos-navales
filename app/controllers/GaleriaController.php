<?php
namespace App\controllers;

use App\core\Controller;

class GaleriaController extends Controller {
    private $galeriaModel;

    public function __construct() {
        $this->galeriaModel = $this->model('Galeria');
    }

    public function index() {
        $fotos = $this->galeriaModel->getAllActive();
        
        $data = [
            'title' => 'Galería de Entrenamientos y Actividades',
            'activePage' => 'galeria',
            'fotos' => $fotos
        ];
        
        $this->view('galeria', $data);
    }
}
