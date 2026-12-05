/**
 * Lógica de interfaz para Facturación, Pagos e Historial por Paciente.
 */
document.addEventListener('DOMContentLoaded', () => {
    const tablaFacturas = document.getElementById('facturas-body');
    if (!tablaFacturas) return;

    const filtroEstado = document.getElementById('filtro-estado-factura');
    const btnRecargar = document.getElementById('btn-recargar-facturas');
    const formFactura = document.getElementById('form-nueva-factura');
    const formPago = document.getElementById('form-registrar-pago');
    const formHistorial = document.getElementById('form-historial-paciente');

    async function cargarFacturas() {
        AppApi.hideAlert('facturacion-alert');
        try {
            const res = await AppApi.request('facturacion', {
                accion: 'listar',
                estado: filtroEstado?.value || '',
            });
            renderFacturas(res.data || []);
        } catch (error) {
            AppApi.showAlert('facturacion-alert', error.message, 'error');
        }
    }

    function renderFacturas(facturas) {
        if (!facturas.length) {
            tablaFacturas.innerHTML = '<tr><td colspan="8" class="empty-state">No se encontraron facturas.</td></tr>';
            return;
        }

        tablaFacturas.innerHTML = facturas
            .map(
                (f) => `
                <tr>
                    <td>#${Number(f.id_factura)}</td>
                    <td>#${Number(f.id_cita)}</td>
                    <td>${AppApi.escapeHtml(f.paciente)}</td>
                    <td>${AppApi.escapeHtml(f.fecha_factura)}</td>
                    <td class="text-right">${AppApi.formatCurrency(f.total)}</td>
                    <td class="text-right">${AppApi.formatCurrency(f.total_pagado)}</td>
                    <td><span class="${AppApi.badgeClass(f.estado)}">${AppApi.escapeHtml(f.estado)}</span></td>
                    <td>
                        <div class="actions-cell">
                            <button type="button" class="btn btn-secondary btn-sm" data-accion="ver" data-id="${Number(f.id_factura)}">Detalle</button>
                            <button type="button" class="btn btn-secondary btn-sm" data-accion="estado" data-id="${Number(f.id_factura)}" data-estado="Pagada">Pagada</button>
                            <button type="button" class="btn btn-danger btn-sm" data-accion="estado" data-id="${Number(f.id_factura)}" data-estado="Anulada">Anular</button>
                        </div>
                    </td>
                </tr>
            `
            )
            .join('');
    }

    async function verDetalleFactura(idFactura) {
        try {
            const res = await AppApi.request('facturacion', {
                accion: 'detalle',
                id_factura: idFactura,
            });
            const f = res.data;
            const pagos = f?.pagos || [];
            const detalleEl = document.getElementById('factura-detalle-box');
            if (!detalleEl || !f) return;

            const listaPagos = pagos.length
                ? pagos
                      .map(
                          (p) => `
                        <tr>
                            <td>#${Number(p.id_pago)}</td>
                            <td>${AppApi.escapeHtml(p.fecha_pago)}</td>
                            <td>${AppApi.escapeHtml(p.metodo_pago)}</td>
                            <td class="text-right">${AppApi.formatCurrency(p.monto)}</td>
                        </tr>`
                      )
                      .join('')
                : '<tr><td colspan="4" class="empty-state">Sin pagos registrados.</td></tr>';

            detalleEl.innerHTML = `
                <p><strong>Factura #${Number(f.id_factura)}</strong> · Paciente: ${AppApi.escapeHtml(f.paciente)} · Estado: <span class="${AppApi.badgeClass(f.estado)}">${AppApi.escapeHtml(f.estado)}</span></p>
                <p class="topbar-subtitle">Total: ${AppApi.formatCurrency(f.total)} · Pagado: ${AppApi.formatCurrency(f.total_pagado)} · Saldo pendiente: ${AppApi.formatCurrency(f.saldo_pendiente)}</p>
                <div class="table-responsive" style="margin-top: 0.75rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Pago</th>
                                <th>Fecha</th>
                                <th>Método</th>
                                <th class="text-right">Monto</th>
                            </tr>
                        </thead>
                        <tbody>${listaPagos}</tbody>
                    </table>
                </div>
            `;

            const inputPagoFactura = document.getElementById('pago-id-factura');
            if (inputPagoFactura) inputPagoFactura.value = String(f.id_factura);
        } catch (error) {
            AppApi.showAlert('facturacion-alert', error.message, 'error');
        }
    }

    async function cambiarEstadoFactura(idFactura, estado) {
        try {
            const res = await AppApi.request(
                'facturacion',
                {
                    accion: 'cambiar_estado',
                    id_factura: idFactura,
                    estado,
                },
                { method: 'POST' }
            );
            AppApi.showAlert('facturacion-alert', res.mensaje, 'success');
            await cargarFacturas();
        } catch (error) {
            AppApi.showAlert('facturacion-alert', error.message, 'error');
        }
    }

    formFactura?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const datos = Object.fromEntries(new FormData(formFactura).entries());
        datos.accion = 'generar_factura';

        try {
            const res = await AppApi.request('facturacion', datos, { method: 'POST' });
            AppApi.showAlert('facturacion-alert', res.mensaje, 'success');
            formFactura.reset();
            await cargarFacturas();
        } catch (error) {
            AppApi.showAlert('facturacion-alert', error.message, 'error');
        }
    });

    formPago?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const datos = Object.fromEntries(new FormData(formPago).entries());
        datos.accion = 'registrar_pago';

        try {
            const res = await AppApi.request('facturacion', datos, { method: 'POST' });
            AppApi.showAlert('facturacion-alert', res.mensaje, 'success');
            formPago.reset();
            await cargarFacturas();
            if (datos.id_factura) {
                await verDetalleFactura(Number(datos.id_factura));
            }
        } catch (error) {
            AppApi.showAlert('facturacion-alert', error.message, 'error');
        }
    });

    formHistorial?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const idPaciente = document.getElementById('historial-id-paciente')?.value || '';
        const tbody = document.getElementById('historial-paciente-body');
        if (!tbody) return;

        try {
            const res = await AppApi.request('facturacion', {
                accion: 'historial_paciente',
                id_paciente: idPaciente,
            });
            const facturas = res.data?.facturas || [];
            if (!facturas.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="empty-state">Este paciente no tiene facturas registradas.</td></tr>';
                return;
            }
            tbody.innerHTML = facturas
                .map(
                    (f) => `
                    <tr>
                        <td>#${Number(f.id_factura)}</td>
                        <td>${AppApi.escapeHtml(f.fecha_factura)}</td>
                        <td>${AppApi.escapeHtml(f.medico)}</td>
                        <td class="text-right">${AppApi.formatCurrency(f.total)}</td>
                        <td class="text-right">${AppApi.formatCurrency(f.saldo_pendiente)}</td>
                        <td><span class="${AppApi.badgeClass(f.estado)}">${AppApi.escapeHtml(f.estado)}</span></td>
                    </tr>`
                )
                .join('');
        } catch (error) {
            AppApi.showAlert('facturacion-alert', error.message, 'error');
        }
    });

    tablaFacturas.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-accion]');
        if (!button) return;

        const idFactura = Number(button.dataset.id);
        const accion = button.dataset.accion;

        if (accion === 'ver') {
            verDetalleFactura(idFactura);
        } else if (accion === 'estado') {
            cambiarEstadoFactura(idFactura, button.dataset.estado || 'Pendiente');
        }
    });

    filtroEstado?.addEventListener('change', cargarFacturas);
    btnRecargar?.addEventListener('click', cargarFacturas);

    cargarFacturas();
});
