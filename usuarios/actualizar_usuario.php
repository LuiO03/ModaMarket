<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $usuarios = "SELECT * FROM usuario WHERE id_usuario='$id'";
    include("../inc/session.php");
?>
    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>ACTUALIZAR REGISTRO DE USUARIOS</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">

            <h1 class="conteiner_title">EDITAR USUARIO</h1>

            <form class="form_actualizar" action="procesar_actualizar.php" method="post">
                
                <?php
                //Creamos la variable resultado
                $resultado=mysqli_query($conexion, $usuarios);
                while ($row=mysqli_fetch_assoc($resultado)){?>
                
                <input type="hidden" class="container_input" value="<?php echo $row["id_usuario"]?>" name="id_usuario">

                <div class="atributo">Nombres</div>
                <input type="text" class="container_input" value="<?php echo $row["nombre_usuario"]?>" name="nombre" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">
                
                <div class="atributo">Apellidos</div>
                <input type="text" class="container_input" value="<?php echo $row["apellido_usuario"]?>" name="apellido" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">

                <div class="atributo">Usuario</div>
                <input type="text" class="container_input" value="<?php echo $row["apodo_usuario"]?>" name="usuario" oninput="limitarCaracteres9(this)">
                
                <div class="atributo">Clave</div>
                <input type="text" class="container_input" value="<?php echo $row["clave"]?>" name="clave" oninput="limitarCaracteres11(this)">
                
                <div class="atributo">Rol</div>
                <select class="container_input" name="rol">
                    <option value="Administrador" <?php echo ($row["rol"] == "Administrador") ? "selected" : ""; ?> >Administrador</option>
                    <option value="Vendedor" <?php echo ($row["rol"] == "Vendedor") ? "selected" : ""; ?> >Vendedor</option>
                </select>
                
                <?php } mysqli_free_result($resultado);?>

                <a href="javascript:history.back()" class="atras">
                    <i class="fa-solid fa-arrow-left"></i>&emsp;Atrás
                </a>
                <button type="submit" class="form_submit">
                    <i class="fa-solid fa-arrow-rotate-right"></i>&emsp;Actualizar
                </button>
            </form>
        </div>
    </section>
    <script src="../js/confirmación.js"></script>
    <script src="../js/validaciones.js"></script>
    <script src="../js/codigo.js"></script>
</body>
</html>