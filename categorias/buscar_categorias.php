<?php
    include("../inc/conexion.php");

    if(isset($_GET['query'])) {
        $query = $_GET['query'];
        $categorias = "SELECT * FROM categoria WHERE nombre_categoria LIKE '%$query%' OR ubicacion LIKE '%$query%'";
        $resultado = mysqli_query($conexion, $categorias);

        // Devuelve los resultados en formato JSON
        $categoriasEncontradas = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        echo json_encode($categoriasEncontradas);
        exit();
    }
?>