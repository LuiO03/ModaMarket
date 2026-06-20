        <div class="nombre-nav">
            <?php include "fecha.php"; ?>
            <span>&ensp;|&ensp;</span>
            <h3>Hola, <?php echo $_SESSION['user'] ?></h3>
            
            <div class="cerrar_sesion">
                <img src="../img/usuario-nav.png">
                <a href="../cerrar_sesion.php" class="enlace_salir">
                    <i class="fa-sharp fa-solid fa-right-from-bracket"></i>&ensp;Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>
    
    <section class="conteiner-espacio">

        <article class="menu-lateral">
        
            <div class="menu-fixed">
                
                <a href="../bienvenido.php" class="logo">
                    <img src="../img/logo_white.png" width="150px">
                </a>
                <li>
                    <a href="../bienvenido.php" class="enlace">
                        <i class="fa-sharp fa-solid fa-house"></i>&emsp;INICIO
                    </a>
                </li>
                <li>
                    <a href="../categorias/" class="enlace">
                        <i class="fa-solid fa-tags"></i>&emsp;CATEGORÍAS
                    </a>
                </li>
                <li>
                    <a href="../productos/" class="enlace">
                        <i class="fa-sharp fa-solid fa-shirt"></i>&emsp;PRODUCTOS
                    </a>
                </li>
                <li>
                    <a href="../clientes/" class="enlace">
                    <i class="fa-solid fa-users"></i>&emsp;CLIENTES
                    </a>
                </li>
                <li>
                    <a href="../ventas/" class="enlace">
                        <i class="fa-solid fa-cart-arrow-down"></i>&emsp;VENTAS
                    </a>
                </li>
                <li>
                    <a href="../proveedores/" class="enlace">
                        <i class="fa-solid fa-truck-field"></i>&emsp;PROVEEDORES
                    </a>
                </li>
                <!--
                <li>
                    <a href="../caja/" class="enlace">
                        <i class="fa-solid fa-box-archive"></i>&emsp;GESTIÓN DE CAJA
                    </a>
                </li>
                -->
                <li>
                    <a href="../reportes/" class="enlace">
                        <i class="fa-solid fa-file-signature"></i></i>&emsp;REPORTES
                    </a>
                </li>
                <li>
                    <a href="../usuarios/" class="enlace">
                        <i class="fa-solid fa-user-shield"></i>&emsp;USUARIOS
                    </a>
                </li>
                <li>
                    <a href="../empresa/" class="enlace">
                        <i class="fa-solid fa-store"></i></i>&emsp;EMPRESA
                    </a>
                </li>

                <li class="cerrar_sesion">
                    <a href="../cerrar_sesion.php" class="enlace_salir">
                        <i class="fa-sharp fa-solid fa-right-from-bracket"></i>&emsp; CERRAR SESIÓN
                    </a>
                </li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
              
            </div>
        </article>
        
        
