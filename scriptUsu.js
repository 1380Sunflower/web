// scriptUsu.js - Menú hamburguesa y funciones de usuario



// MENÚ HAMBURGUESA

document.addEventListener('DOMContentLoaded', function() {

  // Obtener y asignar el token CSRF al campo oculto del registro
  fetch('csrf.php')
    .then(res => res.json())
    .then(data => {
      var tokenInput = document.getElementById('csrf_token_registro');
      if (tokenInput) {
        tokenInput.value = data.token;
      }
    });

  const menuToggle = document.querySelector('.menu-toggle');

  const navLinks = document.querySelector('.nav-links');



  if (menuToggle && navLinks) {

    menuToggle.addEventListener('click', (e) => {

      e.stopPropagation();

      navLinks.classList.toggle('active');

    });



    // Cerrar menú al hacer clic en un enlace

    const links = navLinks.querySelectorAll('a');

    links.forEach(link => {

      link.addEventListener('click', () => {

        navLinks.classList.remove('active');

      });

    });



    // Cerrar menú al hacer clic fuera

    document.addEventListener('click', (event) => {

      const nav = document.querySelector('.nav');

      if (nav && !nav.contains(event.target) && navLinks.classList.contains('active')) {

        navLinks.classList.remove('active');

      }

    });

  }

});



// FUNCIONES DE USUARIO

function volverInicio() {

  window.location.href = 'index.html';

}

function irInicioSesion() {

  window.location.href = 'inicio.html';

}

function activarCuenta() {

  mostrarMensaje('¡Cuenta activada correctamente!');

  setTimeout(function(){ window.location.href = 'inicio.html'; }, 1800);

}

function reenviarCodigo() {

  mostrarMensaje('El código de verificación ha sido reenviado a su correo electrónico.');

}

function validarCorreo() {

  mostrarMensaje('Correo validado correctamente.');

}

function mostrarMensaje(texto) {

  const mensaje = document.createElement('div');

  mensaje.className = 'mensaje-confirmacion';

  mensaje.textContent = texto;

  document.body.appendChild(mensaje);

  setTimeout(function(){ mensaje.remove(); }, 1800);

}



// MANEJO DEL FORMULARIO DE REGISTRO
let _csrfToken = '';

document.addEventListener('DOMContentLoaded', function() {
  fetch('../php/csrf.php', { credentials: 'same-origin', cache: 'no-store' })
    .then(function(r) { return r.json(); })
    .then(function(d) { _csrfToken = d.token || ''; })
    .catch(function() {});

  const registroForm = document.getElementById('registroForm');

  // Mostrar requisitos en tiempo real
  const inputContrasena = document.getElementById('contrasena');
  const inputConfirmarContrasena = document.getElementById('confirmar_contrasena');
  const requisitosDiv = document.getElementById('requisitos-contrasena');

  if (inputContrasena && requisitosDiv) {
    inputContrasena.addEventListener('focus', function() {
      var movilTablet = window.innerWidth <= 1023;
      if (!movilTablet || this.value === '') {
        requisitosDiv.style.display = 'block';
        actualizarRequisitosUI(this.value);
      }
    });
    inputContrasena.addEventListener('input', function() {
      var movilTablet = window.innerWidth <= 1023;
      if (movilTablet) {
        if (this.value !== '') {
          requisitosDiv.style.display = 'none';
        }
      } else {
        requisitosDiv.style.display = 'block';
        actualizarRequisitosUI(this.value);
      }
    });
    inputContrasena.addEventListener('blur', function() {
      if (this.value === '') requisitosDiv.style.display = 'none';
    });
  }

  if (inputContrasena && inputConfirmarContrasena && requisitosDiv) {
    inputConfirmarContrasena.addEventListener('input', function() {
      var pass = inputContrasena.value;
      var confirm = this.value;
      if (confirm !== '' && pass === confirm && validarRequisitosContrasena(pass)) {
        requisitosDiv.style.display = 'none';
      }
    });
  }

  if (registroForm) {

    registroForm.addEventListener('submit', async function(e) {

      e.preventDefault();

      

      // Obtener valores del formulario

      const empresa = document.getElementById('empresa').value.trim();

      const nombre = document.getElementById('nombre').value.trim();

      const apellidoPaterno = document.getElementById('apellido_paterno').value.trim();

      const apellidoMaterno = document.getElementById('apellido_materno').value.trim();

      const email = document.getElementById('email').value.trim();

      const telefono = document.getElementById('telefono').value.trim();

      const contrasena = document.getElementById('contrasena').value;

      const confirmarContrasena = document.getElementById('confirmar_contrasena').value;

      

      // Validaciones

      if (!empresa || !nombre || !apellidoPaterno || !apellidoMaterno || !email || !telefono || !contrasena) {

        mostrarMensajeError('Por favor, complete todos los campos');

        return;

      }

      

      // Validar formato de correo

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!emailRegex.test(email)) {

        mostrarMensajeError('Por favor, ingrese un correo electrónico válido');

        return;

      }

      

      // Validar teléfono (10 dígitos)

      if (telefono.length !== 10 || isNaN(telefono)) {

        mostrarMensajeError('El teléfono debe contener exactamente 10 dígitos');

        return;

      }

      

      // Validar requisitos de contraseña

      if (!validarRequisitosContrasena(contrasena)) {

        mostrarMensajeError('La contraseña no cumple con los requisitos de seguridad');

        return;

      }

      // Validar coincidencia de contraseñas

      if (contrasena !== confirmarContrasena) {

        mostrarMensajeError('Las contraseñas no coinciden');

        return;

      }

      

      // Enviar datos al servidor

      if (requisitosDiv) {
        requisitosDiv.style.display = 'none';
      }

      try {

        const formData = new FormData();

        formData.append('accion', 'registrar');

        formData.append('empresa', empresa);

        formData.append('nombre', nombre);

        formData.append('apellido_paterno', apellidoPaterno);

        formData.append('apellido_materno', apellidoMaterno);

        formData.append('email', email);

        formData.append('telefono', telefono);

        formData.append('contrasena', contrasena);
        formData.append('csrf_token', _csrfToken);

        const response = await fetch('usuarios.php', {

          method: 'POST',

          body: formData

        });

        

        const data = await response.json();

        

        if (data.success) {

          // Mostrar ventana emergente de éxito

          mostrarVentanaEmergente('¡Usuario registrado exitosamente!', 'success');

          

          // Limpiar formulario

          registroForm.reset();

          

          // Opcional: redirigir después de 2 segundos

          setTimeout(() => {

            window.location.href = 'inicio.html';

          }, 2000);

        } else {

          mostrarMensajeError(data.mensaje || 'Error al registrar el usuario');

        }

      } catch (error) {

        console.error('Error:', error);

        mostrarMensajeError('Error de conexión. Por favor, intente nuevamente.');

      }

    });

  }

});



