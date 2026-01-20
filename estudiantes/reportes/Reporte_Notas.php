<?php
session_start();
require('../../docentes/fpdf/fpdf.php');
require('../../admin/conexion.php');

// Asegurar que el ID del estudiante está en sesión
if (!isset($_SESSION['Codigo'])) {
    die("Acceso denegado. No hay sesión de estudiante activa.");
}

$estudianteID = intval($_SESSION['Codigo']); // ID del estudiante en sesión

// Consulta de evaluaciones para ese estudiante
$evaluaciones = mysqli_query($conexion, "
    SELECT 
        evaluaciones.id, 
        CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) AS Estudiante, 
        asignaturas.NombreAsignatura AS Asignatura, 
        evaluaciones.unidad, 
        evaluaciones.tarea,
        CONCAT(docentes.NombresDocente, ' ', docentes.ApellidosDocente) AS docente, 
        evaluaciones.puntaje, 
        evaluaciones.FechaEvaluacion, 
        evaluaciones.observaciones 
    FROM evaluaciones 
    INNER JOIN estudiantes ON evaluaciones.estudiante_id = estudiantes.idEstudiante 
    INNER JOIN asignaturas ON evaluaciones.asignatura_id = asignaturas.idAsignatura
    INNER JOIN docentes ON evaluaciones.idDocente = docentes.idDocente
    WHERE estudiantes.idEstudiante = $estudianteID
");

// Obtener el nombre del estudiante para el encabezado
$nombreEstudiante = '';
if ($row = mysqli_fetch_array($evaluaciones)) {
    $nombreEstudiante = $row['Estudiante'];
    mysqli_data_seek($evaluaciones, 0); // Volver al inicio del resultado
}

// Clase PDF personalizada
class PDF extends FPDF
{
    public $nombreEstudiante;

    function Header()
    {
        $this->Image('../../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80);
        $this->Cell(50, 20, 'Reporte de Evaluaciones', 0, 0, 'C');
        $this->Ln(15);

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(160);
        $this->Cell(50, 10, 'Fecha: ' . date('d-m-Y'), 0, 'R');
        $this->Ln(10);

        // Mostrar nombre del estudiante
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, utf8_decode("Estudiante: " . $this->nombreEstudiante), 0, 1, 'L');
        
        $this->Ln(3);
        $this->SetDrawColor(0, 0, 0);
        $this->SetFillColor(200, 220, 255);
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', 'B', 9);

        $this->SetX(5);
        $this->Cell(8,  8, '#', 1, 0, 'C', true);
        $this->Cell(35, 8, 'Estudiante', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Asignatura', 1, 0, 'C', true);
        $this->Cell(15, 8, 'Unidad', 1, 0, 'C', true);
        $this->Cell(10, 8, 'Tarea', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Docente', 1, 0, 'C', true);
        $this->Cell(15, 8, 'Puntaje', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Fecha Evaluacion', 1, 0, 'C', true);
        $this->Cell(35, 8, 'Observaciones', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Crear y configurar PDF
$pdf = new PDF();
$pdf->nombreEstudiante = $nombreEstudiante;
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);

// Imprimir cada fila
$item = 0;
while ($evaluacion = mysqli_fetch_array($evaluaciones)) {
    $item++;
    $pdf->SetX(5);
    $pdf->Cell(8, 8, $item, 1, 0, 'C');
    $pdf->Cell(35, 8, utf8_decode($evaluacion['Estudiante']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($evaluacion['Asignatura']), 1, 0, 'C');
    $pdf->Cell(15, 8, utf8_decode($evaluacion['unidad']), 1, 0, 'C');
    $pdf->Cell(10, 8, utf8_decode($evaluacion['tarea']), 1, 0, 'C');
    $pdf->Cell(30, 8, utf8_decode($evaluacion['docente']), 1, 0, 'C');
    $pdf->Cell(15, 8, $evaluacion['puntaje'], 1, 0, 'C');
    $pdf->Cell(30, 8, utf8_decode($evaluacion['FechaEvaluacion']), 1, 0, 'C');
    $pdf->Cell(35, 8, utf8_decode($evaluacion['observaciones']), 1, 1, 'C');
}

$pdf->Ln(10);

// Puedes cambiar el nombre del archivo aquí si deseas usar el nombre del estudiante
$pdf->Output('I', 'Reporte_Notas_' . str_replace(' ', '_', $nombreEstudiante) . '.pdf');
?>
