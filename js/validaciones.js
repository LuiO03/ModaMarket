

function validarNumero(event) {
    // Obtiene el código de la tecla presionada
    var keyCode = event.which || event.keyCode;

    // Permite solo números, el punto decimal y las teclas de navegación
    if ((keyCode >= 48 && keyCode <= 57) ||  // Números
        (keyCode >= 96 && keyCode <= 105) || // Teclado numérico
        keyCode == 8 ||                      // Retroceso
        keyCode == 9 ||                      // Tabulador
        keyCode == 37 ||                     // Flecha izquierda
        keyCode == 39 ||                     // Flecha derecha
        keyCode == 46 ||                     // Suprimir
        keyCode == 190) {                    // Punto decimal
        return true;
    } else {
        // Si no es un carácter permitido, evita la entrada
        event.preventDefault();
        return false;
    }
}


//Restricción para limitar el numero de carateres a 6
function limitarCaracteres6(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si la longitud supera los 6 caracteres
    if (inputValue.length > 6) {
        // Limitar a 6 caracteres
        input.value = inputValue.slice(0, 6);
    }
}

//Restricción para limitar el numero de carateres a 8
function limitarCaracteres8(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si la longitud supera los 8 caracteres
    if (inputValue.length > 8) {
        // Limitar a 8 caracteres
        input.value = inputValue.slice(0, 8);
    }
}

//Restricción para limitar el numero de carateres a 9
function limitarCaracteres9(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si la longitud supera los 9 caracteres
    if (inputValue.length > 9) {
        // Limitar a 9 caracteres
        input.value = inputValue.slice(0, 9);
    }
}

//Restricción para limitar el numero de carateres a 11
function limitarCaracteres11(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si la longitud supera los 11 caracteres
    if (inputValue.length > 11) {
        // Limitar a 11 caracteres
        input.value = inputValue.slice(0, 11);
    }
}

//Restricción para limitar el numero de carateres a 15
function limitarCaracteres15(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si la longitud supera los 15 caracteres
    if (inputValue.length > 15) {
        // Limitar a 15 caracteres
        input.value = inputValue.slice(0, 15);
    }
}

//Restricción para limitar el numero de carateres a 30
function limitarCaracteres30(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si la longitud supera los 30 caracteres
    if (inputValue.length > 30) {
        // Limitar a 30 caracteres
        input.value = inputValue.slice(0, 30);
    }
}

//Restricción para limitar el numero de carateres a 45
function limitarCaracteres45(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si la longitud supera los 45 caracteres
    if (inputValue.length > 45) {
        // Limitar a 45 caracteres
        input.value = inputValue.slice(0, 45);
    }
}

//Todo es mayúscula
function convertirMayuscula(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Convertir todo el texto a mayúsculas
    var resultado = inputValue.toUpperCase();

    // Establecer el valor modificado de vuelta al input
    input.value = resultado;
}


//La primera palabra empieza con Mayuscula
function convertirMayusculaMinuscula(input) {
    // Obtener el valor del input
    var inputValue = input.value;

    // Verificar si hay al menos una letra
    if (inputValue.length > 0) {
        // Convertir la primera letra a mayúscula y el resto a minúsculas
        var resultado = inputValue.charAt(0).toUpperCase() + inputValue.slice(1).toLowerCase();

        // Establecer el valor modificado de vuelta al input
        input.value = resultado;
    }
}

//Cada palabra empieza con Mayuscula
function capitalizarPrimeraLetra(input) {
    // Obtén el valor del input
    let inputValue = input.value;

    // Divide la cadena en palabras
    let palabras = inputValue.split(' ');

    // Capitaliza la primera letra de cada palabra
    let palabrasCapitalizadas = palabras.map(function(palabra) {
        return palabra.charAt(0).toUpperCase() + palabra.slice(1).toLowerCase();
    });

    // Une las palabras capitalizadas de nuevo en una cadena
    let resultado = palabrasCapitalizadas.join(' ');

    // Establece el nuevo valor en el input
    input.value = resultado;
}//Se usa cponiendo (oninput="capitalizarPrimeraLetra(this)")
