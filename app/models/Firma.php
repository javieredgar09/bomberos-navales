<?php
namespace App\models;

use App\core\Model;

class Firma extends Model {
    // Obtener todas las firmas
    public function getAll() {
        $this->db->query("SELECT * FROM firmas ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener firmas por tipo
    public function getAllByType($tipo) {
        $this->db->query("SELECT * FROM firmas WHERE tipo = :tipo ORDER BY id DESC");
        $this->db->bind(':tipo', $tipo);
        return $this->db->resultSet();
    }

    // Obtener firma por ID
    public function getById($id) {
        $this->db->query("SELECT * FROM firmas WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Agregar firma
    public function add($data) {
        $this->db->query("INSERT INTO firmas (nombre, cargo, firma_path, tipo) VALUES (:nombre, :cargo, :firma_path, :tipo)");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':cargo', $data['cargo']);
        $this->db->bind(':firma_path', $data['firma_path']);
        $this->db->bind(':tipo', $data['tipo']);
        return $this->db->execute();
    }

    // Actualizar firma
    public function update($data) {
        $this->db->query("UPDATE firmas SET nombre = :nombre, cargo = :cargo, firma_path = :firma_path, tipo = :tipo WHERE id = :id");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':cargo', $data['cargo']);
        $this->db->bind(':firma_path', $data['firma_path']);
        $this->db->bind(':tipo', $data['tipo']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar firma
    public function delete($id) {
        $this->db->query("DELETE FROM firmas WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
