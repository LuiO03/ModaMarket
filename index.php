<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="estilos.css"?1.0<?php echo time(); ?>>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    
    <title>Constantine - Formulario Login</title>
</head>
<body class="cuerpo">
    <div class="fondo">
        <article class="presentacion">
            <h2 class="form-title">BIENVENIDO A:</h2>
            <div>
                <img src="img/logo_black.png" width="350px">
            </div>
            <p>
                Bienvenido a nuestro sistema de ventas,<br>donde cada clic es una nueva oportunidad <br>para expresar tu personalidad a través de la moda.
            </p>
        </article>
        <article class="form-content">
            <h2 class="form-title">FORMULARIO DE INGRESO</h2>
            <div class="form-usuario-logo">
                <img src="img/usuario.png">
            </div>
            <form action="validar.php" method="post" class="form-login">

                <label for="" class="container_label">Usuario:</label>
                <input type="text" placeholder="&#128100; Usuario" name="usuario" class="form-element" value="EuPaucar">

                <label for="" class="container_label">Contraseña:</label>
                <input type="password" placeholder="&#128272; Contraseña" name="clave" class="form-element" value="123">

                <input type="submit" value="Ingresar" class="form-submit">
                
            </form>
        </article>
        <script>
        <?php
            if (isset($_GET['login_error']) && $_GET['login_error'] == true) {
                echo 'Swal.fire({
                    icon: "error",
                    title: "Error de Autenticación",
                    text: "Usuario o contraseña incorrectos",
                    confirmButtonColor: "#3085d6",
                    confirmButtonText: "OK"
                });';
            }
        ?>
    </script>
    </div>
    
</body>
</html>