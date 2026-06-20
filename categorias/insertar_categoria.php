<?php
    include("../inc/conexion.php");

    //$id=$_POST["id_categoria"];
    $nombre=$_POST["nombre_categoria"];
    $ubicacion=$_POST["ubicacion"];


    //Ingresar las variables de los atributos entre comillas simples
    $insertar="INSERT INTO categoria(nombre_categoria,ubicacion) VALUES('$nombre','$ubicacion')";
    $resultado=mysqli_query($conexion,$insertar);

    if ($resultado) {
        header("Location: index.php?mensaje=guardado");
        exit;
    }else{
        echo "<script>alert('Error al Registrar');window.history.go(-1);</script>";
    }
?>