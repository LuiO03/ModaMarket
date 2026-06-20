<?php
    include("../inc/conexion.php");
    $reporte = "SELECT * FROM venta";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>REGISTRO DE VENTAS</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <article class="contenido">

            <h1 class="titulo">LISTA DE VENTAS REALIZADAS EXITOSAMENTE</h1>

            <?php echo isset($mensaje_html) ? $mensaje_html : ''; ?>

            <div class="container_read">
                <div class="container-table">
                    <div class="table_header">#</div>
                    <div class="table_header">CLIENTE</div>
                    <div class="table_header">VENDEDOR(A)</div>
                    <div class="table_header">MONTO</div>
                    <div class="table_header">PAGO</div>
                    <div class="table_header">VUELTO</div>
                    <div class="table_header">FECHA</div>
                    <div class="table_header">OPCIONES</div>

                    <?php
                    //Creamos la variable resultado
                    $resultado=mysqli_query($conexion, $reporte);
                    while ($row=mysqli_fetch_assoc($resultado)){?>

                    <div class="table-item"> <?php echo $row["id_venta"]?> </div>
                    <div class="table-item"> <?php echo $row["nom_cliente"] . ' ' . $row["apell_cliente"]?> </div>
                    <div class="table-item"> <?php echo $row["usuario"]?> </div>
                    <div class="table-item"> <?php echo $row["total"]?> </div>
                    <div class="table-item"> <?php echo $row["pago_cliente"]?> </div>
                    <div class="table-item"> <?php echo $row["vuelto_cliente"]?> </div>
                    <div class="table-item"> <?php echo $row["fecha"]?> </div>
                    <div class="table-item">
                        <a href="ver_detalles.php?id=<?php echo $row["id_venta"]?>" class="table_item_link productos">
                        <i class="fa-solid fa-eye"></i>
                        VER DETALLES</a>
                    </div>
                    <?php }mysqli_free_result($resultado);?>
                </div>
            </div>
        </article>
        <article class="menu_botones">
            <div class="botones_fixed">
                <li>
                    <a class="boton_pdf" href="generar-pdf.php">
                        <i class="fa-solid fa-file-pdf"></i>
                    </a>
                </li>
                <li>
                    <a class="boton_excel" href="generar-excel.php">
                        <i class="fa-solid fa-file-excel"></i>
                    </a>
                </li>
            </div>
        </article>
    </section>
    <script src="../js/codigo.js"></script>
</body>
</html>