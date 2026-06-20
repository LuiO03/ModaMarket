<?php
    require '../vendor/autoload.php';
    include("../inc/conexion.php");

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

    $venta = "SELECT * FROM venta";

    // Crear una instancia de la hoja de cálculo
    $spreadsheet = new Spreadsheet();

    // Seleccionar la hoja de cálculo activa
    $sheet = $spreadsheet->getActiveSheet();

    // Combinar celdas para la etiqueta
    $sheet->mergeCells('A1:G1');

    // Establecer el valor de la celda combinada
    $sheet->setCellValue('A1', 'REPORTE DE VENTAS');

    // Configurar el ancho de las columnas
    $sheet->getColumnDimension('A')->setWidth(10); // Ancho de la columna A
    $sheet->getColumnDimension('B')->setWidth(20); // Ancho de la columna B
    $sheet->getColumnDimension('C')->setWidth(20); // Ancho de la columna C
    $sheet->getColumnDimension('D')->setWidth(12); // Ancho de la columna D
    $sheet->getColumnDimension('E')->setWidth(12); // Ancho de la columna E
    $sheet->getColumnDimension('F')->setWidth(12); // Ancho de la columna E
    $sheet->getColumnDimension('G')->setWidth(20); // Ancho de la columna E

    // Configurar el encabezado de la hoja de cálculo
    $sheet->setCellValue('A2', '#');
    $sheet->setCellValue('B2', 'CLIENTE');
    $sheet->setCellValue('C2', 'VENDEDOR(A)');
    $sheet->setCellValue('D2', 'MONTO');
    $sheet->setCellValue('E2', 'PAGO');
    $sheet->setCellValue('F2', 'VUELTO');
    $sheet->setCellValue('G2', 'FECHA');

    // Establecer el formato de las celdas del encabezado
    $headerStyle = [
        'font' => [
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('A1:G2')->applyFromArray($headerStyle);

    // Llenar la hoja de cálculo con datos de la base de datos
    $row = 3; // Empieza desde la tercera fila
    $resultado = mysqli_query($conexion, $venta);
    while ($rowData = mysqli_fetch_assoc($resultado)) {
        $sheet->setCellValue('A' . $row, $rowData['id_venta']);
        $sheet->setCellValue('B' . $row, $rowData['nom_cliente'].' '.$rowData['apell_cliente']);
        $sheet->setCellValue('C' . $row, $rowData['usuario']);
        $sheet->setCellValue('D' . $row, $rowData['total']);
        $sheet->setCellValue('E' . $row, $rowData['pago_cliente']);
        $sheet->setCellValue('F' . $row, $rowData['vuelto_cliente']);
        $sheet->setCellValue('G' . $row, $rowData['fecha']);
        $row++;
    }
    mysqli_free_result($resultado);

    $headerStyle = [
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('A')->applyFromArray($headerStyle);
    $sheet->getStyle('D:G')->applyFromArray($headerStyle);

    // Crear un objeto de escritura para el formato Xlsx
    $writer = new Xlsx($spreadsheet);

    // Definir el nombre del archivo Excel a guardar
    date_default_timezone_set('America/Lima');
    $nombre_archivo = "Lista_Ventas_" . date('Y-M-d_H-i-s') . ".xlsx";

    // Establecer las cabeceras para descargar el archivo
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $nombre_archivo . '"');
    header('Cache-Control: max-age=0');

    // Guardar el archivo en la salida de la respuesta
    $writer->save('php://output');
    exit;
?>

