<?php
    include("../inc/conexion.php");
    $empresa = "SELECT * FROM empresa";
    include("../inc/session.php");
    //$id=$_GET["id"];

?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>EMPRESA</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">
            <h1 class="conteiner_title">TIENDA DE ROPA</h1>
            <form class="form_actualizar" action="procesar_actualizar.php" method="post">
                
                <?php
                //Creamos la variable resultado
                $resultado=mysqli_query($conexion, $empresa);
                while ($row=mysqli_fetch_assoc($resultado)){?>
                
                <input type="hidden" class="container_input" value="<?php echo $row["id_empresa"]?>" name="id_empresa">

                <div class="atributo">Nombre:</div>
                <input type="text" class="container_input" value="<?php echo $row["nombre_empresa"]?>" name="nombre_empresa" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">

                <div class="atributo">Teléfono:</div>
                <input type="text" class="container_input" value="<?php echo $row["telefono_empresa"]?>" name="telefono_empresa" oninput="limitarCaracteres9(this)" onkeydown="return validarNumero(event)">

                <div class="atributo">Ruc:</div>
                <input type="text" class="container_input" value="<?php echo $row["ruc_empresa"]?>" name="ruc_empresa" oninput="limitarCaracteres11(this)" onkeydown="return validarNumero(event)">

                <div class="atributo">Dirección:</div>
                <input type="text" class="container_input" value="<?php echo $row["direccion_empresa"]?>" name="direccion_empresa" oninput="limitarCaracteres45(this); convertirMayusculaMinuscula(this)">

                <div class="atributo">Correo:</div>
                <input type="text" class="container_input" value="<?php echo $row["email_empresa"]?>" name="email_empresa" oninput="limitarCaracteres30(this)">

                <div class="atributo">Razón:</div>
                <input type="text" class="container_input" value="<?php echo $row["razon_empresa"]?>" name="razon_empresa" oninput="limitarCaracteres9(this); convertirMayuscula(this)">
                
                <?php } mysqli_free_result($resultado);?>

                <a href="javascript:history.back()" class="atras">
                    <i class="fa-solid fa-arrow-left"></i>&emsp;Atrás
                </a>
                <button type="submit" class="form_submit actualizar" >
                    <i class="fa-solid fa-arrow-rotate-right"></i>&emsp;Actualizar
                </button>
            </form>
            <script>
                $('.form_submit').click(function (e) {
                    e.preventDefault();
                    mostrarConfirmacionActualizar();
                });

                function mostrarConfirmacionActualizar() {
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: 'Esta acción no se puede revertir. ¿Quieres actualizar estos datos de la empresa?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, actualizar',
                        cancelButtonText: 'No, cancelar',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Si se hace clic en "Sí, actualizar", submit el formulario
                            $('.form_actualizar').submit();
                        }
                    });
                }
            </script>
        </div>
    </section>
    <script src="../js/validaciones.js"></script>
    <script src="../js/codigo.js"></script>
</body>
</html>