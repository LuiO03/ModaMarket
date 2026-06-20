<?php
    include("../inc/conexion.php");

    $id=$_POST["id_caja"];
    $caja_nombre=$_POST["caja_nombre"];
    $caja_efectivo=$_POST["caja_efectivo"];

    $actualizar=" UPDATE caja SET id_caja='$id', caja_nombre='$caja_nombre', caja_efectivo='$caja_efectivo' WHERE id_caja='$id' ";

    $resultado=mysqli_query($conexion,$actualizar);

    if($resultado){
        header("Location: index.php?mensaje=actualizado");
        exit;
    }else{
        echo "<script>alert('Error de Actualizacion');window.history.go(-1);</script>";
    }