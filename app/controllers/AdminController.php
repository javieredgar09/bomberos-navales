<?php
namespace App\controllers;

use App\core\Controller;

class AdminController extends Controller {
    private $usuarioModel;
    private $cursoModel;
    private $categoriaModel;
    private $certificadoModel;
    private $noticiaModel;
    private $galeriaModel;
    private $videoModel;
    private $contactoModel;
    private $firmaModel;

    public function __construct() {
        $this->usuarioModel = $this->model('Usuario');
        $this->cursoModel = $this->model('Curso');
        $this->categoriaModel = $this->model('Categoria');
        $this->certificadoModel = $this->model('Certificado');
        $this->noticiaModel = $this->model('Noticia');
        $this->galeriaModel = $this->model('Galeria');
        $this->videoModel = $this->model('Video');
        $this->contactoModel = $this->model('Contacto');
        $this->firmaModel = $this->model('Firma');
    }

    // Login page or Redirect
    public function index() {
        if (isset($_SESSION['user_id']) && $_SESSION['user_rol'] === 'admin') {
            header('Location: ' . URLROOT . '/admin/dashboard');
            exit;
        }

        $data = [
            'title' => 'Acceso de Control Administrativo',
            'activePage' => 'admin',
            'error' => ''
        ];
        
        $this->view('admin/login', $data);
    }

