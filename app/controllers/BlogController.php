<?php
namespace App\controllers;

use App\core\Controller;

class BlogController extends Controller {
    private $noticiaModel;

    public function __construct() {
        $this->noticiaModel = $this->model('Noticia');
    }

    // Listado de noticias (Blog)
    public function index() {
        $noticias = $this->noticiaModel->getAllActive();

        $data = [
            'title' => 'Blog de Noticias y Actualidad',
            'activePage' => 'blog',
            'noticias' => $noticias
        ];

        $this->view('blog/index', $data);
    }

    // Detalle de noticia específica
    public function detalle($slug = null) {
        if (empty($slug)) {
            header('Location: ' . URLROOT . '/blog');
            exit;
        }

        $noticia = $this->noticiaModel->getBySlug($slug);
        
        if (!$noticia) {
            $this->view('404', ['title' => 'Artículo No Encontrado']);
            exit;
        }

        // Obtener otras noticias recientes (excluyendo la actual)
        $todas = $this->noticiaModel->getAllActive();
        $recientes = array_filter($todas, function($n) use ($noticia) {
            return $n->id !== $noticia->id;
        });

        $data = [
            'title' => $noticia->titulo,
            'activePage' => 'blog',
            'noticia' => $noticia,
            'recientes' => array_slice($recientes, 0, 3)
        ];

        $this->view('blog/detalle', $data);
    }
}
