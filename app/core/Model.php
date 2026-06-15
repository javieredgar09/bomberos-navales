<?php
namespace App\core;

class Model {
    protected $db;

    public function __construct() {
        // Inicializar el wrapper de base de datos Singleton
        $this->db = Database::getInstance();
    }
}
