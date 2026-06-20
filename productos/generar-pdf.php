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
    $this->Cell(75,10,'LISTA DE PRODUCTOS',0,0,'C');
    // Arial bold 13
    $this->SetFont('Arial','B',9);
    // Salto de línea
    $this->Ln(40);

    $this->Cell(17,10,utf8_decode('CÓDIGO'),1,0,'C',0);
    $this->Cell(30,10,utf8_decode('NOMBRE'),1,0,'C',0);
    $this->Cell(40,10,utf8_decode('DESCRIPCIÓN'),1,0,'C',0);
    $this->Cell(27,10,utf8_decode('PROVEEDOR'),1,0,'C',0);
    $this->Cell(27,10,utf8_decode('CATEGORÍA'),1,0,'C',0);
    $this->Cell(15,10,utf8_decode('STOCK'),1,0,'C',0);
    $this->Cell(20,10,utf8_decode('P. COMPRA'),1,0,'C',0);
    $this->Cell(18,10,utf8_decode('P. VENTA'),1,1,'C',0);
}

// Pie de página
function Footer()
{
    // Posición: a 1,5 cm del final
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',7);
    // Número de página
    $this->Cell(0,10,utf8_decode('Página ').$this->PageNo().'/{nb}',0,0,'C');
}
}

date_default_timezone_set('America/Lima');
include("../inc/conexion.php");
$consulta="SELECT * FROM producto";
$resultado=$conexion->query($consulta);

$pdf = new PDF();

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',8);

while ($row=$resultado->fetch_assoc()) {

    $pdf->Cell(17,10,utf8_decode($row['codigo_producto']),1,0,'C',0);
    $pdf->Cell(30,10,utf8_decode($row['nombre_producto']),1,0,'C',0);
    $pdf->Cell(40,10,utf8_decode($row['descripcion']),1,0,'C',0);
    $pdf->Cell(27,10,utf8_decode($row['proveedor']),1,0,'C',0);
    $pdf->Cell(27,10,utf8_decode($row['categoria']),1,0,'C',0);
    $pdf->Cell(15,10,utf8_decode($row['stock']),1,0,'C',0);
    $pdf->Cell(20,10,utf8_decode($row['precio_compra']),1,0,'C',0);
    $pdf->Cell(18,10,utf8_decode($row['precio_venta']),1,1,'C',0);
}

$nombre_archivo = "Lista_Productos_" . date('Y-M-d_H-i-s') . ".pdf";
$pdf->Output($nombre_archivo, 'D');
?>