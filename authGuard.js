// authGuard.js - Proteccion de paginas privadas y control de sesion
(function () {
  'use strict';

  const SESSION_CHECK_INTERVAL_MS = 20000;
  const ACTIVITY_PING_THROTTLE_MS = 30000;

  const roleByPage = {
    'indexA.html': 'A',
    'inv.html': 'A',
    'Rec.html': 'A',
    'Rep.html': 'A',
    'SACA.html': 'A',
    'indexES.html': 'ES', // Corrected key to match the actual file
    'CatProd.html': 'ES',
    'serv.html': 'ES',
    'Cap.html': 'ES',
    'SAC.html': 'ES'
  };

  let sessionClosed = false;
  let lastActivityPing = 0;

  function getCurrentPage() {
    const parts = window.location.pathname.split('/');
    return (parts[parts.length - 1] || '').toLowerCase();
  }

  function expectedRole() {
    return roleByPage[getCurrentPage()] || null;
  }

  function isLocalPreviewEnabled() {
    const params = new URLSearchParams(window.location.search || '');
    return window.location.hostname === 'localhost' && params.get('preview') === '1';
  }

  function resolveLoginEndpoint() {
    // Ahora todos los archivos están en la raíz, así que simplemente:
    return 'login.php';
  }

  async function postAction(action) {
    const form = new FormData();
    form.append('accion', action);

    const response = await fetch(resolveLoginEndpoint(), {
      method: 'POST',
      body: form,
      credentials: 'same-origin',
      cache: 'no-store'
    });

    return response.json();
  }

  function redirectToLogin(reason) {
    if (sessionClosed) {
      return;
    }
    sessionClosed = true;

    const param = reason ? `?motivo=${encodeURIComponent(reason)}` : '';
    window.location.replace(`inicio.html${param}`);
  }

  async function verifySession() {
    try {
      const result = await postAction('verificar_sesion');
      if (!result.success || !result.sesion_activa || !result.usuario) {
        redirectToLogin('inactividad');
        return;
      }

      const requiredRole = expectedRole();
      if (requiredRole && result.usuario.tipo_usuario !== requiredRole) {
        redirectToLogin('sin_permiso');
      }
    } catch (error) {
      // Si no hay respuesta del backend, no se mantiene acceso a pagina privada.
      redirectToLogin('sesion_invalida');
    }
  }

  async function renewActivity() {
    const now = Date.now();
    if ((now - lastActivityPing) < ACTIVITY_PING_THROTTLE_MS) {
      return;
    }
    lastActivityPing = now;

    try {
      const result = await postAction('renovar_actividad');
      if (!result.success || !result.sesion_activa) {
        redirectToLogin('inactividad');
      }
    } catch (error) {
      redirectToLogin('sesion_invalida');
    }
  }

  async function closeSession() {
    try {
      await postAction('logout');
    } catch (error) {
      // Ignorado: de cualquier forma se redirige.
    }

    redirectToLogin('logout');
  }

  function ensureLogoutButton() {
    const navLinks = document.querySelector('.nav-links');
    if (!navLinks || navLinks.querySelector('[data-auth-logout]')) {
      return;
    }

    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = 'Cerrar sesion';
    button.setAttribute('data-auth-logout', '1');
    button.style.marginLeft = '10px';
    button.style.padding = '8px 12px';
    button.style.border = '1px solid #c62828';
    button.style.background = '#fff5f5';
    button.style.color = '#b71c1c';
    button.style.borderRadius = '6px';
    button.style.cursor = 'pointer';

    button.addEventListener('click', function () {
      closeSession();
    });

    navLinks.appendChild(button);
  }

  function setupBackForwardValidation() {
    window.addEventListener('pageshow', function (event) {
      const navEntries = performance.getEntriesByType('navigation');
      const isBackForward = navEntries.length > 0 && navEntries[0].type === 'back_forward';
      if (event.persisted || isBackForward) {
        verifySession();
      }
    });

    window.addEventListener('popstate', function () {
      verifySession();
    });
  }

  function setupActivityListeners() {
    ['click', 'mousemove', 'keydown', 'scroll', 'touchstart'].forEach(function (eventName) {
      document.addEventListener(eventName, renewActivity, { passive: true });
    });
  }

  window.cerrarSesionSegura = closeSession;

  document.addEventListener('DOMContentLoaded', function () {
    if (isLocalPreviewEnabled()) {
      return;
    }

    ensureLogoutButton();
    setupBackForwardValidation();
    setupActivityListeners();

    verifySession();
    renewActivity();

    setInterval(function () {
      verifySession();
    }, SESSION_CHECK_INTERVAL_MS);
  });
})();
