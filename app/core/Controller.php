<?php
namespace App\core;

class Controller {
    // Cargar modelo
    public function model($model) {
        $modelClass = 'App\\models\\' . $model;
        if (class_exists($modelClass)) {
            return new $modelClass();
        } else {
            die('El modelo ' . $model . ' no existe.');
        }
    }

    // Cargar vista
    public function view($view, $data = []) {
        $viewFile = APPROOT . '/views/' . $view . '.php';
        if (file_exists($viewFile)) {
            // Extraer datos para que estén disponibles como variables en la vista
            extract($data);
            require_once $viewFile;
        } else {
            die('La vista ' . $view . ' no existe.');
        }
    }

    // Responder como JSON (para APIs REST o AJAX)
    public function json($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}
