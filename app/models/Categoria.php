<?php
namespace App\models;

use App\core\Model;

class Categoria extends Model {
    // Obtener todas las categorías activas
    public function getAllActive() {
        $this->db->query("SELECT * FROM categorias WHERE estado = 'activo' ORDER BY nombre ASC");
        return $this->db->resultSet();
    }

    // Obtener todas las categorías (incluyendo inactivas)
    public function getAll() {
        $this->db->query("SELECT * FROM categorias ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener por ID
    public function getById($id) {
        $this->db->query("SELECT * FROM categorias WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Obtener por Código
    public function getByCode($code) {
        $this->db->query("SELECT * FROM categorias WHERE code = :code");
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    // Agregar categoría
    public function add($data) {
        $this->db->query("INSERT INTO categorias (nombre, slug, code, parent_id, estado) VALUES (:nombre, :slug, :code, :parent_id, :estado)");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':parent_id', $data['parent_id']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    // Actualizar categoría
    public function update($data) {
        $this->db->query("UPDATE categorias SET nombre = :nombre, slug = :slug, code = :code, parent_id = :parent_id, estado = :estado WHERE id = :id");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':parent_id', $data['parent_id']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar categoría
    public function delete($id) {
        $this->db->query("DELETE FROM categorias WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
