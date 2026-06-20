<?php
    include("../inc/conexion.php");
    $cajas = "SELECT * FROM caja";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>REGISTRO DE NUEVAS CAJAS</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <article class="contenido">
            <dialog class="container-add modal">

                <h2 class="conteiner_title">REGISTRAR NUEVA CAJA</h2>

                <form action="insertar_usuario.php" method="post" class="container_form" id="form">
                    
                    <label for="" class="container_label ocultar">Id:</label>
                    <input name="id_caja" type="text" class="container_input ocultar">

                    <label for="" class="container_label">Nombre de caja:</label>
                    <input name="caja_nombre" type="text" class="container_input" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">
                
                    <label for="" class="container_label">Efectivo en caja:</label>
                    <input name="caja_efectivo" type="text" class="container_input" oninput="limitarCaracteres6(this)" onkeydown="return validarNumero(event)">
                
                </form>
                <div class="modal_botones">
                    <button class="boton_limpiar" type="button" onclick="limpiarFormulario()">
                        <i class="fa-solid fa-broom"></i>&emsp;Limpiar
                    </button>
                    <button id="boton_enviar" class="container_submit" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>&emsp;Guardar
                    </button>
                    <button class="boton_cerrar" type="button">
                        <i class="fa-solid fa-xmark"></i>&emsp;Cerrar
                    </button>
                </div>
            </dialog>

            <h1 class="titulo">LISTA DE CAJAS</h1>

            <?php echo isset($mensaje_html) ? $mensaje_html : ''; ?>

            <div class="container_read">
                <div class="container-table">
                    <div class="table_header">#</div>
                    <div class="table_header">NOMBRE</div>
                    <div class="table_header">EFECTIVO</div>
                    <div class="table_header">OPCIONES</div>

                    <?php
                    //Creamos la variable resultado
                    $resultado=mysqli_query($conexion, $cajas);
                    while ($row=mysqli_fetch_assoc($resultado)){?>

                    <div class="table-item"> <?php echo $row["id_caja"]?> </div>
                    <div class="table-item"> <?php echo $row["caja_nombre"]?> </div>
                    <div class="table-item"> <?php echo $row["caja_efectivo"]?> </div>
                    <div class="table-item">
                        <a href="actualizar_caja.php?id=<?php echo $row["id_caja"]?>" class="table_item_link editar">
                        <i class="fa-sharp fa-solid fa-pencil"></i>
                        EDITAR</a>
                        <span>&emsp;</span>
                        <a href="#" class="table_item_link eliminar" data-id="<?php echo $row["id_caja"]?>" class="table_item_link eliminar">
                            <i class="fa-solid fa-trash-can"></i>
                        ELIMINAR</a>
                    </div>
                    <?php }mysqli_free_result($resultado);?>

                </div>
            </div>
        </article>
        <?php
            require('../layout/botones.php');
        ?>
    </section>
    <script src="../js/codigo.js"></script>
    <script src="../js/validaciones.js"></script>
</body>
</html>