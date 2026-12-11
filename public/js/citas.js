"use strict";

const elemento = id => document.getElementById(id);
const formulario = elemento("formCita");
const tabla = elemento("tablaCitas");
const modal = elemento("modalCita");
const botonGuardar = formulario.querySelector("button[type=submit]");
const buscador = elemento("buscarCita");
const filtroEstado = elemento("filtroEstado");
const filtroFecha = elemento("filtroFecha");
const mensaje = elemento("mensajeAgenda");
const selectorMedico = elemento("idMedico");
const campoFechaCita = elemento("fechaCita");
const campoHoraInicio = elemento("horaInicio");
const campoHoraFin = elemento("horaFin");
const mensajeDisponibilidad = elemento("disponibilidadMedico");
const toastConfirmarCancelar = elemento("toastConfirmarCancelarCita");
const toastResultadoCita = elemento("toastResultadoCita");
const botonConfirmarCancelar = elemento("botonConfirmarCancelarCita");
const botonNoCancelar = elemento("botonNoCancelarCita");
const botonCerrarConfirmacion = elemento("cerrarConfirmacionCancelarCita");
const anterior = elemento("citasAnterior");
const siguiente = elemento("citasSiguiente");
const soloLectura = document.body.dataset.soloLectura === "true";
let citas = [];
let citaEditando = null;
let citaPendienteCancelar = null;
let botonCitaPendiente = null;
let pagina = 1;
let filtroPendiente;
let cargaPendiente;
let horariosMedico = [];
let solicitudHorarios = 0;

async function consultarCitas(parametros, datos, signal) {
    const consulta = new URLSearchParams({api: "citas", ...parametros});
    const opciones = datos ? {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-Token": formulario.dataset.csrf
        },
        body: JSON.stringify(datos)
    } : {signal};

    const respuesta = await fetch("index.php?" + consulta, opciones);
    if (respuesta.status === 401) {
        window.location.href = "login.php";
        throw new Error("Iniciá sesión para continuar.");
    }
    const resultado = await respuesta.json();
    if (!respuesta.ok || !resultado.success) {
        throw new Error(resultado.message || "No se pudo procesar la solicitud.");
    }
    return resultado.data;
}

function mostrarToastCita(texto, exito = true) {
    elemento("mensajeToastCita").textContent = texto;
    toastResultadoCita.classList.remove("text-bg-success", "text-bg-danger");
    toastResultadoCita.classList.add(exito ? "text-bg-success" : "text-bg-danger");
    bootstrap.Toast.getOrCreateInstance(toastResultadoCita, {delay: 3500}).show();
}

function filaInformativa(texto) {
    const celda = tabla.insertRow().insertCell();
    celda.colSpan = 8;
    celda.className = "empty-state";
    celda.textContent = texto;
}

function botonAccion(titulo, icono, clase, accion) {
    const boton = document.createElement("button");
    boton.type = "button";
    boton.className = "btn btn-sm " + clase;
    boton.title = titulo;
    boton.setAttribute("aria-label", titulo);
    const imagen = document.createElement("i");
    imagen.className = "bi " + icono;
    imagen.setAttribute("aria-hidden", "true");
    boton.append(imagen);
    boton.addEventListener("click", accion);
    return boton;
}

function mostrarCitas() {
    tabla.replaceChildren();
    if (!citas.length) {
        filaInformativa("No se encontraron citas.");
        return;
    }

    const clases = {
        Pendiente: "status-pendiente",
        Confirmada: "status-confirmada",
        Cancelada: "status-cancelada",
        Atendida: "status-atendida"
    };
    for (const cita of citas) {
        const fila = tabla.insertRow();
        const horario = cita.hora + " a " + cita.hora_fin;
        const valores = ["#" + cita.id_cita, cita.paciente, cita.medico, cita.fecha,
            horario, cita.motivo || "—"];
        for (const valor of valores) {
            fila.insertCell().textContent = valor;
        }
        const estado = document.createElement("span");
        estado.className = "status-badge " + (clases[cita.estado] || "");
        estado.textContent = cita.estado || "Sin estado";
        fila.insertCell().append(estado);

        const acciones = fila.insertCell();
        if (soloLectura) {
            acciones.textContent = "Solo lectura";
        } else {
            const botones = document.createElement("div");
            botones.className = "d-flex gap-1";
            botones.append(botonAccion("Editar cita", "bi-pencil", "btn-outline-primary", () => editarCita(cita)));
            if (cita.estado !== "Cancelada") {
                botones.append(botonAccion("Cancelar cita", "bi-x-circle", "btn-outline-danger",
                    evento => cancelarCita(cita, evento.currentTarget)));
            }
            acciones.append(botones);
        }
    }
}

