<?php
    include("../inc/conexion.php");
    $articulos = "SELECT * FROM producto";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>

        <ul>
            <li><b>REGISTRO DE PRODUCTOS</b></a>
        </ul>

    <?php
        require('../layout/barra_lateral.php');
    ?>

        <article class="contenido">

            <dialog class="container-add modal">

                <h2 class="conteiner_title">REGISTRAR NUEVO PRODUCTO</h2>

                <form action="insertar_producto.php" method="post" class="container_form" id="form">
                    
                    <label for="" class="container_label ocultar">Id:</label>
                    <input name="id_producto" type="text" class="container_input ocultar">

                    <label for="" class="container_label">Código:</label>
                    <input name="codigo_producto" type="text" class="container_input" oninput="limitarCaracteres6(this); convertirMayuscula(this)" onchange="validarFormularioProd()">

                    <label for="" class="container_label">Stock:</label>
                    <input name="stock" type="number" class="container_input" min="0" oninput="limitarCaracteres6(this)" onchange="validarFormularioProd()" placeholder="0">

                    <label for="" class="container_label">Nombre:</label>
                    <input name="nombre_producto" type="text" class="container_input" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)" onchange="validarFormularioProd()">

                    <label for="" class="container_label">Descripción:</label>
                    <textarea name="descripcion" type="text" class="container_input" oninput="limitarCaracteres45(this); convertirMayusculaMinuscula(this)" onchange="validarFormularioProd()"></textarea>
                    
                    <label for="" class="container_label">Proveedor:</label>
                    <select name="proveedor" class="container_input" id="selectProveedor" onchange="validarFormularioProd()">
                        <option value="Seleccionar" disabled selected>Seleccionar</option>
                        <?php include("../inc/cargarProveedores.php");?>
                    </select>
                
                    <label for="" class="container_label">Categoría:</label>
                    <select name="categoria" class="container_input" id="selectCategoria" onchange="validarFormularioProd()">
                        <option value="Seleccionar" disabled selected>Seleccionar</option>
                        <?php include("../inc/cargarCategorias.php");?>
                    </select>
                    
                    <label for="" class="container_label">P. Compra:</label>
                    <input name="precio_compra" type="text" class="container_input" oninput="limitarCaracteres6(this)" onkeydown="return validarNumero(event)" onchange="validarFormularioProd()" placeholder="S/ 0.00">
                
                    <label for="" class="container_label">P. Venta:</label>
                    <input name="precio_venta" type="text" class="container_input" oninput="limitarCaracteres6(this)"onkeydown="return validarNumero(event)" onchange="validarFormularioProd()" placeholder="S/ 0.00">

                    <label for="" class="container_label ocultar">Id_Proveedor:</label>
                    <input name="id_proveedor" type="text" class="container_input ocultar" id="idProveedorInput">

                    <label for="" class="container_label ocultar">Id_Categoría:</label>
                    <input name="id_categoria" type="text" class="container_input ocultar" id="idCategoriaInput">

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

                <script>
                    ///CODIGO PARA MOSTRAR INDICE DE LOS COMBO BOX
                    
                    // Capturar el cambio en el select
                    $('#selectProveedor').change(function () {
                        // Obtener el índice seleccionado
                        var selectedIndex = $(this).prop('selectedIndex');

                        // Asignar el índice al input
                        $('#idProveedorInput').val(selectedIndex);
                    });

                    // Capturar el cambio en el select
                    $('#selectCategoria').change(function () {
                        // Obtener el índice seleccionado
                        var selectedIndex = $(this).prop('selectedIndex');

                        // Asignar el índice al input
                        $('#idCategoriaInput').val(selectedIndex);
                    });
                </script>
            </dialog>

            <h1 class="titulo">LISTA DE PRODUCTOS</h1>

            <div class="search-container">
                <div class="lupa">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" placeholder="Buscar por código / nombre / descripción / proveedor / categoría" id="search" name="search" oninput="buscarProductos()">
            </div>
            <div id="resultado-busqueda" class="container_read">
                <script>
                    function buscarProductos() {
                        var query = $('#search').val();

                        $.ajax({
                            url: 'buscar_productos.php',
                            method: 'GET',
                            data: { query: query },
                            dataType: 'json',
                            success: function(data) {
                                mostrarResultados(data);
                            },
                            error: function(error) {
                                console.error('Error al buscar productos:', error);
                            }
                        });
                    }

                    function mostrarResultados(productos) {
                        var resultadoContainer = $('#resultado-busqueda');
                        resultadoContainer.empty();

                        if (productos.length > 0) {
                            var headerRow = '<div class="container-table">';
                                    headerRow += '<div class="table_header">CÓDIGO</div>';
                                    headerRow += '<div class="table_header">NOMBRE</div>';
                                    headerRow += '<div class="table_header">DESCRIPCIÓN</div>';
                                    headerRow += '<div class="table_header">PROVEEDOR</div>';
                                    headerRow += '<div class="table_header">CATEGORÍA</div>';
                                    headerRow += '<div class="table_header">STOCK</div>';
                                    headerRow += '<div class="table_header">P.COMPRA</div>';
                                    headerRow += '<div class="table_header">P.VENTA</div>';
                                    headerRow += '<div class="table_header">OPCIONES</div>';
                            headerRow += '</div>';
                            resultadoContainer.append(headerRow);

                            productos.forEach(function(producto) {
                                var row = '<div class="container-table">';
                                        row += '<div class="table-item">' + producto.codigo_producto + '</div>';
                                        row += '<div class="table-item">' + producto.nombre_producto + '</div>';
                                        row += '<div class="table-item">' + producto.descripcion + '</div>';
                                        row += '<div class="table-item">' + producto.proveedor + '</div>';
                                        row += '<div class="table-item">' + producto.categoria + '</div>';
                                        row += '<div class="table-item">' + producto.stock + '</div>';
                                        row += '<div class="table-item">' + producto.precio_compra + '</div>';
                                        row += '<div class="table-item">' + producto.precio_venta + '</div>';
                                        row += '<div class="table-item">';
                                            row += '<a href="actualizar_producto.php?id=' + producto.id_producto + '" class="table_item_link editar">';
                                            row += '<i class="fa-sharp fa-solid fa-pencil" ;"></i>';
                                            row += '</a>';
                                            row += '<span>&emsp;</span>';
                                            row += '<a href="#" class="table_item_link eliminar" data-id="' + producto.id_producto + '">';
                                            row += '<i class="fa-solid fa-trash-can" ;"></i>';
                                            row += '</a>';
                                        row += '</div>';
                                row += '</div>';
                                resultadoContainer.append(row);

                                // Agrega un controlador de eventos para los enlaces de eliminación
                                $('.eliminar').click(function (e) {
                                    e.preventDefault();
                                    var idRegistro = $(this).data('id');
                                    mostrarConfirmacionEliminar(idRegistro);
                                });
                            });
                        } else {
                            resultadoContainer.append('<p>No se encontraron resultados.</p>');
                        }
                    }

                    // Agregar una función que se ejecuta cuando la tecla Enter es presionada en el campo de búsqueda
                    $('#search').keypress(function(e) {
                        if (e.which === 13) {
                            buscarProductos();
                        }
                    });

                    // Llamar a buscarProductos cuando la página se carga inicialmente
                    $(document).ready(function() {
                        buscarProductos();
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
