<?php
    include("../inc/conexion.php");
    $usuarios = "SELECT * FROM usuario";
    include("../inc/session.php");

?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>REGISTRO DE USUARIOS</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <article class="contenido">
            <dialog class="container-add modal">

                <h2 class="conteiner_title">REGISTRAR NUEVO USUARIO </h2>

                <form action="insertar_usuario.php" method="post" class="container_form" id="form">
                    
                    <label for="" class="container_label ocultar">Id:</label>
                    <input name="id_usuario" type="text" class="container_input ocultar">

                    <label for="" class="container_label">Nombres:</label>
                    <input name="nombre_usuario" type="text" class="container_input" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)" onchange="validarFormularioUser()">
                
                    <label for="" class="container_label">Apellidos:</label>
                    <input name="apellido_usuario" type="text" class="container_input" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)" onchange="validarFormularioUser()">
                
                    <label for="" class="container_label">Usuario:</label>
                    <input name="apodo_usuario" type="text" class="container_input" oninput="limitarCaracteres9(this)" onchange="validarFormularioUser()">

                    <label for="" class="container_label">Clave:</label>
                    <input name="clave" type="password" class="container_input" oninput="limitarCaracteres11(this)" onchange="validarFormularioUser()">

                    <label for="" class="container_label">Rol:</label>
                    <select name="rol" class="container_input">
                        <option value="Administrador">Administrador</option>
                        <option value="Vendedor">Vendedor</option>
                    </select>

                </form>
                <div class="modal_botones">
                    <button class="boton_limpiar" type="button" onclick="limpiarFormulario()">
                        <i class="fa-solid fa-broom"></i>&emsp;Limpiar
                    </button>
                    <button id="boton_enviar" class="container_submit" type="submit" disabled>
                        <i class="fa-solid fa-floppy-disk"></i>&emsp;Guardar
                    </button>
                    <button class="boton_cerrar" type="button">
                        <i class="fa-solid fa-xmark"></i>&emsp;Cerrar
                    </button>
                </div>
                
                <style>
                    #boton_enviar:disabled {
                        background-color: rgb(58, 58, 58);
                    }
                </style>
            </dialog>

            <h1 class="titulo">LISTA DE USUARIOS</h1>

            <?php echo isset($mensaje_html) ? $mensaje_html : ''; ?>

            <div class="container_read">
                <div class="container-table">
                    <div class="table_header">#</div>
                    <div class="table_header">NOMBRES</div>
                    <div class="table_header">APELLIDOS</div>
                    <div class="table_header">USUARIO</div>
                    <div class="table_header">ROL</div>
                    <div class="table_header">OPCIONES</div>

                    <?php
                    //Creamos la variable resultado
                    $resultado=mysqli_query($conexion, $usuarios);
                    while ($row=mysqli_fetch_assoc($resultado)){?>

                    <div class="table-item"> <?php echo $row["id_usuario"]?> </div>
                    <div class="table-item"> <?php echo $row["nombre_usuario"]?> </div>
                    <div class="table-item"> <?php echo $row["apellido_usuario"]?> </div>
                    <div class="table-item"> <?php echo $row["apodo_usuario"]?> </div>
                    <div class="table-item"> <?php echo $row["rol"]?> </div>
                    <div class="table-item">
                        <a href="actualizar_usuario.php?id=<?php echo $row["id_usuario"]?>" class="table_item_link editar">
                        <i class="fa-sharp fa-solid fa-pencil"></i>
                        EDITAR</a>
                        <span>&emsp;</span>
                        <a href="#" class="table_item_link eliminar" data-id="<?php echo $row["id_usuario"]?>" class="table_item_link eliminar">
                            <i class="fa-solid fa-trash-can"></i>
                        ELIMINAR</a>
                    </div>
                    <?php }mysqli_free_result($resultado);?>

                </div>
                <script>
                    ///Mensaje en caso de querer eliminar un registro
                    $('.eliminar').click(function (e) {
                        e.preventDefault();
                        var idRegistro = $(this).data('id');
                        
                        // Obtén el id del usuario actual desde la sesión de PHP
                        var idUsuarioActual = <?php echo $_SESSION['id_user']; ?>;
                        
                        // Compara el id del usuario actual con el id del usuario a eliminar
                        if (idUsuarioActual == idRegistro) {
                            Swal.fire({
                                title: 'Error',
                                text: 'No puedes eliminar tu propia cuenta.',
                                icon: 'error',
                            });
                        } else {
                            // Muestra la confirmación de eliminación solo si no es la propia cuenta del usuario
                            mostrarConfirmacionEliminar(idRegistro);
                        }
                    });
                </script>
                
            </div>
        </article>
        <?php
            require('../layout/botones.php');
        ?>
    </section>
    <script src="../js/codigo.js"></script>
    <script src="../js/restriccionCampos.js"></script>
    <script src="../js/validaciones.js"></script>
</body>
</html>