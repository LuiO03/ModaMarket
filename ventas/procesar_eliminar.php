<?php
    include("../conexion.php");

    $producto = $_GET["producto"];

    $eliminar = "DELETE FROM detalle WHERE producto='$producto' AND id_venta='$id_venta'";

    $resultado = mysqli_query($conexion, $eliminar);

    $response = array();

    if ($resultado) {
        $response['success'] = true;
        $response['message'] = 'Registro Eliminado';
    } else {
        $response['success'] = false;
        $response['message'] = 'Error al eliminar el registro';
    }

    echo json_encode($response);
?>
