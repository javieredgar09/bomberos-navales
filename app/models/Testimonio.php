<?php
namespace App\models;

use App\core\Model;

class Testimonio extends Model {
    public function getAllActive() {
        $this->db->query("SELECT * FROM testimonios WHERE estado = 'activo' ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getAll() {
        $this->db->query("SELECT * FROM testimonios ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM testimonios WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function add($data) {
        $this->db->query("INSERT INTO testimonios (nombre, cargo, empresa, foto, comentario, estado) VALUES (:nombre, :cargo, :empresa, :foto, :comentario, :estado)");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':cargo', $data['cargo']);
        $this->db->bind(':empresa', $data['empresa']);
        $this->db->bind(':foto', $data['foto']);
        $this->db->bind(':comentario', $data['comentario']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    public function update($data) {
        $this->db->query("UPDATE testimonios SET nombre = :nombre, cargo = :cargo, empresa = :empresa, foto = :foto, comentario = :comentario, estado = :estado WHERE id = :id");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':cargo', $data['cargo']);
        $this->db->bind(':empresa', $data['empresa']);
        $this->db->bind(':foto', $data['foto']);
        $this->db->bind(':comentario', $data['comentario']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM testimonios WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
