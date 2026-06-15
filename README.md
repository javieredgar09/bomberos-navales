# 🚒 Plataforma Digital - Escuela de Bomberos Navales del Perú

Plataforma web integral para la gestión de cursos, certificados, galerías y contacto de la Escuela de Bomberos Navales del Perú.

## 📋 Características

- **Campus Virtual**: Cursos con videos, materiales y evaluaciones
- **Gestión de Certificados**: Validación de certificaciones con DNI
- **Panel Administrativo**: Gestión de usuarios, cursos, certificados y galería
- **Galería Multimedia**: Fotos y videos de entrenamientos
- **Sistema de Contacto**: Formulario de consultas y contacto
- **Blog**: Noticias y actualizaciones
- **Certificados PDF**: Generación automática de certificados

## 🛠️ Stack Tecnológico

### Backend
- **PHP 7.4+**
- **MySQL 5.7+**
- **PDO** para acceso a base de datos
- **FPDF** para generación de certificados

### Frontend
- **HTML5/CSS3**
- **JavaScript vanilla**
- **Bootstrap (opcional)

## 📦 Instalación

### Requisitos
- XAMPP (o similar) con PHP 7.4+ y MySQL 5.7+
- Composer (para gestión de dependencias)

### Pasos

1. **Clonar el repositorio**
```bash
git clone https://github.com/tu-usuario/bomberos-navales.git
cd bomberos-navales
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar base de datos**
```bash
# Importar el schema
mysql -u root < database.sql
```

4. **Configurar variables de entorno**
Edita `app/config/config.php` con tus credenciales:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'tu_contraseña');
define('DB_NAME', 'bomberos_navales');
```

5. **Iniciar servidor local**
```bash
# Via XAMPP
# Inicia Apache y MySQL desde el panel de control
# Accede a http://localhost/bomberos-navales
```

## 📂 Estructura del Proyecto

```
bomberos-navales/
├── app/
│   ├── config/              # Configuración global
│   ├── controllers/         # Lógica de controladores
│   ├── core/                # Núcleo del framework (MVC)
│   ├── models/              # Modelos de datos
│   └── views/               # Vistas/Templates
├── public/                  # Archivos públicos (CSS, JS, imágenes)
├── sql/                     # Scripts de base de datos
├── vendor/                  # Dependencias de Composer
├── database.sql             # Schema principal
└── composer.json            # Configuración de Composer
```

## 🔐 Credenciales Iniciales

**Usuario Admin**
- Email: `admin@bnav.edu.pe`
- Contraseña: `admin123`

**Usuario Cadete**
- Email: `cadete@bnav.edu.pe`
- Contraseña: `admin123`

⚠️ **IMPORTANTE**: Cambia estas contraseñas en producción.

## 📝 Comandos Útiles

### Base de datos
```bash
# Importar schema
mysql -u root bomberos_navales < database.sql

# Hacer respaldo
mysqldump -u root bomberos_navales > backup_$(date +%Y%m%d).sql

# Ejecutar migraciones
mysql -u root bomberos_navales < sql/migration_add_firma_columns.sql
```

### Composer
```bash
# Actualizar dependencias
composer update

# Autoload de clases
composer dump-autoload
```

## 🚀 Despliegue

Para producción:

1. Cambiar `DEBUG_MODE` a `false` en `app/config/config.php`
2. Configurar credenciales reales de base de datos
3. Usar HTTPS
4. Implementar validación de entrada robusta
5. Configurar copias de seguridad automáticas

## 📧 Soporte

Para reportar bugs o sugerencias, crea un issue en el repositorio.

## 📄 Licencia

Proyecto propietario - Escuela de Bomberos Navales del Perú

## 👥 Contribuidores

- Equipo de Desarrollo Digital

---

**Última actualización**: Junio 2026
