<?php
    include("inc/conexion.php");

    $usuario=$_POST['usuario'];
    $clave=$_POST['clave'];

    $consulta=" SELECT nombre_usuario, id_usuario FROM usuario WHERE apodo_usuario='$usuario' and clave='$clave'";
    $resultado=mysqli_query($conexion,$consulta);
    $filas=mysqli_fetch_assoc($resultado);

    if ($filas) {
        session_start();
        $_SESSION['user']=$filas["nombre_usuario"];
        $_SESSION['id_user']=$filas["id_usuario"];
        header ("location:bienvenido.php");
    }else{
        header("location:index.php?login_error=true");
    }

    mysqli_free_result($resultado);
    mysqli_close($conexion);
?>