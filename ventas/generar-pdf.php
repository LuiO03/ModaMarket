<?php
    require('../fpdf/fpdf.php');

    class PDF extends FPDF{
        // Cabecera de página
        
        function Header()
        {
            // Logo
            $this->Image('../img/logo_black.png',10,0,53);
            // Arial bold 15
            $this->SetFont('Arial','B',20);
            // Movernos a la derecha
            $this->Cell(60);
            // Título
            $this->Cell(75,16,'CONSTANTINE E.I.R.L.',0,0,'C');

            // Agregar información adicional centrada
            $this->Ln(16);
            $this->SetFont('Arial','I',10);
            $this->Cell(0,8,'R.U.C.: 2147483647',0,1,'C');
            $this->Cell(0,8,'Jr. Ica 123 Calle Principal',0,1,'C');
            $this->Cell(0,8,'Huancayo',0,1,'C');
            $this->Cell(0,8,'Telf: 123678459',0,1,'C');
            $this->Cell(0,8,'info@constantine.com',0,1,'C');

            $this->SetFont('Arial','B',13);
            $this->Cell(0,10,'-----------------------------------------------------------------------------------------------------------------',0,1,'C');
            $this->Cell(0,8, utf8_decode('BOLETA DE VENTA ELECTRÓNICA'),0,1,'C');
            $this->Cell(0,8, 'B123-0028',0,1,'C');
            $this->Cell(0,8,'-----------------------------------------------------------------------------------------------------------------',0,1,'C');

            // Agregar información de venta
            $this->Ln(16);
            $this->SetFont('Arial','I',10);

            
            // Arial bold 13
            $this->SetFont('Arial','B',13);
            // Salto de línea
            $this->Ln(-12);

            $this->Cell(15,10,'#',1,0,'C',0);
            $this->Cell(35,10,'PRODUCTO',1,0,'C',0);
            $this->Cell(50,10, utf8_decode('DESCRIPCIÓN'),1,0,'C',0);
            $this->Cell(30,10,'PRECIO',1,0,'C',0);
            $this->Cell(30,10,'CANTIDAD',1,0,'C',0);
            $this->Cell(30,10,'IMPORTE',1,1,'C',0);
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

        function Totales($total, $pago_cliente, $vuelto_cliente, $nom_cliente, $apell_cliente, $usuario, $fecha) {
            $this->Cell(160, 10, 'Total:', 2, 0, 'R');
            $this->Cell(30, 10, $total, 2, 1, 'R');
            $this->Cell(160, 10, 'Pago del Cliente:', 2, 0, 'R');
            $this->Cell(30, 10, $pago_cliente, 2, 1, 'R');
            $this->Cell(160, 10, 'Vuelto al Cliente:', 2, 0, 'R');
            $this->Cell(30, 10, $vuelto_cliente, 2, 1, 'R');

            $this->Cell(0, 8, 'Cliente: ' . $nom_cliente . ' ' . $apell_cliente, 0, 1, 'L');
            $this->Cell(0, 8, 'Vendedor(a): ' . $usuario, 0, 1, 'L');
            $this->Cell(0, 8, 'Fecha: ' . $fecha, 0, 1, 'L');
        }
    }
    date_default_timezone_set('America/Lima');
    include("../inc/conexion.php");

    $consultaVenta = "SELECT MAX(id_venta) AS max_codigo FROM venta";
    $resultadoIdVenta = mysqli_query($conexion, $consultaVenta);
    $fila = mysqli_fetch_assoc($resultadoIdVenta);
    $venta_id = $fila['max_codigo'];

    $consulta = "SELECT id_detalle, producto, descripcion, precio, cantidad, importe FROM detalle WHERE id_venta = $venta_id";
    $resultado = $conexion->query($consulta);

    $consultaTotales = "SELECT * FROM venta WHERE id_venta = $venta_id";
    $resultadoTotales = $conexion->query($consultaTotales);
    $totales = $resultadoTotales->fetch_assoc();

    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 10);

    while ($row = $resultado->fetch_assoc()) {
        $pdf->Cell(15, 10, $row['id_detalle'], 1, 0, 'C', 0);
        $pdf->Cell(35, 10, utf8_decode($row['producto']), 1, 0, 'C', 0);
        $pdf->Cell(50, 10, utf8_decode($row['descripcion']), 1, 0, 'C', 0);
        $pdf->Cell(30, 10, $row['precio'], 1, 0, 'C', 0);
        $pdf->Cell(30, 10, $row['cantidad'], 1, 0, 'C', 0);
        $pdf->Cell(30, 10, $row['importe'], 1, 1, 'C', 0);
    }

    $pdf->Totales($totales['total'], $totales['pago_cliente'], $totales['vuelto_cliente'], $totales['nom_cliente'], $totales['apell_cliente'], $totales['usuario'], $totales['fecha']);

    /* 
    $nombre_archivo = "Factura_" . date('Y-M-d_H-i-s') . ".pdf";
    $pdf->Output($nombre_archivo, 'D');*/
    $pdf->Output();
?>