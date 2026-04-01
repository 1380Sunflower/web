/*const SACA_API = 'SACA.php';

function setupMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (!menuToggle || !navLinks) {
        return;
    }

    menuToggle.addEventListener('click', (event) => {
        event.stopPropagation();
        navLinks.classList.toggle('active');
    });

    navLinks.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => navLinks.classList.remove('active'));
    });

    document.addEventListener('click', (event) => {
        if (!menuToggle.contains(event.target) && !navLinks.contains(event.target)) {
            navLinks.classList.remove('active');
        }
    });
}

async function loadConsultas() {
    const ul = document.getElementById('inquiriesList');
    const notifications = document.getElementById('notifications');
    if (!ul) {
        return;
    }

    try {
        const response = await fetch(`${SACA_API}?listar=1`);
        const payload = await response.json();
        const consultas = payload.consultas || [];

        ul.innerHTML = '';
        consultas.forEach((c) => {
            const li = document.createElement('li');
            li.innerHTML = `<button type="button" data-id="${c.id}">#${c.id} - ${c.nombre_cliente || 'Cliente'} (${c.estado})</button>`;
            li.querySelector('button')?.addEventListener('click', () => loadConsulta(c.id));
            ul.appendChild(li);
        });

        if (notifications) {
            notifications.textContent = consultas.length > 0 ? `${consultas.length} consultas disponibles` : 'Sin consultas nuevas';
        }
    } catch (error) {
        console.error('Error al cargar consultas:', error);
    }
}

async function loadConsulta(id) {
    try {
        const response = await fetch(`${SACA_API}?consulta_id=${id}`);
        const data = await response.json();

        document.getElementById('responsePanel')?.classList.remove('hidden');
        document.getElementById('idConsulta').value = data.id || '';
        document.getElementById('campo_idCliente').textContent = data.cliente_id || 'N/A';
        document.getElementById('campo_nombre').textContent = data.nombre_cliente || 'N/A';
        document.getElementById('campo_canal').textContent = data.canal || 'chat';
        document.getElementById('campo_fecha').textContent = data.fecha_hora || '';
        document.getElementById('campo_consulta').textContent = data.consulta || '';

        const estado = document.getElementById('campo_estado');
        if (estado) {
            estado.value = data.estado || 'pendiente';
        }

        const text = document.getElementById('respuestaText');
        if (text) {
            text.value = data.respuesta || '';
        }
    } catch (error) {
        console.error('Error al cargar consulta:', error);
        alert('No se pudo cargar la consulta.');
    }
}

async function saveConsulta() {
    const form = document.getElementById('responseForm');
    if (!form) {
        return;
    }

    const response = await fetch(SACA_API, {
        method: 'POST',
        body: new FormData(form),
    });
    const data = await response.json();

    if (!data.success) {
        alert(data.mensaje || 'No se pudo guardar la respuesta.');
        return;
    }

    alert('Consulta actualizada correctamente.');
    await loadConsultas();
}

document.addEventListener('DOMContentLoaded', async () => {
    setupMenu();

    document.getElementById('btnResponder')?.addEventListener('click', () => {
        document.getElementById('respuestaText')?.focus();
    });
    document.getElementById('btnMarcarAtendida')?.addEventListener('click', () => {
        const estado = document.getElementById('campo_estado');
        if (estado) {
            estado.value = 'atendida';
        }
    });
    document.getElementById('btnCerrar')?.addEventListener('click', () => {
        const estado = document.getElementById('campo_estado');
        if (estado) {
            estado.value = 'cerrada';
        }
    });
    document.getElementById('btnReasignar')?.addEventListener('click', () => {
        alert('Reasignacion pendiente de implementar en backend.');
    });
    document.getElementById('btnCancelar')?.addEventListener('click', () => {
        document.getElementById('responseForm')?.reset();
        document.getElementById('responsePanel')?.classList.add('hidden');
    });

    document.getElementById('responseForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        await saveConsulta();
    });

    await loadConsultas();
    setInterval(loadConsultas, 30000);
});
*/const SACA_API = 'SACA.php';

function setupMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (!menuToggle || !navLinks) {
        return;
    }

    menuToggle.addEventListener('click', (event) => {
        event.stopPropagation();
        navLinks.classList.toggle('active');
    });

    navLinks.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => navLinks.classList.remove('active'));
    });

    document.addEventListener('click', (event) => {
        if (!menuToggle.contains(event.target) && !navLinks.contains(event.target)) {
            navLinks.classList.remove('active');
        }
    });
}

async function loadConsultas() {
    const ul = document.getElementById('inquiriesList');
    const notifications = document.getElementById('notifications');
    if (!ul) {
        return;
    }

    try {
        const response = await fetch(`${SACA_API}?listar=1`);
        const payload = await response.json();
        const consultas = payload.consultas || [];

        ul.innerHTML = '';
        consultas.forEach((c) => {
            const li = document.createElement('li');
            li.innerHTML = `<button type="button" data-id="${c.id}">#${c.id} - ${c.nombre_cliente || 'Cliente'} (${c.estado})</button>`;
            li.querySelector('button')?.addEventListener('click', () => loadConsulta(c.id));
            ul.appendChild(li);
        });

        if (notifications) {
            notifications.textContent = consultas.length > 0 ? `${consultas.length} consultas disponibles` : 'Sin consultas nuevas';
        }
    } catch (error) {
        console.error('Error al cargar consultas:', error);
    }
}

async function loadConsulta(id) {
    try {
        const response = await fetch(`${SACA_API}?consulta_id=${id}`);
        const data = await response.json();

        document.getElementById('responsePanel')?.classList.remove('hidden');
        document.getElementById('idConsulta').value = data.id || '';
        document.getElementById('campo_idCliente').textContent = data.cliente_id || 'N/A';
        document.getElementById('campo_nombre').textContent = data.nombre_cliente || 'N/A';
        document.getElementById('campo_canal').textContent = data.canal || 'chat';
        document.getElementById('campo_fecha').textContent = data.fecha_hora || '';
        document.getElementById('campo_consulta').textContent = data.consulta || '';

        const estado = document.getElementById('campo_estado');
        if (estado) {
            estado.value = data.estado || 'pendiente';
        }

        const text = document.getElementById('respuestaText');
        if (text) {
            text.value = data.respuesta || '';
        }
    } catch (error) {
        console.error('Error al cargar consulta:', error);
        alert('No se pudo cargar la consulta.');
    }
}

async function saveConsulta() {
    const form = document.getElementById('responseForm');
    if (!form) {
        return;
    }

    const response = await fetch(SACA_API, {
        method: 'POST',
        body: new FormData(form),
    });
    const data = await response.json();

    if (!data.success) {
        alert(data.mensaje || 'No se pudo guardar la respuesta.');
        return;
    }

    alert('Consulta actualizada correctamente.');
    await loadConsultas();
}

document.addEventListener('DOMContentLoaded', async () => {
    setupMenu();

    document.getElementById('btnResponder')?.addEventListener('click', () => {
        document.getElementById('respuestaText')?.focus();
    });
    document.getElementById('btnMarcarAtendida')?.addEventListener('click', () => {
        const estado = document.getElementById('campo_estado');
        if (estado) {
            estado.value = 'atendida';
        }
    });
    document.getElementById('btnCerrar')?.addEventListener('click', () => {
        const estado = document.getElementById('campo_estado');
        if (estado) {
            estado.value = 'cerrada';
        }
    });
    document.getElementById('btnReasignar')?.addEventListener('click', () => {
        alert('Reasignacion pendiente de implementar en backend.');
    });
    document.getElementById('btnCancelar')?.addEventListener('click', () => {
        document.getElementById('responseForm')?.reset();
        document.getElementById('responsePanel')?.classList.add('hidden');
    });

    document.getElementById('responseForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        await saveConsulta();
    });

    await loadConsultas();
    setInterval(loadConsultas, 30000);
});
