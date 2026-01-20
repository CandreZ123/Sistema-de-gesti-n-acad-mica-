<?php
ob_start();
session_start();
date_default_timezone_set('America/Bogota');
require('../docentes/fpdf/fpdf.php');
require('../admin/conexion.php');

if (!isset($_SESSION['NombreUsuario']) || $_SESSION["NivelUsuario"] != 3) {
    die('Acceso no autorizado');
}

$codigo = $_SESSION["Codigo"];

// Datos del estudiante
$sqlEst = "SELECT 
            e.idEstudiante, e.Foto, 
            CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) AS Estudiante,
            g.NombreGrupo,
            CASE
                WHEN SUBSTRING_INDEX(g.NumeroGrupo, '-', 1) BETWEEN 1 AND 5 THEN 'Primaria'
                ELSE 'Secundaria'
            END AS Nivel
          FROM estudiantes e
          INNER JOIN grupos g ON e.idGrupo = g.idGrupo
          WHERE e.idEstudiante = $codigo";

$resEst = mysqli_query($conexion, $sqlEst);
if (!$resEst || mysqli_num_rows($resEst) == 0) {
    die("Estudiante no encontrado");
}
$est = mysqli_fetch_assoc($resEst);

// Promedios
$sqlPromEst = "SELECT ROUND(AVG(puntaje), 2) AS promedio FROM informe_evaluativo WHERE estudiante_id = $codigo";
$resPromEst = mysqli_query($conexion, $sqlPromEst);
$promEstudiante = ($row = mysqli_fetch_assoc($resPromEst)) ? $row['promedio'] : 0;

$sqlPromGrupo = "SELECT ROUND(AVG(ie.puntaje), 2) AS promedio_grupo 
                 FROM informe_evaluativo ie 
                 INNER JOIN estudiantes e ON ie.estudiante_id = e.idEstudiante 
                 WHERE e.idGrupo = (SELECT idGrupo FROM estudiantes WHERE idEstudiante = $codigo)";
$resPromGrupo = mysqli_query($conexion, $sqlPromGrupo);
$promGrupo = ($row = mysqli_fetch_assoc($resPromGrupo)) ? $row['promedio_grupo'] : 0;

class PDF extends FPDF {
    public $nombreEstudiante = '';
    public $grupo = '';
    public $nivel = '';
    public $promEstudiante = 0;
    public $promGrupo = 0;
    public $fotoRuta = '';

