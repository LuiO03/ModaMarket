<?php
    require '../vendor/autoload.php';
    include("../inc/conexion.php");

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

    $producto = "SELECT * FROM producto";

    // Crear una instancia de la hoja de cálculo
    $spreadsheet = new Spreadsheet();

    // Seleccionar la hoja de cálculo activa
    $sheet = $spreadsheet->getActiveSheet();

    // Combinar celdas para la etiqueta
    $sheet->mergeCells('A1:H1');

    // Establecer el valor de la celda combinada
    $sheet->setCellValue('A1', 'LISTA DE PRODUCTOS');

    // Configurar el ancho de las columnas
    $sheet->getColumnDimension('A')->setWidth(15); // Ancho de la columna A
    $sheet->getColumnDimension('B')->setWidth(23); // Ancho de la columna B
    $sheet->getColumnDimension('C')->setWidth(30); // Ancho de la columna C
    $sheet->getColumnDimension('D')->setWidth(15); // Ancho de la columna D
    $sheet->getColumnDimension('E')->setWidth(20); // Ancho de la columna E
    $sheet->getColumnDimension('F')->setWidth(10); // Ancho de la columna F
    $sheet->getColumnDimension('G')->setWidth(10); // Ancho de la columna G
    $sheet->getColumnDimension('H')->setWidth(10); // Ancho de la columna H

    // Configurar el encabezado de la hoja de cálculo
    $sheet->setCellValue('A2', 'CÓDIGO');
    $sheet->setCellValue('B2', 'NOMBRE');
    $sheet->setCellValue('C2', 'DESCRIPCIÓN');
    $sheet->setCellValue('D2', 'PROVEEDOR');
    $sheet->setCellValue('E2', 'CATEGORÍA');
    $sheet->setCellValue('F2', 'STOCK');
    $sheet->setCellValue('G2', 'P.COMPRA');
    $sheet->setCellValue('H2', 'P.VENTA');

    // Establecer el formato de las celdas del encabezado
    $headerStyle = [
        'font' => [
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('A1:H2')->applyFromArray($headerStyle);

    // Llenar la hoja de cálculo con datos de la base de datos
    $row = 3; // Empieza desde la tercera fila
    $resultado = mysqli_query($conexion, $producto);
    while ($rowData = mysqli_fetch_assoc($resultado)) {
        $sheet->setCellValue('A' . $row, $rowData['codigo_producto']);
        $sheet->setCellValue('B' . $row, $rowData['nombre_producto']);
        $sheet->setCellValue('C' . $row, $rowData['descripcion']);
        $sheet->setCellValue('D' . $row, $rowData['proveedor']);
        $sheet->setCellValue('E' . $row, $rowData['categoria']);
        $sheet->setCellValue('F' . $row, $rowData['stock']);
        $sheet->setCellValue('G' . $row, $rowData['precio_compra']);
        $sheet->setCellValue('H' . $row, $rowData['precio_venta']);
        $row++;
    }
    mysqli_free_result($resultado);

    $headerStyle = [
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('F:H')->applyFromArray($headerStyle);

    // Crear un objeto de escritura para el formato Xls
    $writer = new Xlsx($spreadsheet);

    // Definir el nombre del archivo Excel a guardar
    date_default_timezone_set('America/Lima');
    $nombre_archivo = "Lista_Productos_" . date('Y-M-d_H-i-s') . ".xlsx";

    // Establecer las cabeceras para descargar el archivo
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $nombre_archivo . '"');
    header('Cache-Control: max-age=0');

    // Guardar el archivo en la salida de la respuesta
    $writer->save('php://output');
    exit;
?>

