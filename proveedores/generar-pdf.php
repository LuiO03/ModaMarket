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
    $this->Cell(75,16,'LISTA DE PROVEEDORES',0,0,'C');
    // Arial bold 13
    $this->SetFont('Arial','B',13);
    // Salto de línea
    $this->Ln(40);

    $this->Cell(33,10,utf8_decode('RUC'),1,0,'C',0);
    $this->Cell(37,10,utf8_decode('NOMBRE'),1,0,'C',0);
    $this->Cell(35,10,utf8_decode('TELÉFONO'),1,0,'C',0);
    $this->Cell(48,10,utf8_decode('DIRECCIÓN'),1,0,'C',0);
    $this->Cell(35,10,utf8_decode('RAZÓN'),1,1,'C',0);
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
$consulta="SELECT * FROM proveedor";
$resultado=$conexion->query($consulta);

$pdf = new PDF();

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

while ($row=$resultado->fetch_assoc()) {
    $pdf->Cell(33,10,utf8_decode($row['ruc']),1,0,'C',0);
    $pdf->Cell(37,10,utf8_decode($row['nombre_proveedor']),1,0,'C',0);
    $pdf->Cell(35,10,utf8_decode($row['telefono_proveedor']),1,0,'C',0);
    $pdf->Cell(48,10,utf8_decode($row['direccion_proveedor']),1,0,'C',0);
    $pdf->Cell(35,10,utf8_decode($row['razon_proveedor']),1,1,'C',0);
}

$nombre_archivo = "Lista_Proveedores_" . date('Y-M-d_H-i-s') . ".pdf";
$pdf->Output($nombre_archivo, 'D');
?>