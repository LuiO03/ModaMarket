<?php
    //Consultas
    $consulta_producto = "SELECT COUNT(*) AS total_productos FROM producto";
    $consulta_cliente = "SELECT COUNT(*) AS total_clientes FROM cliente";
    $consulta_categoria = "SELECT COUNT(*) AS total_categorias FROM categoria";
    $consulta_proveedor = "SELECT COUNT(*) AS total_proveedores FROM proveedor";
    $consulta_venta = "SELECT COUNT(*) AS total_ventas FROM venta";
    $consulta_usuario = "SELECT COUNT(*) AS total_usuarios FROM usuario";
    $consulta_caja = "SELECT COUNT(*) AS total_cajas FROM caja";
    

    $resultado_producto = mysqli_query($conexion, $consulta_producto);
    $resultado_cliente = mysqli_query($conexion, $consulta_cliente);
    $resultado_categoria = mysqli_query($conexion, $consulta_categoria);
    $resultado_proveedor = mysqli_query($conexion, $consulta_proveedor);
    $resultado_venta = mysqli_query($conexion, $consulta_venta);
    $resultado_usuario = mysqli_query($conexion, $consulta_usuario);
    $resultado_caja = mysqli_query($conexion, $consulta_caja);


    $fila_productos = mysqli_fetch_assoc($resultado_producto);
    $fila_cliente = mysqli_fetch_assoc($resultado_cliente);
    $fila_categoria = mysqli_fetch_assoc($resultado_categoria);
    $fila_proveedor = mysqli_fetch_assoc($resultado_proveedor);
    $fila_venta = mysqli_fetch_assoc($resultado_venta);
    $fila_usuario = mysqli_fetch_assoc($resultado_usuario);
    $fila_caja = mysqli_fetch_assoc($resultado_caja);

    // Obtener la cantidad de productos
    $total_productos = $fila_productos['total_productos'];
    $total_clientes = $fila_cliente['total_clientes'];
    $total_categorias = $fila_categoria['total_categorias'];
    $total_proveedores = $fila_proveedor['total_proveedores'];
    $total_ventas = $fila_venta['total_ventas'];
    $total_usuarios = $fila_usuario['total_usuarios'];
    $total_cajas = $fila_caja['total_cajas'];
?>

