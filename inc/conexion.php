<?php

    $conexion= new mysqli('localhost','root','','empresa');
    if ($conexion->connect_error) {
        die('error en la conexion'.$conexion->connect_error);
    }

    mysqli_set_charset($conexion,"utf8");
?>