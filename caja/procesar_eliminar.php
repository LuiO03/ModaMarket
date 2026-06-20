<?php
    include("../inc/conexion.php");

    $id=$_GET["id"];

    $eliminar="DELETE FROM caja WHERE id_caja='$id'";

    $resultado=mysqli_query($conexion,$eliminar);

    if($resultado){
        header("Location: index.php?mensaje=eliminado");
        exit;
    }else{
        echo "<script> alert('Error de Eliminar'); window.history.go(-1);</script>";
    }