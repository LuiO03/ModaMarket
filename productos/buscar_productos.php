<?php
    include("../inc/conexion.php");

    if(isset($_GET['query'])) {
        $query = $_GET['query'];
        $productos = "SELECT * FROM producto WHERE codigo_producto LIKE '%$query%' OR nombre_producto LIKE '%$query%' OR descripcion LIKE '%$query%' OR proveedor LIKE '%$query%' OR categoria LIKE '%$query%' " ;
        $resultado = mysqli_query($conexion, $productos);

        // Devuelve los resultados en formato JSON
        $productosEncontrados = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        echo json_encode($productosEncontrados);
        exit();
    }
?>