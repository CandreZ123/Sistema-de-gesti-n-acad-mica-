<?php
require('../fpdf/fpdf.php');
require(__DIR__ . '/../../admin/conexion.php');
date_default_timezone_set('America/Bogota');

$grupo_id = isset($_GET['grupo_id']) ? intval($_GET['grupo_id']) : 0;

// Obtener nombre del grupo
$grupoQuery = mysqli_query($conexion, "SELECT NombreGrupo FROM grupos WHERE idGrupo = $grupo_id");
$grupoRow = mysqli_fetch_assoc($grupoQuery);
$nombreGrupo = $grupoRow ? $grupoRow['NombreGrupo'] : 'Desconocido';

// Para usarla dentro de la clase PDF
$GLOBALS['nombreGrupo'] = $nombreGrupo;


class PDF extends FPDF
{
    function Header()
    {
        // Logo
        $this->Image('C:/xampp/htdocs/Proyecto SIAD/imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        // Título
        $this->SetFont('Arial','B',16);
        $this->Cell(0, 10, utf8_decode('Reporte de Estudiantes por Grupo'), 0, 1, 'C');
        $this->Ln(5);

        // Fecha a la derecha
        $this->SetFont('Arial','I',9);
        $this->Cell(0, 6, 'Fecha: ' . date('d-m-Y'), 0, 1, 'R');
        $this->Ln(5);

        // Subtítulo
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor(200, 220, 255); 
        $this->Cell(190, 10, utf8_decode("Listado de estudiantes del grupo: {$GLOBALS['nombreGrupo']}"), 0, 0, 'L', true);
        $this->Ln(15);

        // Encabezados tabla
        $this->SetDrawColor(50, 50, 50);
        $this->SetFillColor(200, 220, 255);
        $this->SetTextColor(0);
        $this->SetFont('Arial','B',10);

        $this->Cell(10, 8, 'No.', 1, 0, 'C', true);
        $this->Cell(40, 8, 'Carnet', 1, 0, 'C', true);
        $this->Cell(90, 8, utf8_decode('Nombre completo'), 1, 0, 'C', true);
        $this->Cell(50, 8, 'Grupo', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Validar grupo_id
if (!isset($_GET['grupo_id']) || empty($_GET['grupo_id'])) {
    die('Error: No se especificó un grupo.');
}

$grupo_id = intval($_GET['grupo_id']);

// Obtener nombre del grupo
//$grupo_nombre = '';
$grupo_result = mysqli_query($conexion, "SELECT NombreGrupo FROM grupos WHERE idGrupo = $grupo_id");
if ($grupo_row = mysqli_fetch_assoc($grupo_result)) {
    $grupo_nombre = $grupo_row['NombreGrupo'];
} else {
    die('Error: Grupo no encontrado.');
}

// Obtener estudiantes del grupo
$query = "
    SELECT CarnetEstudiante, NombresEstudiante, ApellidosEstudiante 
    FROM estudiantes 
    WHERE IdGrupo = $grupo_id
    ORDER BY NombresEstudiante, ApellidosEstudiante
";

$resultado = mysqli_query($conexion, $query);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);


$contador = 0;
while ($row = mysqli_fetch_assoc($resultado)) {
    $contador++;
    $nombre_completo = $row['NombresEstudiante'] . ' ' . $row['ApellidosEstudiante'];

    $pdf->Cell(10, 8, $contador, 1, 0, 'C');
    $pdf->Cell(40, 8, utf8_decode($row['CarnetEstudiante']), 1, 0, 'C');
    $pdf->Cell(90, 8, utf8_decode($nombre_completo), 1, 0, 'L');
    $pdf->Cell(50, 8, utf8_decode($grupo_nombre), 1, 1, 'C');
}

if ($contador === 0) {
    $pdf->Cell(190, 8, utf8_decode("No hay estudiantes registrados en este grupo."), 1, 1, 'C');
}

$pdf->Output();
?>
