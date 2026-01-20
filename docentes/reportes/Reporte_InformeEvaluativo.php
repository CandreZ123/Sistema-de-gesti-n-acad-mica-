<?php
ob_start(); // Inicia el buffer de salida
session_start();
date_default_timezone_set('America/Bogota');

require('../fpdf/fpdf.php');
require('../../admin/conexion.php');

// Verifica que el usuario esté en sesión y sea un docente
if (!isset($_SESSION['Codigo']) || $_SESSION['NivelUsuario'] != 2) {
    die('Acceso denegado. Solo disponible para docentes.');
}

$idDocente = $_SESSION['Codigo']; // Este es el idDocente (viene desde usuarios.Codigo)

// Clase PDF
class PDF extends FPDF
{
    function Header()
    {
        $this->Image('../../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80);
        $this->Cell(50, 20, 'Informe Evaluativo', 0, 0, 'C');
        $this->Ln(15);

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(120);
        $this->Cell(50, 8, 'Fecha: ' . date('d-m-Y'), 0, 1, 'R');
        $this->Ln(5);

        $this->SetDrawColor(0, 0, 0);
        $this->SetFillColor(173, 216, 230);
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', 'B', 8);

        $this->Cell(30, 8, 'Estudiante', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Asignatura', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Periodo', 1, 0, 'C', true);
        $this->Cell(15, 8, 'Puntaje', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Docente', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Inicio', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Fin', 1, 0, 'C', true);
        $this->Cell(40, 8, 'Observaciones', 1, 1, 'C', true);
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

// Query solo con las evaluaciones del docente en sesión
$query = "
    SELECT 
        CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) AS estudiante,
        a.NombreAsignatura AS asignatura,
        ie.periodo,
        ie.puntaje,
        CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS docente,
        ie.fecha_inicio,
        ie.fecha_fin,
        ie.observaciones
    FROM informe_evaluativo ie
    INNER JOIN estudiantes e ON ie.estudiante_id = e.idEstudiante
    INNER JOIN asignaturas a ON ie.asignatura_id = a.idAsignatura
    INNER JOIN docentes d ON ie.idDocente = d.idDocente
    WHERE ie.idDocente = $idDocente
";

$resultado = mysqli_query($conexion, $query);

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->Cell(30, 8, utf8_decode($row['estudiante']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($row['asignatura']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($row['periodo']), 1, 0, 'C');
    $pdf->Cell(15, 8, utf8_decode($row['puntaje']), 1, 0, 'C');
    $pdf->Cell(30, 8, utf8_decode($row['docente']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($row['fecha_inicio']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($row['fecha_fin']), 1, 0, 'C');
    $pdf->Cell(40, 8, utf8_decode($row['observaciones']), 1, 1, 'C');
}

ob_end_clean();
$pdf->Output();
?>
