-- ==========================================
-- SCRIPT DE BASE DE DATOS: BOMBEROS NAVALES V2026
-- BASE DE DATOS: bomberos_navales
-- ==========================================

CREATE DATABASE IF NOT EXISTS `bomberos_navales` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bomberos_navales`;

-- 1. TABLA CATEGORIAS
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) UNIQUE NOT NULL,
  `code` VARCHAR(50) UNIQUE NOT NULL,
  `parent_id` INT DEFAULT NULL,
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
  FOREIGN KEY (`parent_id`) REFERENCES `categorias`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. TABLA USUARIOS
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `correo` VARCHAR(150) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `rol` ENUM('admin', 'cadete') DEFAULT 'cadete',
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. TABLA CURSOS
CREATE TABLE IF NOT EXISTS `cursos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titulo` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(200) UNIQUE NOT NULL,
  `code` VARCHAR(50) UNIQUE NOT NULL,
  `descripcion` TEXT NOT NULL,
  `imagen` VARCHAR(255) DEFAULT NULL,
  `video` VARCHAR(255) DEFAULT NULL,
  `duracion` INT NOT NULL,
  `categoria_id` INT NOT NULL,
  `tutor_name` VARCHAR(150) DEFAULT NULL,
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. TABLA CERTIFICADOS
CREATE TABLE IF NOT EXISTS `certificados` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `codigo` VARCHAR(100) UNIQUE NOT NULL,
  `dni` VARCHAR(20) NOT NULL,
  `nombres` VARCHAR(200) NOT NULL,
  `empresa` VARCHAR(200) NOT NULL,
  `curso` VARCHAR(200) NOT NULL,
  `nota_teorica` DECIMAL(4,2) DEFAULT NULL,
  `nota_practica` DECIMAL(4,2) DEFAULT NULL,
  `nota_final` DECIMAL(4,2) NOT NULL,
  `horas_academicas` INT NOT NULL,
  `fecha_curso` DATE NOT NULL,
  `fecha_vigencia` DATE NOT NULL,
  `pdf` VARCHAR(255) DEFAULT NULL,
  `firma_director_id` INT DEFAULT NULL,
  `firma_instructor_id` INT DEFAULT NULL,
  `estado` ENUM('vigente', 'vencido', 'anulado') DEFAULT 'vigente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. TABLA CONTACTOS
CREATE TABLE IF NOT EXISTS `contactos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `correo` VARCHAR(150) NOT NULL,
  `telefono` VARCHAR(50) DEFAULT NULL,
  `mensaje` TEXT NOT NULL,
  `fecha` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `estado` ENUM('nuevo', 'atendido', 'archivado') DEFAULT 'nuevo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. TABLA NOTICIAS (Blog)
CREATE TABLE IF NOT EXISTS `noticias` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titulo` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `contenido` TEXT NOT NULL,
  `imagen` VARCHAR(255) DEFAULT NULL,
  `fecha_publicacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `estado` ENUM('publicado', 'borrador') DEFAULT 'publicado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. TABLA GALERIA
CREATE TABLE IF NOT EXISTS `galeria` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titulo` VARCHAR(150) NOT NULL,
  `imagen` VARCHAR(255) NOT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `album` VARCHAR(100) DEFAULT 'Entrenamientos',
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. TABLA VIDEOS
CREATE TABLE IF NOT EXISTS `videos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titulo` VARCHAR(150) NOT NULL,
  `youtube_id` VARCHAR(50) NOT NULL,
  `miniatura` VARCHAR(255) DEFAULT NULL,
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. TABLA EMPRESAS
CREATE TABLE IF NOT EXISTS `empresas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `logo` VARCHAR(255) NOT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. TABLA TESTIMONIOS
CREATE TABLE IF NOT EXISTS `testimonios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `cargo` VARCHAR(100) NOT NULL,
  `empresa` VARCHAR(100) NOT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `comentario` TEXT NOT NULL,
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. TABLA LOGS_SISTEMA
CREATE TABLE IF NOT EXISTS `logs_sistema` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fecha` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `evento` VARCHAR(255) NOT NULL,
  `tipo` ENUM('success', 'warning', 'info') DEFAULT 'info',
  `ip` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- INSERCIÓN DE DATOS INICIALES (SEED DATA)
-- ==========================================

-- Categorías
INSERT INTO `categorias` (`id`, `nombre`, `slug`, `code`, `parent_id`, `estado`) VALUES
(1, 'Lucha Contra Incendios', 'lucha-contra-incendios', 'CAT-INC', NULL, 'activo'),
(2, 'Búsqueda y Rescate', 'busqueda-y-rescate', 'CAT-RES', NULL, 'activo'),
(3, 'Materiales Peligrosos', 'materiales-peligrosos', 'CAT-HAZ', NULL, 'activo'),
(4, 'Emergencias Marítimas', 'emergencias-maritimas', 'CAT-MAR', NULL, 'activo'),
(5, 'Primeros Auxilios', 'primeros-auxilios', 'CAT-APH', NULL, 'activo');

