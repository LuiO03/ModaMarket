<?php
    include("../inc/conexion.php");

    // Consulta SQL para verificar si hay ventas
    $query = "SELECT COUNT(*) AS numVentas FROM venta";
    $result = mysqli_query($conexion, $query);
    
    // Verifica el resultado de la consulta
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $hayVentas = $row['numVentas'] > 0;
        echo json_encode(array('hayVentas' => $hayVentas));
    } else {
        // En caso de error en la consulta, devuelve un mensaje de error
        echo json_encode(array('error' => 'Error al consultar las ventas.'));
    }

    // Cierra la conexión
    mysqli_close($conexion);
?>
