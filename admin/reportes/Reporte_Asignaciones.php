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
        
        // Título del reporte
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80);
        $this->Cell(50, 20, utf8_decode('Reporte de Asignaciones'), 0, 0, 'C');
        $this->Ln(15);
        
        // Fecha
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(160);
        $this->Cell(50, 10, utf8_decode('Fecha: ') . date('d-m-Y'), 0, 'R');
        $this->Ln(10);
        
        // Colores de bordes, fondo y texto
        $this->SetDrawColor(0, 0, 0); // líneas negras
        $this->SetFillColor(200, 220, 255);
        
        // Cabecera de la tabla
        $this->Cell(10, 8, '#', 1, 0, 'C', true);
        $this->Cell(40, 8, utf8_decode('Asignación'), 1, 0, 'C', true);
        $this->Cell(35, 8, utf8_decode('Docente'), 1, 0, 'C', true);
        $this->Cell(35, 8, utf8_decode('Asignatura'), 1, 0, 'C', true);
        $this->Cell(20, 8, utf8_decode('Turno'), 1, 0, 'C', true);
        $this->Cell(30, 8, utf8_decode('Horario'), 1, 0, 'C', true);
        $this->Cell(15, 8, utf8_decode('Estado'), 1, 1, 'C', true);
            }

    function Footer()
    {
        // Posición a 1.5 cm del final
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Crear el objeto PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);

// Consulta a la base de datos
$asignaciones = mysqli_query($conexion, "SELECT asignaciones.Descripcion AS Asignacion, 
    CONCAT(docentes.NombresDocente,' ',docentes.ApellidosDocente) AS Docente, 
    asignaturas.NombreAsignatura AS Asignatura, 
    turnos.NombreTurno AS Turno, 
    horarios.NombreHorario AS Horario, 
    asignaciones.Estado AS Estado 
    FROM asignaciones 
    INNER JOIN docentes ON asignaciones.idDocente = docentes.idDocente 
    INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura 
    INNER JOIN turnos ON asignaciones.idTurno = turnos.idTurno  
    INNER JOIN horarios ON asignaciones.idHorario = horarios.idHorario");

$item = 0;

// Aseguramos que las líneas de datos también sean negras
$pdf->SetDrawColor(0, 0, 0); 

while ($asignaciones2 = mysqli_fetch_array($asignaciones)) {
    $item++;
    
    $pdf->Cell(10, 8, $item, 1, 0, 'C');
    $pdf->Cell(40, 8, utf8_decode($asignaciones2['Asignacion']), 1, 0, 'C');
    $pdf->Cell(35, 8, utf8_decode($asignaciones2['Docente']), 1, 0, 'C');
    $pdf->Cell(35, 8, utf8_decode($asignaciones2['Asignatura']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($asignaciones2['Turno']), 1, 0, 'C');
    $pdf->Cell(30, 8, utf8_decode($asignaciones2['Horario']), 1, 0, 'C');
    $pdf->Cell(15, 8, utf8_decode($asignaciones2['Estado']), 1, 1, 'C');
}

$pdf->Output();

?>
