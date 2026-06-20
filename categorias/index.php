<?php
    include("../inc/conexion.php");
    $clientes = "SELECT * FROM categoria";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>

        <ul>
            <li><b>REGISTRO DE CATEGORÍAS</b></li>
        </ul>
        
    <?php
        require('../layout/barra_lateral.php');
    ?>

        <article class="contenido">

            <dialog class="container-add modal">
                <h2 class="conteiner_title">REGISTRAR NUEVA CATEGORÍA</h2>

                <form method="post" class="container_form" action="insertar_categoria.php" id="form">

                    <label for="" class="container_label ocultar">Id:</label>
                    <input name="id_categoria" type="text" class="container_input ocultar">
                    
                    <label for="" class="container_label">Nombre:</label>
                    <input name="nombre_categoria" id="mayusMinus" type="text" class="container_input" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)" onchange="validarFormulario()">
                
                    <label for="" class="container_label">Ubicación:</label>
                    <input name="ubicacion" id="mayusMinus" type="text" class="container_input" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)" onchange="validarFormulario()">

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

            <h1 class="titulo">LISTA DE CATEGORÍAS</h1>

            <?php echo isset($mensaje_html) ? $mensaje_html : ''; ?>

            <div class="search-container">
                <div class="lupa">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" placeholder="Buscar por nombre / ubicación" id="search" name="search" oninput="buscarCategoria()">
            </div>
            <div id="resultado-busqueda" class="container_read">
                <script>
                    function buscarCategoria() {
                        var query = $('#search').val();

                        $.ajax({
                            url: 'buscar_categorias.php',
                            method: 'GET',
                            data: { query: query },
                            dataType: 'json',
                            success: function(data) {
                                mostrarResultados(data);
                            },
                            error: function(error) {
                                console.error('Error al buscar la categoría:', error);
                            }
                        });
                    }

                    function mostrarResultados(categorias) {
                        var resultadoContainer = $('#resultado-busqueda');
                        resultadoContainer.empty();

                        if (categorias.length > 0) {
                            var headerRow = '<div class="container-table">';
                            headerRow += '<div class="table_header">#</div>';
                            headerRow += '<div class="table_header">NOMBRE</div>';
                            headerRow += '<div class="table_header">UBICACIÓN</div>';
                            headerRow += '<div class="table_header">OPCIONES</div>';
                            headerRow += '</div>';
                            resultadoContainer.append(headerRow);

                            categorias.forEach(function (categoria) {
                                var row = '<div class="container-table">';
                                row += '<div class="table-item">' + categoria.id_categoria + '</div>';
                                row += '<div class="table-item">' + categoria.nombre_categoria + '</div>';
                                row += '<div class="table-item">' + categoria.ubicacion + '</div>';
                                row += '<div class="table-item">';

                                    row += '<a href="actualizar_categoria.php?id=' + categoria.id_categoria + '" class="table_item_link editar">';
                                    row += '<i class="fa-sharp fa-solid fa-pencil";"></i>';
                                    row += ' EDITAR</a>';

                                    row += '<span>&emsp;</span>';

                                    row += '<a href="#" class="table_item_link eliminar" data-id="' + categoria.id_categoria + '">';
                                    row += '<i class="fa-solid fa-trash-can";"></i>';
                                    row += ' ELIMINAR</a>';

                                    row += '<span>&emsp;</span>';

                                    row += '<a href="ver_productos.php?id=' + categoria.id_categoria + '" class="table_item_link productos">';
                                    row += '<i class="fa-sharp fa-solid fa-shirt";"></i>';
                                    row += ' PRODUCTOS</a>';
                                    row += '</div>';

                                row += '</div>';
                                resultadoContainer.append(row);
                            });

                            // Agrega un controlador de eventos para los enlaces de eliminación
                            $('.eliminar').click(function (e) {
                                e.preventDefault();
                                var idRegistroCat = $(this).data('id');
                                mostrarConfirmacionEliminarCat(idRegistroCat);
                            });
                        } else {
                            resultadoContainer.append('<p>No se encontraron resultados.</p>');
                        }
                    }

                    // Agregar una función que se ejecuta cuando la tecla Enter es presionada en el campo de búsqueda
                    $('#search').keypress(function(e) {
                        if (e.which === 13) {
                            buscarCategoria();
                        }
                    });

                    // Llamar a buscarCategoria cuando la página se carga inicialmente
                    $(document).ready(function() {
                        buscarCategoria();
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