async function cargarAgenda(destino = 1) {
    window.clearTimeout(filtroPendiente);
    cargaPendiente?.abort();
    const carga = new AbortController();
    cargaPendiente = carga;
    mensaje.textContent = "";
    anterior.disabled = true;
    siguiente.disabled = true;
    try {
        const datos = await consultarCitas({
            accion: "agenda",
            pagina: destino,
            buscar: buscador.value.trim(),
            estado: filtroEstado.value,
            fecha: filtroFecha.value
        }, null, carga.signal);
        if (carga.signal.aborted) return;
        citas = datos.citas;
        pagina = datos.pagina;
        elemento("paginaCitas").textContent = "Página " + pagina + " de " + datos.paginas;
        elemento("totalCitas").textContent = datos.total;
        elemento("citasPendientes").textContent = datos.resumen.Pendiente;
        elemento("citasConfirmadas").textContent = datos.resumen.Confirmada;
        elemento("citasCanceladas").textContent = datos.resumen.Cancelada;
        anterior.disabled = pagina <= 1;
        siguiente.disabled = pagina >= datos.paginas;
        mostrarCitas();
    } catch (error) {
        if (carga.signal.aborted) return;
        citas = [];
        tabla.replaceChildren();
        filaInformativa("No se pudo cargar la agenda.");
        elemento("paginaCitas").textContent = "";
        for (const id of ["totalCitas", "citasPendientes", "citasConfirmadas", "citasCanceladas"]) {
            elemento(id).textContent = "—";
        }
        mensaje.textContent = error.message;
    }
}

function nuevaCita() {
    citaEditando = null;
    formulario.reset();
    solicitudHorarios++;
    horariosMedico = [];
    campoFechaCita.disabled = true;
    campoFechaCita.removeAttribute("min");
    campoHoraInicio.disabled = true;
    campoHoraInicio.removeAttribute("min");
    campoHoraInicio.removeAttribute("max");
    campoHoraFin.disabled = true;
    campoHoraFin.removeAttribute("min");
    campoHoraFin.removeAttribute("max");
    mostrarMensajeDisponibilidad("Selecciona un médico para consultar sus días y horas disponibles.");
    elemento("tituloModalCita").textContent = "Registrar nueva cita";
    elemento("errorCita").textContent = "";
}

function mostrarMensajeDisponibilidad(texto, error = false) {
    mensajeDisponibilidad.textContent = texto;
    mensajeDisponibilidad.classList.toggle("text-danger", error);
    mensajeDisponibilidad.classList.toggle("text-muted", !error);
}

function fechaLocal(fecha = new Date()) {
    const anio = fecha.getFullYear();
    const mes = String(fecha.getMonth() + 1).padStart(2, "0");
    const dia = String(fecha.getDate()).padStart(2, "0");
    return `${anio}-${mes}-${dia}`;
}

function horarioFecha(fecha) {
    if (!fecha) return [];
    const [anio, mes, dia] = fecha.split("-").map(Number);
    const dias = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
    const diaSemana = dias[new Date(anio, mes - 1, dia).getDay()];

    return horariosMedico.filter(horario =>
        horario.fecha_atencion
            ? horario.fecha_atencion === fecha
            : horario.dia_semana === diaSemana
    );
}

function minutosHora(hora) {
    const [horas, minutos] = hora.slice(0, 5).split(":").map(Number);
    return horas * 60 + minutos;
}

