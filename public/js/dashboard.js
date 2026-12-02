/**
 * Lógica de interfaz para el Dashboard de métricas.
 */
document.addEventListener('DOMContentLoaded', () => {
    const fechaInput = document.getElementById('dashboard-fecha');
    const filtroForm = document.getElementById('dashboard-filtro-form');

    if (!filtroForm) return;

    async function cargarDashboard() {
        AppApi.hideAlert('dashboard-alert');
        const fecha = fechaInput?.value || '';

        try {
            const res = await AppApi.request('dashboard', {
                accion: 'resumen',
                fecha,
            });
            renderMetricas(res.data || {});
        } catch (error) {
            AppApi.showAlert('dashboard-alert', error.message, 'error');
        }
    }

    function renderMetricas(data) {
        setText('kpi-citas-dia', data.citas_del_dia ?? 0);
        setText('kpi-fecha-ref', `Fecha: ${data.fecha_referencia ?? '-'}`);
        setText('kpi-ingresos-mes', AppApi.formatCurrency(data.ingresos_del_mes ?? 0));
        setText(
            'kpi-pendientes-completadas',
            `${data.citas_pendientes ?? 0} / ${data.citas_completadas ?? 0}`
        );
        setText(
            'kpi-citas-detalle',
            `Confirmadas: ${data.citas_confirmadas ?? 0} · Canceladas: ${data.citas_canceladas ?? 0}`
        );
        setText(
            'kpi-pacientes-medicos',
            `${data.total_pacientes ?? 0} / ${data.total_medicos ?? 0}`
        );

        renderEspecialidades(data.citas_por_especialidad || []);
        renderMetodosPago(data.ingresos_por_metodo_pago || []);
        renderResumenFacturacion(data.facturacion_por_estado || []);
    }

    function renderEspecialidades(items) {
        const container = document.getElementById('dashboard-especialidades');
        if (!container) return;

        if (!items.length) {
            container.innerHTML = '<p class="empty-state">No hay citas registradas por especialidad.</p>';
            return;
        }

        const max = Math.max(...items.map((item) => Number(item.total_citas) || 0), 1);

        container.innerHTML = items
            .map((item) => {
                const total = Number(item.total_citas) || 0;
                const width = Math.round((total / max) * 100);
                return `
                    <div>
                        <div class="progress-row-head">
                            <span>${AppApi.escapeHtml(item.especialidad)}</span>
                            <strong>${total} citas</strong>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: ${width}%"></div>
                        </div>
                    </div>
                `;
            })
            .join('');
    }

    function renderMetodosPago(items) {
        const tbody = document.getElementById('dashboard-metodos-body');
        if (!tbody) return;

        if (!items.length) {
            tbody.innerHTML = '<tr><td colspan="3" class="empty-state">Sin pagos registrados este mes.</td></tr>';
            return;
        }

        tbody.innerHTML = items
            .map(
                (item) => `
                <tr>
                    <td>${AppApi.escapeHtml(item.metodo_pago)}</td>
                    <td class="text-right">${Number(item.cantidad_pagos) || 0}</td>
                    <td class="text-right">${AppApi.formatCurrency(item.total_ingresos)}</td>
                </tr>
            `
            )
            .join('');
    }

    function renderResumenFacturacion(items) {
        const tbody = document.getElementById('dashboard-facturacion-body');
        if (!tbody) return;

        if (!items.length) {
            tbody.innerHTML = '<tr><td colspan="3" class="empty-state">Sin facturas registradas.</td></tr>';
            return;
        }

        tbody.innerHTML = items
            .map(
                (item) => `
                <tr>
                    <td><span class="${AppApi.badgeClass(item.estado)}">${AppApi.escapeHtml(item.estado)}</span></td>
                    <td class="text-right">${Number(item.cantidad_facturas) || 0}</td>
                    <td class="text-right">${AppApi.formatCurrency(item.monto_total)}</td>
                </tr>
            `
            )
            .join('');
    }

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = String(value);
    }

    filtroForm.addEventListener('submit', (event) => {
        event.preventDefault();
        cargarDashboard();
    });

    cargarDashboard();
});
