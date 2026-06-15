<?php
namespace App\models;

use App\core\Model;

class Usuario extends Model {
    // Buscar usuario por correo electrónico
    public function findUserByEmail($email) {
        $this->db->query("SELECT * FROM usuarios WHERE correo = :correo");
        $this->db->bind(':correo', $email);
        return $this->db->single();
    }

    // Login de usuario (verificar contraseña encriptada)
    public function login($email, $password) {
        $row = $this->findUserByEmail($email);
        if ($row) {
            // Verificar si la cuenta está activa
            if ($row->estado !== 'activo') {
                return 'inactivo';
            }
            
            // Verificar contraseña
            if (password_verify($password, $row->password)) {
                return $row;
            }
        }
        return false;
    }

    // Obtener usuario por ID
    public function getUserById($id) {
        $this->db->query("SELECT * FROM usuarios WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Obtener todos los usuarios
    public function getAll() {
        $this->db->query("SELECT * FROM usuarios ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Registrar usuario (para administración)
    public function register($data) {
        $this->db->query("INSERT INTO usuarios (nombre, correo, password, rol, estado) VALUES (:nombre, :correo, :password, :rol, :estado)");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':correo', $data['correo']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':rol', $data['rol']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    // Actualizar usuario
    public function update($data) {
        if (!empty($data['password'])) {
            $this->db->query("UPDATE usuarios SET nombre = :nombre, correo = :correo, password = :password, rol = :rol, estado = :estado WHERE id = :id");
            $this->db->bind(':password', $data['password']);
        } else {
            $this->db->query("UPDATE usuarios SET nombre = :nombre, correo = :correo, rol = :rol, estado = :estado WHERE id = :id");
        }
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':correo', $data['correo']);
        $this->db->bind(':rol', $data['rol']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar usuario
    public function delete($id) {
        $this->db->query("DELETE FROM usuarios WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
