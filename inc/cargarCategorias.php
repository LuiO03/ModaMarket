<?php
    // Consulta para obtener las categorías
    $consultaCategorias = "SELECT id_categoria, nombre_categoria FROM categoria";
    $result = $conexion->query($consultaCategorias);

    // Mostrar las opciones del combobox
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . $row['nombre_categoria'] . "'>" . $row['nombre_categoria'] . "</option>";
    }
?>