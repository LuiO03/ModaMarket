<?php
    include("../inc/conexion.php");

    $id=$_POST["id_usuario"];
    $nombre=$_POST["nombre"];
    $apellido=$_POST["apellido"];
    $usuario=$_POST["usuario"];
    $clave=$_POST["clave"];
    $rol=$_POST["rol"];

    $actualizar=" UPDATE usuario SET id_usuario='$id',nombre_usuario='$nombre', apellido_usuario='$apellido', apodo_usuario='$usuario', clave='$clave', rol='$rol' WHERE id_usuario='$id' ";

    $resultado=mysqli_query($conexion,$actualizar);

    if($resultado){
        header("Location: index.php?mensaje=actualizado");
        exit;
    }else{
        echo "<script>alert('Error de Actualizacion');window.history.go(-1);</script>";
    }