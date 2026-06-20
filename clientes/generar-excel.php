<?php
    require '../vendor/autoload.php'; // Asegúrate de cargar la biblioteca PhpSpreadsheet

    include("../inc/conexion.php");

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

    $cliente = "SELECT * FROM cliente";

    // Crear una instancia de la hoja de cálculo
    $spreadsheet = new Spreadsheet();

    // Seleccionar la hoja de cálculo activa
    $sheet = $spreadsheet->getActiveSheet();

    // Combinar celdas para la etiqueta
    $sheet->mergeCells('A1:E1');

    // Establecer el valor de la celda combinada
    $sheet->setCellValue('A1', 'LISTA DE CLIENTES');

    // Configurar el ancho de las columnas
    $sheet->getColumnDimension('A')->setWidth(15); // Ancho de la columna A
    $sheet->getColumnDimension('B')->setWidth(20); // Ancho de la columna B
    $sheet->getColumnDimension('C')->setWidth(20); // Ancho de la columna C
    $sheet->getColumnDimension('D')->setWidth(15); // Ancho de la columna D
    $sheet->getColumnDimension('E')->setWidth(30); // Ancho de la columna E

    // Configurar el encabezado de la hoja de cálculo
    $sheet->setCellValue('A2', 'DNI');
    $sheet->setCellValue('B2', 'NOMBRES');
    $sheet->setCellValue('C2', 'APELLIDOS');
    $sheet->setCellValue('D2', 'TELÉFONO');
    $sheet->setCellValue('E2', 'DIRECCIÓN');

    // Establecer el formato de las celdas del encabezado
    $headerStyle = [
        'font' => [
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('A1:E2')->applyFromArray($headerStyle);

    // Llenar la hoja de cálculo con datos de la base de datos
    $row = 3; // Empieza desde la tercera fila
    $resultado = mysqli_query($conexion, $cliente);
    while ($rowData = mysqli_fetch_assoc($resultado)) {
        $sheet->setCellValue('A' . $row, $rowData['Dni']);
        $sheet->setCellValue('B' . $row, $rowData['nombre_cliente']);
        $sheet->setCellValue('C' . $row, $rowData['apellido_cliente']);
        $sheet->setCellValue('D' . $row, $rowData['telefono_cliente']);
        $sheet->setCellValue('E' . $row, $rowData['direccion_cliente']);
        $row++;
    }
    mysqli_free_result($resultado);

    $headerStyle = [
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('D')->applyFromArray($headerStyle);

    // Crear un objeto de escritura para el formato Xlsx
    $writer = new Xlsx($spreadsheet);

    // Definir el nombre del archivo Excel a guardar
    date_default_timezone_set('America/Lima');
    $nombre_archivo = "Lista_Clientes_" . date('Y-M-d_H-i-s') . ".xlsx";

    // Establecer las cabeceras para descargar el archivo
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $nombre_archivo . '"');
    header('Cache-Control: max-age=0');

    // Guardar el archivo en la salida de la respuesta
    $writer->save('php://output');
    exit;
?>
