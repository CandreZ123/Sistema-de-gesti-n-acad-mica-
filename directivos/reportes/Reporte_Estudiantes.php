<?php
require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');
date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    function Header()
    {
        // Logo
        $this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        // Título
        $this->SetFont('Arial','B',16);
        $this->Cell(0, 10, utf8_decode('Reporte de Estudiantes'), 0, 1, 'C');
        $this->Ln(5);

        // Fecha a la derecha
        $this->SetFont('Arial','I',9);
        $this->Cell(0, 6, 'Fecha: ' . date('d-m-Y'), 0, 1, 'R');
        $this->Ln(5);

		$this->SetFont('Arial', 'B', 12); // Negrita si deseas
        $this->SetFillColor(200, 220, 255); 
        $this->Cell(190, 10, 'Listado de estudiantes:', 0, 0, 'L', true);
		$this->Ln(15);
        
		// Encabezados tabla con fondo azul claro y borde
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(200, 220, 255);
        $this->SetTextColor(0);
        $this->SetFont('Arial','B',10);

        $this->Cell(10, 8, 'No.', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Carnet', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Nombres', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Apellidos', 1, 0, 'C', true);
        $this->Cell(30, 8,utf8_decode('Cédula'), 1, 0, 'C', true);
        $this->Cell(50, 8, 'Email', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Celular', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

$estudiantes = mysqli_query($conexion, "SELECT * FROM estudiantes");
$contador = 0;

while ($row = mysqli_fetch_assoc($estudiantes)) {
    $contador++;
    $pdf->Cell(10, 8, $contador, 1, 0, 'C');
    $pdf->Cell(20, 8, $row['CarnetEstudiante'], 1, 0, 'C');
    $pdf->Cell(30, 8, utf8_decode($row['NombresEstudiante']), 1, 0, 'L');
    $pdf->Cell(30, 8, utf8_decode($row['ApellidosEstudiante']), 1, 0, 'L');
    $pdf->Cell(30, 8, $row['CedulaEstudiante'], 1, 0, 'C');
    $pdf->Cell(50, 8, utf8_decode($row['CorreoEstudiante']), 1, 0, 'L');
    $pdf->Cell(20, 8, $row['CelularEstudiante'], 1, 1, 'C');
}

$pdf->Output();
?>
