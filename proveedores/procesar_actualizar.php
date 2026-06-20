<?php
    include("../inc/conexion.php");

    $id=$_POST["id"];
    $ruc=$_POST["ruc"];
    $nombre=$_POST["nombre"];
    $telefono=$_POST["telefono"];
    $direccion=$_POST["direccion"];
    $razon=$_POST["razon"];

    $actualizar=" UPDATE proveedor SET ruc='$ruc', nombre_proveedor='$nombre', telefono_proveedor='$telefono', direccion_proveedor='$direccion', razon_proveedor='$razon' WHERE id_proveedor='$id' ";

    $resultado=mysqli_query($conexion,$actualizar);

    if($resultado){
        header("Location: index.php?mensaje=actualizado");
        exit;
    }else{
        echo "<script>alert('Error de Actualizacion');window.history.go(-1);</script>";
    }