function horaMinutos(minutos) {
    const hora = Math.floor(minutos / 60);
    const minuto = minutos % 60;
    return `${String(hora).padStart(2, "0")}:${String(minuto).padStart(2, "0")}`;
}

function proximaFechaDisponible() {
    const hoy = fechaLocal();
    const candidatas = new Set(
        horariosMedico
            .filter(horario => horario.fecha_atencion && horario.fecha_atencion >= hoy)
            .map(horario => horario.fecha_atencion)
    );

    for (let diferencia = 0; diferencia < 7; diferencia++) {
        const fecha = new Date();
        fecha.setHours(12, 0, 0, 0);
        fecha.setDate(fecha.getDate() + diferencia);
        const fechaTexto = fechaLocal(fecha);
        if (horarioFecha(fechaTexto).length > 0) {
            candidatas.add(fechaTexto);
        }
    }

    return [...candidatas].sort()[0] || "";
}

function limpiarHoras() {
    campoHoraInicio.value = "";
    campoHoraFin.value = "";
    campoHoraInicio.disabled = true;
    campoHoraInicio.removeAttribute("min");
    campoHoraInicio.removeAttribute("max");
    campoHoraFin.disabled = true;
    campoHoraFin.removeAttribute("min");
    campoHoraFin.removeAttribute("max");
}

function seleccionarFechaDisponible(fecha, horaInicio = "", horaFin = "") {
    const horarios = horarioFecha(fecha);
    if (horarios.length === 0) {
        campoFechaCita.value = "";
        limpiarHoras();
        mostrarMensajeDisponibilidad(
            "El médico no tiene horario en esa fecha. Selecciona una fecha disponible.",
            true
        );
        return false;
    }

    campoFechaCita.value = fecha;
    const inicios = horarios.map(horario => minutosHora(horario.hora_inicio));
    const finales = horarios.map(horario => minutosHora(horario.hora_fin));
    campoHoraInicio.min = horaMinutos(Math.min(...inicios));
    campoHoraInicio.max = horaMinutos(Math.max(...finales) - 1);
    campoHoraInicio.disabled = false;
    campoHoraFin.disabled = true;
    campoHoraFin.removeAttribute("min");
    campoHoraFin.removeAttribute("max");
    campoHoraInicio.value = "";
    campoHoraFin.value = "";

    const resumen = horarios
        .map(horario => `${horario.hora_inicio.slice(0, 5)}–${horario.hora_fin.slice(0, 5)}`)
        .join(", ");
    mostrarMensajeDisponibilidad(`Horario disponible para esta fecha: ${resumen}.`);

    if (horaInicio) {
        campoHoraInicio.value = horaInicio.slice(0, 5);
        actualizarHoraFinal();
        if (horaFin && !campoHoraFin.disabled) {
            campoHoraFin.value = horaFin.slice(0, 5);
            validarHoraFinal();
        }
    }

    return true;
}

function actualizarHoraFinal() {
    const inicio = campoHoraInicio.value;
    const minutoInicio = inicio ? minutosHora(inicio) : -1;
    const horarios = horarioFecha(campoFechaCita.value)
        .filter(horario => minutoInicio >= minutosHora(horario.hora_inicio)
            && minutoInicio < minutosHora(horario.hora_fin));

    if (horarios.length === 0) {
        campoHoraInicio.value = "";
        campoHoraFin.value = "";
        campoHoraFin.disabled = true;
        campoHoraFin.removeAttribute("min");
        campoHoraFin.removeAttribute("max");
        mostrarMensajeDisponibilidad(
            "La hora de inicio debe estar dentro de uno de los horarios del médico.",
            true
        );
        return;
    }

    const horario = horarios.sort(
        (a, b) => minutosHora(b.hora_fin) - minutosHora(a.hora_fin)
    )[0];
    campoHoraFin.min = horaMinutos(minutoInicio + 1);
    campoHoraFin.max = horario.hora_fin.slice(0, 5);
    campoHoraFin.disabled = false;
    if (campoHoraFin.value
        && (minutosHora(campoHoraFin.value) <= minutoInicio
            || minutosHora(campoHoraFin.value) > minutosHora(horario.hora_fin))) {
        campoHoraFin.value = "";
    }
    mostrarMensajeDisponibilidad(
        `Hora de inicio válida. La cita debe finalizar antes de las ${horario.hora_fin}.`
    );
}

