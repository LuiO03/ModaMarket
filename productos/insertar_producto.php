<?php
    include("../inc/conexion.php");

    //$id=$_POST["id_producto"];
    $codigo_producto=$_POST["codigo_producto"];
    $producto=$_POST["nombre_producto"];
    $descripcion=$_POST["descripcion"];
    $proveedor=$_POST["proveedor"];
    $categoria=$_POST["categoria"];
    $stock=$_POST["stock"];
    $precio_compra=$_POST["precio_compra"];
    $precio_venta=$_POST["precio_venta"];

    $id_categoria=$_POST["id_categoria"];
    $id_proveedor=$_POST["id_proveedor"];

    //Ingresar las variables de los atributos entre comillas simples
    $insertar="INSERT INTO producto(codigo_producto,nombre_producto,descripcion,proveedor,categoria,stock,precio_compra,precio_venta,id_proveedor,id_categoria) VALUES('$codigo_producto','$producto','$descripcion','$proveedor','$categoria','$stock','$precio_compra','$precio_venta','$id_categoria','$id_proveedor')";
    $resultado=mysqli_query($conexion,$insertar);

    if ($resultado) {
        header("Location: index.php?mensaje=guardado");
        exit;
    }else{
        echo "<script>alert('Error al Registrar');window.history.go(-1);</script>";
    }
?>