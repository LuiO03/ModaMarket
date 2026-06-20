<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $detalles = "SELECT * FROM detalle WHERE id_venta='$id'";
    include("../inc/session.php");
?>
    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>REGISTRO DE DETALLES</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">

            <h1 class="conteiner_title">DETALLES DE LA VENTA NÚMERO <?php echo $id; ?></h1>

            <div class="container_read">
                <div class="container-table">
                    <div class="table_header">#</div>
                    <div class="table_header">PRODUCTOS</div>
                    <div class="table_header">DESCRIPCIÓN</div>
                    <div class="table_header">PRECIO</div>
                    <div class="table_header">CANTIDAD</div>
                    <div class="table_header">IMPORTE</div>
                    <div class="table_header">FECHA</div>
                    <div class="table_header">OPCIONES</div>
                    <?php
                    //Creamos la variable resultado
                    $resultado=mysqli_query($conexion, $detalles);
                    while ($row=mysqli_fetch_assoc($resultado)){?>

                    <div class="table-item"> <?php echo $row["id_detalle"]?> </div>
                    <div class="table-item"> <?php echo $row["producto"]?> </div>
                    <div class="table-item"> <?php echo $row["descripcion"]?> </div>
                    <div class="table-item"> <?php echo $row["precio"]?> </div>
                    <div class="table-item"> <?php echo $row["cantidad"]?> </div>
                    <div class="table-item"> <?php echo $row["importe"]?> </div>
                    <div class="table-item"> <?php echo $row["fecha"]?> </div>
                    <div class="table-item">
                        <a href="#" class="table_item_link eliminar" data-id="<?php echo $row["id_detalle"]?>" class="table_item_link eliminar">
                            <i class="fa-solid fa-trash-can"></i>
                        ELIMINAR</a>
                    </div>
                    <?php }mysqli_free_result($resultado);?>
                    
                </div>
                <script>
                    // Agrega un controlador de eventos para los enlaces de eliminación
                    $('.eliminar').click(function (e) {
                        e.preventDefault();
                        var idRegistro = $(this).data('id');
                        mostrarConfirmacionEliminar(idRegistro);
                    });

                    function mostrarConfirmacionEliminar(idRegistro) {
                        Swal.fire({
                            title: '¿Estás seguro?',
                            text: 'Esta acción no se puede revertir. ¿Quieres eliminar este registro?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, eliminar',
                            cancelButtonText: 'No, cancelar',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Si se hace clic en "Sí, eliminar", redirige a la página de eliminación
                                window.location.href = 'procesar_eliminar.php?id=' + idRegistro;
                            }
                        });
                    }
                </script>
            </div>
            <div class="boton_atras">
                <a href="javascript:history.back()" class="atras">
                    <i class="fa-solid fa-arrow-left"></i>&emsp;Atrás
                </a>
            </div>
            
        </div>
    </section>
    <script src="../js/confirmación.js"></script>
    <script src="../js/validaciones.js"></script>
    <script src="../js/codigo.js"></script>
</body>
</html>