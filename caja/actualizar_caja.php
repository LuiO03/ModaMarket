<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $cajas = "SELECT * FROM caja WHERE id_caja='$id'";
    include("../inc/session.php");
?>
    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>ACTUALIZAR CAJA DE LA EMPRESA</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">

            <h1 class="conteiner_title">EDITAR CAJA # <?php echo $id; ?></h1>

            <form class="form_actualizar" action="procesar_actualizar.php" method="post">
                
                <?php
                //Creamos la variable resultado
                $resultado=mysqli_query($conexion, $cajas);
                while ($row=mysqli_fetch_assoc($resultado)){?>
                
                <input type="hidden" class="container_input" value="<?php echo $row["id_caja"]?>" name="id_caja">

                <div class="atributo">Nombre de caja:</div>
                <input type="text" class="container_input" value="<?php echo $row["caja_nombre"]?>" name="caja_nombre" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">
                
                <div class="atributo">Efectivo en caja:</div>
                <input type="text" class="container_input" value="<?php echo $row["caja_efectivo"]?>" name="caja_efectivo" oninput="limitarCaracteres6(this)" onkeydown="return validarNumero(event)">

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
</body>
</html>