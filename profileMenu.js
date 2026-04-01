// profileMenu.js - Componente global de perfil para la barra de navegacion
(function () {
  'use strict';

  var PROFILE_IMG_KEY = 'warnmex_profile_image';
  var endpoint = 'login.php';

  function createEl(tag, className, text) {
    var el = document.createElement(tag);
    if (className) {
      el.className = className;
    }
    if (typeof text === 'string') {
      el.textContent = text;
    }
    return el;
  }

  function getInitials(fullName) {
    if (!fullName) {
      return 'U';
    }
    var parts = fullName.trim().split(/\s+/).filter(Boolean);
    if (parts.length === 0) {
      return 'U';
    }
    var first = parts[0].charAt(0) || '';
    var second = parts.length > 1 ? parts[1].charAt(0) : '';
    return (first + second).toUpperCase() || 'U';
  }

  function applyAvatarImage(avatarNode, fallbackNode, imageData, fullName) {
    if (imageData) {
      avatarNode.src = imageData;
      avatarNode.style.display = 'block';
      fallbackNode.style.display = 'none';
      return;
    }
    avatarNode.style.display = 'none';
    fallbackNode.style.display = 'inline-flex';
    fallbackNode.textContent = getInitials(fullName);
  }

  async function getSessionUser() {
    try {
      var form = new FormData();
      form.append('accion', 'verificar_sesion');

      var response = await fetch(endpoint, {
        method: 'POST',
        body: form,
        credentials: 'same-origin',
        cache: 'no-store'
      });

      var result = await response.json();
      if (result && result.success && result.sesion_activa && result.usuario) {
        return result.usuario;
      }
    } catch (error) {
      console.error('No se pudo obtener sesion para perfil:', error);
    }
    return null;
  }

  async function logoutAndRedirect() {
    if (typeof window.cerrarSesionSegura === 'function') {
      window.cerrarSesionSegura();
      return;
    }

    try {
      var form = new FormData();
      form.append('accion', 'logout');
      await fetch(endpoint, {
        method: 'POST',
        body: form,
        credentials: 'same-origin',
        cache: 'no-store'
      });
    } catch (error) {
      console.error('No se pudo cerrar sesion por API:', error);
    }

    window.location.href = 'inicio.html?motivo=logout';
  }

  function tryCloseWindow() {
    window.close();
    setTimeout(function () {
      if (!window.closed) {
        alert('Tu navegador bloqueo el cierre automatico. Puedes cerrar la pestana manualmente.');
      }
    }, 300);
  }

  function buildProfileUI(nav, user) {
    if (!nav || nav.querySelector('.nav-profile-wrapper')) {
      return;
    }

    var wrapper = createEl('div', 'nav-profile-wrapper');
    var trigger = createEl('button', 'profile-trigger');
    trigger.type = 'button';
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-label', 'Menu de perfil');

    var avatar = createEl('img', 'profile-avatar');
    avatar.alt = 'Foto de perfil';

    var fallback = createEl('span', 'profile-avatar-fallback', 'U');
    var caret = createEl('span', 'profile-caret', '>');

    trigger.appendChild(avatar);
    trigger.appendChild(fallback);
    trigger.appendChild(caret);

    var dropdown = createEl('div', 'profile-dropdown');

    var summary = createEl('div', 'profile-summary');
    var nameText = (user && (user.nombre || user.empresa)) ? (user.nombre || user.empresa) : 'Usuario invitado';
    var emailText = (user && user.email) ? user.email : 'Sin sesion activa';

    var tipoMap = { 'A': 'Administrador', 'ES': 'Empresa Solicitante' };
    var tipoText = (user && user.tipo_usuario && tipoMap[user.tipo_usuario])
      ? tipoMap[user.tipo_usuario]
      : (user && user.tipo_usuario ? user.tipo_usuario : null);

    var nameNode = createEl('p', 'profile-name', nameText);
    var emailNode = createEl('p', 'profile-email', emailText);

    summary.appendChild(nameNode);
    summary.appendChild(emailNode);
    if (tipoText) {
      var roleNode = createEl('span', 'profile-role', tipoText);
      summary.appendChild(roleNode);
    }

    var actions = createEl('div', 'profile-actions');
    var changeImageBtn = createEl('button', 'profile-action-btn', 'Cambiar imagen de perfil');
    changeImageBtn.type = 'button';

    var logoutBtn = createEl('button', 'profile-action-btn logout', 'Cerrar sesión');
    logoutBtn.type = 'button';

    var fileInput = createEl('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/*';
    fileInput.style.display = 'none';

    actions.appendChild(changeImageBtn);
    actions.appendChild(logoutBtn);

    dropdown.appendChild(summary);
    dropdown.appendChild(actions);
    dropdown.appendChild(fileInput);

    wrapper.appendChild(trigger);
    wrapper.appendChild(dropdown);

    nav.appendChild(wrapper);

    var storedImage = localStorage.getItem(PROFILE_IMG_KEY);
    applyAvatarImage(avatar, fallback, storedImage, nameText);

    trigger.addEventListener('click', function (event) {
      event.stopPropagation();
      var willOpen = !wrapper.classList.contains('open');
      wrapper.classList.toggle('open');
      trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
      if (!wrapper.contains(event.target)) {
        wrapper.classList.remove('open');
        trigger.setAttribute('aria-expanded', 'false');
      }
    });

    changeImageBtn.addEventListener('click', function () {
      fileInput.click();
    });

    fileInput.addEventListener('change', function () {
      var file = fileInput.files && fileInput.files[0];
      if (!file) {
        return;
      }
      var reader = new FileReader();
      reader.onload = function () {
        var dataUrl = String(reader.result || '');
        if (dataUrl) {
          localStorage.setItem(PROFILE_IMG_KEY, dataUrl);
          applyAvatarImage(avatar, fallback, dataUrl, nameText);
        }
      };
      reader.readAsDataURL(file);
    });

    logoutBtn.addEventListener('click', function () {
      logoutAndRedirect();
    });


  }

  document.addEventListener('DOMContentLoaded', async function () {
    var nav = document.querySelector('.nav');
    if (!nav) {
      return;
    }
    var user = await getSessionUser();
    buildProfileUI(nav, user);
  });
})();
