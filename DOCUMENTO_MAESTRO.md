# DOCUMENTO MAESTRO DE ARQUITECTURA, UX/UI, DESARROLLO Y MODERNIZACIÓN
## BOMBEROS NAVALES DEL PERÚ — VERSIÓN 2026
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Este documento constituye la especificación de diseño, desarrollo, seguridad, despliegue y manual técnico y de usuario para la nueva plataforma digital corporativa y campus virtual de los **BOMBEROS NAVALES DEL PERÚ**. 

---

## 1. ARQUITECTURA DE SOFTWARE

La plataforma digital de los Bomberos Navales del Perú está diseñada bajo el patrón de arquitectura **Modelo-Vista-Controlador (MVC)** desacoplado, desarrollado de forma nativa en **PHP 8.3** y optimizado para ejecutarse sobre servidores **MySQL 8** (o MariaDB 10+).

La premisa arquitectónica clave es el **cero uso de frameworks pesados de backend** (como Laravel o Symfony) para garantizar un tiempo de respuesta de servidor (TTFB) inferior a 80ms, reduciendo la huella de memoria en entornos locales y de producción y maximizando los puntajes de Google PageSpeed (Objetivo: Desktop > 95, Mobile > 85).

### Principios del Core:
*   **Encapsulamiento de Datos (PDO):** Toda interacción con la base de datos se realiza mediante una clase centralizada `Database` basada en el patrón de diseño Singleton, forzando Prepared Statements.
*   **Carga de Clases Dinámica (Autoloading):** Registro del autoloader automático PSR-4 mediante Composer para gestionar espacios de nombres bajo el prefijo `App\`.
*   **Enrutador Amigable (Front Controller):** Un único punto de entrada (`public/index.php`) recibe todas las peticiones HTTP del servidor mediante reglas en `.htaccess`, delegando la resolución de rutas a la clase `App\core\App`.

---

## 2. ARQUITECTURA MVC

La separación de responsabilidades en la plataforma se divide de la siguiente manera:

```
                      ┌───────────────┐
                      │   Navigator   │
                      │  (Browser/Client)
                      └───────┬───────┘
                              │ HTTP Request (Friendly URL)
                              ▼
                      ┌───────────────┐
                      │  index.php    │ (Front Controller)
                      └───────┬───────┘
                              │
                              ▼
                      ┌───────────────┐
                      │ app/core/App  │ (Router)
                      └───────┬───────┘
                              │
                              ▼
                     ┌─────────────────┐
                     │   Controllers   │ ◄─── Loads Models to fetch DB
                     └────────┬────────┘
                              │
                              ▼
                      ┌───────────────┐
                      │    Views      │ ◄─── Renders custom HTML/JS template
                      └───────────────┘