    // Process Login Form
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/admin');
            exit;
        }

        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';

        if (empty($correo) || empty($password)) {
            $this->view('admin/login', [
                'title' => 'Acceso de Control Administrativo',
                'activePage' => 'admin',
                'error' => 'Por favor, complete todos los campos.'
            ]);
            exit;
        }

        $loggedUser = $this->usuarioModel->login($correo, $password);

        if ($loggedUser && $loggedUser->rol === 'admin') {
            $_SESSION['user_id'] = $loggedUser->id;
            $_SESSION['user_nombre'] = $loggedUser->nombre;
            $_SESSION['user_correo'] = $loggedUser->correo;
            $_SESSION['user_rol'] = $loggedUser->rol;

            // Log event
            $db = \App\core\Database::getInstance();
            $db->query("INSERT INTO logs_sistema (evento, tipo, ip) VALUES (:evento, 'info', :ip)");
            $db->bind(':evento', 'Inicio de sesión de administrador: ' . $loggedUser->correo);
            $db->bind(':ip', $_SERVER['REMOTE_ADDR']);
            $db->execute();

            header('Location: ' . URLROOT . '/admin/dashboard');
            exit;
        } else {
            $this->view('admin/login', [
                'title' => 'Acceso de Control Administrativo',
                'activePage' => 'admin',
                'error' => 'Credenciales incorrectas o no posee privilegios administrativos.'
            ]);
            exit;
        }
    }

    // Admin Dashboard
    public function dashboard() {
        $this->checkAdminSession();

        // Obtener estadísticas
        $cursos = $this->cursoModel->getAll();
        $certificados = $this->certificadoModel->getAll();
        $contactos = $this->contactoModel->getAll();
        $noticias = $this->noticiaModel->getAll();

        // Obtener logs del sistema
        $db = \App\core\Database::getInstance();
        $db->query("SELECT * FROM logs_sistema ORDER BY fecha DESC LIMIT 10");
        $logs = $db->resultSet();

        $data = [
            'title' => 'Dashboard de Administración',
            'activePage' => 'admin_dashboard',
            'total_cursos' => count($cursos),
            'total_certificados' => count($certificados),
            'total_contactos' => count($contactos),
            'total_noticias' => count($noticias),
            'logs' => $logs
        ];

        $this->view('admin/dashboard', $data);
    }

    // CRUD: Cursos
    public function cursos($action = null, $id = null) {
        $this->checkAdminSession();

        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            // Procesar guardado
            $imagen = $this->uploadFile('imagen', 'uploads/noticias/');
            $video = $this->uploadFile('video', 'uploads/videos/');

            $slug = $this->slugify($_POST['titulo']);

            $formData = [
                'titulo' => trim($_POST['titulo']),
                'slug' => $slug,
                'code' => trim($_POST['code']),
                'descripcion' => trim($_POST['descripcion']),
                'imagen' => $imagen ?? 'LUCHA-CONTRA-INCENDIOS-scaled.jpg', // fallback
                'video' => $video,
                'duracion' => intval($_POST['duracion']),
                'categoria_id' => intval($_POST['categoria_id']),
                'tutor_name' => trim($_POST['tutor_name']),
                'estado' => $_POST['estado']
            ];

            if ($this->cursoModel->add($formData)) {
                header('Location: ' . URLROOT . '/admin/cursos');
                exit;
            }
        } elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $cursoOld = $this->cursoModel->getById($id);
            
            $imagen = $this->uploadFile('imagen', 'uploads/noticias/');
            $video = $this->uploadFile('video', 'uploads/videos/');

            $slug = $this->slugify($_POST['titulo']);

            $formData = [
                'id' => $id,
                'titulo' => trim($_POST['titulo']),
                'slug' => $slug,
                'code' => trim($_POST['code']),
                'descripcion' => trim($_POST['descripcion']),
                'imagen' => $imagen ?? $cursoOld->imagen,
                'video' => $video ?? $cursoOld->video,
                'duracion' => intval($_POST['duracion']),
                'categoria_id' => intval($_POST['categoria_id']),
                'tutor_name' => trim($_POST['tutor_name']),
                'estado' => $_POST['estado']
            ];

            if ($this->cursoModel->update($formData)) {
                header('Location: ' . URLROOT . '/admin/cursos');
                exit;
            }
        } elseif ($action === 'delete') {
            $this->cursoModel->delete($id);
            header('Location: ' . URLROOT . '/admin/cursos');
            exit;
        }

        // Listar
        $cursos = $this->cursoModel->getAll();
        $categorias = $this->categoriaModel->getAllActive();

        $this->view('admin/cursos', [
            'title' => 'Gestión de Cursos',
            'activePage' => 'admin_cursos',
            'cursos' => $cursos,
            'categorias' => $categorias,
            'editing_id' => ($action === 'edit') ? $id : null,
            'curso_editing' => ($action === 'edit') ? $this->cursoModel->getById($id) : null
        ]);
    }

    // CRUD: Categorias
    public function categorias($action = null, $id = null) {
        $this->checkAdminSession();

        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = $this->slugify($_POST['nombre']);
            $formData = [
                'nombre' => trim($_POST['nombre']),
                'slug' => $slug,
                'code' => trim($_POST['code']),
                'parent_id' => !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null,
                'estado' => $_POST['estado']
            ];

            if ($this->categoriaModel->add($formData)) {
                header('Location: ' . URLROOT . '/admin/categorias');
                exit;
            }
        } elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = $this->slugify($_POST['nombre']);
            $formData = [
                'id' => $id,
                'nombre' => trim($_POST['nombre']),
                'slug' => $slug,
                'code' => trim($_POST['code']),
                'parent_id' => !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null,
                'estado' => $_POST['estado']
            ];

            if ($this->categoriaModel->update($formData)) {
                header('Location: ' . URLROOT . '/admin/categorias');
                exit;
            }
        } elseif ($action === 'delete') {
            $this->categoriaModel->delete($id);
            header('Location: ' . URLROOT . '/admin/categorias');
            exit;
        }

        $categorias = $this->categoriaModel->getAll();

        $this->view('admin/categorias', [
            'title' => 'Gestión de Categorías',
            'activePage' => 'admin_categorias',
            'categorias' => $categorias,
            'editing_id' => ($action === 'edit') ? $id : null,
            'categoria_editing' => ($action === 'edit') ? $this->categoriaModel->getById($id) : null
        ]);
    }

    // CRUD: Firmas Digitales
    public function firmas($action = null, $id = null) {
        $this->checkAdminSession();

        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre']);
            $cargo = trim($_POST['cargo']);
            $tipo = $_POST['tipo'];
            $firmaPath = '';

            // Guardar firma desde Canvas (base64) o Archivo
            if (!empty($_POST['canvas_firma'])) {
                $canvasData = $_POST['canvas_firma'];
                $canvasData = str_replace('data:image/png;base64,', '', $canvasData);
                $canvasData = str_replace(' ', '+', $canvasData);
                
                $uploadsDir = APPROOT . '/../public/uploads/firmas/';
                if (!file_exists($uploadsDir)) {
                    mkdir($uploadsDir, 0755, true);
                }
                $fileName = 'firma_' . time() . '_' . rand(1000, 9999) . '.png';
                file_put_contents($uploadsDir . $fileName, base64_decode($canvasData));
                $firmaPath = 'uploads/firmas/' . $fileName;
            } else {
                $uploaded = $this->uploadFile('file_firma', 'uploads/firmas/');
                if ($uploaded) {
                    $firmaPath = $uploaded;
                }
            }

            if (empty($firmaPath)) {
                $_SESSION['flash_error'] = 'Debe registrar la firma dibujándola o subiendo un archivo PNG.';
                header('Location: ' . URLROOT . '/admin/firmas');
                exit;
            }

            $formData = [
                'nombre' => $nombre,
                'cargo' => $cargo,
                'tipo' => $tipo,
                'firma_path' => $firmaPath
            ];

            if ($this->firmaModel->add($formData)) {
                $_SESSION['flash_success'] = 'Firma digital registrada correctamente.';
            } else {
                $_SESSION['flash_error'] = 'Error al registrar la firma.';
            }
            header('Location: ' . URLROOT . '/admin/firmas');
            exit;

        } elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $fOld = $this->firmaModel->getById($id);
            $nombre = trim($_POST['nombre']);
            $cargo = trim($_POST['cargo']);
            $tipo = $_POST['tipo'];
            $firmaPath = $fOld->firma_path;

            if (!empty($_POST['canvas_firma'])) {
                $canvasData = $_POST['canvas_firma'];
                $canvasData = str_replace('data:image/png;base64,', '', $canvasData);
                $canvasData = str_replace(' ', '+', $canvasData);
                
                $uploadsDir = APPROOT . '/../public/uploads/firmas/';
                if (!file_exists($uploadsDir)) {
                    mkdir($uploadsDir, 0755, true);
                }
                $fileName = 'firma_' . time() . '_' . rand(1000, 9999) . '.png';
                file_put_contents($uploadsDir . $fileName, base64_decode($canvasData));
                $firmaPath = 'uploads/firmas/' . $fileName;
            } else {
                $uploaded = $this->uploadFile('file_firma', 'uploads/firmas/');
                if ($uploaded) {
                    $firmaPath = $uploaded;
                }
            }

            $formData = [
                'id' => $id,
                'nombre' => $nombre,
                'cargo' => $cargo,
                'tipo' => $tipo,
                'firma_path' => $firmaPath
            ];

            if ($this->firmaModel->update($formData)) {
                $_SESSION['flash_success'] = 'Firma digital actualizada correctamente.';
            } else {
                $_SESSION['flash_error'] = 'Error al actualizar la firma.';
            }
            header('Location: ' . URLROOT . '/admin/firmas');
            exit;

        } elseif ($action === 'delete') {
            $this->firmaModel->delete($id);
            $_SESSION['flash_success'] = 'Firma eliminada del sistema.';
            header('Location: ' . URLROOT . '/admin/firmas');
            exit;
        }

        $firmas = $this->firmaModel->getAll();

        $this->view('admin/firmas', [
            'title' => 'Gestión de Firmas Digitales',
            'activePage' => 'admin_firmas',
            'firmas' => $firmas,
            'editing_id' => ($action === 'edit') ? $id : null,
            'firma_editing' => ($action === 'edit') ? $this->firmaModel->getById($id) : null
        ]);
    }

    // CRUD: Certificados
    public function certificados($action = null, $id = null) {
        $this->checkAdminSession();

        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'codigo' => trim($_POST['codigo']),
                'dni' => trim($_POST['dni']),
                'nombres' => trim($_POST['nombres']),
                'empresa' => trim($_POST['empresa']),
                'curso' => trim($_POST['curso']),
                'nota_teorica' => floatval($_POST['nota_teorica']),
                'nota_practica' => floatval($_POST['nota_practica']),
                'nota_final' => floatval($_POST['nota_final']),
                'horas_academicas' => intval($_POST['horas_academicas']),
                'fecha_curso' => $_POST['fecha_curso'],
                'fecha_vigencia' => $_POST['fecha_vigencia'],
                'pdf' => '',
                'estado' => $_POST['estado'],
                'firma_director_id' => !empty($_POST['firma_director_id']) ? intval($_POST['firma_director_id']) : null,
                'firma_instructor_id' => !empty($_POST['firma_instructor_id']) ? intval($_POST['firma_instructor_id']) : null
            ];

            // Generar PDF del certificado automáticamente
            try {
                $generatedPdf = \App\core\PdfGenerator::generate($formData);
                $formData['pdf'] = $generatedPdf;
            } catch (\Exception $e) {
                error_log("Error al generar PDF de certificado: " . $e->getMessage());
            }

            if ($this->certificadoModel->add($formData)) {
                header('Location: ' . URLROOT . '/admin/certificados');
                exit;
            }
        } elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'id' => $id,
                'codigo' => trim($_POST['codigo']),
                'dni' => trim($_POST['dni']),
                'nombres' => trim($_POST['nombres']),
                'empresa' => trim($_POST['empresa']),
                'curso' => trim($_POST['curso']),
                'nota_teorica' => floatval($_POST['nota_teorica']),
                'nota_practica' => floatval($_POST['nota_practica']),
                'nota_final' => floatval($_POST['nota_final']),
                'horas_academicas' => intval($_POST['horas_academicas']),
                'fecha_curso' => $_POST['fecha_curso'],
                'fecha_vigencia' => $_POST['fecha_vigencia'],
                'pdf' => '',
                'estado' => $_POST['estado'],
                'firma_director_id' => !empty($_POST['firma_director_id']) ? intval($_POST['firma_director_id']) : null,
                'firma_instructor_id' => !empty($_POST['firma_instructor_id']) ? intval($_POST['firma_instructor_id']) : null
            ];

            // Regenerar PDF del certificado con los datos editados
            try {
                $generatedPdf = \App\core\PdfGenerator::generate($formData);
                $formData['pdf'] = $generatedPdf;
            } catch (\Exception $e) {
                error_log("Error al editar/generar PDF de certificado: " . $e->getMessage());
                $certOld = $this->certificadoModel->getById($id);
                $formData['pdf'] = $certOld->pdf;
            }

            if ($this->certificadoModel->update($formData)) {
                header('Location: ' . URLROOT . '/admin/certificados');
                exit;
            }
        } elseif ($action === 'delete') {
            $this->certificadoModel->delete($id);
            header('Location: ' . URLROOT . '/admin/certificados');
            exit;
        } elseif ($action === 'firmas' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            // Guardar firmas digitales (archivo subido o datos Base64 de Canvas)
            $imagesDir = APPROOT . '/../public/images/';
            
            // 1. Procesar firma de Director
            if (!empty($_POST['canvas_director'])) {
                $data = $_POST['canvas_director'];
                $data = str_replace('data:image/png;base64,', '', $data);
                $data = str_replace(' ', '+', $data);
                file_put_contents($imagesDir . 'firma_director.png', base64_decode($data));
            } elseif (isset($_FILES['file_director']) && $_FILES['file_director']['error'] === UPLOAD_ERR_OK) {
                move_uploaded_file($_FILES['file_director']['tmp_name'], $imagesDir . 'firma_director.png');
            }

            // 2. Procesar firma de Instructor
            if (!empty($_POST['canvas_instructor'])) {
                $data = $_POST['canvas_instructor'];
                $data = str_replace('data:image/png;base64,', '', $data);
                $data = str_replace(' ', '+', $data);
                file_put_contents($imagesDir . 'firma_instructor.png', base64_decode($data));
            } elseif (isset($_FILES['file_instructor']) && $_FILES['file_instructor']['error'] === UPLOAD_ERR_OK) {
                move_uploaded_file($_FILES['file_instructor']['tmp_name'], $imagesDir . 'firma_instructor.png');
            }

            $_SESSION['flash_success'] = 'Firmas digitales actualizadas correctamente.';
            header('Location: ' . URLROOT . '/admin/certificados');
            exit;
        } elseif ($action === 'import' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['flash_error'] = 'Error al subir el archivo CSV.';
                header('Location: ' . URLROOT . '/admin/certificados');
                exit;
            }

            $course = trim($_POST['curso']);
            $defaultHours = intval($_POST['horas_academicas']);
            $defaultFechaCurso = $_POST['fecha_curso'];
            $defaultFechaVigencia = $_POST['fecha_vigencia'];
            $firmaDirectorId = !empty($_POST['firma_director_id']) ? intval($_POST['firma_director_id']) : null;
            $firmaInstructorId = !empty($_POST['firma_instructor_id']) ? intval($_POST['firma_instructor_id']) : null;

            $fileTmpPath = $_FILES['csv_file']['tmp_name'];
            $fileHandle = fopen($fileTmpPath, 'r');
            
            if ($fileHandle === false) {
                $_SESSION['flash_error'] = 'No se pudo abrir el archivo cargado.';
                header('Location: ' . URLROOT . '/admin/certificados');
                exit;
            }

            // Detectar delimitador (coma o punto y coma)
            $firstLine = fgets($fileHandle);
            $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
            rewind($fileHandle);

            // Saltar cabeceras
            fgetcsv($fileHandle, 1000, $delimiter);

            $importedCount = 0;
            $errors = [];

            while (($row = fgetcsv($fileHandle, 1000, $delimiter)) !== false) {
                if (empty($row) || empty($row[0])) {
                    continue;
                }

                $dni = preg_replace('/[^0-9]/', '', trim($row[0]));
                $nombres = trim($row[1]);
                $empresa = isset($row[2]) ? trim($row[2]) : '';
                $notaTeorica = isset($row[3]) && trim($row[3]) !== '' ? floatval(str_replace(',', '.', trim($row[3]))) : 0.0;
                $notaPractica = isset($row[4]) && trim($row[4]) !== '' ? floatval(str_replace(',', '.', trim($row[4]))) : 0.0;
                $notaFinal = isset($row[5]) && trim($row[5]) !== '' ? floatval(str_replace(',', '.', trim($row[5]))) : 0.0;
                
                $horas = (!empty($row[6])) ? intval(trim($row[6])) : $defaultHours;
                $fechaCurso = (!empty($row[7])) ? trim($row[7]) : $defaultFechaCurso;
                $fechaVigencia = (!empty($row[8])) ? trim($row[8]) : $defaultFechaVigencia;

                $codigo = 'BNP-' . date('Y') . '-' . rand(10000, 99999);

                $formData = [
                    'codigo' => $codigo,
                    'dni' => $dni,
                    'nombres' => $nombres,
                    'empresa' => $empresa,
                    'curso' => $course,
                    'nota_teorica' => $notaTeorica,
                    'nota_practica' => $notaPractica,
                    'nota_final' => $notaFinal,
                    'horas_academicas' => $horas,
                    'fecha_curso' => $fechaCurso,
                    'fecha_vigencia' => $fechaVigencia,
                    'pdf' => '',
                    'estado' => 'vigente',
                    'firma_director_id' => $firmaDirectorId,
                    'firma_instructor_id' => $firmaInstructorId
                ];

                try {
                    $generatedPdf = \App\core\PdfGenerator::generate($formData);
                    $formData['pdf'] = $generatedPdf;
                } catch (\Exception $e) {
                    error_log("Error al generar PDF en importación para $nombres: " . $e->getMessage());
                }

                if ($this->certificadoModel->add($formData)) {
                    $importedCount++;
                } else {
                    $errors[] = "Error al insertar a $nombres (DNI: $dni)";
                }
            }

            fclose($fileHandle);

            $_SESSION['flash_success'] = "Se importaron exitosamente $importedCount participantes.";
            if (!empty($errors)) {
                $_SESSION['flash_warning'] = "Ocurrieron los siguientes errores:<br>" . implode('<br>', $errors);
            }

            header('Location: ' . URLROOT . '/admin/certificados');
            exit;
        }

        $certificados = $this->certificadoModel->getAll();
        $cursos = $this->cursoModel->getAllActive();
        $directores = $this->firmaModel->getAllByType('director');
        $instructores = $this->firmaModel->getAllByType('instructor');

        $this->view('admin/certificados', [
            'title' => 'Gestión de Certificados',
            'activePage' => 'admin_certificados',
            'certificados' => $certificados,
            'cursos' => $cursos,
            'directores' => $directores,
            'instructores' => $instructores,
            'editing_id' => ($action === 'edit') ? $id : null,
            'cert_editing' => ($action === 'edit') ? $this->certificadoModel->getById($id) : null
        ]);
    }

    // CRUD: Noticias (Blog Dinámico)
    public function noticias($action = null, $id = null) {
        $this->checkAdminSession();

        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $imagen = $this->uploadFile('imagen', 'uploads/noticias/');
            $slug = $this->slugify($_POST['titulo']);

            $formData = [
                'titulo' => trim($_POST['titulo']),
                'slug' => $slug,
                'contenido' => $_POST['contenido'],
                'imagen' => $imagen ?? 'LUCHA-CONTRA-INCENDIOS-1-scaled.jpg',
                'estado' => $_POST['estado']
            ];

            if ($this->noticiaModel->add($formData)) {
                header('Location: ' . URLROOT . '/admin/noticias');
                exit;
            }
        } elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $notOld = $this->noticiaModel->getById($id);
            $imagen = $this->uploadFile('imagen', 'uploads/noticias/');
            $slug = $this->slugify($_POST['titulo']);

            $formData = [
                'id' => $id,
                'titulo' => trim($_POST['titulo']),
                'slug' => $slug,
                'contenido' => $_POST['contenido'],
                'imagen' => $imagen ?? $notOld->imagen,
                'estado' => $_POST['estado']
            ];

            if ($this->noticiaModel->update($formData)) {
                header('Location: ' . URLROOT . '/admin/noticias');
                exit;
            }
        } elseif ($action === 'delete') {
            $this->noticiaModel->delete($id);
            header('Location: ' . URLROOT . '/admin/noticias');
            exit;
        }

        $noticias = $this->noticiaModel->getAll();

        $this->view('admin/noticias', [
            'title' => 'Gestión de Noticias',
            'activePage' => 'admin_noticias',
            'noticias' => $noticias,
            'editing_id' => ($action === 'edit') ? $id : null,
            'noticia_editing' => ($action === 'edit') ? $this->noticiaModel->getById($id) : null
        ]);
    }

    // CRUD: Galería (Fotos)
    public function galeria($action = null, $id = null) {
        $this->checkAdminSession();

        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $imagen = $this->uploadFile('imagen', 'uploads/galeria/');

            $formData = [
                'titulo' => trim($_POST['titulo']),
                'imagen' => $imagen ?? 'talud_formacion1.webp',
                'descripcion' => trim($_POST['descripcion']),
                'album' => trim($_POST['album']),
                'estado' => $_POST['estado']
            ];

            if ($this->galeriaModel->add($formData)) {
                header('Location: ' . URLROOT . '/admin/galeria');
                exit;
            }
        } elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $galOld = $this->galeriaModel->getById($id);
            $imagen = $this->uploadFile('imagen', 'uploads/galeria/');

            $formData = [
                'id' => $id,
                'titulo' => trim($_POST['titulo']),
                'imagen' => $imagen ?? $galOld->imagen,
                'descripcion' => trim($_POST['descripcion']),
                'album' => trim($_POST['album']),
                'estado' => $_POST['estado']
            ];

            if ($this->galeriaModel->update($formData)) {
                header('Location: ' . URLROOT . '/admin/galeria');
                exit;
            }
        } elseif ($action === 'delete') {
            $this->galeriaModel->delete($id);
            header('Location: ' . URLROOT . '/admin/galeria');
            exit;
        }

        $fotos = $this->galeriaModel->getAll();

        $this->view('admin/galeria', [
            'title' => 'Gestión de Galería',
            'activePage' => 'admin_galeria',
            'fotos' => $fotos,
            'editing_id' => ($action === 'edit') ? $id : null,
            'foto_editing' => ($action === 'edit') ? $this->galeriaModel->getById($id) : null
        ]);
    }

    // CRUD: Videos
    public function videos($action = null, $id = null) {
        $this->checkAdminSession();

        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'titulo' => trim($_POST['titulo']),
                'youtube_id' => trim($_POST['youtube_id']),
                'miniatura' => 'imagen-video-1.png',
                'estado' => $_POST['estado']
            ];

            if ($this->videoModel->add($formData)) {
                header('Location: ' . URLROOT . '/admin/videos');
                exit;
            }
        } elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'id' => $id,
                'titulo' => trim($_POST['titulo']),
                'youtube_id' => trim($_POST['youtube_id']),
                'miniatura' => 'imagen-video-1.png',
                'estado' => $_POST['estado']
            ];

            if ($this->videoModel->update($formData)) {
                header('Location: ' . URLROOT . '/admin/videos');
                exit;
            }
        } elseif ($action === 'delete') {
            $this->videoModel->delete($id);
            header('Location: ' . URLROOT . '/admin/videos');
            exit;
        }

        $videos = $this->videoModel->getAll();

        $this->view('admin/videos', [
            'title' => 'Gestión de Videos',
            'activePage' => 'admin_videos',
            'videos' => $videos,
            'editing_id' => ($action === 'edit') ? $id : null,
            'video_editing' => ($action === 'edit') ? $this->videoModel->getById($id) : null
        ]);
    }

    // Logs del Sistema
    public function logs() {
        $this->checkAdminSession();

        $db = \App\core\Database::getInstance();
        $db->query("SELECT * FROM logs_sistema ORDER BY fecha DESC");
        $logs = $db->resultSet();

        $this->view('admin/logs', [
            'title' => 'Bitácora de Auditoría y Seguridad',
            'activePage' => 'admin_logs',
            'logs' => $logs
        ]);
    }

    // Helper: Validar sesión de administrador
    private function checkAdminSession() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . URLROOT . '/admin');
            exit;
        }
    }

    // Helper: Procesar subidas de archivos de manera segura
    private function uploadFile($name, $folder) {
        if (!isset($_FILES[$name]) || $_FILES[$name]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $targetDir = APPROOT . '/../public/' . $folder;
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $fileName = time() . '_' . basename($_FILES[$name]['name']);
        $targetFile = $targetDir . $fileName;

        // Validar tipo de archivo
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'mp4'];
        
        if (!in_array($fileType, $allowedTypes)) {
            return null;
        }

        if (move_uploaded_file($_FILES[$name]['tmp_name'], $targetFile)) {
            return $folder . $fileName;
        }

        return null;
    }

    // Helper: Generar slugs limpios
    private function slugify($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return empty($text) ? 'n-a' : $text;
    }
}