function validarHoraFinal() {
    if (!campoHoraFin.value) return;
    const inicio = minutosHora(campoHoraInicio.value);
    const fin = minutosHora(campoHoraFin.value);
    const permitido = horarioFecha(campoFechaCita.value).some(horario =>
        inicio >= minutosHora(horario.hora_inicio)
        && inicio < minutosHora(horario.hora_fin)
        && fin > inicio
        && fin <= minutosHora(horario.hora_fin)
    );
    if (!permitido) {
        campoHoraFin.value = "";
        mostrarMensajeDisponibilidad(
            "La hora de finalización debe quedar dentro del horario del médico.",
            true
        );
    }
}

async function cargarHorariosMedico(
    fechaPreferida = "",
    horaPreferida = "",
    finPreferida = "",
    usarProximaFecha = true
) {
    const solicitud = ++solicitudHorarios;
    const idMedico = selectorMedico.value;
    horariosMedico = [];
    campoFechaCita.value = "";
    campoFechaCita.disabled = true;
    campoHoraInicio.disabled = true;
    campoHoraFin.disabled = true;
    limpiarHoras();

    if (!idMedico) {
        mostrarMensajeDisponibilidad("Selecciona un médico para consultar sus días y horas disponibles.");
        return;
    }

    mostrarMensajeDisponibilidad("Cargando la disponibilidad del médico…");
    try {
        const horarios = await consultarCitas({accion: "horarios", id_medico: idMedico});
        if (solicitud !== solicitudHorarios) return;
        if (!Array.isArray(horarios)) {
            throw new Error("La disponibilidad recibida no tiene un formato válido.");
        }

        horariosMedico = horarios.map(horario => ({
            ...horario,
            hora_inicio: String(horario.hora_inicio).slice(0, 5),
            hora_fin: String(horario.hora_fin).slice(0, 5)
        }));
        if (horariosMedico.length === 0) {
            mostrarMensajeDisponibilidad("Este médico no tiene horarios registrados.", true);
            return;
        }

        const hoy = fechaLocal();
        campoFechaCita.min = hoy;
        campoFechaCita.disabled = false;
        if (fechaPreferida && horarioFecha(fechaPreferida).length === 0 && !usarProximaFecha) {
            campoFechaCita.value = fechaPreferida;
            mostrarMensajeDisponibilidad(
                "La fecha de esta cita ya no está en el horario del médico. Selecciona una fecha disponible.",
                true
            );
            return;
        }
        const fechaInicial = fechaPreferida >= hoy
            && horarioFecha(fechaPreferida).length > 0
            ? fechaPreferida
            : proximaFechaDisponible();
        if (!fechaInicial) {
            campoFechaCita.disabled = true;
            mostrarMensajeDisponibilidad("No hay fechas disponibles futuras para este médico.", true);
            return;
        }
        seleccionarFechaDisponible(fechaInicial, horaPreferida, finPreferida);
    } catch (error) {
        if (solicitud !== solicitudHorarios) return;
        mostrarMensajeDisponibilidad(error.message || "No se pudo cargar la disponibilidad del médico.", true);
    }
}

async function editarCita(cita) {
    nuevaCita();
    citaEditando = cita.id_cita;
    elemento("idPaciente").value = cita.id_paciente;
    selectorMedico.value = cita.id_medico;
    elemento("motivo").value = cita.motivo || "";
    elemento("estadoCita").value = cita.estado || "Pendiente";
    elemento("tituloModalCita").textContent = "Editar cita #" + cita.id_cita;
    await cargarHorariosMedico(cita.fecha, cita.hora, cita.hora_fin, false);
    bootstrap.Modal.getOrCreateInstance(modal).show();
}

selectorMedico.addEventListener("change", () => cargarHorariosMedico());
campoFechaCita.addEventListener("change", () => {
    seleccionarFechaDisponible(campoFechaCita.value);
});
campoHoraInicio.addEventListener("change", actualizarHoraFinal);
campoHoraFin.addEventListener("change", validarHoraFinal);

