<?php
namespace App\core;

use FPDF;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;

// Clase para soportar opacidad (Alpha) en imágenes y trazados FPDF
class PDF_Alpha extends FPDF {
    protected $extgstates = [];

    public function SetAlpha($alpha, $blendMode = 'Normal') {
        // Establecer opacidad para stroking (CA) y non-stroking (ca)
        $gs = $this->AddExtGState(['ca' => $alpha, 'CA' => $alpha, 'BM' => '/' . $blendMode]);
        $this->SetExtGState($gs);
    }

    protected function AddExtGState($parms) {
        $n = count($this->extgstates) + 1;
        $this->extgstates[$n] = $parms;
        return $n;
    }

    protected function SetExtGState($gs) {
        $this->_out(sprintf('/GS%d gs', $gs));
    }

    protected function _enddoc() {
        if (!empty($this->extgstates) && $this->PDFVersion < '1.4') {
            $this->PDFVersion = '1.4';
        }
        parent::_enddoc();
    }

    protected function _putextgstates() {
        for ($i = 1; $i <= count($this->extgstates); $i++) {
            $this->_newobj();
            $this->extgstates[$i]['n'] = $this->n;
            $this->_put('<</Type /ExtGState');
            $parms = $this->extgstates[$i];
            $this->_put(sprintf('/ca %.2F', $parms['ca']));
            $this->_put(sprintf('/CA %.2F', $parms['CA']));
            $this->_put('/BM ' . $parms['BM']);
            $this->_put('>>');
            $this->_put('_endobj');
        }
    }

    protected function _putresourcedict() {
        parent::_putresourcedict();
        $this->_put('/ExtGState <<');
        foreach ($this->extgstates as $k => $v) {
            $this->_put('/GS' . $k . ' ' . $v['n'] . ' 0 R');
        }
        $this->_put('>>');
    }

    protected function _putresources() {
        $this->_putextgstates();
        parent::_putresources();
    }
}

