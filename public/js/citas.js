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
const anterior = elemento("citasAnterior");
const siguiente = elemento("citasSiguiente");
let citas = [];
let citaEditando = null;
let pagina = 1;
let filtroPendiente;
let cargaPendiente;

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

        const botones = document.createElement("div");
        botones.className = "d-flex gap-1";
        botones.append(botonAccion("Editar cita", "bi-pencil", "btn-outline-primary", () => editarCita(cita)));
        if (cita.estado !== "Cancelada") {
            botones.append(botonAccion("Cancelar cita", "bi-x-circle", "btn-outline-danger",
                evento => cancelarCita(cita, evento.currentTarget)));
        }
        fila.insertCell().append(botones);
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
    elemento("tituloModalCita").textContent = "Registrar nueva cita";
    elemento("errorCita").textContent = "";
}

function editarCita(cita) {
    nuevaCita();
    citaEditando = cita.id_cita;
    elemento("idPaciente").value = cita.id_paciente;
    elemento("idMedico").value = cita.id_medico;
    elemento("fechaCita").value = cita.fecha;
    elemento("horaInicio").value = cita.hora;
    elemento("horaFin").value = cita.hora_fin;
    elemento("motivo").value = cita.motivo || "";
    elemento("estadoCita").value = cita.estado || "Pendiente";
    elemento("tituloModalCita").textContent = "Editar cita #" + cita.id_cita;
    bootstrap.Modal.getOrCreateInstance(modal).show();
}

formulario.addEventListener("submit", async evento => {
    evento.preventDefault();
    const errorCita = elemento("errorCita");
    errorCita.textContent = "";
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
    } catch (error) {
        errorCita.textContent = error.message;
    } finally {
        botonGuardar.disabled = false;
    }
});

async function cancelarCita(cita, boton) {
    if (!confirm("¿Cancelar la cita #" + cita.id_cita + "?")) return;
    boton.disabled = true;
    try {
        await consultarCitas({accion: "cancelar"}, {id_cita: cita.id_cita});
        await cargarAgenda(pagina);
    } catch (error) {
        mensaje.textContent = error.message;
    } finally {
        boton.disabled = false;
    }
}

buscador.addEventListener("input", () => {
    window.clearTimeout(filtroPendiente);
    filtroPendiente = window.setTimeout(() => cargarAgenda(), 250);
});
filtroEstado.addEventListener("change", () => cargarAgenda());
filtroFecha.addEventListener("change", () => cargarAgenda());
anterior.addEventListener("click", () => cargarAgenda(pagina - 1));
siguiente.addEventListener("click", () => cargarAgenda(pagina + 1));
cargarAgenda();
