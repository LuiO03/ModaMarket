<?php
    include("../inc/conexion.php");
    $detalle = "SELECT * FROM detalle";
    include("../inc/session.php");

    $_SESSION['id_cliente'] = $cliente_id;
    
    function obtenerIdVentaActual() {
        include("../inc/conexion.php");
    
        // Realizar una consulta para obtener el valor actual de venta_codigo
        $consulta = "SELECT MAX(id_venta) AS max_codigo FROM venta";
        $resultado = mysqli_query($conexion, $consulta);
        
        if ($resultado) {
            $fila = mysqli_fetch_assoc($resultado);
            $venta_id_actual = $fila['max_codigo'];
            
            // Si no hay registros en la tabla, establecer $venta_codigo_actual a 1
            if ($venta_id_actual === null) {
                $venta_id_actual = 1;
            }else{
                $venta_id_actual++;
            }
    
            return $venta_id_actual;
        } else {
            // Manejar el error de la consulta
            return false;
        }
    }
    
?>
    <?php
        require('../layout/header.php');
    ?>

        <ul>
            <li><b>PUNTO DE VENTA</b></a>
        </ul>

    <?php
        require('../layout/barra_lateral.php');
    ?>

        <article class="contenido">

            <h2 class="conteiner_title">REGISTRAR VENTA</h2>

            <?php echo isset($mensaje_html)? $mensaje_html : ''; ?>

            <!-- form Cliente -->
            <form action="insertar_venta.php" method="post" class="container_form_venta" id="formCliente">

                <button class="Buscar_Cliente" type="button">
                    <i class="fa-solid fa-user"></i>&ensp;
                    BUSCAR CLIENTE
                </button>

                <div class="apartado_cliente">
                    <label for="" class="container_label ocultar">ID VENTA:</label>
                    <input name="id_venta" value="<?php echo obtenerIdVentaActual() ?>" type="text" class="container_input ocultar" id="id_venta">

                    <label for="" class="container_label ocultar">ID CLIENTE:</label>
                    <input name="id_cliente" type="text" class="container_input ocultar" id="id_cliente">

                    <div class="entrada_input">
                        <label for="" class="container_label_venta">NOMBRE DEL CLIENTE:</label>
                        <input name="nom_cliente" type="text" class="container_input_venta" id="nom_cliente" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">
                    </div>

                    <div class="entrada_input">
                        <label for="" class="container_label_venta">APELLIDO DEL CLIENTE:</label>
                        <input name="apell_cliente" type="text" class="container_input_venta" id="apell_cliente" oninput="limitarCaracteres30(this); capitalizarPrimeraLetra(this)">
                    </div>

                    <div class="entrada_input">
                        <label for="" class="container_label_venta">DNI:</label>
                        <input name="dni" type="text" class="container_input_venta" id="dni" oninput="limitarCaracteres8(this)" onkeydown="return validarNumero(event)">
                    </div>

                    <div class="entrada_input">
                        <label for="" class="container_label ocultar">ID USUARIO:</label>
                        <input name="id_usuario" type="text" class="container_input ocultar" value="<?php echo $_SESSION['id_user'] ?>">
                    </div>

                    <div class="entrada_input">
                        <label for="" class="container_label ocultar">USUARIO:</label>
                        <input name="usuario" type="text" class="container_input ocultar" value="<?php echo $_SESSION['user'] ?>">
                    </div>

                    <div class="entrada_input">
                        <button class="borrarCliente" type="button">
                            <i class="fa-solid fa-eraser"></i></i>&ensp;Limpiar
                        </button>
                    </div>
                </div>

                <div class="operaciones">
                    <div class="entrada_input">
                        <label for="" class="container_label_venta">SUBTOTAL:</label>
                        <input name="subtotal" type="text" class="container_input_venta bloqueado" id="subtotal" readonly>
                    </div>

                    <div class="entrada_input">
                        <label for="" class="container_label_venta">PAGO:</label>
                        <input name="pago" type="text" class="container_input_venta" id="pago" onkeydown="return validarNumero(event)" oninput="limitarCaracteres6(this)" placeholder="0">
                    </div>

                    <div class="entrada_input">
                        <label for="" class="container_label_venta">VUELTO:</label>
                        <input name="vuelto" type="text" class="container_input_venta bloqueado" id="vuelto" readonly>
                    </div>

                    <div>
                    <div class="entrada_input">
                        <button class="container_submit" type="submit">
                            <i class="fa-solid fa-plus"></i>&ensp;Generar Venta
                        </button>
                    </div>

                    <div class="entrada_input">
                        <a class="generarBoleta" href="generar-pdf.php" type="button">
                            <i class="fa-solid fa-sheet-plastic"></i>&ensp;Boleta de la venta realizada
                        </a>
                    </div>
                </div>

                    
                    <script>
                        $('.generarBoleta').click(function (e) {
                            e.preventDefault();

                            // Realiza una petición AJAX para verificar si hay ventas en la base de datos
                            $.ajax({
                                url: 'verificar_ventas.php', // Ruta a tu archivo PHP para la verificación
                                type: 'GET',
                                dataType: 'json',
                                success: function (data) {
                                    if (data.hayVentas) {
                                        // Si hay ventas, redirige al enlace de generación de boleta
                                        window.location.href = 'generar-pdf.php';
                                    } else {
                                        // Si no hay ventas, muestra un mensaje con SweetAlert2
                                        Swal.fire({
                                            title: 'Sin ventas',
                                            text: 'No hay ventas para generar una boleta.',
                                            icon: 'info',
                                        });
                                    }
                                },
                                error: function () {
                                    // En caso de error en la petición AJAX, muestra un mensaje de error
                                    Swal.fire({
                                        title: 'Error',
                                        text: 'Hubo un error al verificar las ventas.',
                                        icon: 'error',
                                    });
                                }
                            });
                        });
                    </script>
                </div>
            </form>

            <!-- Modal Cliente -->
            <dialog class="container-add modal_cliente">
                <h1 class="titulo">BUSCAR CLIENTE</h1>

                <div class="search-container">
                    <div class="lupa">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <input type="text" placeholder="Buscar por nombre o apellido" id="search_clientes" name="search_clientes" oninput="buscarClientes()">
                </div>
                <div id="resultado-busqueda_cliente" class="container_read">
                    <script>
                        function buscarClientes() {
                            var query = $('#search_clientes').val();

                            $.ajax({
                                url: 'buscar_clientes.php',
                                method: 'GET',
                                data: { query: query },
                                dataType: 'json',
                                success: function(data) {
                                    mostrarResultadosClientes(data);
                                },
                                error: function(error) {
                                    console.error('Error al buscar clientes:', error);
                                }
                            });
                        }

                        function mostrarResultadosClientes(clientes) {
                            var resultadoContainer = $('#resultado-busqueda_cliente');
                            resultadoContainer.empty();

                            if (clientes.length > 0) {
                                var headerRow = '<div class="container-table-cliente">';
                                headerRow += '<div class="table_header">#</div>';
                                headerRow += '<div class="table_header">Dni</div>';
                                headerRow += '<div class="table_header">Nombres</div>';
                                headerRow += '<div class="table_header">Apellidos</div>';
                                headerRow += '<div class="table_header">Agregar</div>';
                                headerRow += '</div>';
                                resultadoContainer.append(headerRow);

                                clientes.forEach(function(cliente) {
                                    var row = '<div class="container-table-cliente datos">';
                                    row += '<div class="table-item">' + cliente.id_cliente + '</div>';
                                    row += '<div class="table-item">' + cliente.Dni + '</div>';
                                    row += '<div class="table-item">' + cliente.nombre_cliente + '</div>';
                                    row += '<div class="table-item">' + cliente.apellido_cliente + '</div>';
                                    row += '<div class="table-item">';
                                    row += '<a class="table_item_link agregar" href="javascript:void(0);" onclick="seleccionarCliente(\'' + cliente.id_cliente + '\', \'' + cliente.nombre_cliente + '\', \'' + cliente.apellido_cliente + '\', \'' + cliente.Dni + '\')">';
                                    row += '<i class="fa-solid fa-square-plus" style="color: #60d600;"></i>';
                                    row += '</a>';
                                    row += '</div>';
                                    row += '</div>';
                                    resultadoContainer.append(row);
                                });
                            } else {
                                resultadoContainer.append('<p>No se encontraron resultados.</p>');
                            }
                        }

                        function seleccionarCliente(id, nombre, apellido, dni) {
                            // Colocar el id del cliente seleccionado en el input "cliente"
                            $('#id_cliente').val(id);
                            // Colocar el nombre del cliente seleccionado en el input "cliente"
                            $('#nom_cliente').val(nombre);
                            // Colocar el apellido del cliente seleccionado en el input "cliente"
                            $('#apell_cliente').val(apellido);
                            // Colocar el DNI del cliente seleccionado en el input "dni"
                            $('#dni').val(dni);
                            // Cerrar el modal
                            modal_cliente.close();
                        }
                    </script>
                </div>
                <div class="modal_botones">
                    <button class="boton_cerrar_cliente" type="button">Cerrar</button>
                </div>
            </dialog>

            <div open class="container-venta">

                <!-- form Producto -->
                <form method="post" id="container_form_venta" action="insertar_detalle.php">

                    <button class="Buscar_Producto" type="button">
                        <i class="fa-solid fa-hat-cowboy"></i>&ensp;BUSCAR PRODUCTO
                    </button>

                    <div class="apartado_producto">
                        <label for="" class="container_label ocultar">ID DETALLE:</label>
                        <input name="id_detalle" type="text" class="container_input ocultar">

                        <label for="" class="container_label ocultar">ID PRODUCTO:</label>
                        <input name="id_producto" type="text" class="container_input ocultar" id="id_producto">

                        <label for="" class="container_label ocultar">ID VENTA:</label>
                        <input name="id_venta" value="<?php echo obtenerIdVentaActual() ?>" type="text" class="container_input ocultar" id="id_venta">

                        <div class="entrada_input">
                            <label for="" class="container_label_venta">PRODUCTO:</label>
                            <input name="producto" type="hiden" class="container_input_venta bloqueado" id="producto" readonly>
                        </div>

                        <div class="entrada_input">
                            <label for="" class="container_label_venta">DESCRIPCIÓN:</label>
                            <input name="descripcion" type="text" class="container_input_venta bloqueado" id="descripcion" readonly>
                        </div>
                        
                        <div class="entrada_input">
                            <label for="" class="container_label_venta">STOCK:</label>
                            <input name="stock" type="number" class="container_input_venta bloqueado" id="stock" readonly>
                        </div>

                        <div class="entrada_input">
                            <label for="" class="container_label_venta">PRECIO:</label>
                            <input name="precio" type="text" class="container_input_venta" id="precio" oninput="actualizarImporte(); limitarCaracteres6(this)" onkeydown="return validarNumero(event)">
                        </div>

                        <div class="entrada_input">
                            <label for="" class="container_label_venta">CANTIDAD:</label>
                            <input name="cantidad" placeholder="0" type="number" class="container_input_venta" id="cantidad" oninput="actualizarImporte(); limitarCaracteres6(this)">
                        </div>

                        <div class="entrada_input">
                            <label for="" class="container_label_venta">IMPORTE:</label>
                            <input name="importe" type="number" class="container_input_venta bloqueado" id="importe" readonly>
                        </div>
                        <div></div>
                        <div class="entrada_input">
                            <button class="borrarProducto" type="button">
                                <i class="fa-solid fa-eraser"></i></i></i>&ensp;Limpiar
                            </button>
                        </div>
                        <div class="entrada_input">
                            <button class="container_submit" type="submit">
                                <i class="fa-solid fa-plus"></i>&ensp;Agregar Producto
                            </button>
                        </div>
                    </div>
                    <script src="../js/validaciones.js"></script>
                </form>
                
                <!-- Modal Producto -->
                <dialog class="container-add modal_producto">
                    <h1 class="titulo">BUSCAR PRODUCTOS</h1>

                    <div class="search-container">
                        <div class="lupa">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <input type="text" placeholder="Buscar por código, nombre o descripción" id="search_productos" name="search_productos" oninput="buscarProductos()">
                    </div>
                    <div id="resultado-busqueda_producto" class="container_read">
                        <script>
                            function buscarProductos() {
                                var query = $('#search_productos').val();

                                $.ajax({
                                    url: 'buscar_productos.php',
                                    method: 'GET',
                                    data: { query: query },
                                    dataType: 'json',
                                    success: function(data) {
                                        mostrarResultadosProductos(data);
                                    },
                                    error: function(error) {
                                        console.error('Error al buscar productos:', error);
                                    }
                                });
                            }

                            function mostrarResultadosProductos(productos) {
                                var resultadoContainer = $('#resultado-busqueda_producto');
                                resultadoContainer.empty();

                                if (productos.length > 0) {
                                    var headerRow = '<div class="container-table_producto">';
                                            headerRow += '<div class="table_header">Código</div>';
                                            headerRow += '<div class="table_header">Nombre</div>';
                                            headerRow += '<div class="table_header">Descripción</div>';
                                            headerRow += '<div class="table_header">Agregar</div>';
                                    headerRow += '</div>';
                                    resultadoContainer.append(headerRow);

                                    productos.forEach(function(producto) {
                                        var row = '<div class="container-table_producto">';
                                                row += '<div class="table-item">' + producto.codigo_producto + '</div>';
                                                row += '<div class="table-item">' + producto.nombre_producto + '</div>';
                                                row += '<div class="table-item">' + producto.descripcion + '</div>';
                                                row += '<div class="table-item">';
                                                    row += '<a class="table_item_link agregar" href="javascript:void(0);" onclick="seleccionarProducto(\'' + producto.id_producto + '\',\'' + producto.nombre_producto + '\', \'' + producto.descripcion + '\', \'' + producto.stock + '\', \'' + producto.precio_venta + '\')">';
                                                    row += '<i class="fa-solid fa-square-plus" style="color: #60d600;"></i>';
                                                    row += '</a>';
                                                row += '</div>';
                                        row += '</div>';
                                        resultadoContainer.append(row);
                                    });
                                } else {
                                    resultadoContainer.append('<p>No se encontraron resultados.</p>');
                                }
                            }

                            function seleccionarProducto(id, nombre, descripcion, stock, precio) {
                                // Colocar el nombre del producto seleccionado en el input "cliente"
                                $('#id_producto').val(id);
                                // Colocar el nombre del producto seleccionado en el input "cliente"
                                $('#producto').val(nombre);
                                // Colocar el descripcion del producto seleccionado en el input "dni"
                                $('#descripcion').val(descripcion);
                                // Colocar el stock del producto seleccionado en el input "dni"
                                $('#stock').val(stock);
                                // Colocar el precio del producto seleccionado en el input "dni"
                                $('#precio').val(precio);

                                // Cerrar el modal
                                modal_producto.close();
                            }
                        </script>
                    </div>
                    <div class="modal_botones">
                        <button class="boton_cerrar_producto" type="button">Cerrar</button>
                    </div>
                </dialog>
            </div>

            <div class="container_read">
                <table id="container-table">
                    <tr>
                        <th class="table_header">
                            #
                        </th>
                        <th class="table_header">
                            Producto
                        </th>
                        <th class="table_header">
                            Descripción
                        </th>
                        <th class="table_header">
                            Stock
                        </th>
                        <th class="table_header">
                            Precio
                        </th>
                        <th class="table_header">
                            Cantidad
                        </th>
                        <th class="table_header">
                            Importe
                        </th>
                        <th class="table_header">
                            Opciones
                        </th>       
                    </tr>
                </table>
                <script>
                    var id = 1; // Variable global para el id
                    var subtotal = 0; // Variable para mantener la suma de importes

                    const form = document.getElementById("container_form_venta");

                    form.addEventListener("submit", function (event) {
                        event.preventDefault();
                        if (validarCampos()) {
                            let datosFormulario = new FormData(form);
                            let nombreProducto = datosFormulario.get("producto");

                            fetch('insertar_detalle.php', {
                                method: 'POST',
                                body: datosFormulario
                            })
                            .then(response => response.json())
                            .then(data => {
                                // Manejar la respuesta del servidor si es necesario
                                console.log(data);
                            })
                            .catch(error => {
                                console.error('Error al enviar los datos:', error);
                            });

                            // Verificar si ya existe una fila con el mismo nombre en la tabla
                            let tablaRef = document.getElementById("container-table");
                            let filaExistente = null;

                            for (let i = 1; i < tablaRef.rows.length; i++) {
                                if (tablaRef.rows[i].cells[1].textContent === nombreProducto) {
                                    filaExistente = tablaRef.rows[i];
                                    break;
                                }
                            }

                            if (filaExistente) {
                                // Actualizar fila existente
                                actualizarFilaExistente(filaExistente, datosFormulario);
                            } else {
                                // Insertar nueva fila
                                insertarFilas(datosFormulario);
                            }

                            // Recalcular el subtotal sumando todos los importes de la tabla
                            subtotal = calcularSubtotal();

                            // Actualizar el input de subtotal
                            document.getElementById("subtotal").value = subtotal.toFixed(2);

                            // Puedes resetear el formulario después de insertar o actualizar la fila
                            form.reset();
                        }
                    });

                        // Función para validar campos antes de enviar el formulario
                    function validarCampos() {
                        // Agrega aquí la lógica para validar tus campos

                        let camposValidos = true;

                        // Ejemplo de validación: Verificar si el campo "producto" está vacío
                        if (document.getElementById('producto').value.trim() === '') {
                            camposValidos = false;
                            mostrarAlerta('El campo "Producto" es obligatorio.');
                        }

                        let cantidad = parseInt(document.getElementById('cantidad').value);
                        let stock = parseInt(document.getElementById('stock').value);

                        if (cantidad <= 0 || isNaN(cantidad)) {
                            camposValidos = false;
                            mostrarAlerta('La cantidad debe ser mayor que cero.');
                        } else if (cantidad > stock) {
                            camposValidos = false;
                            mostrarAlerta('La cantidad ingresada es mayor que el stock disponible.');
                        }

                        return camposValidos;
                    }

                    // Función para mostrar alerta con SweetAlert2
                    function mostrarAlerta(mensaje) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: mensaje,
                        });
                    }

                    function actualizarFilaExistente(filaExistente, datosFormulario) {
                        let cantidadActual = parseInt(filaExistente.cells[5].textContent);
                        let importeActual = parseFloat(filaExistente.cells[6].textContent);

                        let nuevaCantidad = cantidadActual + parseInt(datosFormulario.get("cantidad"));
                        let nuevoImporte = importeActual + parseFloat(datosFormulario.get("importe"));

                        // Actualizar celdas de cantidad e importe
                        filaExistente.cells[5].textContent = nuevaCantidad;
                        filaExistente.cells[6].textContent = nuevoImporte;

                        // Puedes agregar más lógica de actualización según sea necesario
                    }

                    function insertarFilas(datosFormulario) {
                        let tablaRef = document.getElementById("container-table");
                        let nuevaFilaRef = tablaRef.insertRow(-1);

                        let newTypeCellRef = nuevaFilaRef.insertCell(0);
                        newTypeCellRef.textContent = id; // Utiliza la variable global para el id
                        id++; // Incrementa la variable global

                        newTypeCellRef = nuevaFilaRef.insertCell(1);
                        newTypeCellRef.textContent = datosFormulario.get("producto");

                        newTypeCellRef = nuevaFilaRef.insertCell(2);
                        newTypeCellRef.textContent = datosFormulario.get("descripcion");

                        newTypeCellRef = nuevaFilaRef.insertCell(3);
                        newTypeCellRef.textContent = datosFormulario.get("stock");

                        newTypeCellRef = nuevaFilaRef.insertCell(4);
                        newTypeCellRef.textContent = datosFormulario.get("precio");

                        newTypeCellRef = nuevaFilaRef.insertCell(5);
                        newTypeCellRef.textContent = datosFormulario.get("cantidad");

                        newTypeCellRef = nuevaFilaRef.insertCell(6);
                        newTypeCellRef.textContent = datosFormulario.get("importe");

                        newTypeCellRef = nuevaFilaRef.insertCell(7);
                        let botonEliminar = document.createElement("button");
                        botonEliminar.textContent = "ELIMINAR";
                        botonEliminar.className = "boton_eliminar_producto";
                        botonEliminar.addEventListener("click", function () {
                            eliminarFila(nuevaFilaRef);
                        });
                        newTypeCellRef.appendChild(botonEliminar);

                    }

                    function calcularSubtotal() {
                        let tablaRef = document.getElementById("container-table");
                        let total = 0;

                        for (let i = 1; i < tablaRef.rows.length; i++) {
                            let importe = parseFloat(tablaRef.rows[i].cells[6].textContent);
                            total += importe;
                        }

                        return total;
                    }

                    function eliminarFila(fila) {
                        let tablaRef = document.getElementById("container-table");
                        tablaRef.deleteRow(fila.rowIndex);

                        // Recalcular el subtotal después de eliminar la fila
                        subtotal = calcularSubtotal();
                        document.getElementById("subtotal").value = subtotal.toFixed(2);

                        // Actualizar las IDs de las filas
                        actualizarIdsFilas();
                    }

                    function actualizarIdsFilas() {
                        let tablaRef = document.getElementById("container-table");

                        for (let i = 1; i < tablaRef.rows.length; i++) {
                            tablaRef.rows[i].cells[0].textContent = i;
                        }
                    }

                    document.addEventListener("DOMContentLoaded", function () {
                        const form = document.getElementById("container_form_venta");
                        const limpiarBoton = document.querySelector(".borrarProducto");
                        limpiarBoton.addEventListener("click", function () {
                            form.reset();
                        });
                    });
                </script>
            </div>

        </article>

        <script>

            //Eventos para la modal
            const Buscar_Cliente = document.querySelector(".Buscar_Cliente");
            const boton_cerrar_cliente = document.querySelector(".boton_cerrar_cliente");
            const modal_cliente = document.querySelector(".modal_cliente");

            Buscar_Cliente.addEventListener(
                "click",()=>{
                    modal_cliente.showModal();
                }
            )

            boton_cerrar_cliente.addEventListener(
                "click",()=>{
                    modal_cliente.close();
                }
            )
            
            //Eventos para la modal
            const Buscar_Producto = document.querySelector(".Buscar_Producto");
            const boton_cerrar_producto = document.querySelector(".boton_cerrar_producto");
            const modal_producto = document.querySelector(".modal_producto");

            Buscar_Producto.addEventListener(
                "click",()=>{
                    modal_producto.showModal();
                }
            )

            boton_cerrar_producto.addEventListener(
                "click",()=>{
                    modal_producto.close();
                }
            )

            function actualizarImporte() {
                // Obtener los valores de los campos "precio" y "cantidad"
                var precio = document.getElementById('precio').value;
                var cantidad = document.getElementById('cantidad').value;
                let cantidadInput = document.getElementById('cantidad');
                // Verificar si la cantidad es menor que cero y establecerla a cero si es necesario
                if (cantidad < 0 || isNaN(cantidad)) {
                    cantidadInput.value = 0;
                    cantidad = 0;
                }

                // Calcular el importe multiplicando el precio por la cantidad
                var importe = precio * cantidad;

                // Actualizar el valor del campo "importe"
                document.getElementById('importe').value = importe;
            }

            const subtotalInput = document.getElementById('subtotal');
            const pagoInput = document.getElementById('pago');
            const vueltoInput = document.getElementById('vuelto');

            // Manejar el evento de cambio en el campo de pago
            pagoInput.addEventListener('input', function () {
                // Obtener valores de los campos
                const subtotal = parseFloat(subtotalInput.value);
                const pago = parseFloat(pagoInput.value);

                // Calcular el vuelto
                const vuelto = isNaN(pago) ? 0 : Math.max(0, pago - subtotal);

                // Actualizar el campo de vuelto
                vueltoInput.value = vuelto.toFixed(2);
            });

            //SECCIÓN DE FUNCIONES PARA EL CLIENTE
            
            document.addEventListener("DOMContentLoaded", function () {
                const form = document.querySelector(".container_form_venta");

                form.addEventListener("submit", function (event) {
                    if (!validarFormulario()) {
                        event.preventDefault(); // Evita que el formulario se envíe si no pasa la validación
                    }
                    
                });

                function validarFormulario() {
                    // Agrega aquí la lógica para validar tus campos
                    // Por ejemplo, puedes verificar que los campos obligatorios no estén vacíos

                    let camposValidos = true;
                    const subtotal = parseFloat(subtotalInput.value);
                    const pago = parseFloat(pagoInput.value);
                    
                    // Ejemplo de validación: Verificar si el campo "producto" está vacío
                    if (document.getElementById('nom_cliente').value.trim() === '') {
                        camposValidos = false;
                        mostrarAlerta('Por favor seleccione un cliente.');
                    }

                    if (document.getElementById('subtotal').value.trim() === '') {
                        camposValidos = false;
                        mostrarAlerta('El campo "subtotal" es obligatorio.');
                    }

                    if (pago < subtotal || isNaN(pago)) {
                        camposValidos = false;
                        mostrarAlerta('Rellene el pago con una cantidad mayor al subtotal.');
                    }

                    return camposValidos;
                }

                function mostrarAlerta(mensaje) {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: mensaje,
                    });
                }
            });

            document.addEventListener("DOMContentLoaded", function () {
                const formCliente = document.getElementById("formCliente");
                const limpiarBoton = document.querySelector(".borrarCliente");

                limpiarBoton.addEventListener("click", function () {
                    // Obtener los campos a excluir del reset
                    const camposExcluidos = ["subtotal", "pago", "vuelto"];

                    // Recorrer todos los elementos del formulario
                    Array.from(formCliente.elements).forEach(function (elemento) {
                        // Verificar si el elemento no está en la lista de campos excluidos
                        if (!camposExcluidos.includes(elemento.name)) {
                            // Limpiar el valor del campo
                            elemento.value = "";
                        }
                    });
                });
            });
        </script>
    </section>
    <script src="../js/codigo.js"></script>
</body>
</html>