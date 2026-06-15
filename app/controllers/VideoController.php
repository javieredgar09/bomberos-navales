<?php
namespace App\controllers;

use App\core\Controller;

class VideoController extends Controller {
    private $videoModel;

    public function __construct() {
        $this->videoModel = $this->model('Video');
    }

    public function index() {
        $videos = $this->videoModel->getAllActive();
        
        $data = [
            'title' => 'Vídeos y Simulaciones de Entrenamiento',
            'activePage' => 'videos',
            'videos' => $videos
        ];
        
        $this->view('videos', $data);
    }
}
