<?php

require('../fpdf/fpdf.php');
require('../../admin/conexion.php');
session_start();
$Asignatura = $_POST['asignatura'];
$codigo = $_SESSION["Codigo"];

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('../../imagenes/logoSIAD.png', 10, 10, 40, 20, 'PNG');
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80);
        $this->Cell(60, 20, 'Reporte de Tareas por Estudiantes', 0, 0, 'C');
        $this->Ln(15);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(160);
        $this->Cell(20, 10, 'Fecha: ' . date('d-m-Y'), 0, 1, 'C');
        $this->Ln(2);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(50, 10, 'Tareas de la Asignatura:', 0, 0, 'L');
        $Asignatura = $_POST['asignatura'];
        $this->Cell(85, 10, $Asignatura, 0, 1, 'L');
        $this->Ln(5);
        
        // Encabezado de la tabla
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(10, 8, '#', 1, 0, 'C', true);
        $this->Cell(40, 8, 'Estudiante', 1, 0, 'C', true);
        $this->Cell(50, 8, 'Descripcion Tarea', 1, 0, 'C', true);
        $this->Cell(50, 8, 'Archivo', 1, 0, 'C', true);
        $this->Cell(40, 8, 'Fecha Entrega', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Creación del PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);

// Consulta a la base de datos
$asignaciones = mysqli_query($conexion, "
    SELECT 
        CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) AS Estudiante,
        asignaturas.NombreAsignatura AS Asignatura,
        entrega_tareas.Descripcion AS Descripcion,
        entrega_tareas.Archivo AS Archivo,
        entrega_tareas.fecha_entrega AS Fecha 
    FROM asignaciones 
    INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura 
    INNER JOIN entrega_tareas ON asignaturas.idAsignatura = entrega_tareas.idAsignatura 
    INNER JOIN estudiantes ON entrega_tareas.idEstudiante = estudiantes.idEstudiante
    WHERE asignaciones.idDocente = '$codigo' 
    AND asignaturas.NombreAsignatura = '$Asignatura' 
    GROUP BY estudiantes.idEstudiante
");

if (mysqli_num_rows($asignaciones) > 0) {
    $item = 0;
    while ($asignaciones2 = mysqli_fetch_array($asignaciones)) {
        $item++;

        $pdf->Cell(10, 8, $item, 1, 0, 'C'); // Número
        $pdf->Cell(40, 8, utf8_decode($asignaciones2['Estudiante']), 1, 0, 'C'); // Estudiante
        
        // Descripción en MultiCell para evitar desbordes
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell(50, 8, utf8_decode($asignaciones2['Descripcion']), 1, 'C');
        $pdf->SetXY($x + 50, $y); 
        
        // Archivo en MultiCell para evitar desbordes
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell(50, 4, utf8_decode($asignaciones2['Archivo']), 1, 'C');
        $pdf->SetXY($x + 50, $y); 

        // Fecha sin la hora
        $fecha_formateada = date("Y-m-d", strtotime($asignaciones2['Fecha']));
        $pdf->Cell(40, 8, $fecha_formateada, 1, 1, 'C');
    }
} else {
    echo '<script> alert("No se han encontrado datos para esa asignatura.");</script>';
    echo '<script> window.location="../entrega_tareas_estudiantes.php"; </script>';
}

$pdf->Output();
?>
