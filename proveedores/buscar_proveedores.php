<?php
    include("../inc/conexion.php");

    if(isset($_GET['query'])) {
        $query = $_GET['query'];
        $proveedores = "SELECT * FROM proveedor WHERE ruc LIKE '%$query%' OR nombre_proveedor LIKE '%$query%' OR direccion_proveedor LIKE '%$query%'" ;
        $resultado = mysqli_query($conexion, $proveedores);

        // Devuelve los resultados en formato JSON
        $proveedoresEncontrados = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        echo json_encode($proveedoresEncontrados);
        exit();
    }
?>