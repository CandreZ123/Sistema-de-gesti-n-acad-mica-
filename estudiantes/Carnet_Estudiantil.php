<?php
ob_start();
session_start();
date_default_timezone_set('America/Bogota');
require('../docentes/fpdf/fpdf.php');
require('../admin/conexion.php');

// Librería QR
require('../docentes/fpdf/phpqrcode/qrlib.php');

if (!isset($_SESSION['NombreUsuario']) || $_SESSION["NivelUsuario"] != 3) {
    die('Acceso no autorizado');
}

$codigo = intval($_SESSION["Codigo"]);

$consulta = $conexion->query("
    SELECT 
        e.NombresEstudiante,
        e.ApellidosEstudiante,
        e.CarnetEstudiante,
        e.Foto,
        g.NombreGrupo
    FROM estudiantes e
    INNER JOIN grupos g ON e.IdGrupo = g.idGrupo
    WHERE e.idEstudiante = $codigo
");

$datos = $consulta->fetch_assoc();
if (!$datos) {
    die("No se encontraron datos del estudiante.");
}

$nombre = $datos['NombresEstudiante'] . ' ' . $datos['ApellidosEstudiante'];
$nombreMayus = strtoupper(iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $nombre));


$carnet = $datos['CarnetEstudiante'];
$grupo = $datos['NombreGrupo'];
$fotoRuta = '../estudiantes/' . $datos['Foto'];

// === Crear código QR ===
$contenidoQR = "https://miinstituto.edu.co/estudiante.php?codigo=$codigo";


$qrTemp = '../temp_qr_' . $codigo . '.png';
QRcode::png($contenidoQR, $qrTemp, 'L', 3, 2); // generar QR temporal

class CarnetPDF extends FPDF {
    function Header() {}
    function Footer() {}
}

$pdf = new CarnetPDF('L', 'mm', array(148, 105)); 
$pdf->AddPage();
$pdf->SetMargins(0, 0, 0);

// === PRIMERA PÁGINA ===
$pdf->SetFillColor(180, 180, 180); 
$pdf->Rect(0, 0, 148, 105, 'F');


$pdf->SetFillColor(50, 50, 50); 
$pdf->Rect(0, 0, 40, 105, 'F');


// Logo lateral
$pdf->Image('../imagenes/Logo_ITST.png', 7, 10, 25);

// Foto del estudiante
if ($fotoRuta != '' && file_exists($fotoRuta)) {
    $pdf->Image($fotoRuta, 7, 50, 26, 35);
} else {
    $pdf->SetXY(7, 65);
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->SetTextColor(255);
    $pdf->MultiCell(26, 5, utf8_decode('FOTO\nNO DISPONIBLE'), 0, 'C');
}

// Título principal
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(0, 51, 102);
$pdf->SetXY(45, 15);
$pdf->Cell(100, 10, utf8_decode("CARNET ESTUDIANTIL"), 0, 1, 'L');

// Datos del estudiante
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0);
$pdf->SetXY(45, 35);
$pdf->Cell(90, 8, utf8_decode("Nombre:"), 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetX(45);
$pdf->Cell(90, 8, strtoupper(utf8_decode($nombre)), 0, 1, 'L');

$pdf->SetFont('Arial', '', 12);
$pdf->SetX(45);
$pdf->Cell(90, 8, utf8_decode("Código: $carnet"), 0, 1, 'L');

$pdf->SetX(45);
$pdf->Cell(90, 8, utf8_decode("Grado: $grupo"), 0, 1, 'L');

// QR en vez de código de barras
if (file_exists($qrTemp)) {
    $pdf->Image($qrTemp, 110, 65, 25, 25);
}

$sqlDir = "SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Director, Foto 
           FROM directivos 
           WHERE Estado = 1 
           LIMIT 1";
$resDir = mysqli_query($conexion, $sqlDir);
$director = "Director Académico";
$firma = '../imagenes/Firma.png'; 
$nombreDirector = "";

if ($row = mysqli_fetch_assoc($resDir)) {
    $nombreDirector = $row['Director'];
}

// ===========================
// AGREGAR FIRMA Y NOMBRE
// ===========================
$pdf->Ln(1); // Espacio antes de la firma

if (file_exists($firma)) {
    $pdf->Image($firma, 50, $pdf->GetY(), 50); 
    $pdf->Ln(6); // Espacio debajo de la imagen
}

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, utf8_decode($nombreDirector), 0, 1, 'C');
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 5, utf8_decode($director), 0, 1, 'C');


// === SEGUNDA PÁGINA ===
$pdf->AddPage();

// Fondo igual
$pdf->SetFillColor(180, 180, 180); 
$pdf->Rect(0, 0, 148, 105, 'F');

// Barra lateral izquierda gris oscuro
$pdf->SetFillColor(50, 50, 50); 
$pdf->Rect(0, 0, 40, 105, 'F');

// Logo
$pdf->Image('../imagenes/Logo_ITST.png', 7, 10, 25);

// Título informativo
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 51, 102);
$pdf->SetXY(45, 9);
$pdf->Cell(0, 10, utf8_decode("INFORMACIÓN DEL CARNET ESTUDIANTIL"), 0, 1, 'L');

// Texto informativo
$pdf->SetXY(45, 30);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(0);
$pdf->MultiCell(95, 6, utf8_decode(
    "Este carnet identifica al estudiante como parte activa del Instituto Técnico Santo Tomás de Zapatoca.\n" .
    "Debe portarse en todo momento dentro de las instalaciones.\n" .
    "En caso de pérdida, reportarlo inmediatamente a la Coordinación Académica.\n" .
    "Este documento es personal, digital e intransferible.\n\n".
    "Año de emisión: " . date("Y")), 0, 'J');

    
$pdf->Output('I', 'Carnet_' . str_replace(' ', '_', $nombre) . '.pdf');

// Eliminar QR temporal
unlink($qrTemp);
