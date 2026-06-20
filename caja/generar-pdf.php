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
    $this->Cell(75,18,'LISTA DE USUARIOS',0,0,'C');
    // Arial bold 13
    $this->SetFont('Arial','B',13);
    // Salto de línea
    $this->Ln(40);
    
    $this->Cell(18,10,utf8_decode('#'),1,0,'C',0);
    $this->Cell(50,10,utf8_decode('NOMBRES'),1,0,'C',0);
    $this->Cell(50,10,utf8_decode('APELLIDOS'),1,0,'C',0);
    $this->Cell(40,10,utf8_decode('USUARIO'),1,0,'C',0);
    $this->Cell(30,10,utf8_decode('ROL'),1,1,'C',0);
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
$consulta="SELECT * FROM usuario";
$resultado=$conexion->query($consulta);

$pdf = new PDF();

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',11);

while ($row=$resultado->fetch_assoc()) {
    $pdf->Cell(18,10,utf8_decode($row['id_usuario']),1,0,'C',0);
    $pdf->Cell(50,10,utf8_decode($row['nombre_usuario']),1,0,'C',0);
    $pdf->Cell(50,10,utf8_decode($row['apellido_usuario']),1,0,'C',0);
    $pdf->Cell(40,10,utf8_decode($row['apodo_usuario']),1,0,'C',0);
    $pdf->Cell(30,10,utf8_decode($row['rol']),1,1,'C',0);
    
}

$nombre_archivo = "Lista_Usuarios_" . date('Y-M-d_H-i-s') . ".pdf";
$pdf->Output($nombre_archivo, 'D');
?>