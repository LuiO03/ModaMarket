<?php
    include("../inc/conexion.php");

    $id=$_POST["id"];
    $codigo_producto=$_POST["codigo"];
    $nombre=$_POST["nombre"];
    $descripcion=$_POST["descripcion"];
    $proveedor=$_POST["proveedor"];
    $categoria=$_POST["categoria"];
    $stock=$_POST["stock"];
    $precio_compra=$_POST["precio_compra"];
    $precio_venta=$_POST["precio_venta"];

    $id_categoria=$_POST["id_categoria"];
    $id_proveedor=$_POST["id_proveedor"];

    $actualizar=" UPDATE producto SET codigo_producto='$codigo_producto',nombre_producto='$nombre', descripcion='$descripcion', proveedor='$proveedor', categoria='$categoria', stock='$stock', precio_compra='$precio_compra', precio_venta='$precio_venta', id_categoria='$id_categoria', id_proveedor='$id_proveedor' WHERE id_producto='$id' ";

    $resultado=mysqli_query($conexion,$actualizar);

    if($resultado){
        header("Location: index.php?mensaje=actualizado");
        exit;
    }else{
        echo "<script>alert('Error de Actualizacion');window.history.go(-1);</script>";
    }