<?php
namespace App\models;

use App\core\Model;

class Empresa extends Model {
    public function getAllActive() {
        $this->db->query("SELECT * FROM empresas WHERE estado = 'activo' ORDER BY nombre ASC");
        return $this->db->resultSet();
    }

    public function getAll() {
        $this->db->query("SELECT * FROM empresas ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM empresas WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function add($data) {
        $this->db->query("INSERT INTO empresas (nombre, logo, descripcion, estado) VALUES (:nombre, :logo, :descripcion, :estado)");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':logo', $data['logo']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    public function update($data) {
        $this->db->query("UPDATE empresas SET nombre = :nombre, logo = :logo, descripcion = :descripcion, estado = :estado WHERE id = :id");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':logo', $data['logo']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM empresas WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
