<?php
require('../fpdf/fpdf.php');
require('../../admin/conexion.php');
session_start();

date_default_timezone_set('America/Bogota');

if (!isset($_SESSION["Codigo"])) {
    die('<script>alert("Debes iniciar sesión para acceder a esta página."); window.location="../../login.php";</script>');
}

$codigo = $_SESSION["Codigo"];

class PDF extends FPDF
{
    private $fill = false;
    
    function Header()
    {
        global $conexion, $codigo;

        // Encabezado institucional
        $this->SetFillColor(79, 129, 189);
        $this->Rect(0, 0, $this->GetPageWidth(), 30, 'F');
        
        $this->Image('../../imagenes/Logo_ITST.png', 15, 5, 20, 20, 'PNG');
        
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(10);
        $this->Cell(0, 10, 'INSTITUTO TECNICO SANTO TOMAS', 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 8, utf8_decode('REPORTE DE MATERIALES DIDÁCTICOS'), 0, 1, 'C');
        $this->Ln(5);

        // Información del docente
        $docente = mysqli_query($conexion, "SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docente FROM docentes WHERE idDocente = '$codigo'");
        $NombreDocente = (mysqli_num_rows($docente) > 0) ? mysqli_fetch_row($docente)[0] : 'Docente no encontrado';
        
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, 'Docente: ' . utf8_decode($NombreDocente), 0, 1, 'C');
        $this->Cell(0, 8, 'Fecha: ' . date('d/m/Y'), 0, 1, 'C');
        $this->Ln(10);

        // Cabecera de tabla simplificada
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(79, 129, 189);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 9);
        
        $headers = ['#', 'Descripción', 'Archivo', 'Código', 'Fecha', '# Asignación'];
        $widths = [10, 60, 50, 25, 25, 25];
        
        foreach($widths as $i => $width) {
            $this->Cell($width, 8, utf8_decode($headers[$i]), 1, 0, 'C', true);
        }
        $this->Ln();
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
    
    function alternateFill()
    {
        $this->fill = !$this->fill;
        return $this->fill;
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);
$pdf->SetFillColor(230, 240, 255);

// Consulta simplificada sin asignaturas ni grupos
$consulta = "SELECT 
    Descripcion,
    Archivo,
    CodigoMaterial,
    DATE_FORMAT(Fecha_subida, '%d/%m/%Y') AS Fecha,
    idNumeroAsignacion
FROM material_didactico 
WHERE idDocente = '$codigo'
ORDER BY Fecha_subida DESC";

$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

if (mysqli_num_rows($resultado) > 0) {
    $item = 0;
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $item++;
        $fill = $pdf->alternateFill();
        
        // Ajustar altura según contenido
        $descHeight = max(8, ceil(strlen($fila['Descripcion']) / 60) * 4);
        $archivoHeight = max(8, ceil(strlen($fila['Archivo']) / 50) * 4);
        $rowHeight = max($descHeight, $archivoHeight);
        
        $pdf->Cell(10, $rowHeight, $item, 1, 0, 'C', $fill);
        $pdf->Cell(60, $rowHeight, utf8_decode($fila['Descripcion']), 1, 0, 'L', $fill);
        
        // Acortar nombre de archivo si es muy largo
        $archivo = (strlen($fila['Archivo']) > 30) 
            ? substr($fila['Archivo'], 0, 20).'...'.substr($fila['Archivo'], -5) 
            : $fila['Archivo'];
        $pdf->Cell(50, $rowHeight, utf8_decode($archivo), 1, 0, 'L', $fill);
        
        $pdf->Cell(25, $rowHeight, $fila['CodigoMaterial'], 1, 0, 'C', $fill);
        $pdf->Cell(25, $rowHeight, $fila['Fecha'], 1, 0, 'C', $fill);
        $pdf->Cell(25, $rowHeight, $fila['idNumeroAsignacion'], 1, 1, 'C', $fill);
    }
} else {
    echo '<script>alert("No se han encontrado materiales didácticos para este docente.");</script>';
    echo '<script>window.location="../pantalla_reportes.php";</script>';
    exit();
}

$pdf->Output('Materiales_Didacticos_Docente.pdf', 'I');