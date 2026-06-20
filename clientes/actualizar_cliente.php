<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $articulos = "SELECT * FROM cliente WHERE id_cliente='$id'";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>ACTUALIZAR REGISTRO DE CLIENTES</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">
            <h1 class="conteiner_title">EDITAR CLIENTE # <?php echo $id; ?></h1>
            <form class="form_actualizar" action="procesar_actualizar.php" method="post">
                
                <?php
                //Creamos la variable resultado
                $resultado=mysqli_query($conexion, $articulos);
                while ($row=mysqli_fetch_assoc($resultado)){?>
                
                <input type="hidden" class="container_input" value="<?php echo $row["id_cliente"]?>" name="id_cliente">

                <div class="atributo">Dni:</div>
                <input type="text" class="container_input" value="<?php echo $row["Dni"]?>" name="Dni" oninput="limitarCaracteres8(this)" onkeydown="return validarNumero(event)">

                <div class="atributo">Nombre:</div>
                <input type="text" class="container_input" value="<?php echo $row["nombre_cliente"]?>" name="nombre_cliente" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">

                <div class="atributo">Apellido:</div>
                <input type="text" class="container_input" value="<?php echo $row["apellido_cliente"]?>" name="apellido_cliente" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">

                <div class="atributo">Teléfono:</div>
                <input type="text" class="container_input" value="<?php echo $row["telefono_cliente"]?>" name="telefono_cliente" oninput="limitarCaracteres9(this)" onkeydown="return validarNumero(event)">

                <div class="atributo">Dirección:</div>
                <input type="text" class="container_input" value="<?php echo $row["direccion_cliente"]?>" name="direccion_cliente" oninput="limitarCaracteres45(this); convertirMayusculaMinuscula(this)">
                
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