<?php
    include("../inc/conexion.php");

    $id=$_POST["id_cliente"];
    $Dni=$_POST["Dni"];
    $nombre_cliente=$_POST["nombre_cliente"];
    $apellido_cliente=$_POST["apellido_cliente"];
    $telefono_cliente=$_POST["telefono_cliente"];
    $direccion_cliente=$_POST["direccion_cliente"];



    $actualizar=" UPDATE cliente SET Dni='$Dni', nombre_cliente='$nombre_cliente',apellido_cliente='$apellido_cliente', telefono_cliente='$telefono_cliente', direccion_cliente='$direccion_cliente' WHERE id_cliente='$id' ";

    $resultado=mysqli_query($conexion,$actualizar);

    if($resultado){
        header("Location: index.php?mensaje=actualizado");
        exit;
    }else{
        echo "<script>alert('Error de Actualizacion');window.history.go(-1);</script>";
    }