"use strict";

const raizCalendario = document.getElementById("calendarioCitas");
const errorCalendario = document.getElementById("errorCalendarioCitas");

function mostrarErrorCalendario(mensaje) {
    errorCalendario.textContent = mensaje;
    errorCalendario.classList.remove("d-none");
}

if (typeof FullCalendar === "undefined") {
    mostrarErrorCalendario("No se pudo cargar el calendario. Verifica tu conexión e inténtalo nuevamente.");
} else {
    const coloresEstado = {
        Pendiente: {background: "#f4cf67", text: "#4b3b0d"},
        Confirmada: {background: "#55d9d0", text: "#123c3a"},
        Atendida: {background: "#86c9ed", text: "#153b52"},
        Cancelada: {background: "#d8dee8", text: "#394454"}
    };

    const calendario = new FullCalendar.Calendar(raizCalendario, {
        initialView: "timeGridWeek",
        locale: "es",
        timeZone: "local",
        firstDay: 1,
        nowIndicator: true,
        height: "auto",
        expandRows: true,
        allDaySlot: false,
        slotMinTime: "06:00:00",
        slotMaxTime: "22:00:00",
        slotDuration: "00:30:00",
        scrollTime: "08:00:00",
        headerToolbar: {
            left: "prev,next today",
            center: "title",
            right: "timeGridWeek,dayGridMonth"
        },
        buttonText: {
            today: "Hoy",
            week: "Semana",
            month: "Mes"
        },
        eventTimeFormat: {
            hour: "2-digit",
            minute: "2-digit",
            hour12: true
        },
        events: async (info, successCallback, failureCallback) => {
            errorCalendario.classList.add("d-none");
            const parametros = new URLSearchParams({
                api: "citas",
                accion: "calendario",
                inicio: info.startStr.slice(0, 10),
                fin: info.endStr.slice(0, 10)
            });

            try {
                const respuesta = await fetch("index.php?" + parametros, {
                    headers: {"Accept": "application/json"}
                });
                if (respuesta.status === 401) {
                    window.location.href = "login.php";
                    throw new Error("Tu sesión expiró. Inicia sesión nuevamente.");
                }

                const resultado = await respuesta.json();
                if (!respuesta.ok || !resultado.success || !Array.isArray(resultado.data)) {
                    throw new Error(resultado.message || "No se pudieron cargar las citas del calendario.");
                }

                successCallback(resultado.data.map(cita => {
                    const colores = coloresEstado[cita.estado] || coloresEstado.Pendiente;
                    return {
                        id: String(cita.id_cita),
                        title: cita.paciente,
                        start: `${cita.fecha}T${cita.hora}`,
                        end: `${cita.fecha}T${cita.hora_fin}`,
                        backgroundColor: colores.background,
                        borderColor: colores.background,
                        textColor: colores.text,
                        extendedProps: {
                            medico: cita.medico,
                            estado: cita.estado
                        }
                    };
                }));
            } catch (error) {
                mostrarErrorCalendario(error.message || "No se pudieron cargar las citas del calendario.");
                failureCallback(error);
            }
        },
        eventContent: info => {
            const contenido = document.createElement("div");
            contenido.className = "appointment-calendar-event";

            const hora = document.createElement("span");
            hora.className = "appointment-calendar-event-time";
            hora.textContent = info.timeText;
            contenido.appendChild(hora);

            const paciente = document.createElement("strong");
            paciente.textContent = info.event.title;
            contenido.appendChild(paciente);

            const medico = document.createElement("span");
            medico.textContent = info.event.extendedProps.medico;
            contenido.appendChild(medico);

            return {domNodes: [contenido]};
        },
        eventDidMount: info => {
            info.el.title = `${info.event.title} · ${info.event.extendedProps.medico} · ${info.event.extendedProps.estado}`;
        }
    });

    calendario.render();
}
