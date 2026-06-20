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
    $this->Cell(75,18,'LISTA DE VENTAS',0,0,'C');
    // Arial bold 13
    $this->SetFont('Arial','B',11);
    // Salto de línea
    $this->Ln(40);
    
    $this->Cell(11,10,utf8_decode('#'),1,0,'C',0);
    $this->Cell(35,10,utf8_decode('CLIENTE'),1,0,'C',0);
    $this->Cell(32,10,utf8_decode('VENDEDOR(A)'),1,0,'C',0);
    $this->Cell(25,10,utf8_decode('MONTO'),1,0,'C',0);
    $this->Cell(25,10,utf8_decode('PAGO'),1,0,'C',0);
    $this->Cell(25,10,utf8_decode('VUELTO'),1,0,'C',0);
    $this->Cell(40,10,utf8_decode('FECHA'),1,1,'C',0);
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
require("../inc/conexion.php");
$consulta="SELECT * FROM venta";
$resultado=$conexion->query($consulta);

$pdf = new PDF();

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

while ($row=$resultado->fetch_assoc()) {
    $pdf->Cell(11,10,utf8_decode($row['id_venta']),1,0,'C',0);
    $pdf->Cell(35,10,utf8_decode($row['nom_cliente']. ' ' . $row["apell_cliente"]),1,0,'C',0);
    $pdf->Cell(32,10,utf8_decode($row['usuario']),1,0,'C',0);
    $pdf->Cell(25,10,utf8_decode($row['total']),1,0,'C',0);
    $pdf->Cell(25,10,utf8_decode($row['pago_cliente']),1,0,'C',0);
    $pdf->Cell(25,10,utf8_decode($row['vuelto_cliente']),1,0,'C',0);
    $pdf->Cell(40,10,utf8_decode($row['fecha']),1,1,'C',0);
    
}

$nombre_archivo = "Lista_Ventas_" . date('Y-M-d_H-i-s') . ".pdf";
$pdf->Output($nombre_archivo, 'D');

?>