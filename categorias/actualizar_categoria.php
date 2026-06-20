<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $articulos = "SELECT * FROM categoria WHERE id_categoria='$id'";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>ACTUALIZAR CATEGORÍAS</b></li>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">

            <h1 class="conteiner_title">EDITAR CATEGORÍA</h1>

            <form class="form_actualizar" action="procesar_actualizar.php" method="post">
                <?php
                //Creamos la variable resultado
                $resultado=mysqli_query($conexion, $articulos);
                while ($row=mysqli_fetch_assoc($resultado)){?>
                
                <input type="hidden" class="container_input" value="<?php echo $row["id_categoria"]?>" name="id_categoria">

                <div class="atributo">Nombre:</div>
                <input type="text" class="container_input" value="<?php echo $row["nombre_categoria"]?>" name="nombre_categoria" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)">

                <div class="atributo">Ubicación:</div>
                <input type="text" class="container_input" value="<?php echo $row["ubicacion"]?>" name="ubicacion" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)">
                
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