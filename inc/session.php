<?php
    //Sesión Inicio
    session_start();
    error_reporting(0);

    $varsesion = $_SESSION['user'];

    if ($varsesion == null || $varsesion == '') {
        /*echo "No tienes autorizacion...";
        die();*/
        echo "<script>window.location='/ModaMarket_V4/';</script>";
    }

    // Verificar si hay un mensaje en la URL
    $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';

    // Mostrar el mensaje si es "eliminado", "actualizado" o "guardado"
    if ($mensaje === 'eliminado') {
        $mensaje_html = '<div id="mensaje" class="mensaje eliminado">Registro Eliminado</div>';
    }else if ($mensaje === 'actualizado'){
        $mensaje_html = '<div id="mensaje" class="mensaje actualizado">Registro Actualizado</div>';
    }else if ($mensaje === 'guardado'){
        $mensaje_html = '<div id="mensaje" class="mensaje guardado">Registro Guardado</div>';
    }

?>