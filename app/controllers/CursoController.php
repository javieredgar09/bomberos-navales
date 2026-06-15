<?php
namespace App\controllers;

use App\core\Controller;

class CursoController extends Controller {
    private $cursoModel;
    private $categoriaModel;

    public function __construct() {
        $this->cursoModel = $this->model('Curso');
        $this->categoriaModel = $this->model('Categoria');
    }

    // Listar catálogo de cursos
    public function index() {
        $cursos = $this->cursoModel->getAllActive();
        $categorias = $this->categoriaModel->getAllActive();

        $data = [
            'title' => 'Catálogo de Especialidades y Cursos',
            'activePage' => 'cursos',
            'cursos' => $cursos,
            'categorias' => $categorias
        ];

        $this->view('cursos/index', $data);
    }

    // Detalle de un curso específico
    public function detalle($slug = null) {
        if (empty($slug)) {
            header('Location: ' . URLROOT . '/cursos');
            exit;
        }

        $curso = $this->cursoModel->getBySlug($slug);
        
        if (!$curso) {
            $this->view('404', ['title' => 'Curso No Encontrado']);
            exit;
        }

        // Obtener cursos relacionados (misma categoría)
        $relacionados = $this->cursoModel->filter($curso->categoria_id);
        // Filtrar el mismo curso de la lista
        $relacionados = array_filter($relacionados, function($c) use ($curso) {
            return $c->id !== $curso->id;
        });

        $data = [
            'title' => $curso->titulo,
            'activePage' => 'cursos',
            'curso' => $curso,
            'relacionados' => array_slice($relacionados, 0, 3)
        ];

        $this->view('cursos/detalle', $data);
    }

    // Endpoint AJAX para filtrado dinámico
    public function filtrar() {
        $categoria_id = isset($_POST['categoria_id']) ? intval($_POST['categoria_id']) : null;
        $search = isset($_POST['search']) ? trim($_POST['search']) : '';

        // Obtener cursos filtrados
        $cursos = $this->cursoModel->filter($categoria_id, $search);

        // Devolver respuesta JSON
        $this->json($cursos);
    }
}
