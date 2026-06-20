<?php
    require '../vendor/autoload.php'; // Asegúrate de cargar la biblioteca PhpSpreadsheet

    include("../inc/conexion.php");

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

    $categoria = "SELECT * FROM categoria";

    // Crear una instancia de la hoja de cálculo
    $spreadsheet = new Spreadsheet();

    // Seleccionar la hoja de cálculo activa
    $sheet = $spreadsheet->getActiveSheet();

    // Combinar celdas para la etiqueta
    $sheet->mergeCells('A1:C1');

    // Establecer el valor de la celda combinada
    $sheet->setCellValue('A1', 'LISTA DE CATEGORÍAS');

    // Configurar el ancho de las columnas
    $sheet->getColumnDimension('A')->setWidth(10); // Ancho de la columna A
    $sheet->getColumnDimension('B')->setWidth(30); // Ancho de la columna B
    $sheet->getColumnDimension('C')->setWidth(20); // Ancho de la columna C

    // Configurar el encabezado de la hoja de cálculo
    $sheet->setCellValue('A2', 'ID');
    $sheet->setCellValue('B2', 'NOMBRE');
    $sheet->setCellValue('C2', 'UBICACIÓN');

    // Establecer el formato de las celdas del encabezado
    $headerStyle = [
        'font' => [
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('A1:C2')->applyFromArray($headerStyle);

    // Llenar la hoja de cálculo con datos de la base de datos
    $row = 3; // Empieza desde la segunda fila
    $resultado = mysqli_query($conexion, $categoria);
    while ($rowData = mysqli_fetch_assoc($resultado)) {
        $sheet->setCellValue('A' . $row, $rowData['id_categoria']);
        $sheet->setCellValue('B' . $row, $rowData['nombre_categoria']);
        $sheet->setCellValue('C' . $row, $rowData['ubicacion']);
        $row++;
    }
    mysqli_free_result($resultado);

    // Crear un objeto de escritura para el formato Xlsx
    $writer = new Xlsx($spreadsheet);

    // Definir el nombre del archivo Excel a guardar
    date_default_timezone_set('America/Lima');
    $nombre_archivo = "Lista_Categorias_" . date('Y-M-d_H-i-s') . ".xlsx";

    // Establecer las cabeceras para descargar el archivo
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $nombre_archivo . '"');
    header('Cache-Control: max-age=0');

    // Guardar el archivo en la salida de la respuesta
    $writer->save('php://output');
    exit;
?>

