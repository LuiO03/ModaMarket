<?php

if ($_SERVER['HTTP_HOST'] === 'localhost') {

    // Configuración local XAMPP
    $servidor = "localhost";
    $usuario = "root";
    $contraseña = "";
    $bd = "empresa";

} else {

    // Configuración InfinityFree
    $servidor = "sql300.infinityfree.com";
    $usuario = "if0_42255430";
    $contraseña = "u3X7qAHLI56Sb0";
    $bd = "if0_42255430_modamarket";

}


$conexion = new mysqli(
    $servidor,
    $usuario,
    $contraseña,
    $bd
);


if ($conexion->connect_error) {

    die(
        "Error en la conexión: " .
        $conexion->connect_error
    );

}


$conexion->set_charset("utf8");

?>