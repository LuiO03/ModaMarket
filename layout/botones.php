        <article class="menu_botones">
            <div class="botones_fixed">
                <li>
                    <a class="boton_pdf" href="generar-pdf.php">
                        <i class="fa-solid fa-file-pdf"></i>
                    </a>
                </li>
                <li>
                    <a class="boton_excel" href="generar-excel.php">
                        <i class="fa-solid fa-file-excel"></i>
                    </a>
                </li>
                <li class="btn-mas">
                    <a class="boton_agregar"">
                        <i class="fa-solid fa-circle-plus"></i>
                    </a>
                </li>
            </div>
        </article>
        <script>
            //Eventos para la modal
            const boton_agregar = document.querySelector(".boton_agregar");
            const boton_cerrar = document.querySelector(".boton_cerrar");
            const modal = document.querySelector(".modal");

            boton_agregar.addEventListener(
                "click",()=>{
                    modal.showModal();
                }
            )

            boton_cerrar.addEventListener(
                "click",()=>{
                    modal.close();
                }
            )

            //Evento para el boton enviar
            document.getElementById("boton_enviar").addEventListener("click", function() {
                // Obtener el formulario y enviarlo programáticamente
                document.getElementById("form").submit();
            });
        </script>