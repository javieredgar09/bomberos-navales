<?php
namespace App\models;

use App\core\Model;

class Galeria extends Model {
    // Obtener fotos activas
    public function getAllActive() {
        $this->db->query("SELECT * FROM galeria WHERE estado = 'activo' ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener todas
    public function getAll() {
        $this->db->query("SELECT * FROM galeria ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener por ID
    public function getById($id) {
        $this->db->query("SELECT * FROM galeria WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Agregar foto
    public function add($data) {
        $this->db->query("INSERT INTO galeria (titulo, imagen, descripcion, album, estado) VALUES (:titulo, :imagen, :descripcion, :album, :estado)");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':imagen', $data['imagen']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':album', $data['album']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    // Actualizar foto
    public function update($data) {
        $this->db->query("UPDATE galeria SET titulo = :titulo, imagen = :imagen, descripcion = :descripcion, album = :album, estado = :estado WHERE id = :id");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':imagen', $data['imagen']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':album', $data['album']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar foto
    public function delete($id) {
        $this->db->query("DELETE FROM galeria WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
