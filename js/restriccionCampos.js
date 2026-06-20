
function limpiarFormulario() {
    // Obtén todos los elementos de entrada dentro del formulario
    var elementosInput = document.getElementById('form').getElementsByTagName('input');

    // Recorre los elementos y establece su valor en vacío
    for (var i = 0; i < elementosInput.length; i++) {
        elementosInput[i].value = '';
    }
    
    // Desactiva el botón enviar
    document.getElementById('boton_enviar').setAttribute('disabled', 'disabled');
    
    // Selecciona el primer índice del elemento <select> 'selectProveedor'
    document.getElementById('selectProveedor').selectedIndex = 0;
    document.getElementById('selectCategoria').selectedIndex = 0;
}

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

function validarFormulario() {
    var nombreCategoria = document.getElementById('form').nombre_categoria.value.trim();
    var ubicacion = document.getElementById('form').ubicacion.value.trim();
    var botonEnviar = document.getElementById('boton_enviar');

    if (nombreCategoria !== '' && ubicacion !== '') {
        // Si ambos campos están llenos, habilita el botón "Guardar"
        botonEnviar.removeAttribute('disabled');
    } else {
        // Si algún campo está vacío, deshabilita el botón "Guardar"
        botonEnviar.setAttribute('disabled', 'disabled');
    }
}

function validarFormularioCli() {
    var dni = document.getElementById('form').Dni.value.trim();
    var nombre = document.getElementById('form').nombre_cliente.value.trim();
    var apellido = document.getElementById('form').apellido_cliente.value.trim();
    var telefono = document.getElementById('form').telefono_cliente.value.trim();
    var direccion = document.getElementById('form').direccion_cliente.value.trim();
    var botonEnviar = document.getElementById('boton_enviar');

    if (dni !== '' && nombre !== '' && apellido !== '' && telefono !== '' && direccion !== '') {
        // Si todos los campos están llenos, habilita el botón "Guardar"
        botonEnviar.removeAttribute('disabled');
    } else {
        // Si algún campo está vacío, deshabilita el botón "Guardar"
        botonEnviar.setAttribute('disabled', 'disabled');
    }
}

function validarFormularioProv() {
    var ruc = document.getElementById('form').ruc.value.trim();
    var nombre = document.getElementById('form').nombre_proveedor.value.trim();
    var telefono = document.getElementById('form').telefono_proveedor.value.trim();
    var direccion = document.getElementById('form').direccion_proveedor.value.trim();
    var razon = document.getElementById('form').razon_proveedor.value.trim();
    var botonEnviar = document.getElementById('boton_enviar');

    if (ruc !== '' && nombre !== '' && telefono !== '' && direccion !== '' && razon !== '') {
        // Si todos los campos están llenos, habilita el botón "Guardar"
        botonEnviar.removeAttribute('disabled');
    } else {
        // Si algún campo está vacío, deshabilita el botón "Guardar"
        botonEnviar.setAttribute('disabled', 'disabled');
    }
}

function validarFormularioUser() {
    var nombres = document.getElementById('form').nombre_usuario.value.trim();
    var apellidos = document.getElementById('form').apellido_usuario.value.trim();
    var usuario = document.getElementById('form').apodo_usuario.value.trim();
    var clave = document.getElementById('form').clave.value.trim();
    var botonEnviar = document.getElementById('boton_enviar');

    if (nombres !== '' && apellidos !== '' && usuario !== '' && clave !== '') {
        // Si todos los campos están llenos, habilita el botón "Guardar"
        botonEnviar.removeAttribute('disabled');
    } else {
        // Si algún campo está vacío, deshabilita el botón "Guardar"
        botonEnviar.setAttribute('disabled', 'disabled');
    }
}

function validarFormularioProd() {
    var codigo = document.getElementById('form').codigo_producto.value.trim();
    var nombre = document.getElementById('form').nombre_producto.value.trim();
    var descripcion = document.getElementById('form').descripcion.value.trim();
    var proveedor = document.getElementById('form').proveedor.value.trim();
    var categoria = document.getElementById('form').categoria.value.trim();
    var stock = document.getElementById('form').stock.value.trim();
    var precioCompra = document.getElementById('form').precio_compra.value.trim();
    var precioVenta = document.getElementById('form').precio_venta.value.trim();
    var botonEnviar = document.getElementById('boton_enviar');

    if (codigo !== '' && nombre !== '' && descripcion !== '' && proveedor !== 'Seleccionar' && categoria !== 'Seleccionar' && stock !== '' && precioCompra !== '' && precioVenta !== '') {
        // Si todos los campos están llenos, habilita el botón "Guardar"
        botonEnviar.removeAttribute('disabled');
    } else {
        // Si algún campo está vacío, deshabilita el botón "Guardar"
        botonEnviar.setAttribute('disabled', 'disabled');
    }
}