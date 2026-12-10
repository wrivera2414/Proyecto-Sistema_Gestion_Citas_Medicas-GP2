
/**
 * MediCitas - Dashboard
 * Carga métricas reales desde la API y representa
 * los resultados mediante Chart.js.
 */

document.addEventListener('DOMContentLoaded', () => {
    const filtroForm = document.getElementById('dashboard-filtro-form');
    const fechaInput = document.getElementById('dashboard-fecha');

    if (!filtroForm) {
        console.error('No se encontró el formulario del Dashboard.');
        return;
    }

    if (typeof AppApi === 'undefined') {
        console.error('No se ha cargado js/api.js.');
        return;
    }

    if (typeof Chart === 'undefined') {
        AppApi.showAlert(
            'dashboard-alert',
            'No se pudo cargar Chart.js. Comprueba tu conexión a internet.',
            'error'
        );
        return;
    }

    // ---------------------------------------------------------
    // CONFIGURACIÓN VISUAL
    // ---------------------------------------------------------

    const colores = {
        teal: '#0f766e',
        blue: '#3b82f6',
        purple: '#8b5cf6',
        orange: '#f59e0b',
        red: '#ef4444',
        green: '#22c55e',
        gray: '#94a3b8',
        grid: '#e9eef5',
        text: '#64748b'
    };

    const paleta = [
        '#0f766e',
        '#3b82f6',
        '#8b5cf6',
        '#f59e0b',
        '#ec4899',
        '#06b6d4',
        '#22c55e',
        '#f97316'
    ];

    const graficas = {
        estados: null,
        especialidades: null,
        metodosPago: null,
        facturacion: null
    };

    // ---------------------------------------------------------
    // MENSAJE PARA GRÁFICAS SIN REGISTROS
    // ---------------------------------------------------------

    const pluginSinDatos = {
        id: 'mensajeSinDatos',

        afterDraw(chart) {
            const datasets = chart.data.datasets || [];

            const tieneDatos = datasets.some(dataset =>
                (dataset.data || []).some(valor => Number(valor) > 0)
            );

            if (tieneDatos) return;

            const area = chart.chartArea;

            if (!area) return;

            const ctx = chart.ctx;

            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = colores.text;
            ctx.font = '13px system-ui, sans-serif';

            ctx.fillText(
                'Sin registros disponibles',
                (area.left + area.right) / 2,
                (area.top + area.bottom) / 2
            );

            ctx.restore();
        }
    };

    Chart.register(pluginSinDatos);

    // ---------------------------------------------------------
    // OPCIONES GENERALES DE CHART.JS
    // ---------------------------------------------------------

    const opcionesBase = {
        responsive: true,
        maintainAspectRatio: false,

        animation: {
            duration: 650
        },

        plugins: {
            legend: {
                position: 'bottom',

                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    padding: 18,
                    color: colores.text,

                    font: {
                        size: 12
                    }
                }
            },

            tooltip: {
                backgroundColor: '#0f172a',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                padding: 12,
                cornerRadius: 8
            }
        }
    };

    const opcionesBarras = {
        responsive: true,
        maintainAspectRatio: false,

        animation: {
            duration: 650
        },

        plugins: {
            legend: {
                display: false
            },

            tooltip: {
                backgroundColor: '#0f172a',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                padding: 12,
                cornerRadius: 8
            }
        },

        scales: {
            x: {
                grid: {
                    display: false
                },

                ticks: {
                    color: colores.text,
                    font: {
                        size: 11
                    }
                },

                border: {
                    display: false
                }
            },

            y: {
                beginAtZero: true,

                grid: {
                    color: colores.grid
                },

                ticks: {
                    precision: 0,
                    color: colores.text,
                    font: {
                        size: 11
                    }
                },

                border: {
                    display: false
                }
            }
        }
    };

    // ---------------------------------------------------------
    // CARGAR INFORMACIÓN DEL DASHBOARD
    // ---------------------------------------------------------

    async function cargarDashboard() {
        AppApi.hideAlert('dashboard-alert');

        const boton = filtroForm.querySelector('button[type="submit"]');

        if (boton) {
            boton.disabled = true;
        }

        try {
            const fecha = fechaInput?.value || '';

            const respuesta = await AppApi.request('dashboard', {
                accion: 'resumen',
                fecha: fecha
            });

            if (!respuesta || respuesta.ok === false || !respuesta.data) {
                throw new Error(
                    respuesta?.mensaje || 'La API no devolvió información válida.'
                );
            }

            renderizarDashboard(respuesta.data);

            // Cargar las próximas citas de manera independiente.
            await cargarProximasCitas();

        } catch (error) {
            console.error('Error al cargar el Dashboard:', error);

            AppApi.showAlert(
                'dashboard-alert',
                error.message || 'No se pudieron cargar las métricas.',
                'error'
            );

        } finally {
            if (boton) {
                boton.disabled = false;
            }
        }
    }

    // ---------------------------------------------------------
    // ACTUALIZAR TODO EL DASHBOARD
    // ---------------------------------------------------------

    function renderizarDashboard(data) {
        // Indicadores principales.
        establecerTexto(
            'kpi-citas-dia',
            formatearNumero(data.citas_del_dia)
        );

        establecerTexto(
            'kpi-fecha-ref',
            `Fecha: ${data.fecha_referencia || '-'}`
        );

        establecerTexto(
            'kpi-total-pacientes',
            formatearNumero(data.total_pacientes)
        );

        establecerTexto(
            'kpi-total-medicos',
            formatearNumero(data.total_medicos)
        );

        establecerTexto(
            'kpi-ingresos-mes',
            AppApi.formatCurrency(data.ingresos_del_mes ?? 0)
        );

        // Resumen de estados de las citas.
        establecerTexto(
            'kpi-pendientes-completadas',
            `${formatearNumero(data.citas_pendientes)} / ${formatearNumero(data.citas_completadas)}`
        );

        establecerTexto(
            'kpi-citas-detalle',
            `Confirmadas: ${formatearNumero(data.citas_confirmadas)} · Canceladas: ${formatearNumero(data.citas_canceladas)}`
        );

        // Datos de las gráficas.
        const especialidades = Array.isArray(data.citas_por_especialidad)
            ? data.citas_por_especialidad
            : [];

        const metodosPago = Array.isArray(data.ingresos_por_metodo_pago)
            ? data.ingresos_por_metodo_pago
            : [];

        const facturacion = Array.isArray(data.facturacion_por_estado)
            ? data.facturacion_por_estado
            : [];

        renderizarGraficaEstados(data);
        renderizarGraficaEspecialidades(especialidades);
        renderizarGraficaMetodosPago(metodosPago);
        renderizarGraficaFacturacion(facturacion);

        // Tablas inferiores.
        renderizarTablaMetodosPago(metodosPago);
        renderizarTablaFacturacion(facturacion);
    }

    // ---------------------------------------------------------
    // PRÓXIMAS CITAS
    // ---------------------------------------------------------

    async function cargarProximasCitas() {
        const tbody = document.getElementById('dashboard-proximas-citas');

        if (!tbody) {
            console.warn('No se encontró la tabla de próximas citas.');
            return;
        }

        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-secondary py-4">
                    Cargando próximas citas...
                </td>
            </tr>
        `;

        try {
            const respuesta = await AppApi.request('dashboard', {
                accion: 'proximas_citas'
            });

            if (!respuesta || respuesta.ok === false) {
                throw new Error(
                    respuesta?.mensaje || 'No se pudieron obtener las próximas citas.'
                );
            }

            const citas = Array.isArray(respuesta.data)
                ? respuesta.data
                : [];

            console.log('Próximas citas recibidas:', citas);

            renderizarTablaProximasCitas(citas);

        } catch (error) {
            console.error('Error al cargar próximas citas:', error);

            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-danger py-4">
                        No se pudieron cargar las próximas citas.
                    </td>
                </tr>
            `;
        }
    }

    // ---------------------------------------------------------
    // NORMALIZAR ESTADO DE LAS CITAS
    // ---------------------------------------------------------

    function obtenerEstadoCita(cita) {
        const valor =
            cita.estado ??
            cita.estatus ??
            cita.status ??
            cita.Estado ??
            '';

        const estado = String(valor).trim().toLowerCase();

        const estadosValidos = {
            pendiente: 'Pendiente',
            confirmada: 'Confirmada',
            cancelada: 'Cancelada',
            atendida: 'Atendida'
        };

        return estadosValidos[estado] || 'Sin estado';
    }

    // ---------------------------------------------------------
    // CLASE VISUAL DEL ESTADO
    // ---------------------------------------------------------

    function obtenerClaseEstado(estado) {
        const clases = {
            'Pendiente': 'background:#fff3cd;color:#856404;',
            'Confirmada': 'background:#d1e7dd;color:#146c43;',
            'Cancelada': 'background:#f8d7da;color:#842029;',
            'Atendida': 'background:#cfe2ff;color:#084298;',
            'Sin estado': 'background:#e2e3e5;color:#41464b;'
        };

        return clases[estado] || clases['Sin estado'];
    }

    // ---------------------------------------------------------
    // RENDERIZAR TABLA DE PRÓXIMAS CITAS
    // ---------------------------------------------------------

    function renderizarTablaProximasCitas(citas) {
        const tbody = document.getElementById('dashboard-proximas-citas');

        if (!tbody) return;

        if (!citas.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-secondary py-4">
                        <i class="bi bi-calendar-x me-2"></i>
                        No hay próximas citas registradas.
                    </td>
                </tr>
            `;

            return;
        }

        tbody.innerHTML = citas.map(cita => {
            const paciente = AppApi.escapeHtml(
                cita.paciente || 'Paciente no disponible'
            );

            const medico = AppApi.escapeHtml(
                cita.medico || 'Médico no disponible'
            );

            const fecha = AppApi.escapeHtml(
                formatearFecha(cita.fecha)
            );

            const hora = AppApi.escapeHtml(
                formatearHora(cita.hora)
            );

            const estado = obtenerEstadoCita(cita);
            const estadoSeguro = AppApi.escapeHtml(estado);
            const estiloEstado = obtenerClaseEstado(estado);

            return `
                <tr>
                    <td>${paciente}</td>
                    <td>${medico}</td>
                    <td>${fecha}</td>
                    <td>${hora}</td>
                    <td>
                        <span
                            class="d-inline-block rounded-pill px-3 py-1 fw-semibold"
                            style="${estiloEstado};font-size:12px;white-space:nowrap;">
                            ${estadoSeguro}
                        </span>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // ---------------------------------------------------------
    // FORMATO DE FECHA Y HORA
    // ---------------------------------------------------------

    function formatearFecha(fecha) {
        if (!fecha) return '-';

        const partes = String(fecha).split('-');

        if (partes.length !== 3) {
            return String(fecha);
        }

        return `${partes[2]}/${partes[1]}/${partes[0]}`;
    }

    function formatearHora(hora) {
        if (!hora) return '-';

        return String(hora).substring(0, 5);
    }

    // ---------------------------------------------------------
    // 1. GRÁFICA: ESTADO DE LAS CITAS
    // ---------------------------------------------------------

    function renderizarGraficaEstados(data) {
        const canvas = document.getElementById('chart-citas-estado');

        if (!canvas) return;

        const labels = [
            'Pendientes',
            'Confirmadas',
            'Atendidas',
            'Canceladas'
        ];

        const valores = [
            Number(data.citas_pendientes) || 0,
            Number(data.citas_confirmadas) || 0,
            Number(data.citas_completadas) || 0,
            Number(data.citas_canceladas) || 0
        ];

        crearGrafica('estados', canvas, {
            type: 'doughnut',

            data: {
                labels: labels,

                datasets: [{
                    data: valores,

                    backgroundColor: [
                        colores.orange,
                        colores.blue,
                        colores.green,
                        colores.red
                    ],

                    borderWidth: 0,
                    hoverOffset: 8,
                    spacing: 3
                }]
            },

            options: {
                ...opcionesBase,
                cutout: '68%'
            }
        });
    }

    // ---------------------------------------------------------
    // 2. GRÁFICA: CITAS POR ESPECIALIDAD
    // ---------------------------------------------------------

    function renderizarGraficaEspecialidades(items) {
        const canvas = document.getElementById('chart-especialidades');

        if (!canvas) return;

        const labels = items.map(item =>
            String(item.especialidad || 'Sin nombre')
        );

        const valores = items.map(item =>
            Number(item.total_citas) || 0
        );

        crearGrafica('especialidades', canvas, {
            type: 'bar',

            data: {
                labels: labels,

                datasets: [{
                    label: 'Citas registradas',
                    data: valores,

                    backgroundColor: labels.map(
                        (_, index) => paleta[index % paleta.length]
                    ),

                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 45
                }]
            },

            options: {
                ...opcionesBarras,

                indexAxis: 'y',

                scales: {
                    x: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: colores.text
                        },

                        grid: {
                            color: colores.grid
                        },

                        border: {
                            display: false
                        }
                    },

                    y: {
                        ticks: {
                            color: colores.text
                        },

                        grid: {
                            display: false
                        },

                        border: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // ---------------------------------------------------------
    // 3. GRÁFICA: INGRESOS POR MÉTODO DE PAGO
    // ---------------------------------------------------------

    function renderizarGraficaMetodosPago(items) {
        const canvas = document.getElementById('chart-metodos-pago');

        if (!canvas) return;

        const labels = items.map(item =>
            String(item.metodo_pago || 'No especificado')
        );

        const valores = items.map(item =>
            Number(item.total_ingresos) || 0
        );

        crearGrafica('metodosPago', canvas, {
            type: 'doughnut',

            data: {
                labels: labels,

                datasets: [{
                    data: valores,

                    backgroundColor: labels.map(
                        (_, index) => paleta[index % paleta.length]
                    ),

                    borderWidth: 0,
                    hoverOffset: 8,
                    spacing: 3
                }]
            },

            options: {
                ...opcionesBase,

                cutout: '65%',

                plugins: {
                    ...opcionesBase.plugins,

                    tooltip: {
                        ...opcionesBase.plugins.tooltip,

                        callbacks: {
                            label(context) {
                                return `${context.label}: ${AppApi.formatCurrency(context.raw)}`;
                            }
                        }
                    }
                }
            }
        });
    }

    // ---------------------------------------------------------
    // 4. GRÁFICA: RESUMEN DE FACTURACIÓN
    // ---------------------------------------------------------

    function renderizarGraficaFacturacion(items) {
        const canvas = document.getElementById('chart-facturacion');

        if (!canvas) return;

        const labels = items.map(item =>
            String(item.estado || 'Sin estado')
        );

        const valores = items.map(item =>
            Number(item.monto_total) || 0
        );

        crearGrafica('facturacion', canvas, {
            type: 'bar',

            data: {
                labels: labels,

                datasets: [{
                    label: 'Monto facturado',
                    data: valores,

                    backgroundColor: labels.map(
                        (_, index) => paleta[index % paleta.length]
                    ),

                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 65
                }]
            },

            options: {
                ...opcionesBarras,

                plugins: {
                    ...opcionesBarras.plugins,

                    tooltip: {
                        ...opcionesBarras.plugins.tooltip,

                        callbacks: {
                            label(context) {
                                return AppApi.formatCurrency(context.raw);
                            }
                        }
                    }
                },

                scales: {
                    ...opcionesBarras.scales,

                    y: {
                        ...opcionesBarras.scales.y,

                        ticks: {
                            color: colores.text,

                            callback(valor) {
                                return 'L. ' +
                                    Number(valor).toLocaleString('es-HN');
                            }
                        }
                    }
                }
            }
        });
    }

    // ---------------------------------------------------------
    // CREAR O ACTUALIZAR UNA GRÁFICA
    // ---------------------------------------------------------

    function crearGrafica(nombre, canvas, configuracion) {
        if (graficas[nombre]) {
            graficas[nombre].destroy();
        }

        graficas[nombre] = new Chart(canvas, configuracion);
    }

    // ---------------------------------------------------------
    // TABLA: MÉTODOS DE PAGO
    // ---------------------------------------------------------

    function renderizarTablaMetodosPago(items) {
        const tbody = document.getElementById('dashboard-metodos-body');

        if (!tbody) return;

        if (!items.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center text-secondary py-3">
                        Sin pagos registrados este mes.
                    </td>
                </tr>
            `;

            return;
        }

        tbody.innerHTML = items.map(item => `
            <tr>
                <td>
                    ${AppApi.escapeHtml(item.metodo_pago || 'No especificado')}
                </td>

                <td class="text-end">
                    ${formatearNumero(item.cantidad_pagos)}
                </td>

                <td class="text-end fw-semibold">
                    ${AppApi.formatCurrency(item.total_ingresos)}
                </td>
            </tr>
        `).join('');
    }

    // ---------------------------------------------------------
    // TABLA: FACTURACIÓN
    // ---------------------------------------------------------

    function renderizarTablaFacturacion(items) {
        const tbody = document.getElementById('dashboard-facturacion-body');

        if (!tbody) return;

        if (!items.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center text-secondary py-3">
                        Sin facturas registradas.
                    </td>
                </tr>
            `;

            return;
        }

        tbody.innerHTML = items.map(item => `
            <tr>
                <td>
                    <span class="${AppApi.badgeClass(item.estado)}">
                        ${AppApi.escapeHtml(item.estado || 'Sin estado')}
                    </span>
                </td>

                <td class="text-end">
                    ${formatearNumero(item.cantidad_facturas)}
                </td>

                <td class="text-end fw-semibold">
                    ${AppApi.formatCurrency(item.monto_total)}
                </td>
            </tr>
        `).join('');
    }

    // ---------------------------------------------------------
    // FUNCIONES AUXILIARES
    // ---------------------------------------------------------

    function establecerTexto(id, valor) {
        const elemento = document.getElementById(id);

        if (elemento) {
            elemento.textContent = String(valor);
        }
    }

    function formatearNumero(valor) {
        const numero = Number(valor);

        return (Number.isFinite(numero) ? numero : 0)
            .toLocaleString('es-HN');
    }

    // ---------------------------------------------------------
    // FILTRO DE FECHA
    // ---------------------------------------------------------

    filtroForm.addEventListener('submit', (event) => {
    event.preventDefault();
    cargarDashboard();
});

// CARGA INICIAL
cargarDashboard();
});
