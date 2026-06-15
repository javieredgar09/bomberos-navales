<?php
namespace App\models;

use App\core\Model;

class Video extends Model {
    // Obtener videos activos
    public function getAllActive() {
        $this->db->query("SELECT * FROM videos WHERE estado = 'activo' ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener todos
    public function getAll() {
        $this->db->query("SELECT * FROM videos ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener por ID
    public function getById($id) {
        $this->db->query("SELECT * FROM videos WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Agregar video
    public function add($data) {
        $this->db->query("INSERT INTO videos (titulo, youtube_id, miniatura, estado) VALUES (:titulo, :youtube_id, :miniatura, :estado)");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':youtube_id', $data['youtube_id']);
        $this->db->bind(':miniatura', $data['miniatura']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    // Actualizar video
    public function update($data) {
        $this->db->query("UPDATE videos SET titulo = :titulo, youtube_id = :youtube_id, miniatura = :miniatura, estado = :estado WHERE id = :id");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':youtube_id', $data['youtube_id']);
        $this->db->bind(':miniatura', $data['miniatura']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar video
    public function delete($id) {
        $this->db->query("DELETE FROM videos WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
