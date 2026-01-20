<?php
require('../fpdf/fpdf.php');
require('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];

date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    private $fill = false;
    protected $column_widths = array(10, 40, 20, 45, 15, 15, 30, 20);
    
    public function getColumnWidths()
    {
        return $this->column_widths;
    }
    
    function Header()
    {
        global $conexion;

        // Encabezado institucional mejorado
        $this->SetFillColor(79, 129, 189); // Azul institucional
        $this->Rect(0, 0, $this->GetPageWidth(), 30, 'F');
        
        $this->Image('../../imagenes/Logo_ITST.png', 15, 5, 20, 20, 'PNG');
        
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(10);
        $this->Cell(0, 10, 'INSTITUTO TECNICO SANTO TOMAS', 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 8, 'REPORTE DE ASIGNACIONES DOCENTES', 0, 1, 'C');
        $this->Ln(5);

        // Información del docente
        $docente = mysqli_query($conexion, "SELECT concat(NombresDocente, ' ', ApellidosDocente) as Docente FROM docentes WHERE idDocente = '".$_SESSION["Codigo"]."'");
        $NombreDocente = ($row = mysqli_fetch_assoc($docente)) ? $row['Docente'] : "No encontrado";
        
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, 'Docente: ' . utf8_decode($NombreDocente), 0, 1, 'C');
        $this->Cell(0, 8, 'Fecha: ' . date('d/m/Y H:i'), 0, 1, 'C');
        $this->Ln(10);
        
        // Cabecera de tabla con estilo mejorado
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(79, 129, 189);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        
        $headers = array('#', 'ASIGNACIÓN', 'NÚMERO', 'ASIGNATURA', 'GRUPO', 'TURNO', 'HORARIO', 'ESTADO');
        $widths = $this->getColumnWidths();
        
        foreach($widths as $i => $width) {
            $this->Cell($width, 10, utf8_decode($headers[$i]), 1, 0, 'C', true);
        }
        $this->Ln();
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

// Crear PDF en orientación vertical
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);
$pdf->SetFillColor(230, 240, 255); // Color de fondo alterno más claro

// Verificar conexión
if (!isset($conexion)) {
    die("Error: No se pudo conectar a la base de datos.");
}

// Consulta de asignaciones
$asignaciones = mysqli_query($conexion, "SELECT 
    asignaciones.Descripcion AS Asignacion, 
    CONCAT(docentes.NombresDocente,' ',docentes.ApellidosDocente) as Docente, 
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
    WHERE docentes.idDocente = '$codigo' AND asignaciones.Estado = 'Activo'");

$item = 0;
$column_widths = $pdf->getColumnWidths();

while ($asignaciones2 = mysqli_fetch_array($asignaciones)) {
    $item++;
    $fill = $pdf->alternateFill();
    
    // Celdas con datos
    $pdf->Cell($column_widths[0], 10, $item, 1, 0, 'C', $fill);
    $pdf->Cell($column_widths[1], 10, utf8_decode($asignaciones2['Asignacion']), 1, 0, 'L', $fill);
    $pdf->Cell($column_widths[2], 10, utf8_decode($asignaciones2['NumeroA']), 1, 0, 'C', $fill);
    $pdf->Cell($column_widths[3], 10, utf8_decode($asignaciones2['Asignatura']), 1, 0, 'L', $fill);
    $pdf->Cell($column_widths[4], 10, utf8_decode($asignaciones2['Grupo']), 1, 0, 'C', $fill);
    $pdf->Cell($column_widths[5], 10, utf8_decode($asignaciones2['Turno']), 1, 0, 'C', $fill);
    $pdf->Cell($column_widths[6], 10, utf8_decode($asignaciones2['Horario']), 1, 0, 'C', $fill);
    $pdf->Cell($column_widths[7], 10, utf8_decode($asignaciones2['Estado']), 1, 1, 'C', $fill);
}

$pdf->Output();
?>