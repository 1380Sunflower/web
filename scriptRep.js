// Ventana emergente centrada reutilizable
function showCenteredModal(message) {
    let modal = document.getElementById('customCenteredModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'customCenteredModal';
        modal.style.position = 'fixed';
        modal.style.top = '0';
        modal.style.left = '0';
        modal.style.width = '100vw';
        modal.style.height = '100vh';
        modal.style.background = 'rgba(0,0,0,0.32)';
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
        modal.style.zIndex = '9999';
        modal.innerHTML = `
            <div style="background:linear-gradient(135deg,#fff 80%,#f7f7fa 100%);padding:18px 14px 10px 14px;border-radius:13px;box-shadow:0 4px 18px #0002,0 1px 4px #e5393533;min-width:170px;max-width:80vw;text-align:center;position:relative;">
                <span style="position:absolute;top:7px;right:10px;font-size:1.1em;color:#e53935;cursor:pointer;user-select:none;" id="closeCenteredModalX">&times;</span>
                <div style="display:flex;justify-content:center;align-items:center;margin-bottom:7px;">
                    <svg width="24" height="24" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="19" cy="19" r="19" fill="#e53935"/><path d="M19 11v10" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/><circle cx="19" cy="26" r="1.7" fill="#fff"/></svg>
                </div>
                <p style='font-size:0.98em;margin-bottom:10px;color:#222;font-weight:500;'>${escapeHtml(message)}</p>
                <button id='closeCenteredModal' style='padding:5px 14px;border-radius:7px;background:#e53935;color:#fff;border:none;font-size:0.98em;cursor:pointer;box-shadow:0 1px 4px #e5393533;'>Aceptar</button>
            </div>
        `;
        document.body.appendChild(modal);
        modal.querySelector('#closeCenteredModal').onclick = () => modal.remove();
        modal.querySelector('#closeCenteredModalX').onclick = () => modal.remove();
        modal.onclick = (e) => { if (e.target === modal) modal.remove(); };
    }
}
const REP_API = 'Rep.php';
const serviciosCache = new Map();

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatCurrency(value) {
    const num = Number(value || 0);
    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(num);
}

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

function clearForm(id) {
    document.getElementById(id)?.reset();
    // Si es el formulario de ventas, limpia también el mensaje de resultados
    if (id === 'ventasForm') {
        const box = document.getElementById('ventasResults');
        if (box) box.innerHTML = '';
    }
}

function validateDateRange(startId, endId, event) {
    const start = document.getElementById(startId)?.value || '';
    const end = document.getElementById(endId)?.value || '';
    if (start && end && start > end) {
        alert('La fecha de inicio no puede ser mayor a la fecha de fin.');
        if (event) {
            event.preventDefault();
        }
        return false;
    }
    return true;
}

function renderEmpty(containerId, message) {
    const box = document.getElementById(containerId);
    if (!box) {
        return;
    }
    box.innerHTML = `<p>${escapeHtml(message)}</p>`;
}

function renderVentas(rows) {
    const box = document.getElementById('ventasResults');
    if (!box) {
        return;
    }
    if (!rows || rows.length === 0) {
        box.innerHTML = '<p>Sin resultados para el rango seleccionado.</p>';
        return;
    }

    const htmlRows = rows.map((r) => `
        <tr>
            <td>${escapeHtml(r.id_cotizacion)}</td>
            <td>${escapeHtml(r.fecha_cotizacion)}</td>
            <td>${escapeHtml(r.empresa)}</td>
            <td>${escapeHtml(r.producto)}</td>
            <td>${escapeHtml(r.cantidad)}</td>
            <td>${formatCurrency(r.subtotal)}</td>
            <td>${formatCurrency(r.total)}</td>
            <td>${escapeHtml(r.estado)}</td>
        </tr>
    `).join('');

    box.innerHTML = `
        <table class="mini-table">
            <thead>
                <tr>
                    <th>Cotización</th><th>Fecha</th><th>Empresa</th><th>Producto</th>
                    <th>Cantidad</th><th>Subtotal</th><th>Total</th><th>Estado</th>
                </tr>
            </thead>
            <tbody>${htmlRows}</tbody>
        </table>
    `;
}

