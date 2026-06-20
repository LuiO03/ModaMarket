<?php
    include("../inc/conexion.php");
    $id=$_GET["id"];
    $articulos = "SELECT * FROM producto WHERE id_producto='$id'";

    // Obtener la lista de proveedores
    $queryProveedores = "SELECT id_proveedor, nombre_proveedor FROM proveedor";
    $resultProveedores = mysqli_query($conexion, $queryProveedores);
    $proveedores = mysqli_fetch_all($resultProveedores, MYSQLI_ASSOC);

    // Obtener la lista de categorías
    $queryCategorias = "SELECT id_categoria, nombre_categoria FROM categoria";
    $resultCategorias = mysqli_query($conexion, $queryCategorias);
    $categorias = mysqli_fetch_all($resultCategorias, MYSQLI_ASSOC);

    
    include("../inc/session.php");
?>

    <?php
        require('../layout/header.php');
    ?>
        <ul>
            <li><b>ACTUALIZAR REGISTRO DE PRODUCTOS</b></a>
        </ul>
    <?php
        require('../layout/barra_lateral.php');
    ?>
        <div class="contenido">

            <h1 class="conteiner_title">EDITAR PRODUCTO</h1>
            <form class="form_actualizar" action="procesar_actualizar.php" method="post">
                
                <?php echo isset($mensaje_html) ? $mensaje_html : ''; ?>
                
                <?php
                //Creamos la variable resultado
                $resultado=mysqli_query($conexion, $articulos);
                while ($row=mysqli_fetch_assoc($resultado)){?>
                
                <input type="hidden" class="table_input" value="<?php echo $row["id_producto"]?>" name="id">

                <div class="atributo">Código:</div>
                <input type="text" class="container_input" value="<?php echo $row["codigo_producto"]?>" name="codigo" oninput="limitarCaracteres6(this); convertirMayuscula(this)">

                <div class="atributo">Nombre:</div>
                <input type="text" class="container_input" value="<?php echo $row["nombre_producto"]?>" name="nombre" oninput="limitarCaracteres30(this); convertirMayusculaMinuscula(this)">

                <div class="atributo">Descripción:</div>
                <input type="text" class="container_input" value="<?php echo $row["descripcion"]?>" name="descripcion" oninput="limitarCaracteres45(this); convertirMayusculaMinuscula(this)">

                <div class="atributo">Proveedor</div>
                <select name="proveedor" class="container_input" id="selectProveedor">
                    <?php
                    foreach ($proveedores as $proveedor) {
                        echo '<option value="' . $proveedor["nombre_proveedor"] . '"';
                        if ($row["proveedor"] == $proveedor["nombre_proveedor"]) {
                            echo ' selected';
                        }
                        echo '>' . $proveedor["nombre_proveedor"] . '</option>';
                    }
                    ?>
                </select>

                <div class="atributo">Categoría</div>
                <select name="categoria" class="container_input" id="selectCategoria">
                    <?php
                    foreach ($categorias as $categoria) {
                        echo '<option value="' . $categoria["nombre_categoria"] . '"';
                        if ($row["categoria"] == $categoria["nombre_categoria"]) {
                            echo ' selected';
                            // Muestra el id_categoria como valor del input
                            echo ' data-id="' . $categoria["id_categoria"] . '"';
                        }
                        echo '>' . $categoria["nombre_categoria"] . '</option>';
                    }
                    ?>
                </select>

                <div class="atributo">Stock:</div>
                <input type="number" class="container_input" value="<?php echo $row["stock"]?>" name="stock" oninput="limitarCaracteres6(this)">

                <div class="atributo">P. Compra:</div>
                <input type="text" class="container_input" value="<?php echo $row["precio_compra"]?>" name="precio_compra" oninput="limitarCaracteres6(this)" onkeydown="return validarNumero(event)">

                <div class="atributo">P. Venta:</div>
                <input type="text" class="container_input" value="<?php echo $row["precio_venta"]?>" name="precio_venta" oninput="limitarCaracteres6(this)" onkeydown="return validarNumero(event)">

                <div class="container_label ocultar">Id_Proveedor:</div>
                <input type="text" class="container_input ocultar" value="<?php echo $row["id_proveedor"]?>" name="id_proveedor" id="idProveedorInput">

                <div class="container_label ocultar">Id_Categoría:</div>
                <input type="text" class="container_input ocultar" value="<?php echo $row["id_categoria"]?>" name="id_categoria" id="idCategoriaInput">

                <?php } mysqli_free_result($resultado);?>

                
                <script>
                    ///CODIGO PARA MOSTRAR INDICE DE LOS COMBO BOX
                    // Capturar el cambio en el select
                    $('#selectProveedor').change(function () {
                        // Obtener el índice seleccionado
                        var selectedProv = $(this).prop('selectedIndex');

                        // Asignar el índice al input
                        $('#idProveedorInput').val(selectedProv+1);
                    });

                    // Capturar el cambio en el select
                    $('#selectCategoria').change(function () {
                        // Obtener el índice seleccionado
                        var selectedCat = $(this).prop('selectedIndex');

                        // Asignar el índice al input
                        $('#idCategoriaInput').val(selectedCat+1);
                    });
                </script>

                <a href="javascript:history.back()" class="atras">
                    <i class="fa-solid fa-arrow-left"></i>&emsp;Atrás
                </a>
                <button type="submit" class="form_submit">
                    <i class="fa-solid fa-arrow-rotate-right"></i>&emsp;Actualizar
                </button>
            </form>

        </div>
    </section>
    <script src="../js/confirmación.js"></script>
    <script src="../js/validaciones.js"></script>
    <script src="../js/codigo.js"></script>
</body>
</html>