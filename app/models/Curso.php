<?php
namespace App\models;

use App\core\Model;

class Curso extends Model {
    // Obtener todos los cursos activos con el nombre de su categoría
    public function getAllActive() {
        $this->db->query("SELECT c.*, cat.nombre AS categoria_nombre 
                          FROM cursos c 
                          LEFT JOIN categorias cat ON c.categoria_id = cat.id 
                          WHERE c.estado = 'activo' AND (cat.estado = 'activo' OR c.categoria_id = 0 OR c.categoria_id IS NULL)
                          ORDER BY c.id DESC");
        return $this->db->resultSet();
    }

    // Obtener todos los cursos
    public function getAll() {
        $this->db->query("SELECT c.*, cat.nombre AS categoria_nombre 
                          FROM cursos c 
                          LEFT JOIN categorias cat ON c.categoria_id = cat.id 
                          ORDER BY c.id DESC");
        return $this->db->resultSet();
    }

    // Obtener curso por ID
    public function getById($id) {
        $this->db->query("SELECT c.*, cat.nombre AS categoria_nombre 
                          FROM cursos c 
                          LEFT JOIN categorias cat ON c.categoria_id = cat.id 
                          WHERE c.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Obtener curso por Slug
    public function getBySlug($slug) {
        $this->db->query("SELECT c.*, cat.nombre AS categoria_nombre 
                          FROM cursos c 
                          LEFT JOIN categorias cat ON c.categoria_id = cat.id 
                          WHERE c.slug = :slug AND c.estado = 'activo'");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Filtrar cursos por categoría y/o término de búsqueda (AJAX)
    public function filter($categoria_id = null, $search = '') {
        $sql = "SELECT c.*, cat.nombre AS categoria_nombre 
                FROM cursos c 
                LEFT JOIN categorias cat ON c.categoria_id = cat.id 
                WHERE c.estado = 'activo'";
        
        if (!empty($categoria_id)) {
            $sql .= " AND c.categoria_id = :categoria_id";
        }
        
        if (!empty($search)) {
            $sql .= " AND (c.titulo LIKE :search OR c.code LIKE :search OR c.descripcion LIKE :search)";
        }
        
        $sql .= " ORDER BY c.id DESC";
        
        $this->db->query($sql);
        
        if (!empty($categoria_id)) {
            $this->db->bind(':categoria_id', $categoria_id);
        }
        
        if (!empty($search)) {
            $this->db->bind(':search', '%' . $search . '%');
        }
        
        return $this->db->resultSet();
    }

    // Registrar un nuevo curso
    public function add($data) {
        $this->db->query("INSERT INTO cursos (titulo, slug, code, descripcion, imagen, video, duracion, categoria_id, tutor_name, estado) 
                          VALUES (:titulo, :slug, :code, :descripcion, :imagen, :video, :duracion, :categoria_id, :tutor_name, :estado)");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':imagen', $data['imagen']);
        $this->db->bind(':video', $data['video']);
        $this->db->bind(':duracion', $data['duracion']);
        $this->db->bind(':categoria_id', $data['categoria_id']);
        $this->db->bind(':tutor_name', $data['tutor_name']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    // Actualizar curso
    public function update($data) {
        $this->db->query("UPDATE cursos SET titulo = :titulo, slug = :slug, code = :code, descripcion = :descripcion, 
                          imagen = :imagen, video = :video, duracion = :duracion, categoria_id = :categoria_id, 
                          tutor_name = :tutor_name, estado = :estado WHERE id = :id");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':imagen', $data['imagen']);
        $this->db->bind(':video', $data['video']);
        $this->db->bind(':duracion', $data['duracion']);
        $this->db->bind(':categoria_id', $data['categoria_id']);
        $this->db->bind(':tutor_name', $data['tutor_name']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar curso
    public function delete($id) {
        $this->db->query("DELETE FROM cursos WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