function renderCapacitaciones(rows) {
    const box = document.getElementById('capacitacionesResults');
    if (!box) {
        return;
    }
    if (!rows || rows.length === 0) {
        box.innerHTML = '<p>Sin resultados para el rango seleccionado.</p>';
        return;
    }

    const htmlRows = rows.map((r) => `
        <tr>
            <td>${escapeHtml(r.id)}</td>
            <td>${escapeHtml(r.cliente)}</td>
            <td>${escapeHtml(r.titulo)}</td>
            <td>${escapeHtml(r.fecha)}</td>
            <td>${escapeHtml(r.estado)}</td>
        </tr>
    `).join('');

    box.innerHTML = `
        <table class="mini-table">
            <thead>
                <tr><th>ID</th><th>Cliente</th><th>Capacitación</th><th>Fecha</th><th>Estado</th></tr>
            </thead>
            <tbody>${htmlRows}</tbody>
        </table>
    `;
}

function renderCliente(rows) {
    const box = document.getElementById('clienteResults');
    if (!box) {
        return;
    }
    if (!rows || rows.length === 0) {
        box.innerHTML = '<p>Sin actividad en el periodo seleccionado.</p>';
        return;
    }

    const htmlRows = rows.map((r) => `
        <tr>
            <td>${escapeHtml(r.tipo_evento)}</td>
            <td>${escapeHtml(r.referencia_id)}</td>
            <td>${escapeHtml(r.fecha_evento)}</td>
            <td>${escapeHtml(r.detalle)}</td>
            <td>${escapeHtml(r.estado)}</td>
        </tr>
    `).join('');

    box.innerHTML = `
        <table class="mini-table">
            <thead>
                <tr><th>Tipo</th><th>Referencia</th><th>Fecha</th><th>Detalle</th><th>Estado</th></tr>
            </thead>
            <tbody>${htmlRows}</tbody>
        </table>
    `;
}

async function parseApiJson(response) {
    const contentType = response.headers.get('content-type') || '';
    if (!contentType.includes('application/json')) {
        throw new Error('Respuesta invalida del servidor.');
    }

    const payload = await response.json();
    if (!response.ok || payload?.success === false) {
        throw new Error(payload?.mensaje || 'Operacion no completada.');
    }

    return payload;
}

async function submitReport(formId) {
    const form = document.getElementById(formId);
    if (!form) {
        return null;
    }

    const response = await fetch(REP_API, {
        method: 'POST',
        body: new FormData(form),
    });

    return parseApiJson(response);
}

async function submitExport(formId) {
    const form = document.getElementById(formId);
    if (!form) {
        return;
    }

    const response = await fetch(REP_API, {
        method: 'POST',
        body: new FormData(form),
    });

    const contentType = response.headers.get('content-type') || '';
    if (contentType.includes('text/csv') || contentType.includes('application/pdf')) {
        if (!response.ok) {
            throw new Error('No se pudo generar el archivo.');
        }
        const blob = await response.blob();
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        const extension = contentType.includes('application/pdf') ? 'pdf' : 'csv';
        a.download = `informe_exportado_${Date.now()}.${extension}`;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
        return { success: true, downloaded: true };
    }

    return parseApiJson(response);
}

