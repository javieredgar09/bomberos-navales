<?php
namespace App\controllers;

use App\core\Controller;

class EmpresaController extends Controller {
    private $empresaModel;
    private $testimonioModel;

    public function __construct() {
        $this->empresaModel = $this->model('Empresa');
        $this->testimonioModel = $this->model('Testimonio');
    }

    public function index() {
        $empresas = $this->empresaModel->getAllActive();
        $testimonios = $this->testimonioModel->getAllActive();

        $data = [
            'title' => 'Clientes Corporativos y Alianzas',
            'activePage' => 'empresas',
            'empresas' => $empresas,
            'testimonios' => $testimonios
        ];
        
        $this->view('empresas', $data);
    }
}
