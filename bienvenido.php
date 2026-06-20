<?php

    include("inc/conexion.php");
    session_start();
    error_reporting(0);

    $varsesion = $_SESSION['user'];

    if ($varsesion == null || $varsesion == '') {
        echo "<script>window.location='/Constantine_software/';</script>";
    }

    require("inc/cargarCantidadRegistros.php");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="estilos.css"?1.0<?php echo time(); ?>>
    <title>Ventana Principal</title>
    <script src="https://kit.fontawesome.com/58fc50b085.js" crossorigin="anonymous"></script>
</head>
<body>a
    <nav>
        <div class="logo">
            <img src="img/logo_white.png" width="150px">
        </div>
        
        <ul>
            <li><b>VENTANA PRINCIPAL</b></a>
        </ul>
        <div class="nombre-nav">
            <?php include "layout/fecha.php"; ?>
            <span>&ensp;|&ensp;</span>
            <h3>Hola, <?php echo $_SESSION['user'] ?></h3>

            <a href=""><img src="img/usuario-nav.png"></a>
            <div>
                <a href="cerrar_sesion.php" class="enlace_salir">
                    <i class="fa-sharp fa-solid fa-right-from-bracket"></i>&ensp;Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>
    
    <article class="espacio-principal">

        <section class="conteiner-mensaje">
            <h2>Bienvenido(a) al sistema <?php echo $_SESSION['user'] ?>, Elija una opción:</h2>
        </section>

        <section class="conteiner-opciones">

            <a href="ventas/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/venta.png" alt="">
                </div>
                <h3 class="opcion-titulo">REALIZAR VENTAS</h3>
                <p class="opcion-descripcion">Hacer una venta al contado</p>
            </a>

            <a href="Productos/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/producto.png" alt="">
                </div>
                <h3 class="opcion-titulo">VER PRODUCTOS</h3>
                <h4>
                    Productos: <?php echo $total_productos; ?>
                </h4>
                <p class="opcion-descripcion">Registrar, eliminar o actualizar detalles de los productos</p>
            </a>

            <a href="clientes/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/cliente.png" alt="">
                </div>
                <h3 class="opcion-titulo">MIS CLIENTES</h3>
                <h4>
                    Clientes: <?php echo $total_clientes;?>
                </h4>
                <p class="opcion-descripcion">Registrar, eliminar o actualizar detalles de los clientes</p>
            </a>

            <a href="categorias/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/categorias.png" alt="">
                </div>
                <h3 class="opcion-titulo">VER CATEGORÍAS</h3>
                <h4>
                    Categorías: <?php echo $total_categorias;?>
                </h4>
                <p class="opcion-descripcion">Registrar, eliminar o actualizar detalles de las categorías</p>
            </a>
          
            <a href="proveedores/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/proveedor.png" alt="">
                </div>
                <h3 class="opcion-titulo">PROVEEDORES</h3>
                <h4>
                    Proveedores: <?php echo $total_proveedores;?>
                </h4>
                <p class="opcion-descripcion">Registrar, eliminar o actualizar detalles de los proveedores</p>
            </a>
            
            <a href="usuarios/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/usuarios.png" alt="">
                </div>
                <h3 class="opcion-titulo">VER USUARIOS</h3>
                <h4>
                    Usuarios: <?php echo $total_usuarios;?>
                </h4>
                <p class="opcion-descripcion">Administrar usuarios (o cajeros) así como sus permisos</p>
            </a>

            <a href="reportes/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/reporte.png" alt="">
                </div>
                <h3 class="opcion-titulo">VER REPORTES</h3>
                <h4>
                    Ventas: <?php echo $total_ventas;?>
                </h4>
                <p class="opcion-descripcion">Verifica informe de actividades comerciales</p>
            </a>
<!--
            <a href="caja/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/caja.png" alt="">
                </div>
                <h3 class="opcion-titulo">GESTIÓN DE CAJA</h3>
                <h4>
                    Cajas: <?php echo $total_cajas;?>
                </h4>
                <p class="opcion-descripcion">Registrar una salida o entrada de efectivo</p>
            </a>
-->
            <a href="empresa/" class="opcion">
                <div class="opcion-imagen">
                    <img src="img/caja.png" alt="">
                </div>
                <h3 class="opcion-titulo">EMPRESA</h3>
                <p class="opcion-descripcion">Ver detalles e información de la empresa</p>
            </a>
            
        </section>
    </article>
    
</body>
</html>
<script type=""></script>