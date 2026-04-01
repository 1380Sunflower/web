document.addEventListener('DOMContentLoaded', () => {

    // Llenar select de servicios con nombre y precio
    const selectServicio = document.getElementById('servicio');
    if (selectServicio) {
        fetch('listar_servicios.php')
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.data)) {
                    selectServicio.innerHTML = '<option value="">-- Seleccione un servicio --</option>';
                    data.data.forEach(serv => {
                        const option = document.createElement('option');
                        option.value = serv.nombre;
                        option.textContent = `${serv.nombre.padEnd(40, '.')} $${parseFloat(serv.precio).toLocaleString('es-MX', {minimumFractionDigits: 2})}`;
                        selectServicio.appendChild(option);
                    });
                }
            })
            .catch(() => {
                selectServicio.innerHTML = '<option value="">Error al cargar servicios</option>';
            });
    }

    const menuToggle = document.querySelector('.menu-toggle');

    const navLinks = document.querySelector('.nav-links');

    const servForm = document.getElementById('servForm');

    const formMensaje = document.getElementById('formMensaje');

    const btnCancelar = document.getElementById('btnCancelar');



    // Menú hamburguesa

    if (menuToggle && navLinks) {

        menuToggle.addEventListener('click', function(e) {

            e.preventDefault();

            navLinks.classList.toggle('active');

        });



        navLinks.querySelectorAll('a').forEach(link => {

            link.addEventListener('click', () => navLinks.classList.remove('active'));

        });



        document.addEventListener('click', function(ev) {

            const insideMenu = navLinks.contains(ev.target);

            const onToggle = menuToggle.contains(ev.target);

            if (!insideMenu && !onToggle) navLinks.classList.remove('active');

        });

    }



    // Validaciones

    function esEmailValido(email){

        return /^\S+@\S+\.\S+$/.test(email);

    }

    

    function esTelefonoValido(tel){

        return /^\d{10}$/.test(tel.replace(/\s|-/g,''));

    }

    

    function esFechaFutura(fechaStr){

        if(!fechaStr) return false;

        const hoy = new Date();

        hoy.setHours(0,0,0,0);

        const f = new Date(fechaStr);

        return f >= hoy;

    }



    function mostrarMensaje(mensaje, exito){

        formMensaje.textContent = mensaje;

        formMensaje.className = exito ? 'success' : 'error';

        formMensaje.style.display = 'block';

        setTimeout(() => {

            formMensaje.style.display = 'none';

        }, 5000);

    }



    // Manejo del formulario

    if (servForm) {

        servForm.addEventListener('submit', (e) => {

            e.preventDefault();

            

            const formData = new FormData(servForm);

            const nombre = formData.get('nombre')?.trim();

            const email = formData.get('email')?.trim();

            const telefono = formData.get('telefono')?.trim();

            const servicio = formData.get('servicio');

            const fechaRequerida = formData.get('fecha_requerida');



            // Validaciones

            if(!nombre || !email || !telefono || !servicio || !fechaRequerida){

                mostrarMensaje('Todos los campos son obligatorios.', false);

                return;

            }



            if(!esEmailValido(email)){

                mostrarMensaje('Correo electrónico inválido.', false);

                return;

            }



            if(!esTelefonoValido(telefono)){

                mostrarMensaje('El teléfono debe tener 10 dígitos.', false);

                return;

            }



            if(!esFechaFutura(fechaRequerida)){

                mostrarMensaje('La fecha requerida debe ser hoy o posterior.', false);

                return;

            }



            // Enviar al backend

            fetch('servicios.php', {

                method: 'POST',

                body: formData

            })

            .then(res => res.json())

            .then(respuesta => {

                if(respuesta.success){

                    mostrarMensaje(respuesta.mensaje || '¡Solicitud enviada exitosamente!', true);

                    servForm.reset();

                } else {

                    mostrarMensaje(respuesta.mensaje || 'Error al procesar la solicitud.', false);

                }

            })

            .catch((error) => {

                console.error('Error:', error);

                mostrarMensaje('Error de conexión. Intente nuevamente.', false);

            });

        });

    }



    // Botón cancelar

    if(btnCancelar){

        btnCancelar.addEventListener('click', () => {

            if(confirm('¿Desea cancelar y limpiar el formulario?')){

                servForm.reset();

                formMensaje.style.display = 'none';

            }

        });

    }

});
