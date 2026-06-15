<?php
namespace App\models;

use App\core\Model;

class Noticia extends Model {
    // Obtener todas las noticias publicadas
    public function getAllActive() {
        $this->db->query("SELECT * FROM noticias WHERE estado = 'publicado' ORDER BY fecha_publicacion DESC");
        return $this->db->resultSet();
    }

    // Obtener todas las noticias (incluyendo borradores)
    public function getAll() {
        $this->db->query("SELECT * FROM noticias ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener noticia por ID
    public function getById($id) {
        $this->db->query("SELECT * FROM noticias WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Obtener noticia por Slug
    public function getBySlug($slug) {
        $this->db->query("SELECT * FROM noticias WHERE slug = :slug AND estado = 'publicado'");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Agregar noticia
    public function add($data) {
        $this->db->query("INSERT INTO noticias (titulo, slug, contenido, imagen, estado) VALUES (:titulo, :slug, :contenido, :imagen, :estado)");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':contenido', $data['contenido']);
        $this->db->bind(':imagen', $data['imagen']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    // Actualizar noticia
    public function update($data) {
        $this->db->query("UPDATE noticias SET titulo = :titulo, slug = :slug, contenido = :contenido, imagen = :imagen, estado = :estado WHERE id = :id");
        $this->db->bind(':titulo', $data['titulo']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':contenido', $data['contenido']);
        $this->db->bind(':imagen', $data['imagen']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar noticia
    public function delete($id) {
        $this->db->query("DELETE FROM noticias WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
