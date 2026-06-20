<?php
    include("../inc/conexion.php");

    if(isset($_GET['query'])) {
        $query = $_GET['query'];
        $clientes = "SELECT * FROM cliente WHERE nombre_cliente LIKE '%$query%' OR apellido_cliente LIKE '%$query%' OR Dni LIKE '%$query%'";
        $resultado = mysqli_query($conexion, $clientes);

        // Devuelve los resultados en formato JSON
        $clientesEncontrados = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        echo json_encode($clientesEncontrados);
        exit();
    }
?>