-- Usuarios (Contraseña para ambos es 'admin123')
INSERT INTO `usuarios` (`nombre`, `correo`, `password`, `rol`, `estado`) VALUES
('Administrador General', 'admin@bnav.edu.pe', '$2y$10$G5Tyhnvf.1znnPUf5oxm9O8sjor9EV61Xuo6S8fUfo2NXurrDNC7a', 'admin', 'activo'),
('Cadete Juan Huallpa', 'cadete@bnav.edu.pe', '$2y$10$G5Tyhnvf.1znnPUf5oxm9O8sjor9EV61Xuo6S8fUfo2NXurrDNC7a', 'cadete', 'activo');

-- Cursos
INSERT INTO `cursos` (`titulo`, `slug`, `code`, `descripcion`, `imagen`, `video`, `duracion`, `categoria_id`, `tutor_name`, `estado`) VALUES
('Rescate en Espacios Confinados (NFPA 1006)', 'rescate-en-espacios-confinados-nfpa-1006', 'REC-01', 'Capacitación táctico-operativa para el ingreso, evaluación atmosférica y extracción segura de víctimas en espacios confinados industriales y naval-portuarios.', 'RESCATE-EN-ALTURA_Mesa-de-trabajo-1-copia-2.png', 'Rescate_industrial_Industrial.mp4', 40, 2, 'Teniente Comandante AP R. Mendoza', 'activo'),
('Hombre al Agua y Soporte Vital Básico', 'hombre-al-agua-y-soporte-vital-basico', 'HAS-02', 'Tácticas de rescate acuático rápido, maniobras de hombre al agua (MOB) en embarcaciones y reanimación cardiopulmonar de emergencia.', 'HOMBRE-AL-AGUA_Mesa-de-trabajo-1-copia-5.png', 'ultra-realistic-8k-cinematic-video-of-a-profession.mp4', 32, 4, 'Oficial de Rescate Marítimo L. Paredes', 'activo'),
('Brigadas de Emergencia Empresarial', 'brigadas-de-emergencia-empresarial', 'BEE-03', 'Formación de brigadas industriales con capacidades de prevención de riesgos, control de incendios clase A, B, C y técnicas de evacuación.', 'CAPACITACION-DE-BRIGADAS-scaled.jpg', 'Bombero_táctico_profesional_ca.mp4', 40, 1, 'Capitán de Bomberos J. Castro', 'activo'),
('Materiales Peligrosos - HAZMAT Nivel I', 'materiales-peligrosos-hazmat-nivel-i', 'HAZ-04', 'Reconocimiento e identificación de sustancias químicas peligrosas, aislamiento del área, uso de guía GRE y control de fugas básicas.', 'CONTROL-DE-DERRAME-scaled.jpg', NULL, 48, 3, 'Ing. Químico Especialista M. Flores', 'activo'),
('Primeros Auxilios en Entornos Mineros', 'primeros-auxilios-en-entornos-mineros', 'APH-05', 'Triage START, control de hemorragias masivas, inmovilización de fracturas y protocolos de evacuación aérea en operaciones a gran altura.', 'Primeros-Auxilios-Mina.jpg', NULL, 24, 5, 'Dra. María Castillo Vega', 'activo');

-- Certificados
INSERT INTO `certificados` (`codigo`, `dni`, `nombres`, `empresa`, `curso`, `nota_teorica`, `nota_practica`, `nota_final`, `horas_academicas`, `fecha_curso`, `fecha_vigencia`, `pdf`, `estado`) VALUES
('BNP-2026-01241', '12345678', 'Carlos Mendoza Quispe', 'Shougang Hierro Perú S.A.A.', 'Brigadas de Emergencia Empresarial (NFPA 600)', 18.50, 19.00, 18.75, 40, '2026-06-10', '2028-06-10', 'certificados/BNP-2026-01241.pdf', 'vigente'),
('BNP-2026-01240', '87654321', 'Ana Torres Flores', 'Petroperú S.A.', 'Materiales Peligrosos HAZMAT Nivel II', 16.00, 17.50, 16.75, 48, '2026-06-09', '2028-06-09', 'certificados/BNP-2026-01240.pdf', 'vigente'),
('BNP-2026-01238', '11223344', 'Luis Ramírez Soto', 'Cálidda S.A.', 'Rescate en Espacios Confinados (NFPA 1006)', 15.00, 16.50, 15.75, 40, '2026-06-07', '2028-06-07', 'certificados/BNP-2026-01238.pdf', 'vigente'),
('BNP-2026-01235', '44332211', 'María Castillo Vega', 'APM Terminals Callao', 'Emergencias Marítimas y Hombre al Agua', 12.00, 11.00, 11.50, 32, '2024-01-02', '2026-01-02', 'certificados/BNP-2026-01235.pdf', 'vencido'),
('BNP-2026-01231', '55667788', 'Jorge Paredes Díaz', 'Repsol Refinería La Pampilla', 'Soporte Vital Básico y RCP Avanzado', 17.00, 18.00, 17.50, 24, '2026-06-01', '2028-06-01', 'certificados/BNP-2026-01231.pdf', 'vigente');

