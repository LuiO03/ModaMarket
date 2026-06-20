<?php
    include("../inc/conexion.php");

    $id=$_POST["id_categoria"];
    $nombre=$_POST["nombre_categoria"];
    $ubicacion=$_POST["ubicacion"];

    $actualizar=" UPDATE categoria SET nombre_categoria='$nombre', ubicacion='$ubicacion' WHERE id_categoria='$id' ";

    $resultado=mysqli_query($conexion,$actualizar);

    if($resultado){
        header("Location: index.php?mensaje=actualizado");
        exit;
    }else{
        echo "<script>alert('Error de Actualizacion');window.history.go(-1);</script>";
    }