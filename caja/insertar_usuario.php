<?php
    include("../inc/conexion.php");

    //$id=$_POST["id_usuario"];
    $nombre=$_POST["nombre_usuario"];
    $apellido=$_POST["apellido_usuario"];
    $usuario=$_POST["apodo_usuario"];
    $clave=$_POST["clave"];
    $rol=$_POST["rol"];


    //Ingresar las variables de los atributos entre comillas simples
    $insertar="INSERT INTO usuario(nombre_usuario,apellido_usuario,apodo_usuario,clave,rol) VALUES('$nombre','$apellido','$usuario','$clave','$rol')";
    $resultado=mysqli_query($conexion,$insertar);

    if ($resultado) {
        header("Location: index.php?mensaje=guardado");
        exit;
    }else{
        echo "<script>alert('Error al Registrar');window.history.go(-1);</script>";
    }
?>