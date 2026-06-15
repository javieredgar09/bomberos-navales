<?php
namespace App\controllers;

use App\core\Controller;

class NosotrosController extends Controller {
    public function index() {
        $data = [
            'title' => 'Historia y Misión Institucional',
            'activePage' => 'nosotros'
        ];
        $this->view('nosotros', $data);
    }
}