class PdfGenerator {
    /**
     * Generar certificado PDF automáticamente
     *
     * @param array $data Datos del certificado
     * @return string Ruta relativa del PDF generado
     */
    public static function generate($data) {
        // Asegurar que la carpeta de destino exista
        $targetDir = APPROOT . '/../public/uploads/certificados/';
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Obtener firmas desde la Base de Datos si están vinculadas
        $directorName = 'My. CBP. Jerson García B.';
        $directorCargo = 'Director General';
        $firmaDirectorFile = APPROOT . '/../public/images/firma_director.png'; // fallback

        $instructorName = 'Inst. Acreditado BNP';
        $instructorCargo = 'Instructor Acreditado';
        $firmaInstructorFile = APPROOT . '/../public/images/firma_instructor.png'; // fallback

        $db = \App\core\Database::getInstance();

        if (!empty($data['firma_director_id'])) {
            $db->query("SELECT * FROM firmas WHERE id = :id");
            $db->bind(':id', $data['firma_director_id']);
            $fDir = $db->single();
            if ($fDir) {
                $directorName = $fDir->nombre;
                $directorCargo = $fDir->cargo;
                $firmaDirectorFile = APPROOT . '/../public/' . $fDir->firma_path;
            }
        }

        if (!empty($data['firma_instructor_id'])) {
            $db->query("SELECT * FROM firmas WHERE id = :id");
            $db->bind(':id', $data['firma_instructor_id']);
            $fInst = $db->single();
            if ($fInst) {
                $instructorName = $fInst->nombre;
                $instructorCargo = $fInst->cargo;
                $firmaInstructorFile = APPROOT . '/../public/' . $fInst->firma_path;
            }
        }

        // Asegurar que las imágenes de firma existan, si no, dibujarlas
        if (!file_exists($firmaDirectorFile)) {
            $dirForGD = APPROOT . '/../public/uploads/firmas/';
            if (!file_exists($dirForGD)) {
                mkdir($dirForGD, 0755, true);
            }
            $firmaDirectorFile = $dirForGD . 'temp_director_' . ($data['firma_director_id'] ?? 'default') . '.png';
            self::drawCursiveSignature($firmaDirectorFile, "Director");
        }
        if (!file_exists($firmaInstructorFile)) {
            $dirForGD = APPROOT . '/../public/uploads/firmas/';
            if (!file_exists($dirForGD)) {
                mkdir($dirForGD, 0755, true);
            }
            $firmaInstructorFile = $dirForGD . 'temp_instructor_' . ($data['firma_instructor_id'] ?? 'default') . '.png';
            self::drawCursiveSignature($firmaInstructorFile, "Instructor");
        }

        // Nombre de archivo y rutas
        $fileName = $data['codigo'] . '.pdf';
        $pdfPath = $targetDir . $fileName;

        // Crear instancia de FPDF con soporte de opacidad (Landscape, mm, A4)
        $pdf = new PDF_Alpha('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);

        // 1. Marca de agua central (Logo con opacidad al 7%)
        $logoWatermark = APPROOT . '/../public/images/LOGO-01.png';
        if (file_exists($logoWatermark)) {
            $pdf->SetAlpha(0.07);
            // Centrar logo en el lienzo A4 Landscape (297x210)
            $pdf->Image($logoWatermark, (297 - 110) / 2, (210 - 110) / 2, 110, 110);
            $pdf->SetAlpha(1.0);
        }

        // 2. Bordes en la paleta de colores del logo
        // Borde Exterior: Azul Marino (#0F172A)
        $pdf->SetDrawColor(15, 23, 42);
        $pdf->SetLineWidth(1.5);
        $pdf->Rect(10, 10, 277, 190, 'D');

        // Borde Interior: Rojo (#C62828)
        $pdf->SetDrawColor(198, 40, 40);
        $pdf->SetLineWidth(0.5);
        $pdf->Rect(12, 12, 273, 186, 'D');

        // Detalles en las esquinas: Dorado (#C5A059)
        $pdf->SetDrawColor(197, 160, 89);
        $pdf->SetLineWidth(0.75);
        // Superior Izquierda
        $pdf->Line(11, 11, 25, 11);
        $pdf->Line(11, 11, 11, 25);
        // Superior Derecha
        $pdf->Line(286, 11, 272, 11);
        $pdf->Line(286, 11, 286, 25);
        // Inferior Izquierda
        $pdf->Line(11, 199, 25, 199);
        $pdf->Line(11, 199, 11, 185);
        // Inferior Derecha
        $pdf->Line(286, 199, 272, 199);
        $pdf->Line(286, 199, 286, 185);

        // 3. Cabecera (Logo institucional y textos a la derecha)
        $logoHeader = APPROOT . '/../public/images/LOGO-01.png';
        if (file_exists($logoHeader)) {
            $pdf->Image($logoHeader, 20, 18, 28, 28);
        }

        $pdf->SetTextColor(198, 40, 40); // Rojo
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->SetXY(53, 18);
        $pdf->Cell(0, 8, self::toIso('BOMBEROS NAVALES DEL PERÚ'), 0, 1);

        $pdf->SetTextColor(15, 23, 42); // Azul Marino
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetX(53);
        $pdf->Cell(0, 5, self::toIso('CENTRO DE CAPACITACIÓN Y ENTRENAMIENTO TÁCTICO'), 0, 1);

        $pdf->SetTextColor(100, 116, 139); // Gris
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetX(53);
        $pdf->Cell(0, 4, self::toIso('RESOLUCIÓN DE ACREDITACIÓN DE COMPETENCIAS LABORALES Y OPERATIVAS'), 0, 1);

        // Línea divisoria de cabecera (Azul Marino y Dorado)
        $pdf->SetDrawColor(15, 23, 42);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(20, 52, 277, 52);

        $pdf->SetDrawColor(197, 160, 89);
        $pdf->SetLineWidth(0.25);
        $pdf->Line(20, 53.5, 277, 53.5);

        // 4. Cuerpo de Certificado
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetFont('Arial', 'B', 24);
        $pdf->SetXY(15, 62);
        $pdf->Cell(267, 10, self::toIso('CERTIFICADO DE APROBACIÓN'), 0, 1, 'C');

        $pdf->SetTextColor(100, 116, 139);
        $pdf->SetFont('Arial', 'I', 10);
        $pdf->SetXY(15, 75);
        $pdf->Cell(267, 6, self::toIso('Otorgado a la Acreditación de:'), 0, 1, 'C');

        // Nombre del alumno (Rojo y Grande)
        $pdf->SetTextColor(198, 40, 40);
        $pdf->SetFont('Arial', 'B', 20);
        $pdf->SetXY(15, 84);
        $pdf->Cell(267, 10, self::toIso(strtoupper($data['nombres'])), 0, 1, 'C');

        // DNI del alumno
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetXY(15, 96);
        $pdf->Cell(267, 6, self::toIso('Con Documento de Identidad DNI N° ' . $data['dni']), 0, 1, 'C');

        $pdf->SetXY(15, 104);
        $pdf->Cell(267, 6, self::toIso('Por haber aprobado satisfactoriamente el curso de especialización técnica en:'), 0, 1, 'C');

        // Nombre del curso (Negrita y Grande)
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->SetXY(15, 112);
        $pdf->Cell(267, 8, self::toIso(strtoupper($data['curso'])), 0, 1, 'C');

        // Metadatos (Empresa y Fechas)
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetXY(15, 122);
        
        $empresaText = !empty($data['empresa']) ? $data['empresa'] : 'Particular';
        $fechaCursoText = self::formatSpanishDate($data['fecha_curso']);
        $duration = $data['horas_academicas'];
        
        $line1 = "Desarrollado para la empresa: " . strtoupper($empresaText);
        $line2 = "Con una duración de $duration horas académicas, realizado el día $fechaCursoText.";
        
        $pdf->Cell(267, 6, self::toIso($line1), 0, 1, 'C');
        $pdf->SetX(15);
        $pdf->Cell(267, 6, self::toIso($line2), 0, 1, 'C');

        // 5. Bloques Inferiores (Detalles, Firmas y Código QR)
        // Líneas divisoras inferiores
        $pdf->SetDrawColor(197, 160, 89);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(92, 145, 92, 192);
        $pdf->Line(228, 145, 228, 192);

        // Bloque de Detalles (Izquierda)
        $pdf->SetXY(20, 148);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(198, 40, 40);
        $pdf->Cell(70, 5, self::toIso('N° REGISTRO: ' . $data['codigo']), 0, 1);
        
        $pdf->SetX(20);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Cell(70, 5, self::toIso('CALIFICACIÓN: ' . $data['nota_final'] . ' / 20'), 0, 1);
        
        $pdf->SetX(20);
        $pdf->Cell(70, 5, self::toIso('EMISIÓN: ' . date('d/m/Y', strtotime($data['fecha_curso']))), 0, 1);
        
        $pdf->SetX(20);
        $pdf->Cell(70, 5, self::toIso('VIGENCIA: ' . date('d/m/Y', strtotime($data['fecha_vigencia']))), 0, 1);

        // Bloque de Firmas (Centro)
        if (file_exists($firmaDirectorFile)) {
            $pdf->Image($firmaDirectorFile, 105, 142, 45, 22);
        }
        $pdf->SetDrawColor(15, 23, 42);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(100, 166, 155, 166);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetXY(95, 168);
        $pdf->Cell(65, 4, self::toIso($directorName), 0, 1, 'C');
        $pdf->SetX(95);
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(65, 4, self::toIso($directorCargo), 0, 1, 'C');

        if (file_exists($firmaInstructorFile)) {
            $pdf->Image($firmaInstructorFile, 170, 142, 45, 22);
        }
        $pdf->Line(165, 166, 220, 166);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetXY(160, 168);
        $pdf->Cell(65, 4, self::toIso($instructorName), 0, 1, 'C');
        $pdf->SetX(160);
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(65, 4, self::toIso($instructorCargo), 0, 1, 'C');

        // Bloque de Código QR (Derecha)
        $urlValidacion = URLROOT . '/certificaciones?dni=' . $data['dni'];
        $tempQrFile = $targetDir . 'temp_qr_' . time() . '_' . rand(1000, 9999) . '.png';
        
        try {
            // Generar código QR usando chillerlan/php-qrcode
            $options = new QROptions([
                'version'         => 4,
                'eccLevel'        => EccLevel::L,
                'outputInterface' => QRGdImagePNG::class,
                'scale'           => 5,
                'outputBase64'    => true,
            ]);
            $qrDataUri = (new QRCode($options))->render($urlValidacion);

            $base64Data = str_replace('data:image/png;base64,', '', $qrDataUri);
            $base64Data = str_replace(' ', '+', $base64Data);
            file_put_contents($tempQrFile, base64_decode($base64Data));

            if (file_exists($tempQrFile)) {
                $pdf->Image($tempQrFile, 238, 140, 34, 34);
                unlink($tempQrFile); // Limpieza inmediata del archivo temporal
            }
        } catch (\Exception $e) {
            // Fallback en caso de que ocurra algún error
            $pdf->SetDrawColor(198, 40, 40);
            $pdf->Rect(238, 140, 34, 34);
            $pdf->SetFont('Arial', '', 7);
            $pdf->SetXY(238, 155);
            $pdf->Cell(34, 4, 'QR ERROR', 0, 0, 'C');
        }

        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetXY(238, 176);
        $pdf->Cell(34, 4, self::toIso('VALIDACIÓN DIGITAL'), 0, 0, 'C');

        // Guardar archivo PDF físicamente
        $pdf->Output('F', $pdfPath);

        // Retornar la ruta relativa correspondiente al formato de la Base de Datos
        return 'uploads/certificados/' . $fileName;
    }

    /**
     * Helper para dibujar firmas digitales en cursiva elegantes usando GD
     *
     * @param string $path Ruta del archivo PNG a crear
     * @param string $type Tipo de firma (Director / Instructor)
     */
    private static function drawCursiveSignature($path, $type) {
        $w = 300;
        $h = 100;
        $img = imagecreatetruecolor($w, $h);
        
        // Habilitar canal alpha para transparencia completa
        imagesavealpha($img, true);
        $trans = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $trans);
        
        // Color de tinta: Azul marino oscuro (#0F172A)
        $ink = imagecolorallocate($img, 15, 23, 42);
        imagesetthickness($img, 2);
        
        if ($type === "Director") {
            // Trazado de firma tipo Director (Cursive J con ondas)
            imageline($img, 50, 60, 80, 20, $ink);
            imageline($img, 80, 20, 70, 80, $ink);
            imageline($img, 70, 80, 120, 40, $ink);
            
            imageline($img, 120, 40, 140, 65, $ink);
            imageline($img, 140, 65, 160, 45, $ink);
            imageline($img, 160, 45, 180, 60, $ink);
            
            // Subrayado estilizado con doble onda
            imageline($img, 40, 72, 260, 67, $ink);
            imageline($img, 60, 77, 240, 74, $ink);
        } else {
            // Trazado de firma tipo Instructor (Cursive I con bucles)
            imageline($img, 60, 40, 90, 25, $ink);
            imageline($img, 90, 25, 80, 75, $ink);
            imageline($img, 80, 75, 130, 45, $ink);
            
            imageline($img, 130, 45, 145, 60, $ink);
            imageline($img, 145, 60, 160, 50, $ink);
            imageline($img, 160, 50, 175, 60, $ink);
            
            // Subrayado cruzado y punto
            imageline($img, 50, 76, 250, 71, $ink);
            imagefilledellipse($img, 200, 40, 4, 4, $ink);
        }
        
        imagepng($img, $path);
        imagedestroy($img);
    }

    /**
     * Convertir texto UTF-8 a ISO-8859-1 para compatibilidad con FPDF sin advertencias deprecadas
     */
    private static function toIso($str) {
        if (function_exists('iconv')) {
            return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $str);
        }
        return mb_convert_encoding($str, 'ISO-8859-1', 'UTF-8');
    }

    /**
     * Formatear fecha en formato legible en español (ej. "14 de Junio de 2026")
     */
    private static function formatSpanishDate($dateStr) {
        if (empty($dateStr)) return '';
        $timestamp = strtotime($dateStr);
        if (!$timestamp) return $dateStr;
        
        $day = date('j', $timestamp);
        $months = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        $monthNum = (int)date('n', $timestamp);
        $year = date('Y', $timestamp);
        
        return "$day de " . $months[$monthNum] . " de $year";
    }
}
