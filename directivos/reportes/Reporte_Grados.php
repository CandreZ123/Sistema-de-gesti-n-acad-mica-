<?php
require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');
date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, utf8_decode('Reporte de Grados y Grupos'), 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }

    function ChapterTitle($title)
    {
        $this->SetFont('Arial', 'B', 14);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(0, 10, utf8_decode($title), 0, 1, 'L', true);
        $this->Ln(4);
    }

    function TableHeader($headers)
    {
        $this->SetFont('Arial', 'B', 11);
        $this->SetFillColor(180, 200, 255);
        foreach ($headers as $width => $header) {
            $this->Cell($width, 8, utf8_decode($header), 1, 0, 'C', true);
        }
        $this->Ln();
        $this->SetFont('Arial', '', 10);
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Mostrar fecha actual
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 6, 'Fecha: ' . date('d-m-Y'), 0, 1, 'R');
$pdf->Ln(5);

// ======= Sección Carreras =======
$pdf->ChapterTitle('Listado de Grados');

$pdf->TableHeader([
    10 => '#',
    80 => 'Nombre del Grado'
]);

// Consulta Carreras
$consultaCarreras = "SELECT idCarrera, NombreCarrera FROM carreras";
$resultadoCarreras = mysqli_query($conexion, $consultaCarreras);

if (!$resultadoCarreras) {
    die("Error en la consulta Grados: " . mysqli_error($conexion));
}

$contador = 0;
while ($fila = mysqli_fetch_assoc($resultadoCarreras)) {
    $contador++;
    $pdf->Cell(10, 8, $contador, 1, 0, 'C');
    $pdf->Cell(80, 8, utf8_decode($fila['NombreCarrera']), 1, 1, 'L');
}

$pdf->Ln(15); // espacio antes del siguiente bloque

// ======= Sección Grupos =======
$pdf->ChapterTitle('Listado de Grupos');

$pdf->TableHeader([
    10 => '#',
    40 => 'Número Grupo',
    80 => 'Nombre del Grupo'
]);

// Consulta Grupos
$consultaGrupos = "SELECT NumeroGrupo, NombreGrupo FROM grupos";
$resultadoGrupos = mysqli_query($conexion, $consultaGrupos);

if (!$resultadoGrupos) {
    die("Error en la consulta Grupos: " . mysqli_error($conexion));
}

$contador = 0;
while ($fila = mysqli_fetch_assoc($resultadoGrupos)) {
    $contador++;
    $pdf->Cell(10, 8, $contador, 1, 0, 'C');
    $pdf->Cell(40, 8, utf8_decode($fila['NumeroGrupo']), 1, 0, 'C');
    $pdf->Cell(80, 8, utf8_decode($fila['NombreGrupo']), 1, 1, 'L');
}

$pdf->Output();
?>