-- Noticias (Blog)
INSERT INTO `noticias` (`titulo`, `slug`, `contenido`, `imagen`, `estado`) VALUES
('Simulacro de Incendio de Gran Magnitud en el Puerto del Callao', 'simulacro-incendio-gran-magnitud-puerto-callao', '<p>El equipo de instructores y cadetes de la Escuela de Bomberos Navales del Perú participó en un simulacro táctico multinivel de contención de fuego y rescate de víctimas en entornos confinados portuarios.</p><p>Las maniobras incluyeron la extinción de llamas clase B y la coordinación con la Marina de Guerra del Perú para la evacuación marítima.</p>', 'LUCHA-CONTRA-INCENDIOS-scaled.jpg', 'publicado'),
('Nuevas Certificaciones NFPA Disponibles para el Periodo 2026', 'nuevas-certificaciones-nfpa-disponibles-2026', '<p>A partir de este mes, la escuela integra nuevos módulos homologados bajo las normas NFPA 1006 (Rescate Técnico) y NFPA 472 (Respuesta a Materiales Peligrosos), ampliando el alcance de nuestra acreditación corporativa nacional.</p>', 'PORTADA-CURSOS_Mesa-de-trabajo-1-copia.png', 'publicado');

-- Galería (Fotos)
INSERT INTO `galeria` (`titulo`, `imagen`, `descripcion`, `album`) VALUES
('Entrenamiento Contra Incendios', 'LUCHA-CONTRA-INCENDIOS-1-scaled.jpg', 'Cadetes operando líneas de manguera a alta presión contra fuego vivo de hidrocarburos.', 'Incendios'),
('Rescate Vertical Industrial', 'RESCATE-EN-ALTURA_Mesa-de-trabajo-1-copia-2.png', 'Prácticas de ascenso y descenso controlado en torre de simulación.', 'Rescate'),
('Control de Derrames Peligrosos', 'CONTROL-DE-DERRAME-scaled.jpg', 'Simulación de contención y neutralización de ácido clorhídrico en zona industrial.', 'HAZMAT'),
('Operación de Rescate Acuático', 'talud_formacion1.webp', 'Cadetes navales ejecutando maniobras de rescate costero.', 'Marítimo');

-- Videos
INSERT INTO `videos` (`titulo`, `youtube_id`, `miniatura`) VALUES
('Entrenamiento Táctico de Bomberos Navales', 'dQw4w9WgXcQ', 'imagen-video-1.png'),
('Control de Incendios en Refinerías', 'dQw4w9WgXcQ', 'imagen-video-2.png'),
('Simulador 3D de Espacios Confinados', 'dQw4w9WgXcQ', 'imagen-video-3.png');

-- Empresas Aliadas
INSERT INTO `empresas` (`nombre`, `logo`, `descripcion`) VALUES
('Petroperú', 'bcp.jpg', 'Empresa estatal de hidrocarburos de Perú.'),
('APM Terminals', 'alicorp.jpg', 'Operador del Terminal Norte Multipropósito del Puerto del Callao.');

-- Testimonios
INSERT INTO `testimonios` (`nombre`, `cargo`, `empresa`, `foto`, `comentario`) VALUES
('Ing. Roberto Salazar', 'Gerente de Seguridad Industrial', 'Shougang Hierro Perú S.A.A.', 'AYGroup.webp', 'La capacitación táctica brindada a nuestras brigadas elevó los índices de respuesta a emergencias a un nivel militar de primer orden. Altamente recomendados.'),
('Lic. Carmen Valdivia', 'Jefa de Gestión de Riesgos', 'Refinería La Pampilla - Repsol', 'AYGroup.webp', 'Validar las acreditaciones por DNI de manera instantánea nos ha ahorrado auditorías complejas y garantiza que nuestro personal contratista esté apto al 100%.');

-- Logs del Sistema
INSERT INTO `logs_sistema` (`evento`, `tipo`, `ip`) VALUES
('Base de datos inicializada correctamente', 'success', '127.0.0.1'),
('Administrador inicial por defecto insertado', 'info', '127.0.0.1');
