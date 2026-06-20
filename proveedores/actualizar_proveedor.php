<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $proveedores = "SELECT * FROM proveedor WHERE id_proveedor='$id'";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>ACTUALIZAR REGISTRO DE PROVEEDORES</b></a>
        </ul>

    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">
            <h1 class="conteiner_title">EDITAR PROVEEDOR</h1>
            <form class="form_actualizar" action="procesar_actualizar.php" method="post">
                <?php
                //Creamos la variable resultado
                $resultado=mysqli_query($conexion, $proveedores);
                while ($row=mysqli_fetch_assoc($resultado)){?>
                
                <input type="hidden" class="container_input" value="<?php echo $row["id_proveedor"]?>" name="id"> 

                <div class="atributo">Ruc:</div>
                <input type="text" class="container_input" value="<?php echo $row["ruc"]?>" name="ruc" oninput="limitarCaracteres11(this)" onkeydown="return validarNumero(event)">

                <div class="atributo">Nombre:</div>
                <input type="text" class="container_input" value="<?php echo $row["nombre_proveedor"]?>" name="nombre" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)">

                <div class="atributo">Teléfono:</div>
                <input type="text" class="container_input" value="<?php echo $row["telefono_proveedor"]?>" name="telefono" oninput="limitarCaracteres9(this)" onkeydown="return validarNumero(event)">

                <div class="atributo">Dirección:</div>
                <input type="text" class="container_input" value="<?php echo $row["direccion_proveedor"]?>" name="direccion" oninput="limitarCaracteres45(this); convertirMayusculaMinuscula(this)">

                <div class="atributo">Razón:</div>
                <input type="text" class="container_input" value="<?php echo $row["razon_proveedor"]?>" name="razon" oninput="limitarCaracteres9(this); convertirMayuscula(this)">
                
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