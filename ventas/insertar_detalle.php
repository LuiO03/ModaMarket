<?php
include("../inc/conexion.php");

$producto = $_POST["producto"];
$descripcion = $_POST["descripcion"];
$precio = $_POST["precio"];
$cantidad = $_POST["cantidad"];
$importe = $_POST["importe"];
$id_producto = $_POST["id_producto"];
$id_venta = $_POST["id_venta"];

// Verificar si ya existe un registro con los mismos valores
$consulta_existente = "SELECT * FROM detalle WHERE producto='$producto' AND descripcion='$descripcion' AND precio='$precio' AND id_producto='$id_producto' AND id_venta='$id_venta'";
$resultado_existente = mysqli_query($conexion, $consulta_existente);

if ($resultado_existente && mysqli_num_rows($resultado_existente) > 0) {
    // Si existe, obtener valores existentes
    $fila_existente = mysqli_fetch_assoc($resultado_existente);

    // Calcular nuevos valores
    $nueva_cantidad = $fila_existente["cantidad"] + $cantidad;
    $nuevo_importe = $fila_existente["importe"] + $importe;

    // Actualizar el registro existente
    $actualizar_registro = "UPDATE detalle SET cantidad='$nueva_cantidad', importe='$nuevo_importe' WHERE id_detalle={$fila_existente['id_detalle']}";

    $resultado_actualizar = mysqli_query($conexion, $actualizar_registro);

    if ($resultado_actualizar) {
        // Actualizar el stock en la tabla producto
        $actualizar_stock = "UPDATE producto SET stock = stock - '$cantidad' WHERE id_producto='$id_producto'";
        $resultado_stock = mysqli_query($conexion, $actualizar_stock);

        if ($resultado_stock) {
            $response = ['status' => 'success', 'message' => 'Registro actualizado y stock actualizado'];
            echo json_encode($response);
        } else {
            $response = ['status' => 'error', 'message' => 'Error al actualizar el stock'];
            echo json_encode($response);
        }
    } else {
        $response = ['status' => 'error', 'message' => 'Error al actualizar el registro'];
        echo json_encode($response);
    }
} else {
    // Si no existe, insertar un nuevo registro
    $insertar_detalle = "INSERT INTO detalle(producto, descripcion, precio, cantidad, importe, id_producto, id_venta) VALUES('$producto', '$descripcion', '$precio', '$cantidad', '$importe', '$id_producto', '$id_venta')";

    $resultado_detalle = mysqli_query($conexion, $insertar_detalle);

    if ($resultado_detalle) {
        // Actualizar el stock en la tabla producto
        $actualizar_stock = "UPDATE producto SET stock = stock - '$cantidad' WHERE id_producto='$id_producto'";
        $resultado_stock = mysqli_query($conexion, $actualizar_stock);

        if ($resultado_stock) {
            $response = ['status' => 'success', 'message' => 'Registro guardado y stock actualizado'];
            echo json_encode($response);
        } else {
            $response = ['status' => 'error', 'message' => 'Error al actualizar el stock'];
            echo json_encode($response);
        }
    } else {
        $response = ['status' => 'error', 'message' => 'Error al registrar detalle'];
        echo json_encode($response);
    }
}
?>

