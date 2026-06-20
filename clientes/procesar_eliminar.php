<?php
include("../inc/conexion.php");

$id = $_GET["id"];

// Intenta eliminar el cliente
$eliminar = "DELETE FROM cliente WHERE id_cliente='$id'";
$resultado = mysqli_query($conexion, $eliminar);

// Comprueba si la eliminación fue exitosa
if ($resultado) {
    header("Location: index.php?mensaje=eliminado");
    exit;
} else {
    // Comprueba si hay una restricción de clave externa (error 1451) al eliminar el cliente
    $error_info = mysqli_error($conexion);
    if (strpos($error_info, '1451') !== false) {
        echo "<script>alert('No se puede eliminar el cliente porque tiene ventas asociadas.');window.history.go(-1);</script>";
    } else {
        echo "<script>alert('Error al eliminar el cliente');window.history.go(-1);</script>";
    }
}
?>