<?php
    include("../inc/conexion.php");
    $articulos = "SELECT * FROM proveedor";
    include("../inc/session.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Proveedor</title>
    <link rel="stylesheet" href="estilo.css?1.0">
    <link rel="stylesheet" type="text/css" href="../css/nav.css"?1.0<?php echo time(); ?>>
    <script src="https://kit.fontawesome.com/58fc50b085.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="../css/body.css"?1.0<?php echo time(); ?>>
</head>
<body>
    <nav>
        <a href="../bienvenido.php" class="logo">
            <img src="../img/logo_white.png" width="120px">
        </a>
        <ul>
            <li><b>EDITAR REGISTRO DE PROVEEDORES</b></a>
        </ul>
        <div class="nombre-nav">
            <?php include "../css/fecha.php"; ?>
            <span>&ensp;|&ensp;</span>
            <h3>Hola, <?php echo $_SESSION['user'] ?></h3>
            <img src="../img/usuario-nav.png">
        </div>
    </nav> 

    <section class="conteiner-espacio">
        
        <article class="menu-lateral">
            <div class="menu-fixed">
                <li>
                    <a href="../bienvenido.php" class="enlace">
                        <i class="fa-sharp fa-solid fa-house"></i>&emsp;INICIO
                    </a>
                </li>
                <li>
                    <a href="../productos/" class="enlace">
                        <i class="fa-sharp fa-solid fa-shirt"></i>&emsp;PRODUCTOS
                    </a>
                </li>
                <li>
                    <a href="../clientes/" class="enlace">
                    <i class="fa-solid fa-users"></i>&emsp;CLIENTES
                    </a>
                </li>
                <li>
                    <a href="../ventas/" class="enlace">
                        <i class="fa-solid fa-cart-arrow-down"></i>&emsp;VENTAS
                    </a>
                </li>
                <li>
                    <a href="../proveedores/" class="enlace">
                        <i class="fa-solid fa-truck-field"></i>&emsp;PROVEEDORES
                    </a>
                </li>
                <li>
                    <a href="../caja/" class="enlace">
                        <i class="fa-solid fa-box-archive"></i>&emsp;GESTIÓN DE CAJA
                    </a>
                </li>
                <li>
                    <a href="../reportes/" class="enlace">
                        <i class="fa-solid fa-file-signature"></i></i>&emsp;REPORTES
                    </a>
                </li>
                <li>
                    <a href="../estadisticas/" class="enlace">
                        <i class="fa-solid fa-chart-simple"></i>&emsp;ESTADÍSTICAS
                    </a>
                </li>
                <li>
                    <a href="../usuarios/" class="enlace">
                        <i class="fa-solid fa-user-shield"></i>&emsp;USUARIOS
                    </a>
                </li>
                <li>
                    <a href="../cerrar_sesion.php" class="enlace">
                        <i class="fa-sharp fa-solid fa-right-from-bracket"></i>&emsp;SALIR
                    </a>
                </li>
            </div>
        </article>
        <div class="contenido">

            <div class="dos">
                <div class="container-table container-table-edit">
                <div class="table_title table_title-edit">LISTA DE PROVEEDORES</div>
                    <div class="table_header">RUC</div>
                    <div class="table_header">Nombre</div>
                    <div class="table_header">Télefono</div>
                    <div class="table_header">Dirrecion</div>
                    <div class="table_header">Razón</div>
                    
                    <div class="table_header">Opciones</div>

                    <?php
                    //Creamos la variable resultado
                    $resultado=mysqli_query($conexion, $articulos);
                    while ($row=mysqli_fetch_assoc($resultado)){?>

                    <div class="table-item"> <?php echo $row["id_proveedor"]?> </div>
                    <div class="table-item"> <?php echo $row["RUC"]?> </div>
                    <div class="table-item"> <?php echo $row["nombre"]?> </div>
                    <div class="table-item"> <?php echo $row["telefono"]?> </div>
                    <div class="table-item"> <?php echo $row["direccion"]?> </div>
                    <div class="table-item"> <?php echo $row["razon"]?> </div>
                    <div class="table-item">
                        <a href="actualizar.php?id=<?php echo $row["id_proveedor"]?>" class="table_item_link">
                            <i class="fa-solid fa-pen-to-square" style="color: #43e000;"></i>
                        </a>
                        <span>&emsp;</span>
                        <a href="procesar_eliminar.php?id=<?php echo $row["id_proveedor"]?>" class="table_item_link">
                            <i class="fa-solid fa-trash-can" style="color: #ad0000;"></i>
                        </a>
                    </div>

                    <?php } mysqli_free_result($resultado);?>
                </div>
            </div>
        </div>
    </section>
    <script src="../js/confirmación.js"></script>
</body>
</html>