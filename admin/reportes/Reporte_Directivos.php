<?php
require('../fpdf/fpdf.php');
require('../conexion.php');

date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    function Header()
    {
        // Logo
        $this->Image('../../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        // Título centrado
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(90);
        $this->Cell(50, 20, utf8_decode('Reporte de Directivos'), 0, 0, 'C');
        $this->Ln(15);

        // Fecha
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(200);
        $this->Cell(50, 10, 'Fecha: ' . date('d-m-Y'), 0, 'R');
        $this->Ln(10);

        // Encabezado de tabla
        $this->SetDrawColor(0);
        $this->SetFillColor(200, 220, 255);
        $this->SetTextColor(0);
        $this->SetFont('Arial', 'B', 8);

        $this->Cell(10, 8, 'No.', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Nombres', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Apellidos', 1, 0, 'C', true);
        $this->Cell(30, 8, utf8_decode('Cédula'), 1, 0, 'C', true);
        $this->Cell(50, 8, 'Email', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Celular', 1, 0, 'C', true);
        $this->Cell(20, 8,utf8_decode( 'Teléfono'), 1, 0, 'C', true);
        $this->Cell(60, 8, utf8_decode('Dirección'), 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

$pdf = new PDF('L', 'mm', 'Letter');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);

$consulta = mysqli_query($conexion, "SELECT * FROM directivos");
$contador = 0;
$fill = false;

while ($fila = mysqli_fetch_array($consulta)) {
    $contador++;
    $pdf->SetDrawColor(0);
    $pdf->SetFillColor(230, 240, 255);
    $pdf->SetTextColor(0);

    $pdf->Cell(10, 8, $contador, 1, 0, 'C', $fill);
    $pdf->Cell(30, 8, utf8_decode($fila['NombresDirectivo']), 1, 0, 'L', $fill);
    $pdf->Cell(30, 8, utf8_decode($fila['ApellidosDirectivo']), 1, 0, 'L', $fill);
    $pdf->Cell(30, 8, $fila['CedulaDirectivo'], 1, 0, 'C', $fill);
    $pdf->Cell(50, 8, utf8_decode($fila['CorreoDirectivo']), 1, 0, 'L', $fill);
    $pdf->Cell(20, 8, $fila['CelularDirectivo'], 1, 0, 'C', $fill);
    $pdf->Cell(20, 8, $fila['TelefonoDirectivo'], 1, 0, 'C', $fill);
    $pdf->Cell(60, 8, utf8_decode($fila['DireccionDirectivo']), 1, 1, 'L', $fill);

    $fill = !$fill; // Alternar color para zebra
}

$pdf->Output();
?>
