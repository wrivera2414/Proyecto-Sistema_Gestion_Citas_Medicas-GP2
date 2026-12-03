let pacientes = [];
let pacienteEditando = null;

const formulario = document.getElementById("formPaciente");
const tabla = document.getElementById("tablaPacientes");
const buscador = document.getElementById("buscarPaciente");
const filtroSexo = document.getElementById("filtroSexo");

formulario?.addEventListener("submit", function (evento) {
    evento.preventDefault();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const identidad = document.getElementById("identidad").value.trim();
    const telefono = document.getElementById("telefono").value.trim();
    const fechaNacimiento = document.getElementById("fecha_nacimiento").value;

    if (identidad && !/^\d{13}$/.test(identidad)) {
        alert("La identidad debe contener exactamente 13 dígitos.");
        return;
    }

    if (telefono && !/^\d{8}$/.test(telefono)) {
        alert("El teléfono debe contener exactamente 8 dígitos.");
        return;
    }

    const hoy = new Date();
    hoy.setMinutes(hoy.getMinutes() - hoy.getTimezoneOffset());
    const fechaHoy = hoy.toISOString().split("T")[0];

    if (fechaNacimiento && fechaNacimiento > fechaHoy) {
        alert("La fecha de nacimiento no puede ser futura.");
        return;
    }

    const identidadDuplicada = pacientes.some(function (paciente) {
        return paciente.identidad === identidad &&
            identidad !== "" &&
            paciente.id !== pacienteEditando;
    });

    if (identidadDuplicada) {
        alert("Ya existe un paciente con esa identidad.");
        return;
    }

    const datosPaciente = {
        id: pacienteEditando ?? Date.now(),
        nombres: document.getElementById("nombres").value.trim(),
        apellidos: document.getElementById("apellidos").value.trim(),
        identidad: identidad,
        telefono: telefono,
        fechaNacimiento: fechaNacimiento,
        sexo: document.getElementById("sexo").value,
        direccion: document.getElementById("direccion").value.trim()
    };

    if (pacienteEditando !== null) {
        pacientes = pacientes.map(function (paciente) {
            return paciente.id === pacienteEditando
                ? datosPaciente
                : paciente;
        });

        alert("Paciente actualizado correctamente.");
    } else {
        pacientes.push(datosPaciente);
        alert("Paciente registrado correctamente.");
    }

    pacienteEditando = null;
    formulario.reset();

    document.getElementById("tituloModalPaciente").textContent =
        "Registrar paciente";

    mostrarPacientes();

    const modalElemento = document.getElementById("modalPaciente");
    const modal = bootstrap.Modal.getOrCreateInstance(modalElemento);
    modal.hide();
});

function mostrarPacientes() {
    const texto = buscador.value.toLowerCase().trim();
    const sexoSeleccionado = filtroSexo.value;

    const resultado = pacientes.filter(function (paciente) {
        const nombreCompleto =
            `${paciente.nombres} ${paciente.apellidos}`.toLowerCase();

        const coincideTexto =
            nombreCompleto.includes(texto) ||
            paciente.identidad.toLowerCase().includes(texto);

        const coincideSexo =
            !sexoSeleccionado ||
            paciente.sexo === sexoSeleccionado;

        return coincideTexto && coincideSexo;
    });

    if (resultado.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5 text-secondary">
                    <i class="bi bi-search fs-2 d-block mb-2"></i>
                    No se encontraron pacientes.
                </td>
            </tr>
        `;
        return;
    }

    tabla.innerHTML = resultado.map(function (paciente) {
        return `
            <tr>
                <td>
                    <strong>
                        ${escaparHTML(paciente.nombres)}
                        ${escaparHTML(paciente.apellidos)}
                    </strong>
                </td>

                <td>${escaparHTML(paciente.identidad || "No registrada")}</td>
                <td>${escaparHTML(paciente.telefono || "No registrado")}</td>
                <td>${escaparHTML(paciente.fechaNacimiento || "No registrada")}</td>
                <td>${escaparHTML(paciente.sexo || "No especificado")}</td>

                <td>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary"
                            onclick="editarPaciente(${paciente.id})"
                            title="Editar paciente">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <button class="btn btn-sm btn-outline-danger"
                            onclick="eliminarPaciente(${paciente.id})"
                            title="Eliminar paciente">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join("");
}

function editarPaciente(id) {
    const paciente = pacientes.find(function (elemento) {
        return elemento.id === id;
    });

    if (!paciente) {
        alert("No se encontró el paciente.");
        return;
    }

    pacienteEditando = id;

    document.getElementById("nombres").value = paciente.nombres;
    document.getElementById("apellidos").value = paciente.apellidos;
    document.getElementById("identidad").value = paciente.identidad;
    document.getElementById("telefono").value = paciente.telefono;
    document.getElementById("fecha_nacimiento").value =
        paciente.fechaNacimiento;
    document.getElementById("sexo").value = paciente.sexo;
    document.getElementById("direccion").value = paciente.direccion;

    document.getElementById("tituloModalPaciente").textContent =
        "Editar paciente";

    const modal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalPaciente")
    );

    modal.show();
}

function eliminarPaciente(id) {
    const confirmar = confirm(
        "¿Estás seguro de que deseas eliminar este paciente?"
    );

    if (!confirmar) {
        return;
    }

    pacientes = pacientes.filter(function (paciente) {
        return paciente.id !== id;
    });

    mostrarPacientes();

    alert("Paciente eliminado correctamente.");
}

function escaparHTML(valor) {
    return String(valor).replace(/[&<>"']/g, function (caracter) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#39;"
        }[caracter];
    });
}

buscador?.addEventListener("input", mostrarPacientes);
filtroSexo?.addEventListener("change", mostrarPacientes);