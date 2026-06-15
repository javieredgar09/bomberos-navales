<?php
namespace App\models;

use App\core\Model;

class Contacto extends Model {
    // Guardar nuevo mensaje de contacto
    public function add($data) {
        $this->db->query("INSERT INTO contactos (nombre, correo, telefono, mensaje, estado) VALUES (:nombre, :correo, :telefono, :mensaje, 'nuevo')");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':correo', $data['correo']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':mensaje', $data['mensaje']);
        return $this->db->execute();
    }

    // Obtener todos los contactos
    public function getAll() {
        $this->db->query("SELECT * FROM contactos ORDER BY fecha DESC");
        return $this->db->resultSet();
    }

    // Actualizar estado del mensaje
    public function updateEstado($id, $estado) {
        $this->db->query("UPDATE contactos SET estado = :estado WHERE id = :id");
        $this->db->bind(':estado', $estado);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Eliminar contacto
    public function delete($id) {
        $this->db->query("DELETE FROM contactos WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
