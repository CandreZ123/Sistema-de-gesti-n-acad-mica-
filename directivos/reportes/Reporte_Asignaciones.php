<?php

require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80);
        $this->Cell(50, 20, 'Reporte de Asignaciones', 0, 0, 'C');
        $this->Ln(15);
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(160);
        $this->Cell(50, 10, 'Fecha: ' . date('d-m-Y'), 0, 'R');
        $this->Ln(5);
        $this->SetFont('Arial', 'B', 12); // Negrita si deseas
        $this->SetFillColor(200, 220, 255); 
        $this->Cell(195, 10, 'Listado de asignaciones:', 0, 0, 'L', true);
		$this->Ln(15);
        

        // Colores de los bordes, fondo y texto
        $this->SetDrawColor(50, 50, 50);       // gris oscuro
        $this->SetFillColor(200, 220, 255);    // azul claro
        $this->SetTextColor(0);                // negro
        $this->SetFont('Arial', 'B', 9);

        // Cabecera de Títulos con fondo
        $this->Cell(5, 8, '#', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Asignacion', 1, 0, 'C', true);
        $this->Cell(35, 8, 'Docente', 1, 0, 'C', true);
        $this->Cell(35, 8, 'Asignatura', 1, 0, 'C', true);
        $this->Cell(15, 8, 'Grupo', 1, 0, 'C', true);
        $this->Cell(15, 8, 'Turno', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Horario', 1, 0, 'C', true);
        $this->Cell(15, 8, 'Estado', 1, 0, 'C', true);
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

// Consulta
$asignaciones = mysqli_query($conexion, "
    SELECT 
        asignaciones.Descripcion AS Asignacion, 
        CONCAT(docentes.NombresDocente,' ',docentes.ApellidosDocente) AS Docente, 
        asignaturas.NombreAsignatura AS Asignatura, 
        grupos.NumeroGrupo AS Grupo, 
        turnos.NombreTurno AS Turno, 
        horarios.NombreHorario AS Horario, 
        asignaciones.NumeroAsignacion AS NumeroA, 
        asignaciones.Estado AS Estado 
    FROM asignaciones 
    INNER JOIN docentes ON asignaciones.idDocente = docentes.idDocente 
    INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura 
    INNER JOIN grupos ON asignaciones.idGrupo = grupos.idGrupo 
    INNER JOIN turnos ON asignaciones.idTurno = turnos.idTurno  
    INNER JOIN horarios ON asignaciones.idHorario = horarios.idHorario
");

$item = 0;
$fill = false; // Alterna el fondo de cada fila
$pdf->SetDrawColor(100, 100, 100);  // Color del borde
$pdf->SetFillColor(235, 245, 255);  // Color claro alterno

while ($asignaciones2 = mysqli_fetch_array($asignaciones)) {
    $item++;
    $pdf->Cell(5, 8, $item, 1, 0, 'C', $fill);
    $pdf->Cell(30, 8, utf8_decode($asignaciones2['Asignacion']), 1, 0, 'C', $fill);
    $pdf->Cell(35, 8, utf8_decode($asignaciones2['Docente']), 1, 0, 'C', $fill);
    $pdf->Cell(35, 8, utf8_decode($asignaciones2['Asignatura']), 1, 0, 'C', $fill);
    $pdf->Cell(15, 8, $asignaciones2['Grupo'], 1, 0, 'C', $fill);
    $pdf->Cell(15, 8, utf8_decode($asignaciones2['Turno']), 1, 0, 'C', $fill);
    $pdf->Cell(30, 8, utf8_decode($asignaciones2['Horario']), 1, 0, 'C', $fill);
    $pdf->Cell(15, 8, utf8_decode($asignaciones2['Estado']), 1, 1, 'C', $fill);

    $fill = !$fill; // Alternar color de fondo para la siguiente fila
}

$pdf->Ln(8);
$pdf->Output();
?>
