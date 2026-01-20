<?php

require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        $this->SetFont('Arial','B',20);
        $this->Cell(80);
        $this->Cell(50,20,'Reporte de Docentes',0,0,'C');
        $this->Ln(15);

        $this->SetFont('Arial','I',9);
        $this->Cell(160);
        $this->Cell(50, 10, 'Fecha: '.date('d-m-Y'), 0, 'R');
        $this->Ln(10);
        
		$this->SetFont('Arial', 'B', 12); // Negrita si deseas
        $this->SetFillColor(200, 220, 255); 
        $this->Cell(190, 10, 'Listado de docentes:', 0, 0, 'L', true);
		$this->Ln(15);

        // Encabezado con color
        $this->SetFillColor(200, 220, 255); // fondo azul claro
        $this->SetTextColor(0);             // texto negro
        $this->SetDrawColor(0);             // bordes negros
        $this->SetFont('Arial','B',9);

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
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Página '.$this->PageNo().' / {nb}',0,0,'C');
    }
}

// Crear PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

// Consulta de datos
$docentes = mysqli_query($conexion, "SELECT * FROM docentes");
$item = 0;

while ($docentes2 = mysqli_fetch_array($docentes)) {
    $item++;

    $pdf->Cell(10, 8, $item, 1);
    $pdf->Cell(30, 8, utf8_decode($docentes2['NombresDocente']), 1);
    $pdf->Cell(30, 8, utf8_decode($docentes2['ApellidosDocente']), 1);
    $pdf->Cell(30, 8, $docentes2['CedulaDocente'], 1);
    $pdf->Cell(50, 8, utf8_decode($docentes2['CorreoDocente']), 1);
    $pdf->Cell(20, 8, $docentes2['CelularDocente'], 1);
    $pdf->Cell(20, 8, $docentes2['TelefonoDocente'], 1);
    $pdf->Ln(8);
}

$pdf->Output();
?>
