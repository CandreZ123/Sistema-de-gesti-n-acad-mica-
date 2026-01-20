<?php
require('../admin/fpdf/fpdf.php');
require('../admin/conexion.php');

date_default_timezone_set('America/Bogota');

$id = $_GET['id'];

class PDF extends FPDF
{
    private $fill = false;
    
    function Header()
    {
        global $conexion, $id;

        // Encabezado con estilo mejorado
        $this->SetFillColor(79, 129, 189); // Azul institucional
        $this->Rect(0, 0, $this->GetPageWidth(), 30, 'F');
        
        $this->Image('../imagenes/Logo_ITST.png', 15, 5, 20, 20, 'PNG');
        
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(10);
        $this->Cell(0, 10, 'INSTITUTO TECNICO SANTO TOMAS', 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 8, 'REPORTE DE ESTUDIANTES POR ASIGNATURAS', 0, 1, 'C');
        $this->Ln(5);

        // Información de la asignatura
        $asignacion = mysqli_query($conexion, "SELECT NombreAsignatura FROM asignaturas WHERE idAsignatura = '$id'");
        while ($row = mysqli_fetch_row($asignacion)) {
            $NombreAsignatura = $row[0];
        }

        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(30, 10, 'Asignatura:', 0, 0, 'L');
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, utf8_decode($NombreAsignatura), 0, 1, 'L');
        $this->Cell(0, 5, 'Fecha: ' . date('d/m/Y'), 0, 1, 'R');
        
        // Cabecera de tabla con estilo mejorado
        $this->Ln(5);
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(79, 129, 189); // Azul institucional
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        
        $this->Cell(10, 10, '#', 1, 0, 'C', true);
        $this->Cell(55, 10, 'ESTUDIANTE', 1, 0, 'C', true);
        $this->Cell(30, 10, 'GRUPO', 1, 0, 'C', true);
        $this->Cell(40, 10, 'FECHA INSCRIPCIÓN', 1, 0, 'C', true);
        $this->Cell(60, 10, 'OBSERVACIONES', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
    
    function alternateFill()
    {
        $this->fill = !$this->fill;
        return $this->fill;
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);
$pdf->SetFillColor(230, 240, 255); // Color de fondo alterno

// Consulta a la base de datos
$asignaciones = mysqli_query($conexion, "SELECT 
    asignaturas.NombreAsignatura AS Asignatura, 
    CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) AS Estudiante, 
    grupos.NumeroGrupo AS Grupo,
    inscripciones_asignaturas.fechaInscripcion AS Fecha, 
    inscripciones_asignaturas.observaciones AS Observaciones 
    FROM asignaturas 
    INNER JOIN inscripciones_asignaturas ON asignaturas.idAsignatura = inscripciones_asignaturas.idAsignatura 
    INNER JOIN estudiantes ON inscripciones_asignaturas.idEstudiante = estudiantes.idEstudiante
    INNER JOIN asignaciones ON asignaturas.idAsignatura = asignaciones.idAsignatura
    INNER JOIN grupos ON asignaciones.idGrupo = grupos.idGrupo
    WHERE asignaturas.idAsignatura = '$id' 
    ORDER BY grupos.NumeroGrupo, estudiantes.ApellidosEstudiante");

$item = 0;
while ($asignaciones2 = mysqli_fetch_array($asignaciones)) {
    $item++;
    $fill = $pdf->alternateFill();
    
    $pdf->Cell(10, 8, $item, 1, 0, 'C', $fill);
    $pdf->Cell(55, 8, utf8_decode($asignaciones2['Estudiante']), 1, 0, 'L', $fill);
    $pdf->Cell(30, 8, $asignaciones2['Grupo'], 1, 0, 'C', $fill);
    $pdf->Cell(40, 8, $asignaciones2['Fecha'], 1, 0, 'C', $fill);
    $pdf->Cell(60, 8, utf8_decode($asignaciones2['Observaciones']), 1, 1, 'L', $fill);
}

$pdf->Output();
?>