    function Header() {
        // Logo
        $this->Image('../imagenes/Logo_ITST.png', 10, 10, 20, 20, 'PNG');

        // Título
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(0, 51, 102);
        $this->SetXY(60, 12);
        $this->Cell(90, 10, utf8_decode('Boletín Académico - Año 2025'), 0, 0, 'C');

        // Foto
        if ($this->fotoRuta != '' && file_exists($this->fotoRuta)) {
            $this->Image($this->fotoRuta, 165, 10, 30, 35);
        }

        // Bajamos todo el texto para que no quede debajo de la imagen
        $this->Ln(35); // <-- se aumentó el salto

        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(0);
        $this->SetX(10);
        $this->Cell(100, 6, utf8_decode('Estudiante: ' . $this->nombreEstudiante), 0, 0, 'L');
        $this->SetX(130);
        $this->Cell(70, 6, utf8_decode('Nivel: ' . $this->nivel), 0, 1, 'R');

        $this->SetX(10);
        $this->Cell(100, 6, utf8_decode('Grupo: ' . $this->grupo), 0, 0, 'L');
        $this->SetX(130);
        $this->Cell(70, 6, utf8_decode('Prom. Estudiante: ' . number_format($this->promEstudiante, 2)), 0, 1, 'R');

        $this->SetX(10);
        $this->Cell(100, 6, utf8_decode('Prom. Grupo: ' . number_format($this->promGrupo, 2)), 0, 1, 'L');

        $this->Ln(6);

        // Cabecera de tabla
        $this->SetFont('Arial', 'B', 9);
        $this->SetFillColor(0, 102, 204);
        $this->SetTextColor(255);
        $this->Cell(30, 8, 'Asignatura', 1, 0, 'C', true);
        $this->Cell(25, 8, 'Periodo', 1, 0, 'C', true);
        $this->Cell(15, 8, 'Puntaje', 1, 0, 'C', true);
        $this->Cell(40, 8, 'Docente', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Inicio', 1, 0, 'C', true);
        $this->Cell(20, 8, 'Fin', 1, 0, 'C', true);
        $this->Cell(45, 8, 'Observaciones', 1, 1, 'C', true);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(128);
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

// Crear PDF
$pdf = new PDF();
$pdf->nombreEstudiante = $est['Estudiante'];
$pdf->grupo = $est['NombreGrupo'];
$pdf->nivel = $est['Nivel'];
$pdf->promEstudiante = $promEstudiante;
$pdf->promGrupo = $promGrupo;
$pdf->fotoRuta = '../estudiantes/' . $est['Foto'];

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

// Tabla de calificaciones
$query = "
    SELECT 
        a.NombreAsignatura AS asignatura,
        ie.periodo,
        ie.puntaje,
        CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS docente,
        ie.fecha_inicio,
        ie.fecha_fin,
        ie.observaciones
    FROM informe_evaluativo ie
    INNER JOIN asignaturas a ON ie.asignatura_id = a.idAsignatura
    INNER JOIN docentes d ON ie.idDocente = d.idDocente
    WHERE ie.estudiante_id = $codigo
    ORDER BY a.NombreAsignatura, ie.periodo
";
$resultado = mysqli_query($conexion, $query);
$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->SetFillColor(245, 245, 245);
    $pdf->SetTextColor(0);
    $pdf->Cell(30, 8, utf8_decode($row['asignatura']), 1, 0, 'C', $fill);
    $pdf->Cell(25, 8, utf8_decode($row['periodo']), 1, 0, 'C', $fill);
    $pdf->Cell(15, 8, utf8_decode($row['puntaje']), 1, 0, 'C', $fill);
    $pdf->Cell(40, 8, utf8_decode($row['docente']), 1, 0, 'C', $fill);
    $pdf->Cell(20, 8, utf8_decode($row['fecha_inicio']), 1, 0, 'C', $fill);
    $pdf->Cell(20, 8, utf8_decode($row['fecha_fin']), 1, 0, 'C', $fill);
    $pdf->Cell(45, 8, utf8_decode($row['observaciones']), 1, 1, 'C', $fill);
    $fill = !$fill;
}

// Pie informativo
$pdf->Ln(5);
$pdf->SetFont('Arial', 'I', 9);
$pdf->SetTextColor(60, 60, 60);
$pdf->MultiCell(0, 7, utf8_decode("Nota: Este boletín académico es generado automáticamente por el sistema institucional. Para cualquier inquietud, contacte a su docente o al departamento académico."));

$sqlDir = "SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Director, Foto 
           FROM directivos 
           WHERE Estado = 1 
           LIMIT 1";
$resDir = mysqli_query($conexion, $sqlDir);
$director = "Director Académico";
$firma = '../imagenes/Firma.png'; // Ruta relativa desde el script
$nombreDirector = "";

if ($row = mysqli_fetch_assoc($resDir)) {
    $nombreDirector = $row['Director'];
}

// ===========================
// AGREGAR FIRMA Y NOMBRE
// ===========================
$pdf->Ln(15); // Espacio antes de la firma

if (file_exists($firma)) {
    $pdf->Image($firma, 80, $pdf->GetY(), 50); // Centrada
    $pdf->Ln(20); // Espacio debajo de la imagen
}

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, utf8_decode($nombreDirector), 0, 1, 'C');
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 5, utf8_decode($director), 0, 1, 'C');



ob_end_clean();
$pdf->Output();
?>
