<?php
    include("../inc/conexion.php");
    $clientes = "SELECT * FROM cliente";
    include("../inc/session.php");

?>

    <?php
        require('../layout/header.php');
    ?>

        <ul>
            <li><b>REGISTRO DE CLIENTES</b></a>
        </ul>
        
    <?php
        require('../layout/barra_lateral.php');
    ?>

        <article class="contenido">

            <dialog class="container-add modal">
                <h2 class="conteiner_title">REGISTRAR NUEVO CLIENTE</h2>

                <form method="post" class="container_form" action="insertar_cliente.php" id="form">

                    <label for="" class="container_label ocultar">Id:</label>
                    <input name="id_cliente" type="text" class="container_input ocultar">

                    <label for="" class="container_label">Dni:</label>
                    <input name="Dni" type="text" class="container_input" oninput="limitarCaracteres8(this)" onkeydown="return validarNumero(event)" onchange="validarFormularioCli()">
                    
                    <label for="" class="container_label">Nombres:</label>
                    <input name="nombre_cliente" type="text" class="container_input" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)" onchange="validarFormularioCli()">

                    <label for="" class="container_label">Apellidos:</label>
                    <input name="apellido_cliente" type="text" class="container_input" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)" onchange="validarFormularioCli()">
                
                    <label for="" class="container_label">Teléfono:</label>
                    <input name="telefono_cliente" type="text" class="container_input" oninput="limitarCaracteres9(this)" onkeydown="return validarNumero(event)" onchange="validarFormularioCli()">
                
                    <label for="" class="container_label">Dirección:</label>
                    <input name="direccion_cliente" type="text" class="container_input" oninput="limitarCaracteres45(this); convertirMayusculaMinuscula(this)" onchange="validarFormularioCli()">
                    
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
            
            <h1 class="titulo">LISTA DE CLIENTES</h1>

            <?php echo isset($mensaje_html) ? $mensaje_html : ''; ?>

            <div class="search-container">
                <div class="lupa">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" placeholder="Buscar por nombre / apellido" id="search" name="search" oninput="buscarClientes()">
            </div>
            <div id="resultado-busqueda" class="container_read">
                <script>
                    function buscarClientes() {
                        var query = $('#search').val();

                        $.ajax({
                            url: 'buscar_clientes.php',
                            method: 'GET',
                            data: { query: query },
                            dataType: 'json',
                            success: function(data) {
                                mostrarResultados(data);
                            },
                            error: function(error) {
                                console.error('Error al buscar clientes:', error);
                            }
                        });
                    }

                    function mostrarResultados(clientes) {
                        var resultadoContainer = $('#resultado-busqueda');
                        resultadoContainer.empty();

                        if (clientes.length > 0) {
                            var headerRow = '<div class="container-table">';
                                    headerRow += '<div class="table_header">#</div>';
                                    headerRow += '<div class="table_header">DNI</div>';
                                    headerRow += '<div class="table_header">NOMBRES</div>';
                                    headerRow += '<div class="table_header">APELLIDOS</div>';
                                    headerRow += '<div class="table_header">TELÉFONO</div>';
                                    headerRow += '<div class="table_header">DIRECCIÓN</div>';
                                    headerRow += '<div class="table_header">OPCIONES</div>';
                            headerRow += '</div>';
                            resultadoContainer.append(headerRow);

                            clientes.forEach(function(cliente) {
                                var row = '<div class="container-table">';
                                        row += '<div class="table-item">' + cliente.id_cliente + '</div>';
                                        row += '<div class="table-item">' + cliente.Dni + '</div>';
                                        row += '<div class="table-item">' + cliente.nombre_cliente + '</div>';
                                        row += '<div class="table-item">' + cliente.apellido_cliente + '</div>';
                                        row += '<div class="table-item">' + cliente.telefono_cliente + '</div>';
                                        row += '<div class="table-item">' + cliente.direccion_cliente + '</div>';
                                        row += '<div class="table-item">';
                                            row += '<a href="actualizar_cliente.php?id=' + cliente.id_cliente + '" class="table_item_link editar">';
                                            row += '<i class="fa-sharp fa-solid fa-pencil" ;"></i>';
                                            row += ' EDITAR</a>';
                                            row += '<span>&emsp;</span>';
                                            row += '<a href="#" class="table_item_link eliminar" data-id="' + cliente.id_cliente + '">';
                                            row += '<i class="fa-solid fa-trash-can" ;"></i>';
                                            row += ' ELIMINAR</a>';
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
                            buscarClientes();
                        }
                    });

                    // Llamar a buscarClientes cuando la página se carga inicialmente
                    $(document).ready(function() {
                        buscarClientes();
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