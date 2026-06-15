-- ==========================================
-- MIGRACION: Agregar columnas de firmas a certificados
-- Fecha: 2026-06-15
-- ==========================================

-- Verificar y agregar firma_director_id si no existe
ALTER TABLE `certificados` ADD COLUMN IF NOT EXISTS `firma_director_id` INT DEFAULT NULL AFTER `pdf`;

-- Verificar y agregar firma_instructor_id si no existe
ALTER TABLE `certificados` ADD COLUMN IF NOT EXISTS `firma_instructor_id` INT DEFAULT NULL AFTER `firma_director_id`;

-- Confirmar la estructura
DESCRIBE `certificados`;