function renderServicios(rows) {
    // Guardar los datos globalmente para paginación
    window.serviciosRows = Array.isArray(rows) ? rows : [];
    const tbody = document.getElementById('serviciosBody');
    const pagination = document.getElementById('serviciosPagination');
    if (!tbody || !pagination) {
        return;
    }

        const pageSize = 3;
    let currentPage = window.serviciosCurrentPage || 1;
    const totalPages = Math.ceil(window.serviciosRows.length / pageSize) || 1;
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;
    window.serviciosCurrentPage = currentPage;

    function renderPage() {
        tbody.innerHTML = '';
        serviciosCache.clear();
        if (window.serviciosRows.length === 0) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="8">Sin servicios para los filtros seleccionados.</td>';
            tbody.appendChild(tr);
            renderPagination();
            return;
        }
        const start = (window.serviciosCurrentPage - 1) * pageSize;
        const end = start + pageSize;
        const pageItems = window.serviciosRows.slice(start, end);
        pageItems.forEach((serv) => {
            const servicioId = Number(serv.id);
            if (Number.isFinite(servicioId) && servicioId > 0) {
                serviciosCache.set(servicioId, serv);
            }
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${escapeHtml(serv.id)}</td>
                <td>${escapeHtml(serv.cliente || '')}</td>
                <td>${escapeHtml(serv.fecha_solicitud || '')}</td>
                <td>${escapeHtml(serv.tipo || '')}</td>
                <td>${escapeHtml(serv.estado || '')}</td>
                <td>${escapeHtml(serv.fecha_finalizacion || 'N/A')}</td>
                <td>${escapeHtml(serv.observaciones || '')}</td>
                <td><button type="button" onclick="verDetallesServicio(${servicioId})">Ver Detalles</button></td>
            `;
            tbody.appendChild(tr);
        });
        renderPagination();
    }

    function renderPagination() {
        pagination.innerHTML = '';
        const prevBtn = document.createElement('button');
        prevBtn.textContent = 'Anterior';
        prevBtn.disabled = window.serviciosCurrentPage === 1;
        prevBtn.addEventListener('click', () => {
            if (window.serviciosCurrentPage > 1) {
                window.serviciosCurrentPage--;
                renderPage();
            }
        });
        pagination.appendChild(prevBtn);

        const pageInfo = document.createElement('span');
        pageInfo.textContent = ` Página ${window.serviciosCurrentPage} de ${totalPages} `;
        pagination.appendChild(pageInfo);

        const nextBtn = document.createElement('button');
        nextBtn.textContent = 'Siguiente';
        nextBtn.disabled = window.serviciosCurrentPage === totalPages;
        nextBtn.addEventListener('click', () => {
            if (window.serviciosCurrentPage < totalPages) {
                window.serviciosCurrentPage++;
                renderPage();
            }
        });
        pagination.appendChild(nextBtn);
    }

    renderPage();
}

async function filtrarServicios() {
    const filters = {
        fecha_inicio: document.getElementById('servFechaInicio')?.value || '',
        fecha_fin: document.getElementById('servFechaFin')?.value || '',
        estado: document.getElementById('servEstado')?.value || '',
        tipo: document.getElementById('servTipo')?.value || '',
        cliente: document.getElementById('servCliente')?.value || '',
    };

    if (filters.fecha_inicio && filters.fecha_fin && filters.fecha_inicio > filters.fecha_fin) {
        alert('La fecha de inicio no puede ser mayor a la fecha de fin.');
        return;
    }

    try {
        const response = await fetch(`${REP_API}?filter_servicios=1`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(filters),
        });

        if (!response.ok) {
            throw new Error('No se pudo consultar servicios.');
        }

        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
            throw new Error('Respuesta invalida al consultar servicios.');
        }

        const data = await response.json();
        window.serviciosCurrentPage = 1; // Reiniciar a la primera página al filtrar
        renderServicios(Array.isArray(data) ? data : []);
    } catch (error) {
        console.error('Error en filtrado:', error);
        window.serviciosCurrentPage = 1;
        renderServicios([]);
    }
}

function openServicioDetalleModal(servicio) {
    const modal = document.getElementById('servicioDetalleModal');
    const body = document.getElementById('servicioDetalleBody');
    const title = document.getElementById('servicioDetalleTitulo');
    const subtitle = document.getElementById('servicioDetalleSubtitulo');
    if (!modal || !body) {
        return;
    }

    if (title) {
        title.textContent = `Servicio #${escapeHtml(servicio.id)}`;
    }

    if (subtitle) {
        const estadoRaw = String(servicio.estado || 'N/A').trim();
        const estadoKey = estadoRaw.toLowerCase().replace(/\s+/g, '_');
        const estadoClassMap = {
            pendiente: 'estado-badge estado-pendiente',
            en_proceso: 'estado-badge estado-proceso',
            completado: 'estado-badge estado-completado',
            cancelado: 'estado-badge estado-cancelado',
        };
        const estadoClass = estadoClassMap[estadoKey] || 'estado-badge estado-default';

        subtitle.innerHTML = `Cliente: ${escapeHtml(servicio.cliente || 'N/A')} <span class="estado-separador">|</span> Estado: <span class="${estadoClass}">${escapeHtml(estadoRaw)}</span>`;
    }

    body.innerHTML = `
        <div class="detalle-grid">
            <div><strong>ID Servicio:</strong> ${escapeHtml(servicio.id)}</div>
            <div><strong>Cliente:</strong> ${escapeHtml(servicio.cliente || 'N/A')}</div>
            <div><strong>Fecha Solicitud:</strong> ${escapeHtml(servicio.fecha_solicitud || 'N/A')}</div>
            <div><strong>Tipo:</strong> ${escapeHtml(servicio.tipo || 'N/A')}</div>
            <div><strong>Estado:</strong> ${escapeHtml(servicio.estado || 'N/A')}</div>
            <div><strong>Responsable:</strong> ${escapeHtml(servicio.responsable || 'N/A')}</div>
            <div><strong>Fecha Finalización:</strong> ${escapeHtml(servicio.fecha_finalizacion || 'N/A')}</div>
            <div class="detalle-observaciones"><strong>Observaciones:</strong><br>${escapeHtml(servicio.observaciones || 'Sin observaciones.')}</div>
        </div>
    `;

    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
}

function closeServicioDetalleModal() {
    const modal = document.getElementById('servicioDetalleModal');
    if (!modal) {
        return;
    }

    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
}

function verDetallesServicio(id) {
    const servicio = serviciosCache.get(Number(id));
    if (!servicio) {
        alert(`No se encontró el detalle del servicio ${id}. Vuelve a filtrar para refrescar la lista.`);
        return;
    }

    openServicioDetalleModal(servicio);
}

window.verDetallesServicio = verDetallesServicio;

document.addEventListener('DOMContentLoaded', async () => {
    setupMenu();

    // Limitar fechas: máximo = ayer en todos los reportes
    const yesterday = new Date();
    yesterday.setDate(yesterday.getDate() - 1);
    const maxDate = yesterday.toISOString().split('T')[0];
    ['ventasFechaInicio','ventasFechaFin','capFechaInicio','capFechaFin',
     'clienteFechaInicio','clienteFechaFin','servFechaFin'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.max = maxDate;
    });

    // --- EXPORTAR REPORTES ---
    document.querySelectorAll('.exportar-btn').forEach((btn) => {
        btn.addEventListener('click', async (event) => {
            const reporte = btn.getAttribute('data-reporte');
            let formId = '';
            let resultBoxId = '';
            if (reporte === 'ventas') { formId = 'ventasForm'; resultBoxId = 'ventasResults'; }
            else if (reporte === 'capacitaciones') { formId = 'capacitacionesForm'; resultBoxId = 'capacitacionesResults'; }
            else if (reporte === 'cliente') { formId = 'clienteForm'; resultBoxId = 'clienteResults'; }
            if (!formId) return;
            // Verificar si hay resultados para exportar
            const box = document.getElementById(resultBoxId);
            if (!box || !box.innerHTML.trim() || box.innerText.includes('No se encontraron resultados')) {
                showCenteredModal('No hay información para exportar.');
                return;
            }
            // Modal para elegir formato
            let modal = document.getElementById('exportFormatModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'exportFormatModal';
                modal.style.position = 'fixed';
                modal.style.top = '0';
                modal.style.left = '0';
                modal.style.width = '100vw';
                modal.style.height = '100vh';
                modal.style.background = 'rgba(0,0,0,0.32)';
                modal.style.display = 'flex';
                modal.style.alignItems = 'center';
                modal.style.justifyContent = 'center';
                modal.style.zIndex = '9999';
                modal.innerHTML = `
                        <div style="background:linear-gradient(135deg,#fff 80%,#f7f7fa 100%);padding:14px 10px 10px 10px;border-radius:11px;box-shadow:0 4px 18px #0002,0 1px 4px #388e3c33;min-width:140px;max-width:80vw;text-align:center;position:relative;">
                            <span style="position:absolute;top:7px;right:10px;font-size:1.1em;color:#e53935;cursor:pointer;user-select:none;" id="closeExportFormatModalX">&times;</span>
                            <h3 style="margin-bottom:10px;font-size:0.98em;">¿En qué formato exportar?</h3>
                            <button id="exportPdfBtn" style="margin:0 7px 0 0;padding:5px 14px;border-radius:7px;background:#e53935;color:#fff;border:none;font-size:0.98em;cursor:pointer;box-shadow:0 1px 4px #e5393533;">PDF</button>
                            <button id="exportExcelBtn" style="padding:5px 14px;border-radius:7px;background:#388e3c;color:#fff;border:none;font-size:0.98em;cursor:pointer;box-shadow:0 1px 4px #388e3c33;">Excel</button>
                        </div>
                    `;
                document.body.appendChild(modal);
                modal.querySelector('#closeExportFormatModalX').onclick = () => modal.remove();
                modal.onclick = (e) => { if (e.target === modal) modal.remove(); };
            }
            // Asignar eventos
            modal.querySelector('#exportPdfBtn').onclick = async () => {
                setExportFormatAndSubmit(formId, 'pdf');
                modal.remove();
            };
            modal.querySelector('#exportExcelBtn').onclick = async () => {
                setExportFormatAndSubmit(formId, 'excel');
                modal.remove();
            };
        });
    // Helper para exportar en el formato elegido
    function setExportFormatAndSubmit(formId, format) {
        const form = document.getElementById(formId);
        if (!form) return;
        // Detectar tipo de reporte
        let action = '';
        if (formId === 'ventasForm') action = 'ventas';
        else if (formId === 'capacitacionesForm') action = 'capacitaciones';
        else if (formId === 'clienteForm') action = 'cliente';
        else return;

        // Recolectar filtros
        const data = new FormData(form);
        const params = {};
        data.forEach((v, k) => { params[k] = v; });
        params['export_format'] = format;
        params['action'] = action;

        // Enviar petición para exportar
        fetch(REP_API, {
            method: 'POST',
            body: new URLSearchParams(params),
        })
        .then(async (response) => {
            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('text/csv') || contentType.includes('application/pdf')) {
                if (!response.ok) throw new Error('No se pudo generar el archivo.');
                const blob = await response.blob();
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                const extension = contentType.includes('application/pdf') ? 'pdf' : 'csv';
                a.download = `informe_exportado_${Date.now()}.${extension}`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                URL.revokeObjectURL(url);
            } else {
                const res = await response.json();
                showCenteredModal(res?.mensaje || 'No se pudo exportar el informe.');
            }
        })
        .catch(error => showCenteredModal(error?.message || 'No se pudo exportar el informe.'));
    }
    });

    document.getElementById('cancelVentas')?.addEventListener('click', () => clearForm('ventasForm'));
    document.getElementById('cancelCap')?.addEventListener('click', () => clearForm('capacitacionesForm'));
    document.getElementById('cancelCliente')?.addEventListener('click', () => {
        clearForm('clienteForm');
        const box = document.getElementById('clienteResults');
        if (box) {
            box.innerHTML = '';
        }
    });
    document.getElementById('cancelExport')?.addEventListener('click', () => clearForm('exportForm'));

    document.getElementById('ventasForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!validateDateRange('ventasFechaInicio', 'ventasFechaFin')) {
            return;
        }
        const fInicio = document.getElementById('ventasFechaInicio')?.value || '';
        const fFin = document.getElementById('ventasFechaFin')?.value || '';
        if (fInicio > maxDate || fFin > maxDate) {
            alert('Las fechas del reporte de ventas no pueden ser posteriores a ayer.');
            return;
        }
        try {
            const payload = await submitReport('ventasForm');
            renderVentas(payload.rows || []);
        } catch (error) {
            console.error('Error en reporte de ventas:', error);
            renderEmpty('ventasResults', error?.message || 'No se pudo generar el reporte de ventas.');
        }
    });

    document.getElementById('capacitacionesForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const fInicio = document.getElementById('capFechaInicio')?.value || '';
        const fFin = document.getElementById('capFechaFin')?.value || '';
        if (fInicio && fFin && fFin < fInicio) {
            showCenteredModal('La fecha fin no debe ser anterior a la fecha inicio.');
            return;
        }
        if (fFin > maxDate) {
            showCenteredModal('La fecha fin de capacitaciones no puede ser posterior a ayer.');
            return;
        }
        try {
            const payload = await submitReport('capacitacionesForm');
            renderCapacitaciones(payload.rows || []);
        } catch (error) {
            console.error('Error en reporte de capacitaciones:', error);
            renderEmpty('capacitacionesResults', error?.message || 'No se pudo generar el reporte de capacitaciones.');
        }
    });

    document.getElementById('clienteForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!validateDateRange('clienteFechaInicio', 'clienteFechaFin')) {
            return;
        }
        const fFin = document.getElementById('clienteFechaFin')?.value || '';
        if (fFin > maxDate) {
            alert('La fecha fin de actividad de cliente no puede ser posterior a ayer.');
            return;
        }
        try {
            const payload = await submitReport('clienteForm');
            renderCliente(payload.rows || []);
        } catch (error) {
            console.error('Error en reporte de cliente:', error);
            renderEmpty('clienteResults', error?.message || 'No se pudo consultar la actividad del cliente.');
        }
    });

    document.getElementById('exportForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const box = document.getElementById('exportResults');
        if (!box) {
            return;
        }

        try {
            const payload = await submitExport('exportForm');
            if (payload?.downloaded) {
                box.innerHTML = '<p>Exportación completada.</p>';
                return;
            }
            if (payload?.success === false) {
                box.innerHTML = `<p>${escapeHtml(payload.mensaje || 'No se pudo exportar el informe.')}</p>`;
                return;
            }
            box.innerHTML = '<p>No se pudo exportar el informe.</p>';
        } catch (error) {
            console.error('Error al exportar informe:', error);
            box.innerHTML = `<p>${escapeHtml(error?.message || 'Error al exportar informe.')}</p>`;
        }
    });

    document.getElementById('filtrarServ')?.addEventListener('click', filtrarServicios);
    document.getElementById('limpiarFiltros')?.addEventListener('click', async () => {
        ['servFechaInicio', 'servFechaFin', 'servEstado', 'servTipo', 'servCliente'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) {
                el.value = '';
            }
        });
        await filtrarServicios();
    });

    document.getElementById('closeServicioDetalle')?.addEventListener('click', closeServicioDetalleModal);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeServicioDetalleModal();
        }
    });

    document.getElementById('exportarExcelServ')?.addEventListener('click', async () => {
        const filters = {
            fecha_inicio: document.getElementById('servFechaInicio')?.value || '',
            fecha_fin: document.getElementById('servFechaFin')?.value || '',
            estado: document.getElementById('servEstado')?.value || '',
            tipo: document.getElementById('servTipo')?.value || '',
            cliente: document.getElementById('servCliente')?.value || '',
        };

        try {
            const response = await fetch(`${REP_API}?export_servicios=excel`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(filters),
            });

            if (!response.ok) {
                throw new Error('No se pudo generar el archivo.');
            }

            const blob = await response.blob();
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `servicios_${Date.now()}.csv`;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        } catch (error) {
            console.error('Error al exportar servicios:', error);
            alert(error?.message || 'No se pudo exportar.');
        }
    });

    await filtrarServicios();
});
