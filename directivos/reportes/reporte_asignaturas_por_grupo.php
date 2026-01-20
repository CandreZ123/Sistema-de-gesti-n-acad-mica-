<?php
require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');
date_default_timezone_set('America/Bogota');

$grupo_id = isset($_GET['grupo_id']) ? intval($_GET['grupo_id']) : 0;

// Obtener nombre del grupo
$grupoQuery = mysqli_query($conexion, "SELECT NombreGrupo FROM grupos WHERE idGrupo = $grupo_id");
$grupoRow = mysqli_fetch_assoc($grupoQuery);
$nombreGrupo = $grupoRow ? $grupoRow['NombreGrupo'] : 'Desconocido';

// Para usarlo dentro de la clase PDF
$GLOBALS['nombreGrupo'] = $nombreGrupo;

class PDF extends FPDF
{
    function Header()
    {
        // Logo
        $this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        // Título
        $this->SetFont('Arial','B',16);
        $this->Cell(0, 10, utf8_decode('Reporte de Asignaturas por Grupo'), 0, 1, 'C');
        $this->Ln(5);

        // Fecha a la derecha
        $this->SetFont('Arial','I',9);
        $this->Cell(0, 6, 'Fecha: ' . date('d-m-Y'), 0, 1, 'R');
        $this->Ln(5);

        // Subtítulo
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor(200, 220, 255); 
        $this->Cell(190, 10, utf8_decode("Asignaturas del grupo: {$GLOBALS['nombreGrupo']}"), 0, 0, 'L', true);
        $this->Ln(15);

        // Encabezados tabla
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(200, 220, 255);
        $this->SetTextColor(0);
        $this->SetFont('Arial','B',10);

        $this->Cell(10, 8, 'No.', 1, 0, 'C', true);
        $this->Cell(100, 8, 'Asignatura', 1, 0, 'C', true);
        $this->Cell(80, 8, 'Docente', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

// Consulta de asignaturas por grupo
$query = "
    SELECT 
        asignaturas.NombreAsignatura AS asignatura, 
        CONCAT(docentes.NombresDocente, ' ', docentes.ApellidosDocente) AS docente
    FROM asignaciones 
    INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura 
    INNER JOIN docentes ON asignaciones.idDocente = docentes.idDocente 
    WHERE asignaciones.idGrupo = $grupo_id
    ORDER BY asignaturas.NombreAsignatura
";

$resultado = mysqli_query($conexion, $query);

$contador = 0;
while ($row = mysqli_fetch_assoc($resultado)) {
    $contador++;
    $pdf->Cell(10, 8, $contador, 1, 0, 'C');
    $pdf->Cell(100, 8, utf8_decode($row['asignatura']), 1, 0, 'L');
    $pdf->Cell(80, 8, utf8_decode($row['docente']), 1, 1, 'L');
}

if ($contador === 0) {
    $pdf->Cell(190, 8, utf8_decode("No hay asignaturas registradas para este grupo."), 1, 1, 'C');
}

$pdf->Output();
?>
