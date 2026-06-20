

// Función para ocultar el mensaje después de 1 segundo
setTimeout(function() {
    var mensaje = document.getElementById('mensaje');
    if (mensaje) {
        mensaje.style.display = 'none';
    }
}, 1000); // 1000 milisegundos = 1 segundo

function mostrarConfirmacionEliminarProv(idRegistroPro) {
    $.ajax({
        url: 'verificar_relacion_productos.php',
        method: 'GET',
        data: { id: idRegistroPro },
        dataType: 'json',
        success: function(data) {
            if (data.tieneProductos) {
                // Notificar al usuario que no se puede eliminar la categoría
                Swal.fire({
                    icon: 'error',
                    title: 'No se puede eliminar',
                    text: 'El proveedor tiene productos relacionados.',
                });
            } else {
                // Si no hay productos relacionados, mostrar confirmación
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
                        window.location.href = 'procesar_eliminar.php?id=' + idRegistroPro;
                    }
                });
            }
        },
        error: function(error) {
            console.error('Error al verificar la relación de productos:', error);
        }
    });
}

function mostrarConfirmacionEliminarCat(idRegistroCat) {
    $.ajax({
        url: 'verificar_relacion_productos.php',
        method: 'GET',
        data: { id: idRegistroCat },
        dataType: 'json',
        success: function(data) {
            if (data.tieneProductos) {
                // Notificar al usuario que no se puede eliminar la categoría
                Swal.fire({
                    icon: 'error',
                    title: 'No se puede eliminar',
                    text: 'La categoría tiene productos relacionados.',
                });
            } else {
                // Si no hay productos relacionados, mostrar confirmación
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
                        window.location.href = 'procesar_eliminar.php?id=' + idRegistroCat;
                    }
                });
            }
        },
        error: function(error) {
            console.error('Error al verificar la relación de productos:', error);
        }
    });
}

document.querySelector(".menu_btn").addEventListener("click", () => {
    document.querySelector(".menu-lateral").classList.toggle("show");
});
