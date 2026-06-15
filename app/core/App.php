<?php
namespace App\core;

class App {
    protected $currentController = 'HomeController';
    protected $currentMethod = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->getUrl();

        // Mapa de rutas amigables (plurales a singulares)
        $routeMap = [
            'cursos' => 'CursoController',
            'certificaciones' => 'CertificadoController',
            'certificados' => 'CertificadoController',
            'videos' => 'VideoController',
            'empresas' => 'EmpresaController'
        ];

        // Buscar el controlador
        if (isset($url[0])) {
            $urlKey = strtolower($url[0]);
            if (array_key_exists($urlKey, $routeMap)) {
                $this->currentController = $routeMap[$urlKey];
                unset($url[0]);
            } else {
                $controllerName = ucfirst($url[0]) . 'Controller';
                $controllerClass = 'App\\controllers\\' . $controllerName;
                
                if (class_exists($controllerClass)) {
                    $this->currentController = $controllerName;
                    unset($url[0]);
                }
            }
        }

        // Instanciar el controlador actual
        $controllerWithNamespace = 'App\\controllers\\' . $this->currentController;
        $this->currentController = new $controllerWithNamespace;

        // Buscar el método
        if (isset($url[1])) {
            if (method_exists($this->currentController, $url[1])) {
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // Obtener parámetros
        $this->params = $url ? array_values($url) : [];

        // Ejecutar el método con los parámetros
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    // Obtener y parsear la URL
    public function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}
