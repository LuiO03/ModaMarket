<?php
    include("../inc/conexion.php");

    $id_venta = $_POST["id_venta"];
    $nombre_cliente = $_POST["nom_cliente"];
    $apellido_cliente = $_POST["apell_cliente"];
    $usuario = $_POST["usuario"];
    $subtotal = $_POST["subtotal"];
    $pago_cliente = $_POST["pago"];
    $vuelto_cliente = $_POST["vuelto"];
    $id_cliente = $_POST["id_cliente"];
    $id_usuario = $_POST["id_usuario"];

    $insertar_venta = "INSERT INTO venta(id_venta, nom_cliente, apell_cliente, usuario, total, pago_cliente, vuelto_cliente, id_cliente, id_usuario) VALUES('$id_venta', '$nombre_cliente', '$apellido_cliente', '$usuario', '$subtotal','$pago_cliente','$vuelto_cliente','$id_cliente', '$id_usuario')";

    $resultado_venta = mysqli_query($conexion, $insertar_venta);

    if ($resultado_venta) {
        header("Location: index.php?mensaje=guardado");
        exit;
    } else {
        echo "<script>alert('Error al Registrar Venta');window.history.go(-1);</script>";
    }
?>