// Función para mostrar mensajes de error

function mostrarMensajeError(texto) {

  const mensajeDiv = document.getElementById('mensaje');

  if (mensajeDiv) {

    mensajeDiv.textContent = texto;

    mensajeDiv.style.display = 'block';

    mensajeDiv.style.backgroundColor = '#ffebee';

    mensajeDiv.style.color = '#c62828';

    mensajeDiv.style.border = '1px solid #ef5350';

    

    // Ocultar después de 5 segundos

    setTimeout(() => {

      mensajeDiv.style.display = 'none';

    }, 5000);

  }

}



// Función para mostrar ventana emergente

function mostrarVentanaEmergente(texto, tipo = 'success') {

  // Crear overlay

  const overlay = document.createElement('div');

  overlay.style.cssText = `

    position: fixed;

    top: 0;

    left: 0;

    width: 100%;

    height: 100%;

    background: rgba(0, 0, 0, 0.5);

    display: flex;

    justify-content: center;

    align-items: center;

    z-index: 9999;

  `;

  

  // Crear ventana emergente

  const ventana = document.createElement('div');

  ventana.style.cssText = `

    background: white;

    padding: 2rem;

    border-radius: 8px;

    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);

    text-align: center;

    max-width: 400px;

    animation: slideDown 0.3s ease-out;

  `;

  

  // Agregar estilos de animación

  if (!document.getElementById('animacion-ventana')) {

    const style = document.createElement('style');

    style.id = 'animacion-ventana';

    style.textContent = `

      @keyframes slideDown {

        from {

          transform: translateY(-50px);

          opacity: 0;

        }

        to {

          transform: translateY(0);

          opacity: 1;

        }

      }

    `;

    document.head.appendChild(style);

  }

  

  // Icono según el tipo

  const icono = tipo === 'success' 

    ? '✓' 

    : '✕';

  

  const color = tipo === 'success'

    ? '#4caf50'

    : '#f44336';

  

  ventana.innerHTML = `

    <div style="font-size: 3rem; color: ${color}; margin-bottom: 1rem;">

      ${icono}

    </div>

    <div style="font-size: 1.2rem; font-weight: bold; color: #333; margin-bottom: 1rem;">

      ${texto}

    </div>

    <button onclick="this.closest('[style*=fixed]').remove()" 

            style="padding: 0.5rem 2rem; background: ${color}; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem;">

      Aceptar

    </button>

  `;

  

  overlay.appendChild(ventana);

  document.body.appendChild(overlay);

  

  // Cerrar al hacer clic en el overlay

  overlay.addEventListener('click', function(e) {

    if (e.target === overlay) {

      overlay.remove();

    }

  });

}


// ---- Requisitos de contraseña ----
function validarRequisitosContrasena(pass) {
  return pass.length >= 8 &&
    /[A-Z]/.test(pass) &&
    /[a-z]/.test(pass) &&
    /[0-9]/.test(pass) &&
    /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(pass);
}

function actualizarRequisitosUI(pass) {
  function set(id, ok) {
    var el = document.getElementById(id);
    if (!el) return;
    el.className = 'req-item ' + (ok ? 'req-valido' : 'req-invalido');
    el.textContent = (ok ? '\u2714 ' : '\u2718 ') + el.textContent.substring(2);
  }
  set('req-longitud',   pass.length >= 8);
  set('req-mayuscula',  /[A-Z]/.test(pass));
  set('req-minuscula',  /[a-z]/.test(pass));
  set('req-numero',     /[0-9]/.test(pass));
  set('req-especial',   /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(pass));
}
window.addEventListener('DOMContentLoaded', function() {
  fetch('csrf.php')
    .then(res => res.json())
    .then(data => {
      var tokenInput = document.getElementById('csrf_token');
      if (tokenInput) {
        tokenInput.value = data.token;
      }
    });
});

window.addEventListener('DOMContentLoaded', function() {
  fetch('csrf.php')
    .then(res => res.json())
    .then(data => {
      var tokenInput = document.getElementById('csrf_token_registro');
      if (tokenInput) {
        tokenInput.value = data.token;
      }
    });
});