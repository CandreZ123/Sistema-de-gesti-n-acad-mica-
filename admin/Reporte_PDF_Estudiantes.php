<?php

require('fpdf/fpdf.php');
require('conexion.php');

date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    function Header()
    {
        // Logo a la izquierda
        $this->Image('../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        // Fecha alineada a la derecha
        $this->SetFont('Arial', 'B', 10);
        $this->SetXY(-70, 14); // posición derecha arriba
        $this->Cell(45, 8, utf8_decode('Fecha: ') . date('d-m-Y'), 0, 0, 'R');

        // Título centrado (ajustando espacio)
        $this->SetFont('Arial', 'B', 18);
        $this->SetY(20); // Más cerca del logo
        $this->Cell(0, 12, utf8_decode('Reporte de Estudiantes'), 0, 1, 'C');

        $this->Ln(5); // Espacio antes de tabla

        // Encabezado de la tabla
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(200, 220, 255);

        $this->Cell(10, 8, '#', 1, 0, 'C', true);
        $this->Cell(20, 8, utf8_decode('Carnet'), 1, 0, 'C', true);
        $this->Cell(45, 8, utf8_decode('Nombres'), 1, 0, 'C', true);
        $this->Cell(45, 8, utf8_decode('Apellidos'), 1, 0, 'C', true);
        $this->Cell(25, 8, utf8_decode('Cédula'), 1, 0, 'C', true);
        $this->Cell(50, 8, 'Email', 1, 0, 'C', true);
        $this->Cell(25, 8, utf8_decode('Celular'), 1, 0, 'C', true);
        $this->Cell(75, 8, utf8_decode('Dirección'), 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Crear PDF Legal horizontal
$pdf = new PDF('L', 'mm', 'legal');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);

// Datos
$estudiantes = mysqli_query($conexion, "SELECT * FROM estudiantes");
$item = 0;

while ($row = mysqli_fetch_array($estudiantes)) {
    $item++;
    $altura = 8;

    $pdf->Cell(10, $altura, $item, 1, 0, 'C');
    $pdf->Cell(20, $altura, utf8_decode($row['CarnetEstudiante']), 1, 0, 'C');
    $pdf->Cell(45, $altura, utf8_decode($row['NombresEstudiante']), 1, 0, 'L');
    $pdf->Cell(45, $altura, utf8_decode($row['ApellidosEstudiante']), 1, 0, 'L');
    $pdf->Cell(25, $altura, utf8_decode($row['CedulaEstudiante']), 1, 0, 'C');
    $pdf->Cell(50, $altura, utf8_decode($row['CorreoEstudiante']), 1, 0, 'L');
    $pdf->Cell(25, $altura, utf8_decode($row['CelularEstudiante']), 1, 0, 'C');
    $pdf->MultiCell(75, $altura, utf8_decode($row['DireccionEstudiante']), 1, 'L');
}

$pdf->Output();

?>
