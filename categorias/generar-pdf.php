<?php
require('../fpdf/fpdf.php');

class PDF extends FPDF
{
// Cabecera de página
function Header()
{
    // Logo
    $this->Image('../img/logo_black.png',10,4,53);
    // Arial bold 15
    $this->SetFont('Arial','B',20);
    // Movernos a la derecha
    $this->Cell(60);
    // Título
    $this->Cell(75,16,utf8_decode('LISTA DE CATEGORÍAS'),0,0,'C');
    // Arial bold 13
    $this->SetFont('Arial','B',13);
    // Salto de línea
    $this->Ln(40);

    $this->Cell(32,10,utf8_decode('#'),1,0,'C',0);
    $this->Cell(40,10,utf8_decode('NOMBRE'),1,0,'C',0);
    $this->Cell(45,10,utf8_decode('UBICACIÓN'),1,1,'C',0);
}

// Pie de página
function Footer()
    {
        // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial','I',8);
        // Número de página
        $this->Cell(0,10,utf8_decode('Página ').$this->PageNo().'/{nb}',0,0,'C');
    }
}

date_default_timezone_set('America/Lima');
include("../inc/conexion.php");
$consulta="SELECT * FROM categoria";
$resultado=$conexion->query($consulta);


$pdf = new PDF();

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',11);

while ($row = $resultado->fetch_assoc()) {
    $pdf->Cell(32, 10, utf8_decode($row['id_categoria']), 1, 0, 'C', 0);
    $pdf->Cell(40, 10, utf8_decode($row['nombre_categoria']), 1, 0, 'C', 0);
    $pdf->Cell(45, 10, utf8_decode($row['ubicacion']), 1, 1, 'C', 0);
}

$nombre_archivo = utf8_decode("Lista_Categorías_" . date('Y-M-d_H-i-s') . ".pdf");
$pdf->Output($nombre_archivo, 'D');
?>