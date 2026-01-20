<?php

require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');

class PDF extends FPDF
{
	function Header()
	{
		$this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
		$this->SetFont('Arial','B',16);
		$this->Cell(80);
		$this->Cell(60,20,'Reporte de Horarios y Turnos',0,0,'C');
		$this->Ln(15);

		$this->SetFont('Arial','I',9);
		$this->Cell(160);
		$this->Cell(20, 10, 'Fecha: '.date('d-m-Y'), 0, 'C');
		$this->Ln(5);

		
	}

	function Footer()
	{
		$this->SetY(-15);
		$this->SetFont('Arial','I',8);
		$this->Cell(0,10,'Página '.$this->PageNo().' / {nb}',0,0,'C');
	}
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// ===== SECCIÓN DE HORARIOS ===== //

$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(200, 220, 255); 
$pdf->Cell(190, 10, 'Listado de Horarios:', 0, 1, 'L',true);
$pdf->Ln(5);
// Encabezado
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(200, 220, 255);
$pdf->SetDrawColor(50, 50, 100);
$pdf->Cell(20, 8, '#', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Horarios', 1, 1, 'C', true);

// Consulta
$consultaHorarios = mysqli_query($conexion, "SELECT NombreHorario FROM horarios");
$pdf->SetFont('Arial','',10);
$contador = 1;
while ($row = mysqli_fetch_assoc($consultaHorarios)) {
	$pdf->Cell(20, 8, $contador++, 1, 0, 'C');
	$pdf->Cell(60, 8, utf8_decode($row['NombreHorario']), 1, 1, 'C');
}

$pdf->Ln(15); // Espacio entre tablas

// ===== SECCIÓN DE TURNOS ===== //
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(200, 220, 255); 
$pdf->Cell(190, 10, 'Listado de Turnos:', 0, 1, 'L',true);
$pdf->Ln(5);

// Encabezado
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(200, 220, 255);
$pdf->SetDrawColor(50, 50, 100);
$pdf->Cell(20, 8, '#', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Turnos', 1, 1, 'C', true);

// Consulta
$consultaTurnos = mysqli_query($conexion, "SELECT NombreTurno FROM turnos");
$pdf->SetFont('Arial','',10);
$contador = 1;
while ($row = mysqli_fetch_assoc($consultaTurnos)) {
	$pdf->Cell(20, 8, $contador++, 1, 0, 'C');
	$pdf->Cell(60, 8, utf8_decode($row['NombreTurno']), 1, 1, 'C');
}

$pdf->Output();
?>

