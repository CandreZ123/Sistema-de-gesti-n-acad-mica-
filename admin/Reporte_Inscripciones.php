<?php
require('fpdf/fpdf.php');
require('conexion.php');

date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    function Header()
    {
        // Logo
        $this->Image('../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
        
        // Título del reporte
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(80);
        $this->Cell(50, 10, 'Reporte de Inscripciones', 0, 0, 'C');
        $this->Ln(15); 

        // Fecha del reporte
        $this->SetFont('Arial', 'B', 10);
        $this->SetX(-60);
        $this->Cell(50, 10, 'Fecha: ' . date('d-m-Y'), 0, 0, 'R');

        $this->Ln(20);

        // Encabezado de tabla
        $this->SetFont('Arial', 'B', 9);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(20, 8, 'Grado', 1, 0, 'C', true);
        $this->Cell(55, 8, 'Asignatura', 1, 0, 'C', true);
        $this->Cell(55, 8, 'Estudiante', 1, 0, 'C', true);
        $this->Cell(25, 8, 'Fecha', 1, 0, 'C', true);
        $this->Cell(40, 8, 'Observaciones', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Crear PDF
$pdf = new PDF('P', 'mm', 'Letter');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

// Consulta corregida usando la tabla real
$consulta = mysqli_query($conexion, "
SELECT 
    c.NombreCarrera AS Carrera,
    a.NombreAsignatura AS Asignatura,
    CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) AS Estudiante,
    ia.fechaInscripcion AS Fecha,
    ia.observaciones AS Observaciones
FROM inscripciones_asignaturas ia
INNER JOIN carreras c ON ia.idCarrera = c.idCarrera
INNER JOIN asignaturas a ON ia.idAsignatura = a.idasignatura
INNER JOIN estudiantes e ON ia.idEstudiante = e.idestudiante
ORDER BY ia.fechaInscripcion DESC
");

// Imprimir filas
while ($fila = mysqli_fetch_assoc($consulta)) {
    $pdf->Cell(20, 8, utf8_decode($fila['Carrera']), 1);
    $pdf->Cell(55, 8, utf8_decode($fila['Asignatura']), 1);
    $pdf->Cell(55, 8, utf8_decode($fila['Estudiante']), 1);
    $pdf->Cell(25, 8, $fila['Fecha'], 1);
    $pdf->Cell(40, 8, utf8_decode($fila['Observaciones']), 1);
    $pdf->Ln();
}

// Salida
$pdf->Output();
?>
