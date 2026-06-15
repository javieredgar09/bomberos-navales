<?php
namespace App\models;

use App\core\Model;

class Certificado extends Model {
    // Buscar certificados por DNI (función pública principal)
    public function getByDni($dni) {
        $this->db->query("SELECT id, nombre AS nombres, dni, empresa, curso, 
                                 notaTeorica AS nota_teorica, notaPractica AS nota_practica, 
                                 notaFinal AS nota_final, nroCertificado AS codigo, 
                                 fechaCurso AS fecha_curso, fechaVigencia AS fecha_vigencia, 
                                 horasAcademicas AS horas_academicas, pdf, estado,
                                 firma_director_id, firma_instructor_id 
                          FROM bomberosnavalese_bombero.certificados 
                          WHERE dni = :dni 
                          ORDER BY id DESC");
        $this->db->bind(':dni', $dni);
        return $this->db->resultSet();
    }

    // Buscar certificado por Código Único
    public function getByCodigo($codigo) {
        $this->db->query("SELECT id, nombre AS nombres, dni, empresa, curso, 
                                 notaTeorica AS nota_teorica, notaPractica AS nota_practica, 
                                 notaFinal AS nota_final, nroCertificado AS codigo, 
                                 fechaCurso AS fecha_curso, fechaVigencia AS fecha_vigencia, 
                                 horasAcademicas AS horas_academicas, pdf, estado,
                                 firma_director_id, firma_instructor_id 
                          FROM bomberosnavalese_bombero.certificados 
                          WHERE nroCertificado = :codigo");
        $this->db->bind(':codigo', $codigo);
        return $this->db->single();
    }

    // Obtener todos los certificados
    public function getAll() {
        $this->db->query("SELECT id, nombre AS nombres, dni, empresa, curso, 
                                 notaTeorica AS nota_teorica, notaPractica AS nota_practica, 
                                 notaFinal AS nota_final, nroCertificado AS codigo, 
                                 fechaCurso AS fecha_curso, fechaVigencia AS fecha_vigencia, 
                                 horasAcademicas AS horas_academicas, pdf, estado,
                                 firma_director_id, firma_instructor_id 
                          FROM bomberosnavalese_bombero.certificados 
                          ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Obtener por ID
    public function getById($id) {
        $this->db->query("SELECT id, nombre AS nombres, dni, empresa, curso, 
                                 notaTeorica AS nota_teorica, notaPractica AS nota_practica, 
                                 notaFinal AS nota_final, nroCertificado AS codigo, 
                                 fechaCurso AS fecha_curso, fechaVigencia AS fecha_vigencia, 
                                 horasAcademicas AS horas_academicas, pdf, estado,
                                 firma_director_id, firma_instructor_id 
                          FROM bomberosnavalese_bombero.certificados 
                          WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Agregar certificado
    public function add($data) {
        $this->db->query("INSERT INTO bomberosnavalese_bombero.certificados 
                          (nroCertificado, dni, nombre, empresa, curso, notaTeorica, 
                           notaPractica, notaFinal, horasAcademicas, fechaCurso, fechaVigencia, pdf, estado, firma_director_id, firma_instructor_id) 
                          VALUES (:codigo, :dni, :nombres, :empresa, :curso, :nota_teorica, 
                           :nota_practica, :nota_final, :horas_academicas, :fecha_curso, :fecha_vigencia, :pdf, :estado, :firma_director_id, :firma_instructor_id)");
        $this->db->bind(':codigo', $data['codigo']);
        $this->db->bind(':dni', $data['dni']);
        $this->db->bind(':nombres', $data['nombres']);
        $this->db->bind(':empresa', $data['empresa']);
        $this->db->bind(':curso', $data['curso']);
        $this->db->bind(':nota_teorica', $data['nota_teorica']);
        $this->db->bind(':nota_practica', $data['nota_practica']);
        $this->db->bind(':nota_final', $data['nota_final']);
        $this->db->bind(':horas_academicas', $data['horas_academicas']);
        $this->db->bind(':fecha_curso', $data['fecha_curso']);
        $this->db->bind(':fecha_vigencia', $data['fecha_vigencia']);
        $this->db->bind(':pdf', $data['pdf']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':firma_director_id', $data['firma_director_id']);
        $this->db->bind(':firma_instructor_id', $data['firma_instructor_id']);
        return $this->db->execute();
    }

    // Actualizar certificado
    public function update($data) {
        $this->db->query("UPDATE bomberosnavalese_bombero.certificados 
                          SET nroCertificado = :codigo, dni = :dni, nombre = :nombres, empresa = :empresa, 
                              curso = :curso, notaTeorica = :nota_teorica, notaPractica = :nota_practica, 
                              notaFinal = :nota_final, horasAcademicas = :horas_academicas, fechaCurso = :fecha_curso, 
                              fechaVigencia = :fecha_vigencia, pdf = :pdf, estado = :estado,
                              firma_director_id = :firma_director_id, firma_instructor_id = :firma_instructor_id 
                          WHERE id = :id");
        $this->db->bind(':codigo', $data['codigo']);
        $this->db->bind(':dni', $data['dni']);
        $this->db->bind(':nombres', $data['nombres']);
        $this->db->bind(':empresa', $data['empresa']);
        $this->db->bind(':curso', $data['curso']);
        $this->db->bind(':nota_teorica', $data['nota_teorica']);
        $this->db->bind(':nota_practica', $data['nota_practica']);
        $this->db->bind(':nota_final', $data['nota_final']);
        $this->db->bind(':horas_academicas', $data['horas_academicas']);
        $this->db->bind(':fecha_curso', $data['fecha_curso']);
        $this->db->bind(':fecha_vigencia', $data['fecha_vigencia']);
        $this->db->bind(':pdf', $data['pdf']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':firma_director_id', $data['firma_director_id']);
        $this->db->bind(':firma_instructor_id', $data['firma_instructor_id']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    // Eliminar certificado
    public function delete($id) {
        $this->db->query("DELETE FROM bomberosnavalese_bombero.certificados WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
