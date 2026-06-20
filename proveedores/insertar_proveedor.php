<?php
    include("../inc/conexion.php");

    //$id=$_POST["id_proveedor"];
    $ruc=$_POST["ruc"];
    $nombre=$_POST["nombre_proveedor"];
    $telefono=$_POST["telefono_proveedor"];
    $direccion=$_POST["direccion_proveedor"];
    $razon=$_POST["razon_proveedor"];

    //Ingresar las variables de los atributos entre comillas simples
    $insertar="INSERT INTO proveedor(ruc,nombre_proveedor,telefono_proveedor,direccion_proveedor,razon_proveedor) VALUES('$ruc','$nombre','$telefono','$direccion','$razon')";
    $resultado=mysqli_query($conexion,$insertar);

    if ($resultado) {
        header("Location: index.php?mensaje=guardado");
        exit;
    }else{
        echo "<script>alert('Error al Registrar');window.history.go(-1);</script>";
    }
?>