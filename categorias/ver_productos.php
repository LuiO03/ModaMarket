<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $categoria_productos = "SELECT * FROM producto WHERE id_categoria='$id'";
    include("../inc/session.php");
?>
    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>GESTIONAR CATEGORÍA</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">

            <h1 class="conteiner_title">
                PRODUCTOS DE LA CATEGORÍA: <br>
                "<?php
                    $resultado=mysqli_query($conexion, $categoria_productos);
                    $row=mysqli_fetch_assoc($resultado);
                    echo $row["categoria"]
                ?>"
            </h1>

            <div class="container_read">
                <div class="container-table table_productos">
                    <div class="table_header">CÓDIGO</div>
                    <div class="table_header">NOMBRE</div>
                    <div class="table_header">DESCRIPCIÓN</div>
                    <div class="table_header">PROVEEDOR</div>
                    <div class="table_header">STOCK</div>
                    <div class="table_header">P.COMPRA</div>
                    <div class="table_header">P.VENTA</div>
                    <div class="table_header">OPCIONES</div>

                    <?php
                    //Creamos la variable resultado
                    $resultado=mysqli_query($conexion, $categoria_productos);
                    while ($row=mysqli_fetch_assoc($resultado)){?>

                    <div class="table-item"> <?php echo $row["codigo_producto"]?> </div>
                    <div class="table-item"> <?php echo $row["nombre_producto"]?> </div>
                    <div class="table-item"> <?php echo $row["descripcion"]?> </div>
                    <div class="table-item"> <?php echo $row["proveedor"]?> </div>
                    <div class="table-item"> <?php echo $row["stock"]?> </div>
                    <div class="table-item"> <?php echo $row["precio_compra"]?> </div>
                    <div class="table-item"> <?php echo $row["precio_venta"]?> </div>
                    <div class="table-item">
                        <a href="../productos/actualizar_producto.php?id=<?php echo $row["id_producto"]?>" class="table_item_link editar">
                        <i class="fa-sharp fa-solid fa-pencil"></i>
                        EDITAR</a>
                        <span>&emsp;</span>
                        <a href="#" class="table_item_link eliminar" data-id="<?php echo $row["id_producto"]?>" class="table_item_link eliminar">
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
                        mostrarConfirmacionEliminarCatPro(idRegistro);
                    });

                    function mostrarConfirmacionEliminarCatPro(idRegistro) {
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
                                window.location.href = 'procesar_eliminarCatPro.php?id=' + idRegistro;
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