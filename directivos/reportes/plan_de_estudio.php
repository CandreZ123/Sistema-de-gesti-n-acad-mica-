<?php
require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');
session_start();

date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(80);
        $this->Cell(30, 10, utf8_decode('Reporte de Planes de Estudio'), 0, 0, 'C');
        $this->Ln(20);

        $this->SetFont('Arial', 'I', 9);
        $this->Cell(160);
        $this->Cell(20, 10, 'Fecha: ' . date('d-m-Y'), 0, 1, 'C');

        
		$this->SetFont('Arial', 'B', 12); // Negrita si deseas
        $this->SetFillColor(200, 220, 255); 
        $this->Cell(190, 10, 'Listado del plan de estudio:', 0, 0, 'L', true);
		$this->Ln(15);

        $this->SetFillColor(200, 220, 255);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 8, '#', 1, 0, 'C', true); // Enumeración
        $this->Cell(70, 8, utf8_decode('Descripción'), 1, 0, 'C', true);
        $this->Cell(50, 8, 'Grados', 1, 0, 'C', true);
        $this->Cell(45, 8, utf8_decode('Cantidad de Asignaturas'), 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

$query = "
    SELECT 
        pe.idPlan, 
        pe.Descripcion, 
        c.NombreCarrera, 
        pe.CantidadAsignaturas 
    FROM plan_estudio pe
    INNER JOIN carreras c ON pe.idCarrera = c.idCarrera
";
$resultado = mysqli_query($conexion, $query);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

$item = 0;
while ($fila = mysqli_fetch_array($resultado)) {
    $item++;
    $pdf->Cell(10, 8, $item, 1, 0, 'C');
    $pdf->Cell(70, 8, utf8_decode($fila['Descripcion']), 1, 0, 'L');
    $pdf->Cell(50, 8, utf8_decode($fila['NombreCarrera']), 1, 0, 'L');
    $pdf->Cell(45, 8, utf8_decode($fila['CantidadAsignaturas']), 1, 1, 'C');
}

$pdf->Output();
?>
