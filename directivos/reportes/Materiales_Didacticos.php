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
        $this->Cell(60, 20,  utf8_decode('Reporte de Materiales Didácticos'), 0, 0, 'C');
        $this->Ln(15);

        $this->SetFont('Arial', 'I', 9);
        $this->Cell(160);
        $this->Cell(20, 10, 'Fecha: ' . date('d-m-Y'), 0, 1, 'C');
        $this->Ln(5);

        $this->SetFont('Arial', 'B', 12); // Negrita si deseas
        $this->SetFillColor(200, 220, 255); 
        $this->Cell(190, 10, 'Listado del Material didactico:', 0, 0, 'L', true);
		$this->Ln(15);
        

        // Cabecera tabla
        $this->SetFont('Arial', 'B', 9);
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(10, 10, '#', 1, 0, 'C', true);
        $this->Cell(35, 10, 'Docente', 1, 0, 'C', true);
        $this->Cell(30, 10, utf8_decode ('Asignación'), 1, 0, 'C', true);
        $this->Cell(35, 10,  utf8_decode('Descripción'), 1, 0, 'C', true);
        $this->Cell(40, 10, 'Archivo', 1, 0, 'C', true);
        $this->Cell(15, 10,  utf8_decode('Código'), 1, 0, 'C', true);
        $this->Cell(25, 10, 'Fecha', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

// CONSULTA para traer todos los registros con nombre de docente y asignación
$consulta = "
    SELECT 
        md.Descripcion, 
        md.Archivo, 
        md.CodigoMaterial, 
        md.Fecha_subida, 
        a.Descripcion AS NombreAsignacion,
        CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS NombreDocente
    FROM material_didactico md
    INNER JOIN asignaciones a ON md.idNumeroAsignacion = a.NumeroAsignacion
    INNER JOIN docentes d ON md.idDocente = d.idDocente
";

$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

if (mysqli_num_rows($resultado) > 0) {
    $item = 0;
    while ($fila = mysqli_fetch_array($resultado)) {
        $item++;
        $rowHeight = 8;

        $pdf->Cell(10, $rowHeight, $item, 1, 0, 'C');
        $pdf->Cell(35, $rowHeight, utf8_decode($fila['NombreDocente']), 1, 0, 'L');
        $pdf->Cell(30, $rowHeight, utf8_decode($fila['NombreAsignacion']), 1, 0, 'L');
        $pdf->Cell(35, $rowHeight, utf8_decode($fila['Descripcion']), 1, 0, 'L');

        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell(40, 4, utf8_decode($fila['Archivo']), 1, 'L');
        $pdf->SetXY($x + 40, $y);

        $pdf->Cell(15, $rowHeight, $fila['CodigoMaterial'], 1, 0, 'C');
        $fechaFormateada = date('d-m-Y', strtotime($fila['Fecha_subida']));
        $pdf->Cell(25, $rowHeight, $fechaFormateada, 1, 1, 'C');
    }
} else {
    echo '<script>alert("No se han encontrado materiales didácticos.");</script>';
    echo '<script>window.location="../pantalla_reportes.php";</script>';
    exit();
}

$pdf->Output();
?>
