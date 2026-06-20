<?php
    include("../inc/conexion.php");

    //$id=$_POST["id_cliente"];
    $Dni=$_POST["Dni"];
    $nombre_cliente=$_POST["nombre_cliente"];
    $apellido_cliente=$_POST["apellido_cliente"];
    $telefono_cliente=$_POST["telefono_cliente"];
    $direccion_cliente=$_POST["direccion_cliente"];


    //Ingresar las variables de los atributos entre comillas simples
    $insertar="INSERT INTO cliente(Dni,nombre_cliente,apellido_cliente,telefono_cliente,direccion_cliente) VALUES('$Dni','$nombre_cliente','$apellido_cliente','$telefono_cliente','$direccion_cliente')";
    $resultado=mysqli_query($conexion,$insertar);

    if ($resultado) {
        header("Location: index.php?mensaje=guardado");
        exit;
    }else{
        echo "<script>alert('Error al Registrar');window.history.go(-1);</script>";
    }
?>

