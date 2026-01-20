<?php
session_start(); // Iniciar sesión para obtener el usuario
date_default_timezone_set('America/Bogota');

require('../fpdf/fpdf.php');
require('../../admin/conexion.php');

// Verificar que sea un docente en sesión
if (!isset($_SESSION['Codigo']) || $_SESSION['NivelUsuario'] != 2) {
    die('Acceso denegado. Solo para docentes.');
}

$idDocente = $_SESSION['Codigo']; // Este es el idDocente real

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('../../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80);
        $this->Cell(50, 20, 'Reporte de Calificaciones', 0, 0, 'C');
        $this->Ln(15);

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(120);
        $this->Cell(50, 8, 'Fecha: ' . date('d-m-Y'), 0, 1, 'R');
        $this->Ln(5);

        $this->SetDrawColor(0, 0, 0);
        $this->SetFillColor(173, 216, 230);
        $this->SetTextColor(0, 0, 0);

        $this->SetFont('Arial', 'B', 8);
        $this->Cell(30, 8, utf8_decode('Estudiante'), 1, 0, 'C', true); 
        $this->Cell(25, 8, utf8_decode('Unidad'), 1, 0, 'C', true);
        $this->Cell(20, 8, utf8_decode('Tarea'), 1, 0, 'C', true);
        $this->Cell(15, 8, utf8_decode('Puntaje'), 1, 0, 'C', true);
        $this->Cell(40, 8, utf8_decode('Docente'), 1, 0, 'C', true);
        $this->Cell(30, 8, utf8_decode('Fecha Evaluación'), 1, 0, 'C', true);
        $this->Cell(30, 8, utf8_decode('Observaciones'), 1, 1, 'C', true);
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
$pdf->SetFont('Arial', '', 8);

// Consulta filtrada por el docente en sesión
$evaluaciones = mysqli_query($conexion, "
    SELECT 
        CONCAT(es.NombresEstudiante, ' ', es.ApellidosEstudiante) AS estudiante,
        e.unidad, 
        e.tarea, 
        e.puntaje, 
        CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS docente, 
        e.FechaEvaluacion, 
        e.observaciones 
    FROM evaluaciones e
    LEFT JOIN docentes d ON e.idDocente = d.idDocente
    LEFT JOIN estudiantes es ON e.estudiante_id = es.idEstudiante
    WHERE e.idDocente = $idDocente
");

while ($fila = mysqli_fetch_array($evaluaciones)) {
    $pdf->Cell(30, 8, utf8_decode($fila['estudiante']), 1, 0, 'C');
    $pdf->Cell(25, 8, utf8_decode($fila['unidad']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($fila['tarea']), 1, 0, 'C');
    $pdf->Cell(15, 8, utf8_decode($fila['puntaje']), 1, 0, 'C');
    $pdf->Cell(40, 8, utf8_decode($fila['docente']), 1, 0, 'C');
    $pdf->Cell(30, 8, utf8_decode($fila['FechaEvaluacion']), 1, 0, 'C');
    $pdf->Cell(30, 8, utf8_decode($fila['observaciones']), 1, 1, 'C');
}

$pdf->Output();
?>