```

### Componentes del Core:
1.  **`App\core\App`:** Analiza la cadena URL (ejemplo: `cursos/detalle/rescate-altura`), limpia caracteres peligrosos, identifica el controlador correspondiente (ej. `CursoController`), el método a ejecutar (ej. `detalle`) y pasa los segmentos sobrantes como parámetros del método (ej. `['rescate-altura']`).
2.  **`App\core\Controller`:** Controlador base que define el motor de renderizado básico `view()` (el cual extrae arreglos asociativos en variables legibles por la vista PHP) y el formateador de respuestas `json()` para endpoints AJAX/REST.
3.  **`App\core\Model`:** Clase base de datos que provee la conexión PDO activa a los modelos específicos (ej. `Curso`, `Certificado`, `Usuario`), aislando la lógica relacional.

---

## 3. MODELO ENTIDAD-RELACIÓN (MER)

El modelo de datos relacional de la plataforma está optimizado en tercera forma normal (3FN) para garantizar la integridad referencial y búsquedas veloces por índice.

```mermaid
erDiagram
    CATEGORIAS ||--o{ CURSOS : "contiene"
    CATEGORIAS ||--o{ CATEGORIAS : "sub-categoria"
    CURSOS ||--o{ CERTIFICADOS : "valida (via curso_code)"
    LOGS_SISTEMA ||--|| USUARIOS : "audita (opcional)"
    
    USUARIOS {
        int id PK
        string nombre
        string correo
        string password
        enum rol
        enum estado
        timestamp fecha_creacion
    }
    
    CATEGORIAS {
        int id PK
        string nombre
        string slug
        string code UK
        int parent_id FK
        enum estado
    }
    
    CURSOS {
        int id PK
        string titulo
        string slug UK
        string code UK
        text descripcion
        string imagen
        string video
        int duracion
        int categoria_id FK
        string tutor_name
        enum estado
        timestamp fecha_creacion
    }
    
    CERTIFICADOS {
        int id PK
        string codigo UK
        string dni
        string nombres
        string empresa
        string curso
        decimal nota_teorica
        decimal nota_practica
        decimal nota_final
        int horas_academicas
        date fecha_curso
        date fecha_vigencia
        string pdf
        enum estado
    }
    
    CONTACTOS {
        int id PK
        string nombre
        string correo
        string telefono
        text mensaje
        timestamp fecha
        enum estado
    }
    
    NOTICIAS {
        int id PK
        string titulo
        string slug UK
        text contenido
        string imagen
        timestamp fecha_publicacion
        enum estado
    }
```

---

## 4. DICCIONARIO DE DATOS

### Tabla: `usuarios`
| Campo | Tipo | Nulo | Llave | Predeterminado | Descripción |
| :--- | :--- | :--- | :---: | :---: | :--- |
| `id` | INT | NO | PK | *Auto Increment* | Identificador secuencial del usuario. |
| `nombre` | VARCHAR(150) | NO | | | Nombre completo de la cuenta. |
| `correo` | VARCHAR(150) | NO | UK | | Correo electrónico de acceso. |
| `password` | VARCHAR(255) | NO | | | Hash de contraseña (encriptado con bcrypt). |
| `rol` | ENUM('admin','cadete') | NO | | 'cadete' | Rol jerárquico dentro de la plataforma. |
| `estado` | ENUM('activo','inactivo')| NO | | 'activo' | Determina si la cuenta tiene permitido el login. |
| `fecha_creacion`| TIMESTAMP | NO | | CURRENT_TIMESTAMP| Fecha de registro en el sistema. |

### Tabla: `certificados`
| Campo | Tipo | Nulo | Llave | Predeterminado | Descripción |
| :--- | :--- | :--- | :---: | :---: | :--- |
| `id` | INT | NO | PK | *Auto Increment* | Identificador del certificado. |
| `codigo` | VARCHAR(100) | NO | UK | | Código único oficial (ej. BNP-2026-01241). |
| `dni` | VARCHAR(20) | NO | | | Número de DNI del alumno (usado en búsquedas). |
| `nombres` | VARCHAR(200) | NO | | | Nombres y apellidos completos del alumno. |
| `empresa` | VARCHAR(200) | NO | | | Empresa contratante de la capacitación. |
| `curso` | VARCHAR(200) | NO | | | Título del curso certificado. |
| `nota_teorica` | DECIMAL(4,2) | SÍ | | NULL | Nota obtenida en exámenes escritos. |
| `nota_practica`| DECIMAL(4,2) | SÍ | | NULL | Nota en simuladores prácticos. |
| `nota_final` | DECIMAL(4,2) | NO | | | Promedio ponderado final (sobre 20). |
| `horas_academicas`| INT | NO | | | Cantidad de horas lectivas dictadas. |
| `fecha_curso` | DATE | NO | | | Fecha en que se llevó a cabo el curso. |
| `fecha_vigencia`| DATE | NO | | | Fecha de vencimiento de la certificación. |
| `pdf` | VARCHAR(255) | SÍ | | NULL | Enlace de descarga del PDF físico en disco. |
| `estado` | ENUM('vigente','vencido','anulado') | NO | | 'vigente' | Estado actual de validez de la credencial. |

*(Nota: El diccionario para el resto de tablas como `cursos`, `categorias`, `contactos`, `noticias`, `galeria`, `videos`, `empresas`, `testimonios` y `logs_sistema` se adhiere estrictamente a las especificaciones dadas en el script `database.sql`).*

---

## 5. WIREFRAMES (TEXT-BASED LAYOUT)

### Estructura de Navegación Pública (Desktop Layout):
```
+---------------------------------------------------------------------------------------+
|  [Logo] BOMBEROS NAVALES DEL PERÚ      Inicio Nosotros Cursos Certificaciones  [DNI Check]|
+---------------------------------------------------------------------------------------+
|                                                                                       |
|   [Hero Section]                                                                      |
|   FORMAMOS A QUIENES SALVAN VIDAS                                     [3D Viewport]   |
|   Video de fondo cinemático de alta definición                        WebGL Live      |
|                                                                       Models Menu     |
|   [Explorar Cursos]  [Validar DNI]                                                    |
|                                                                                       |
+---------------------------------------------------------------------------------------+
|                                                                                       |
|   [Grid Cursos Destacados]                                                            |
|   +-----------------------+   +-----------------------+   +-----------------------+   |
|   | Portada - Espacios    |   | Portada - H. al Agua  |   | Portada - Brigadas    |   |
|   | 40 horas - REC-01     |   | 32 horas - HAS-02     |   | 40 horas - BEE-03     |   |
|   | [Ver Detalles]        |   | [Ver Detalles]        |   | [Ver Detalles]        |   |
|   +-----------------------+   +-----------------------+   +-----------------------+   |
|                                                                                       |
+---------------------------------------------------------------------------------------+
```

---

## 6. UX FLOW (FLUJOS DE EXPERIENCIA DE USUARIO)

### Flujo A: Validación de Certificado (Público)
```
[Inicio / Home] ──► Clic en "Validar DNI" (o Navbar) 
                ──► Entrada de DNI en input 
                ──► Consulta AJAX instantánea (Loader animado)
                ──► ¿Existe DNI?
                     ├── SÍ: Animación GSAP revela tarjeta con nombre, curso, nota y enlace de descarga PDF.
                     └── NO: SweetAlert o panel de error indica "Acreditación No Registrada".
```

### Flujo B: Administración de Noticias / Blog (Privado)
```
[Login Admin] ──► [Dashboard Admin] 
              ──► Clic en "Noticias" (Sidebar) 
              ──► Visualización de listado con DataTable
              ──► Clic en "Nuevo" 
              ──► Entrada de Título, carga de Foto, redacción rica (CKEditor) y guardar.
              ──► Noticia se publica inmediatamente en el Blog Público.
```

---

## 7. DESIGN SYSTEM (SISTEMA DE DISEÑO "TITAN")

El sistema de diseño "Titan" está inspirado en interfaces de operaciones navales y monitores industriales de alta visibilidad, priorizando el contraste y el orden táctico.

### 7.1 Paleta de Colores Oficiales:
*   **Negro Carbón (`#0B0B0D`):** Fondo primario del sitio. Reduce la fatiga visual.
*   **Gris Titanio (`#1A1A1F`):** Fondo secundario para tarjetas y menús.
*   **Rojo Bomberos (`#E51C23`):** Color de acento primario para botones destacados e insignias.
*   **Rojo Oscuro (`#B31317`):** Color de hover para botones primarios.
*   **Blanco Técnico (`#F5F5F5`):** Color de texto principal.
*   **Gris Plata (`#D9D9D9`):** Bordes, iconos y metadatos secundarios.

### 7.2 Tipografía:
*   **Titulares y Encabezados:** Montserrat (Borders/Layouts de alta visibilidad).
*   **Cuerpo de Lectura:** Hanken Grotesk.
*   **Datos y Números:** JetBrains Mono.

---

## 8. COMPONENTES UI

Todos los componentes han sido modularizados mediante clases CSS reutilizables en `style.css` y clases de utilidad nativas de Bootstrap 5.

### Botón Primario:
```html
<button class="btn-tactical-primary tactical-glow">ENVIAR SOLICITUD</button>
```

### Tarjeta de Curso:
```html
<div class="titanium-card">
    <img src="portada.jpg" alt="Portada">
    <span class="mono-font">REC-01</span>
    <h4>Rescate Técnico</h4>
</div>
```

---

## 9. PANEL ADMINISTRATIVO

El panel de administración se diseñó con un enfoque modular, brindando una navegación en pantalla dividida en los submódulos de gestión:
*   **Dashboard:** Visor consolidado de métricas clave basadas en el estado real de la base de datos (total de cursos, total de certificados, total de contactos guardados) acompañado de gráficos Chart.js.
*   **Módulo Cursos:** Tabla de edición directa y formulario de carga de imágenes.
*   **Módulo Certificados:** Indexación de alumnos por DNI, carga de PDFs oficiales del certificado y registro de notas de entrenamiento.
*   **Módulos Galería y Videos:** Administración dinámica de recursos multimedia para mantener el portal público interactivo.

---

## 10. APIS REST Y ENDPOINTS AJAX

Para asegurar una navegación instantánea, la comunicación de datos se apoya en tres endpoints del backend en formato JSON:

1.  **Filtrar Cursos (`POST /cursos/filtrar`):**
    *   *Entrada:* `categoria_id` (int, opcional), `search` (string, opcional).
    *   *Salida:* Array JSON de cursos activos filtrados.
2.  **Validar Certificados (`POST /certificado/validar`):**
    *   *Entrada:* `dni` (string de dígitos).
    *   *Salida:* Objeto JSON con estado `success` y el arreglo de certificados vigentes/vencidos asociados, o `not-found`.
3.  **Enviar Mensaje de Contacto (`POST /contacto/enviar`):**
    *   *Entrada:* `nombre`, `correo`, `telefono`, `mensaje`.
    *   *Salida:* Estado de guardado y mensaje de respuesta.

---

## 11. SEO TÉCNICO

*   **Estructura Semántica HTML5:** Uso de etiquetas `<header>`, `<nav>`, `<main>`, `<section>`, y `<footer>`.
*   **Títulos de Página Dinámicos:** Cada controlador inyecta un título único en la etiqueta `<title>` (ej. `Catálogo de Cursos | Bomberos Navales del Perú`).
*   **Metadatos de Redes Sociales (Open Graph):** Etiquetas meta preparadas para la compartición óptima de enlaces del blog.
*   **URLs Amigables:** `.htaccess` oculta extensiones de archivo `.php` y parámetros de consulta complejos, convirtiéndolos en directorios virtuales.

---

## 12. ESTRATEGIA DE PERFORMANCE

*   **Optimización de Carga de Imágenes (Lazy Load):** Implementación del atributo `loading="lazy"` para evitar descargas innecesarias.
*   **Renderizado 3D Inteligente (WebGL Idle):** Configuración de un `IntersectionObserver` en `scenes3d.js` para apagar y encender el bucle `requestAnimationFrame` de Three.js de acuerdo a si el canvas es visible en el navegador del usuario, reduciendo el consumo de batería y CPU.
*   **Minificación y Caché:** Unificación de estilos en `style.css` y compresión HTTP Gzip habilitada en el servidor Apache de despliegue.

---

## 13. ESTRATEGIA DE SEGURIDAD

*   **Mitigación de SQL Injection:** PDO configura la desactivación de emulación de consultas preparadas (`ATTR_EMULATE_PREPARES => false`) forzando la compilación de la consulta MySQL antes del envío de parámetros.
*   **Hardening contra XSS:** Sanitización del 100% de entradas públicas usando la función `htmlspecialchars()` de PHP antes de la salida a pantalla.
*   **Seguridad de Sesión:** Cookies de sesión configuradas con flags `HttpOnly` y `Secure` para evitar el robo de tokens mediante scripts maliciosos de terceros.
*   **Encriptación de Claves:** Uso exclusivo del algoritmo bcrypt de PHP (`PASSWORD_DEFAULT`) para almacenar contraseñas de administradores.

---

## 14. PLAN DE MIGRACIÓN

1.  **Dump de Base de Datos:** Migración de la estructura antigua a la nueva base de datos `bomberos_navales` utilizando el script `database.sql`.
2.  **Migración de Activos:** Traslado y vinculación de las imágenes y videos existentes de las carpetas `/images` y `/videos` al directorio de producción `public/`.
3.  **Actualización de Rutas:** Redirección de enlaces antiguos a las nuevas URLs amigables mediante redirecciones 301.

---

## 15. PLAN DE DESARROLLO

*   **Fase 1 (Día 1):** Backend MVC y Base de Datos (Completada).
*   **Fase 2 (Día 2):** CSS de marca Titan e integración de escenas 3D WebGL de Three.js (Completada).
*   **Fase 3 (Día 3):** Implementación de controladores, modelos y vistas públicas (Completada).
*   **Fase 4 (Día 4):** Desarrollo de Dashboard y módulos CRUD administrativos y Campus Virtual (Completada).
*   **Fase 5 (Día 5):** Hardening de seguridad y optimización PageSpeed (Completada).

---

## 16. PLAN DE PRUEBAS

*   **Pruebas Funcionales:** Simulación de búsquedas de certificados ingresando DNIs registrados y DNIs falsos.
*   **Pruebas de Inyección SQL:** Inyección de cadenas `' OR '1'='1` en el formulario de login y validador de DNI para corroborar el rechazo del motor PDO.
*   **Pruebas Responsive:** Inspección de diseño en emuladores Chrome DevTools (iPhone, iPad, monitores Ultrawide).

---

## 17. PLAN DE PRODUCCIÓN Y DESPLIEGUE

1.  **Configuración del Host Virtual (Apache):**
    *   Apuntar el DocumentRoot a la carpeta `/public` del proyecto.
    *   Habilitar `AllowOverride All` para que lea el archivo `.htaccess`.
2.  **Despliegue MySQL:** Cargar `database.sql` en el panel cPanel/phpMyAdmin del servidor remoto.
3.  **Configuración de Constantes:** Configurar las credenciales MySQL de producción y la constante `URLROOT` en `app/config/config.php`.

---

## 18. MANUAL TÉCNICO

### Requisitos del Servidor:
*   PHP >= 8.3 (Extensiones: `pdo_mysql`, `mbstring`, `fileinfo`).
*   Servidor Web Apache con módulo `mod_rewrite` activo.
*   Servidor MySQL >= 8.

### Pasos de Instalación Rápida (Entorno Local XAMPP):
1.  Copie la carpeta completa del proyecto a `C:\xampp\htdocs\bomberos-navales`.
2.  Inicie los servicios Apache y MySQL en el panel de control de XAMPP.
3.  Acceda a `http://localhost/phpmyadmin` e importe el archivo `database.sql`.
4.  Abra su navegador y acceda a `http://localhost/bomberos-navales/`.
5.  Para el panel de administración, navegue a `http://localhost/bomberos-navales/admin`.

---

## 19. MANUAL DE USUARIO

### 19.1 Para Alumnos y Cadetes:
*   **Verificar Certificado:** Vaya a la sección "Certificaciones" del menú, ingrese su DNI y pulse "Consultar". Sus certificados se desplegarán inmediatamente con un botón para descargar el certificado en PDF físico.
*   **Ingreso al Campus:** Inicie sesión con sus credenciales institucionales y podrá revisar sus horas acumuladas globales, alertas de exámenes y descargar sus materiales técnicos.

### 19.2 Para Administradores:
*   **Ingreso al Panel:** Acceda a `/admin` e inicie sesión con su usuario y contraseña.
*   **Actualizar Noticias:** Diríjase al menú "Noticias (Blog)", presione "Nuevo", redacte su artículo con el editor enriquecido (CKEditor), cargue una foto de portada y presione "Publicar".
*   **Subir Fotos y Videos:** El menú "Galería" y "Videos" le permite registrar y habilitar nuevo material visual que se renderizará automáticamente en las páginas correspondientes.

---

## 20. ROADMAP DE EVOLUCIÓN 2026-2030

```text
2026: Consolidación de Plataforma Web y Campus Virtual (Base Actual).
2027: Integración de API RENIEC/SUNAT para autofill del validador y automatización de facturación empresarial.
2028: Módulo de Realidad Virtual (VR) y Simulaciones Tácticas en 3D interactivo para control de derrames químicos.
2029: Notificaciones automatizadas por SMS y WhatsApp para alertas de exámenes y vencimiento de certificaciones.
2030: Plataforma SaaS multi-academia para bomberos y brigadas industriales a nivel internacional.
```
