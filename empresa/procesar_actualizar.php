<?php
    include("../inc/conexion.php");

    $id=$_POST["id_empresa"];
    $nombre_empresa=$_POST["nombre_empresa"];
    $telefono_empresa=$_POST["telefono_empresa"];
    $ruc_empresa=$_POST["ruc_empresa"];
    $direccion_empresa=$_POST["direccion_empresa"];
    $email_empresa=$_POST["email_empresa"];
    $razon_empresa=$_POST["razon_empresa"];

    $actualizar=" UPDATE empresa SET id_empresa='$id',nombre_empresa='$nombre_empresa', telefono_empresa='$telefono_empresa', ruc_empresa='$ruc_empresa', direccion_empresa='$direccion_empresa', email_empresa='$email_empresa', razon_empresa='$razon_empresa' WHERE id_empresa='$id' ";

    $resultado=mysqli_query($conexion,$actualizar);

    if($resultado){
        header("Location: index.php?mensaje=actualizado");
        exit;
    }else{
        echo "<script>alert('Error de Actualizacion');window.history.go(-1);</script>";
    }