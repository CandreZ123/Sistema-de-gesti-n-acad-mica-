<?php
require('../fpdf/fpdf.php');
require('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];

date_default_timezone_set('America/Bogota');

class PDF extends FPDF
{
    private $fill = false;
    protected $column_widths = array(10, 60, 25, 35, 60, 20, 50); // Ajustado ancho de columnas
    
    public function getColumnWidths()
    {
        return $this->column_widths;
    }
    
    function Header()
    {
        global $conexion, $codigo;

        // Encabezado con estilo institucional
        $this->SetFillColor(79, 129, 189); // Azul institucional
        $this->Rect(0, 0, $this->GetPageWidth(), 30, 'F');
        
        $this->Image('../../imagenes/Logo_ITST.png', 15, 5, 25, 25, 'PNG');
        
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(10);
        $this->Cell(0, 10, 'INSTITUTO TECNICO SANTO TOMAS', 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 8, 'REPORTE DE TAREAS RECIBIDAS', 0, 1, 'C');
        $this->Ln(5);

        // Información del docente
        $docente = mysqli_query($conexion, "SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) as Docente FROM docentes WHERE idDocente = '$codigo'");
        $row = mysqli_fetch_assoc($docente);
        
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, 'Docente: ' . utf8_decode($row['Docente']), 0, 1, 'C');
        $this->Cell(0, 8, 'Fecha: ' . date('d/m/Y H:i'), 0, 1, 'C');
        $this->Ln(10);
        
        // Cabecera de tabla mejorada
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(79, 129, 189);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        
        $headers = array('#', 'ESTUDIANTE', 'GRUPO', 'ASIGNATURA', 'DESCRIPCIÓN', 'CÓDIGO', 'ARCHIVO');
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
    
    function formatFilename($filename)
    {
        if(strlen($filename) > 20) {
            return substr($filename, 0, 15) . '...' . substr($filename, -7); // Mostrar más caracteres del nombre
        }
        return $filename;
    }
}

// Crear PDF en orientación horizontal
$pdf = new PDF('L');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);
$pdf->SetFillColor(230, 240, 255); // Color de fondo alterno más claro

// Consulta de tareas
$query = "SELECT DISTINCT 
          CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) as estudiante,
          g.NombreGrupo as grupo,
          a.NombreAsignatura as asignatura,
          et.descripcion,
          et.CodigoEnvioTarea as codigo,
          et.archivo
          FROM entrega_tareas et
          INNER JOIN estudiantes e ON et.idEstudiante = e.idEstudiante
          INNER JOIN asignaturas a ON et.idAsignatura = a.idAsignatura
          INNER JOIN grupos g ON a.IdGrupo = g.idGrupo
          WHERE et.idDocente = $codigo
          ORDER BY et.fecha_entrega DESC";

$result = mysqli_query($conexion, $query);
$column_widths = $pdf->getColumnWidths();

$item = 0; // Variable para la numeración
while ($row = mysqli_fetch_assoc($result)) {
    $item++;
    $fill = $pdf->alternateFill();
    
    // Número de item
    $pdf->Cell($column_widths[0], 10, $item, 1, 0, 'C', $fill);
    
    // Resto de celdas
    $pdf->Cell($column_widths[1], 10, utf8_decode($row['estudiante']), 1, 0, 'L', $fill);
    $pdf->Cell($column_widths[2], 10, utf8_decode($row['grupo']), 1, 0, 'C', $fill);
    $pdf->Cell($column_widths[3], 10, utf8_decode($row['asignatura']), 1, 0, 'L', $fill);
    $pdf->Cell($column_widths[4], 10, utf8_decode($row['descripcion']), 1, 0, 'L', $fill);
    $pdf->Cell($column_widths[5], 10, utf8_decode($row['codigo']), 1, 0, 'C', $fill);
    $pdf->Cell($column_widths[6], 10, $pdf->formatFilename(utf8_decode(basename($row['archivo']))), 1, 1, 'L', $fill);
}

$pdf->Output();
?>