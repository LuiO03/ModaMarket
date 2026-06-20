<?php
    require '../vendor/autoload.php';
    include("../inc/conexion.php");

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

    $usuario = "SELECT * FROM usuario";

    // Crear una instancia de la hoja de cálculo
    $spreadsheet = new Spreadsheet();

    // Seleccionar la hoja de cálculo activa
    $sheet = $spreadsheet->getActiveSheet();

    // Combinar celdas para la etiqueta
    $sheet->mergeCells('A1:E1');

    // Establecer el valor de la celda combinada
    $sheet->setCellValue('A1', 'LISTA DE USUARIOS');

    // Configurar el ancho de las columnas
    $sheet->getColumnDimension('A')->setWidth(10); // Ancho de la columna A
    $sheet->getColumnDimension('B')->setWidth(20); // Ancho de la columna B
    $sheet->getColumnDimension('C')->setWidth(20); // Ancho de la columna C
    $sheet->getColumnDimension('D')->setWidth(20); // Ancho de la columna D
    $sheet->getColumnDimension('E')->setWidth(18); // Ancho de la columna E

    // Configurar el encabezado de la hoja de cálculo
    $sheet->setCellValue('A2', '#');
    $sheet->setCellValue('B2', 'NOMBRES');
    $sheet->setCellValue('C2', 'APELLIDOS');
    $sheet->setCellValue('D2', 'USUARIO');
    $sheet->setCellValue('E2', 'ROL');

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
    $resultado = mysqli_query($conexion, $usuario);
    while ($rowData = mysqli_fetch_assoc($resultado)) {
        $sheet->setCellValue('A' . $row, $rowData['id_usuario']);
        $sheet->setCellValue('B' . $row, $rowData['nombre_usuario']);
        $sheet->setCellValue('C' . $row, $rowData['apellido_usuario']);
        $sheet->setCellValue('D' . $row, $rowData['apodo_usuario']);
        $sheet->setCellValue('E' . $row, $rowData['rol']);
        $row++;
    }
    mysqli_free_result($resultado);

    $headerStyle = [
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('A')->applyFromArray($headerStyle);
    $sheet->getStyle('E')->applyFromArray($headerStyle);

    // Crear un objeto de escritura para el formato Xlsx
    $writer = new Xlsx($spreadsheet);

    // Definir el nombre del archivo Excel a guardar
    date_default_timezone_set('America/Lima');
    $nombre_archivo = "Lista_Usuarios_" . date('Y-M-d_H-i-s') . ".xlsx";

    // Establecer las cabeceras para descargar el archivo
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $nombre_archivo . '"');
    header('Cache-Control: max-age=0');

    // Guardar el archivo en la salida de la respuesta
    $writer->save('php://output');
    exit;
?>
