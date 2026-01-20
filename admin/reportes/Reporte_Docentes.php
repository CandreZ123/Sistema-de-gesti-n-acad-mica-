<?php
require('../fpdf/fpdf.php');
require('../conexion.php');

date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('../../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80);
        $this->Cell(50, 20, 'Reporte de Docentes', 0, 0, 'C');
        $this->Ln(15);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(160);
        $this->Cell(50, 10, 'Fecha: ' . date('d-m-Y'), 0, 'R');
        $this->Ln(10);

        // Estilo para el encabezado de la tabla
        $this->SetDrawColor(0); // Bordes negros
        $this->SetFillColor(200, 220, 255); // Fondo azul claro
        $this->SetTextColor(0); // Texto negro

        $this->Cell(10, 8, 'No.', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Nombres', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Apellidos', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Cedula', 1, 0, 'C', true);
        $this->Cell(50, 8, 'Email', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Celular', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Telefono', 1, 0, 'C', true);
        $this->Ln(8);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Crear PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);

// CONSULTA
$docentes = mysqli_query($conexion, "SELECT * FROM docentes");
$item = 0;
$fill = false; // Alternancia de color

while ($docente = mysqli_fetch_array($docentes)) {
    $item++;
    $pdf->SetDrawColor(0); // Bordes negros
    $pdf->SetFillColor(230, 240, 255); // Color claro para zebra
    $pdf->SetTextColor(0); // Texto negro

    $pdf->Cell(10, 8, $item, 1, 0, 'C', $fill);
    $pdf->Cell(30, 8, utf8_decode($docente['NombresDocente']), 1, 0, '', $fill);
    $pdf->Cell(30, 8, utf8_decode($docente['ApellidosDocente']), 1, 0, '', $fill);
    $pdf->Cell(30, 8, $docente['CedulaDocente'], 1, 0, '', $fill);
    $pdf->Cell(50, 8, utf8_decode($docente['CorreoDocente']), 1, 0, '', $fill);
    $pdf->Cell(20, 8, $docente['CelularDocente'], 1, 0, '', $fill);
    $pdf->Cell(20, 8, $docente['TelefonoDocente'], 1, 0, '', $fill);
    $pdf->Ln(8);
    $fill = !$fill; // Alternar el color de fondo
}

$pdf->Output();
?>