formulario.addEventListener("submit", async evento => {
    evento.preventDefault();
    const errorCita = elemento("errorCita");
    const idCitaEditada = citaEditando;
    errorCita.textContent = "";
    const dentroDelHorario = horarioFecha(campoFechaCita.value).some(horario => {
        const inicio = minutosHora(campoHoraInicio.value);
        const fin = minutosHora(campoHoraFin.value);
        return inicio >= minutosHora(horario.hora_inicio)
            && inicio < minutosHora(horario.hora_fin)
            && fin > inicio
            && fin <= minutosHora(horario.hora_fin);
    });
    if (elemento("estadoCita").value !== "Cancelada" && !dentroDelHorario) {
        errorCita.textContent = "Selecciona fecha y horas dentro de la disponibilidad del médico.";
        return;
    }
    botonGuardar.disabled = true;
    try {
        await consultarCitas(citaEditando ? {accion: "editar"} : {}, {
            id_cita: citaEditando,
            id_paciente: elemento("idPaciente").value,
            id_medico: elemento("idMedico").value,
            fecha: elemento("fechaCita").value,
            hora: elemento("horaInicio").value,
            hora_fin: elemento("horaFin").value,
            motivo: elemento("motivo").value,
            estado: elemento("estadoCita").value
        });
        bootstrap.Modal.getOrCreateInstance(modal).hide();
        await cargarAgenda(pagina);
        if (idCitaEditada !== null) {
            mostrarToastCita("Cita #" + idCitaEditada + " actualizada correctamente.");
            citaEditando = null;
        }
    } catch (error) {
        errorCita.textContent = error.message;
    } finally {
        botonGuardar.disabled = false;
    }
});

function cancelarCita(cita, boton) {
    citaPendienteCancelar = cita;
    botonCitaPendiente = boton;
    elemento("textoConfirmarCancelarCita").textContent =
        "¿Deseas cancelar la cita #" + cita.id_cita + "?";
    bootstrap.Toast.getOrCreateInstance(toastConfirmarCancelar, {autohide: false}).show();
}

function cerrarConfirmacionCancelarCita() {
    citaPendienteCancelar = null;
    botonCitaPendiente = null;
    bootstrap.Toast.getOrCreateInstance(toastConfirmarCancelar).hide();
}

botonNoCancelar.addEventListener("click", cerrarConfirmacionCancelarCita);
botonCerrarConfirmacion.addEventListener("click", cerrarConfirmacionCancelarCita);

botonConfirmarCancelar.addEventListener("click", async function() {
    if (!citaPendienteCancelar) return;

    const cita = citaPendienteCancelar;
    const boton = botonCitaPendiente;
    botonConfirmarCancelar.disabled = true;
    botonNoCancelar.disabled = true;
    botonCerrarConfirmacion.disabled = true;
    if (boton) boton.disabled = true;
    try {
        await consultarCitas({accion: "cancelar"}, {id_cita: cita.id_cita});
        cerrarConfirmacionCancelarCita();
        await cargarAgenda(pagina);
        mostrarToastCita("Cita #" + cita.id_cita + " cancelada correctamente.");
    } catch (error) {
        cerrarConfirmacionCancelarCita();
        mostrarToastCita(error.message, false);
    } finally {
        botonConfirmarCancelar.disabled = false;
        botonNoCancelar.disabled = false;
        botonCerrarConfirmacion.disabled = false;
        if (boton && boton.isConnected) boton.disabled = false;
    }
});

buscador.addEventListener("input", () => {
    window.clearTimeout(filtroPendiente);
    filtroPendiente = window.setTimeout(() => cargarAgenda(), 250);
});
filtroEstado.addEventListener("change", () => cargarAgenda());
filtroFecha.addEventListener("change", () => cargarAgenda());
anterior.addEventListener("click", () => cargarAgenda(pagina - 1));
siguiente.addEventListener("click", () => cargarAgenda(pagina + 1));
cargarAgenda();
