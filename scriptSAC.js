(function () {
const SAC_API = 'SAC.php';

const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');
const cancelBtn = document.getElementById('cancelBtn');
const messagesEl = document.getElementById('messages');
// const clienteId = document.getElementById('clienteId');
const timestampInput = document.getElementById('timestamp');
const mensajeInput = document.getElementById('mensaje');
const sendBtn = document.getElementById('sendBtn');

if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        navLinks.classList.toggle('active');
    });

    navLinks.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => navLinks.classList.remove('active'));
    });

    document.addEventListener('click', (ev) => {
        const insideMenu = navLinks.contains(ev.target);
        const onToggle = menuToggle.contains(ev.target);
        if (!insideMenu && !onToggle) {
            navLinks.classList.remove('active');
        }
    });
}

function setTimestampNow() {
    const now = new Date();
    const pad = (n) => String(n).padStart(2, '0');
    const ts = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;

    if (timestampInput) {
        timestampInput.value = ts;
    }
    return ts;
}

function appendMessage(author, text, ts) {
    if (!messagesEl) {
        return;
    }

    const wrap = document.createElement('div');
    wrap.className = 'message';

    const meta = document.createElement('div');
    meta.className = 'meta';
    meta.textContent = `${author} · ${ts}`;

    const body = document.createElement('div');
    body.className = 'body';
    body.textContent = text;

    wrap.appendChild(meta);
    wrap.appendChild(body);
    messagesEl.appendChild(wrap);
    messagesEl.scrollTop = messagesEl.scrollHeight;
}

async function cargarMensajesPrevios() {

    if (!messagesEl) {
        return;
    }

    try {
        const res = await fetch(`${SAC_API}?mensajes=1`);
        const data = await res.json();
        if (!data.success || !Array.isArray(data.mensajes)) {
            return;
        }

        messagesEl.innerHTML = '';
        data.mensajes.forEach((m) => {
            const author = m.remitente_tipo === 'agente' ? 'Soporte WARNMEX' : 'Cliente';
            appendMessage(author, m.mensaje, m.timestamp);
        });
    } catch (err) {
        console.error('No se pudieron cargar mensajes previos:', err);
    }
}

async function enviarMensaje() {

    if (!mensajeInput) {
        return;
    }

    const text = mensajeInput.value.trim();
    if (!text) {
        mensajeInput.focus();
        return;
    }

    const ts = setTimestampNow();
    appendMessage('Cliente', text, ts);

    try {
        const data = new FormData();
        // El clienteId ya no se envía, se toma de la sesión en el backend
        data.append('mensaje', text);
        data.append('timestamp', ts);

        const res = await fetch(SAC_API, {
            method: 'POST',
            body: data,
        });
        let result = null;
        try {
            result = await res.json();
        } catch (jsonErr) {
            result = null;
        }

        if (res.status === 401 && result && result.expirada_inactividad) {
            appendMessage('Sistema', 'Tu sesión ha expirado por inactividad. Redirigiendo al inicio de sesión...', setTimestampNow());
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 1800);
            return;
        }

        if (!res.ok) {
            appendMessage('Sistema', (result && result.mensaje) ? result.mensaje : 'Error de conexión al enviar mensaje.', setTimestampNow());
            return;
        }

        if (!result.success) {
            appendMessage('Sistema', result.mensaje || 'No se pudo guardar el mensaje', setTimestampNow());
            return;
        }

        setTimeout(() => {
            appendMessage('Soporte WARNMEX', 'Gracias por tu mensaje. En breve un agente te atenderá.', setTimestampNow());
        }, 800);
    } catch (err) {
        appendMessage('Sistema', 'Error de conexión al enviar mensaje.', setTimestampNow());
    }

    mensajeInput.value = '';
}

sendBtn?.addEventListener('click', enviarMensaje);
cancelBtn?.addEventListener('click', () => {
    if (mensajeInput) {
        mensajeInput.value = '';
        mensajeInput.focus();
    }
});
mensajeInput?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        enviarMensaje();
    }
});
setTimestampNow();
setInterval(setTimestampNow, 1000);

if (typeof cargarMensajesPrevios === 'function') {
    cargarMensajesPrevios();
}

if (sendBtn) {
    sendBtn.disabled = false;
    sendBtn.addEventListener('click', enviarMensaje);
}
if (cancelBtn) {
    cancelBtn.addEventListener('click', () => {
        if (mensajeInput) {
            mensajeInput.value = '';
            mensajeInput.focus();
        }
    });
}
if (mensajeInput) {
    mensajeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            enviarMensaje();
        }
    });
}

cargarMensajesPrevios();
})();
