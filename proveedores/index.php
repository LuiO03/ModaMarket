<?php
    include("../inc/conexion.php");
    $proveedores = "SELECT * FROM proveedor";
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>

        <ul>
            <li><b>REGISTRO DE PROVEEDORES</b></li>
        </ul>

    <?php
        require('../layout/barra_lateral.php');
    ?>

        <article class="contenido">
            <dialog class="container-add modal">
                <h2 class="conteiner_title">REGISTRAR NUEVO PROVEEDOR</h2>

                <form action="insertar_proveedor.php" method="post" class="container_form" id="form">

                    <label for="" class="container_label ocultar">Id:</label>
                    <input name="id_proveedor" type="text" class="container_input ocultar">

                    <label for="" class="container_label">Ruc:</label>
                    <input name="ruc" type="text" class="container_input" oninput="limitarCaracteres11(this)" onkeydown="return validarNumero(event)" onchange="validarFormularioProv()">
                
                    <label for="" class="container_label">Nombre:</label>
                    <input name="nombre_proveedor" type="text" class="container_input" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)" onchange="validarFormularioProv()">
                
                    <label for="" class="container_label">Teléfono:</label>
                    <input name="telefono_proveedor" type="text" class="container_input" oninput="limitarCaracteres9(this)" onkeydown="return validarNumero(event)" onchange="validarFormularioProv()">

                    <label for="" class="container_label">Dirección:</label>
                    <input name="direccion_proveedor" type="text" class="container_input" oninput="limitarCaracteres45(this); convertirMayusculaMinuscula(this)" onchange="validarFormularioProv()">

                    <label for="" class="container_label">Razón:</label>
                    <input name="razon_proveedor" type="text" class="container_input" oninput="limitarCaracteres9(this); convertirMayuscula(this)" onchange="validarFormularioProv()">
                    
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
                    #boton_enviar:disabled{
                        background-color: rgb(58, 58, 58);
                    }
                </style>
            </dialog>

            <h1 class="titulo">LISTA DE PROVEEDORES</h1>

            <?php echo isset($mensaje_html) ? $mensaje_html : ''; ?>

            <div class="search-container">
                <div class="lupa">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" placeholder="Buscar por ruc / nombre / dirección" id="search" name="search" oninput="buscarProveedores()">
            </div>
            <div id="resultado-busqueda" class="container_read">
                <script>
                    function buscarProveedores() {
                        var query = $('#search').val();

                        $.ajax({
                            url: 'buscar_proveedores.php',
                            method: 'GET',
                            data: { query: query },
                            dataType: 'json',
                            success: function(data) {
                                mostrarResultados(data);
                            },
                            error: function(error) {
                                console.error('Error al buscar proveedor:', error);
                            }
                        });
                    }

                    function mostrarResultados(proveedores) {
                        var resultadoContainer = $('#resultado-busqueda');
                        resultadoContainer.empty();

                        if (proveedores.length > 0) {
                            var headerRow = '<div class="container-table">';
                                    headerRow += '<div class="table_header">#</div>';
                                    headerRow += '<div class="table_header">RUC</div>';
                                    headerRow += '<div class="table_header">NOMBRE</div>';
                                    headerRow += '<div class="table_header">TELÉFONO</div>';
                                    headerRow += '<div class="table_header">DIRECCIÓN</div>';
                                    headerRow += '<div class="table_header">RAZÓN</div>';
                                    headerRow += '<div class="table_header">OPCIONES</div>';
                            headerRow += '</div>';
                            resultadoContainer.append(headerRow);

                            proveedores.forEach(function(proveedor) {
                                var row = '<div class="container-table">';
                                        row += '<div class="table-item">' + proveedor.id_proveedor + '</div>';
                                        row += '<div class="table-item">' + proveedor.ruc + '</div>';
                                        row += '<div class="table-item">' + proveedor.nombre_proveedor + '</div>';
                                        row += '<div class="table-item">' + proveedor.telefono_proveedor + '</div>';
                                        row += '<div class="table-item">' + proveedor.direccion_proveedor + '</div>';
                                        row += '<div class="table-item">' + proveedor.razon_proveedor + '</div>';
                                        row += '<div class="table-item">';
                                            row += '<a href="actualizar_proveedor.php?id=' + proveedor.id_proveedor + '" class="table_item_link editar">';
                                            row += '<i class="fa-sharp fa-solid fa-pencil";"></i>';
                                            row += ' EDITAR</a>';
                                            row += '<span>&emsp;</span>';
                                            row += '<a href="#" class="table_item_link eliminar" data-id="' + proveedor.id_proveedor + '">';
                                            row += '<i class="fa-solid fa-trash-can";"></i>';
                                            row += ' ELIMINAR</a>';
                                        row += '</div>';
                                row += '</div>';
                                resultadoContainer.append(row);

                                // Agrega un controlador de eventos para los enlaces de eliminación
                                $('.eliminar').click(function (e) {
                                    e.preventDefault();
                                    var idRegistroPro = $(this).data('id');
                                    mostrarConfirmacionEliminarProv(idRegistroPro);
                                });
                            });
                        } else {
                            resultadoContainer.append('<p>No se encontraron resultados.</p>');
                        }
                    }

                    // Agregar una función que se ejecuta cuando la tecla Enter es presionada en el campo de búsqueda
                    $('#search').keypress(function(e) {
                        if (e.which === 13) {
                            buscarProveedores();
                        }
                    });

                    // Llamar a buscarProductos cuando la página se carga inicialmente
                    $(document).ready(function() {
                        buscarProveedores();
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
