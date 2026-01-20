<?php
require('../fpdf/fpdf.php');
require('../../admin/conexion.php');

session_start();

date_default_timezone_set('America/Bogota');

// Verificar sesión y conexión
if (!isset($_SESSION["Codigo"])) {
    die("Error: No hay un código de docente en la sesión.");
}

if (!$conexion) {
    die("Error de conexión a la base de datos.");
}

$codigo = mysqli_real_escape_string($conexion, $_SESSION["Codigo"]);

class PDF extends FPDF
{
    private $fill = false;
    protected $column_widths = array(10, 30, 40, 30, 60, 30, 60, 30, 30);
    
    public function getColumnWidths()
    {
        return $this->column_widths;
    }
    
    function Header()
    {
        global $conexion, $codigo;
        
        // Encabezado institucional
        $this->SetFillColor(79, 129, 189); // Azul institucional
        $this->Rect(0, 0, $this->GetPageWidth(), 30, 'F');
        
        // Logo
        $logoPath = '../../imagenes/Logo_ITST.png';
        if (file_exists($logoPath)) {
            $this->Image($logoPath, 15, 5, 20, 20, 'PNG');
        }

        // Títulos
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(10);
        $this->Cell(0, 10, 'INSTITUTO TECNICO SANTO TOMAS', 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 8, 'REPORTE DE TAREAS ORIENTADAS', 0, 1, 'C');
        $this->Ln(5);

        // Información del docente
        $docente = mysqli_query($conexion, "SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docente FROM docentes WHERE idDocente = '$codigo'");
        $NombreDocente = ($row = mysqli_fetch_assoc($docente)) ? $row['Docente'] : 'Docente no identificado';
        
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, 'Docente: ' . utf8_decode($NombreDocente), 0, 1, 'C');
        $this->Cell(0, 8, 'Fecha: ' . date('d/m/Y H:i'), 0, 1, 'C');
        $this->Ln(10);

        // Cabecera de tabla
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(79, 129, 189);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        
        $headers = array('No.', '# Asignado', 'Asignatura', 'Unidad', 'Desc. Unidad', 'Tarea', 'Desc. Tarea', 'Fecha Pub.', 'Fecha Pres.');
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

// Crear PDF en orientación horizontal tamaño Legal
$pdf = new PDF('L', 'mm', 'Legal');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);
$pdf->SetFillColor(230, 240, 255); // Color de fondo alterno más claro

// Consulta de tareas
$tareas = mysqli_query($conexion, "SELECT 
    planificacion_tareas.idPlanificacion AS id, 
    numeros_asignaciones.numeroAsignado AS Numero, 
    asignaturas.NombreAsignatura AS Asignatura, 
    planificacion_tareas.Unidad AS Unidad, 
    planificacion_tareas.DescripcionUnidad AS UnidadD,  
    planificacion_tareas.Tarea AS Tarea, 
    planificacion_tareas.DescripcionTarea AS TareaD, 
    DATE_FORMAT(planificacion_tareas.FechaPublicacion, '%d/%m/%Y') AS FechaPu, 
    DATE_FORMAT(planificacion_tareas.FechaPresentacion, '%d/%m/%Y') AS FechaPre,
    planificacion_tareas.CodigoTarea AS Codigo 
FROM planificacion_tareas 
INNER JOIN numeros_asignaciones ON planificacion_tareas.idNumeroAsignacion = numeros_asignaciones.idNumeroAsignacion 
INNER JOIN asignaturas ON planificacion_tareas.idAsignatura = asignaturas.idAsignatura
WHERE planificacion_tareas.idDocente = '$codigo'");

if (!$tareas) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

$item = 0;
$widths = $pdf->getColumnWidths();

while ($tarea = mysqli_fetch_assoc($tareas)) {
    $item++;
    $fill = $pdf->alternateFill();
    
    $pdf->Cell($widths[0], 10, $item, 1, 0, 'C', $fill);
    $pdf->Cell($widths[1], 10, utf8_decode($tarea['Numero']), 1, 0, 'C', $fill);
    $pdf->Cell($widths[2], 10, utf8_decode($tarea['Asignatura']), 1, 0, 'L', $fill);
    $pdf->Cell($widths[3], 10, utf8_decode($tarea['Unidad']), 1, 0, 'C', $fill);
    $pdf->Cell($widths[4], 10, utf8_decode($tarea['UnidadD']), 1, 0, 'L', $fill);
    $pdf->Cell($widths[5], 10, utf8_decode($tarea['Tarea']), 1, 0, 'C', $fill);
    $pdf->Cell($widths[6], 10, utf8_decode($tarea['TareaD']), 1, 0, 'L', $fill);
    $pdf->Cell($widths[7], 10, utf8_decode($tarea['FechaPu']), 1, 0, 'C', $fill);
    $pdf->Cell($widths[8], 10, utf8_decode($tarea['FechaPre']), 1, 1, 'C', $fill);
}

$pdf->Output('Tareas_Orientadas_Docente.pdf', 'I');