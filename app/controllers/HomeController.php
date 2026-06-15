<?php
namespace App\controllers;

use App\core\Controller;

class HomeController extends Controller {
    private $cursoModel;
    private $galeriaModel;
    private $videoModel;
    private $empresaModel;
    private $testimonioModel;

    public function __construct() {
        $this->cursoModel = $this->model('Curso');
        $this->galeriaModel = $this->model('Galeria');
        $this->videoModel = $this->model('Video');
        $this->empresaModel = $this->model('Empresa');
        $this->testimonioModel = $this->model('Testimonio');
    }

    public function index() {
        // Cargar datos dinámicos para la página de inicio
        $cursos = $this->cursoModel->getAllActive();
        $fotos = $this->galeriaModel->getAllActive();
        $videos = $this->videoModel->getAllActive();
        $empresas = $this->empresaModel->getAllActive();
        $testimonios = $this->testimonioModel->getAllActive();

        // Limitar a los elementos más destacados en Home
        $data = [
            'title' => 'Formamos a Quienes Salvan Vidas',
            'activePage' => 'home',
            'cursos' => array_slice($cursos, 0, 3), // primeros 3
            'fotos' => array_slice($fotos, 0, 4),   // primeras 4
            'videos' => $videos, // all active videos
            'empresas' => $empresas,
            'testimonios' => $testimonios
        ];

        $this->view('home', $data);
    }
}
