<?php
    // Consulta para obtener las categorías
    $consultaProveedores = "SELECT id_proveedor, nombre_proveedor FROM proveedor";
    $resultado = $conexion->query($consultaProveedores);

    // Mostrar las opciones del combobox
    while ($row = $resultado->fetch_assoc()) {
        echo "<option value='" . $row['nombre_proveedor'] . "'>" . $row['nombre_proveedor'] . "</option>";
    }
?>