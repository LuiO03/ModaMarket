<?php
include("../inc/conexion.php");

$idProveedor = $_GET["id"];

$consultaProductos = "SELECT COUNT(*) as totalProductos FROM producto WHERE id_proveedor = $idProveedor";
$resultadoProductos = mysqli_query($conexion, $consultaProductos);
$rowProductos = mysqli_fetch_assoc($resultadoProductos);
$totalProductos = $rowProductos['totalProductos'];

echo json_encode(['tieneProductos' => ($totalProductos > 0)]);
?>