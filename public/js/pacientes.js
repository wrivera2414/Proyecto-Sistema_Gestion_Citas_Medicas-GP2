document.addEventListener('DOMContentLoaded', () => {
  const tablaPacientes = document.getElementById('tablaPacientes');
  const formPaciente = document.getElementById('formPaciente');
  const formEditar = document.getElementById('formEditarPaciente');
  const CONTROLLER_URL = '../controllers/PacienteController.php';
  const bootstrapApi = window.bootstrap;
  const modalCrear = document.getElementById('modalPaciente');
  const modalEditarEl = document.getElementById('modalEditarPaciente');
  const modalEditar = modalEditarEl && bootstrapApi
    ? bootstrapApi.Modal.getOrCreateInstance(modalEditarEl)
    : null;
  const modalEliminarEl = document.getElementById('modalConfirmarEliminarPaciente');
  const modalEliminar = modalEliminarEl && bootstrapApi
    ? bootstrapApi.Modal.getOrCreateInstance(modalEliminarEl)
    : null;
  const btnConfirmarEliminar = document.getElementById('confirmarEliminarPaciente');
  let botonEliminarPendiente = null;

  window.mostrarAviso = mostrarAviso;

  function mostrarAviso(mensaje, tipo = 'danger', form = null) {
    const contenedor = form
      ? form.querySelector('[data-form-feedback]')
      : document.getElementById('notificacionesPacientes');
    if (!contenedor) return;

    const clases = {
      success: ['alert-success', 'bi-check-circle-fill'],
      warning: ['alert-warning', 'bi-exclamation-triangle-fill'],
      info: ['alert-info', 'bi-info-circle-fill'],
      danger: ['alert-danger', 'bi-exclamation-triangle-fill']
    };
    const [clase, icono] = clases[tipo] || clases.danger;
    const alerta = document.createElement('div');
    alerta.className = `alert ${clase} alert-dismissible fade show`;
    alerta.setAttribute('role', tipo === 'danger' ? 'alert' : 'status');

    const icon = document.createElement('i');
    icon.className = `bi ${icono} me-2`;
    icon.setAttribute('aria-hidden', 'true');

    const texto = document.createElement('span');
    texto.textContent = mensaje;

    const cerrar = document.createElement('button');
    cerrar.type = 'button';
    cerrar.className = 'btn-close';
    cerrar.setAttribute('data-bs-dismiss', 'alert');
    cerrar.setAttribute('aria-label', 'Cerrar');

    alerta.append(icon, texto, cerrar);
    contenedor.replaceChildren(alerta);
  }

  async function solicitar(url, opciones) {
    let respuesta;
    try {
      respuesta = await fetch(url, opciones);
    } catch (error) {
      throw new Error('No se pudo conectar con el servidor. Verifica tu conexión e inténtalo de nuevo.');
    }

    let datos;
    try {
      datos = await respuesta.json();
    } catch (error) {
      throw new Error(`El servidor devolvió una respuesta inválida (HTTP ${respuesta.status}).`);
    }

    if (!datos || typeof datos !== 'object') {
      throw new Error(`El servidor devolvió una respuesta inválida (HTTP ${respuesta.status}).`);
    }

    if (!respuesta.ok || !datos.ok) {
      throw new Error(datos.mensaje || `No se pudo completar la operación (HTTP ${respuesta.status}).`);
    }

    return datos;
  }

  function obtenerLimitesFecha() {
    const hoy = new Date();
    const anioMinimo = hoy.getFullYear() - 100;
    const ultimoDia = new Date(anioMinimo, hoy.getMonth() + 1, 0).getDate();
    const fechaMinima = new Date(anioMinimo, hoy.getMonth(), Math.min(hoy.getDate(), ultimoDia));
    const aISO = (fecha) => [
      fecha.getFullYear(),
      String(fecha.getMonth() + 1).padStart(2, '0'),
      String(fecha.getDate()).padStart(2, '0')
    ].join('-');

    return { minimo: aISO(fechaMinima), maximo: aISO(hoy) };
  }

  function aplicarFormatoNumerico(input, grupos) {
    const digitos = input.value.replace(/\D/g, '').slice(0, grupos.reduce((total, grupo) => total + grupo, 0));
    let posicion = 0;
    input.value = grupos.reduce((valor, grupo, indice) => {
      const parte = digitos.slice(posicion, posicion + grupo);
      posicion += grupo;
      return valor + (indice > 0 && parte ? '-' : '') + parte;
    }, '');
  }

  function actualizarValidaciones(form) {
    const identidad = form.querySelector('[name="identidad"]');
    const telefono = form.querySelector('[name="telefono"]');
    const fecha = form.querySelector('[name="fecha_nacimiento"]');
    const nombres = form.querySelector('[name="nombres"]');
    const apellidos = form.querySelector('[name="apellidos"]');
    const limitesFecha = obtenerLimitesFecha();

    if (identidad && !identidad.readOnly) {
      aplicarFormatoNumerico(identidad, [4, 4, 5]);
      const valor = identidad.value.trim();
      identidad.setCustomValidity(valor && !/^\d{4}-\d{4}-\d{5}$/.test(valor)
        ? 'La identidad debe tener el formato 0000-0000-00000.'
        : '');
    }

    if (telefono) {
      aplicarFormatoNumerico(telefono, [4, 4]);
      const valor = telefono.value.trim();
      telefono.setCustomValidity(valor && !/^\d{4}-\d{4}$/.test(valor)
        ? 'El teléfono debe tener el formato 0000-0000.'
        : '');
    }

    [nombres, apellidos].forEach((campo) => {
      if (campo) {
        campo.setCustomValidity(/\p{N}/u.test(campo.value)
          ? 'Este campo no puede contener números.'
          : '');
      }
    });

    if (fecha) {
      fecha.min = limitesFecha.minimo;
      fecha.max = limitesFecha.maximo;
      fecha.setCustomValidity(fecha.value && (fecha.value < limitesFecha.minimo || fecha.value > limitesFecha.maximo)
        ? 'La fecha debe estar entre hoy y hace 100 años.'
        : '');
    }
  }

  function validarFormulario(form) {
    actualizarValidaciones(form);
    form.classList.add('was-validated');
    if (form.checkValidity()) return true;

    form.querySelector(':invalid')?.focus();
    return false;
  }

  [formPaciente, formEditar].forEach((form) => {
    if (!form) return;

    form.addEventListener('input', (event) => {
      const input = event.target;
      if (!(input instanceof HTMLInputElement)) return;
      if (input.name === 'identidad' && !input.readOnly) {
        aplicarFormatoNumerico(input, [4, 4, 5]);
      } else if (input.name === 'telefono') {
        aplicarFormatoNumerico(input, [4, 4]);
      }
      actualizarValidaciones(form);
    });
    actualizarValidaciones(form);
  });

  function bloquearBoton(boton, bloqueado, textoBloqueado) {
    if (!boton) return;
    if (bloqueado) {
      boton.dataset.textoOriginal = boton.innerHTML;
      boton.disabled = true;
      boton.innerHTML = `<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>${textoBloqueado}`;
      return;
    }
    boton.disabled = false;
    if (boton.dataset.textoOriginal) {
      boton.innerHTML = boton.dataset.textoOriginal;
      delete boton.dataset.textoOriginal;
    }
  }

  function notificarYActualizar(mensaje) {
    mostrarAviso(mensaje, 'success');
    window.setTimeout(() => window.location.reload(), 1200);
  }

  if (formPaciente) {
    formPaciente.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!validarFormulario(formPaciente)) return;

      const formData = new FormData(formPaciente);
      formData.set('accion', 'crear');
      const boton = formPaciente.querySelector('button[type="submit"]');
      const feedback = formPaciente.querySelector('[data-form-feedback]');
      if (feedback) feedback.replaceChildren();
      bloquearBoton(boton, true, 'Guardando...');

      try {
        await solicitar(CONTROLLER_URL, { method: 'POST', body: formData });
        formPaciente.reset();
        formPaciente.classList.remove('was-validated');
        if (modalCrear && bootstrapApi) {
          bootstrapApi.Modal.getOrCreateInstance(modalCrear).hide();
        }
        notificarYActualizar('Paciente registrado correctamente.');
      } catch (error) {
        console.error(error);
        mostrarAviso(error.message, 'danger', formPaciente);
        bloquearBoton(boton, false);
      }
    });
  }

  if (tablaPacientes) {
    tablaPacientes.addEventListener('click', (event) => {
      const target = event.target instanceof Element ? event.target : null;
      const btnEditar = target?.closest('.btn-editar');
      const btnEliminar = target?.closest('.btn-eliminar');

      if (btnEditar) {
        const fila = btnEditar.closest('tr.fila-paciente');
        if (!fila) return;
        cargarDatosEnModal(btnEditar.dataset.id, fila);
        modalEditar?.show();
        return;
      }

      if (btnEliminar?.dataset.id) {
        if (!modalEliminar) {
          mostrarAviso('No se pudo abrir la confirmación de eliminación. Recarga la página e inténtalo de nuevo.');
          return;
        }
        botonEliminarPendiente = btnEliminar;
        modalEliminar?.show();
      }
    });
  }

  btnConfirmarEliminar?.addEventListener('click', async () => {
    if (!botonEliminarPendiente?.dataset.id) return;

    const boton = botonEliminarPendiente;
    bloquearBoton(btnConfirmarEliminar, true, 'Eliminando...');
    try {
      await solicitar(CONTROLLER_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          accion: 'eliminar',
          id_paciente: Number(boton.dataset.id)
        })
      });

      boton.closest('tr.fila-paciente')?.remove();
      botonEliminarPendiente = null;
      modalEliminar?.hide();
      notificarYActualizar('Paciente eliminado correctamente.');
    } catch (error) {
      console.error(error);
      modalEliminar?.hide();
      mostrarAviso(error.message);
    } finally {
      bloquearBoton(btnConfirmarEliminar, false);
    }
  });

  if (formEditar) {
    formEditar.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!validarFormulario(formEditar)) return;

      const formData = new FormData(formEditar);
      const payload = {
        accion: 'editar',
        id_paciente: Number(formData.get('id_paciente')),
        nombres: (formData.get('nombres') || '').trim(),
        apellidos: (formData.get('apellidos') || '').trim(),
        telefono: (formData.get('telefono') || '').trim(),
        fecha_nacimiento: formData.get('fecha_nacimiento') || '',
        sexo: formData.get('sexo') || '',
        direccion: (formData.get('direccion') || '').trim()
      };
      const boton = formEditar.querySelector('button[type="submit"]');
      const feedback = formEditar.querySelector('[data-form-feedback]');
      if (feedback) feedback.replaceChildren();
      bloquearBoton(boton, true, 'Guardando...');

      try {
        await solicitar(CONTROLLER_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });

        modalEditar?.hide();
        notificarYActualizar('Cambios guardados correctamente.');
      } catch (error) {
        console.error(error);
        mostrarAviso(error.message, 'danger', formEditar);
        bloquearBoton(boton, false);
      }
    });
  }

  document.querySelectorAll('.btn-cerrar-sesion').forEach((boton) => {
    boton.addEventListener('click', async () => {
      boton.disabled = true;
      try {
        const respuesta = await fetch('logout.php', { method: 'POST' });
        let datos;
        try {
          datos = await respuesta.json();
        } catch (error) {
          throw new Error('El servidor devolvió una respuesta inválida al cerrar sesión.');
        }
        if (!respuesta.ok || datos.error) {
          throw new Error(datos.mensaje || 'No se pudo cerrar la sesión.');
        }
        window.location.href = 'login.php';
      } catch (error) {
        console.error(error);
        mostrarAviso(error.message || 'No se pudo conectar con el servidor para cerrar sesión.');
        boton.disabled = false;
      }
    });
  });

  function cargarDatosEnModal(idPaciente, fila) {
    document.getElementById('edit_id_paciente').value = idPaciente || '';
    const identidad = fila.dataset.identidad || '';
    document.getElementById('edit_identidad').value = /^\d{13}$/.test(identidad)
      ? `${identidad.slice(0, 4)}-${identidad.slice(4, 8)}-${identidad.slice(8)}`
      : identidad;
    document.getElementById('edit_nombres').value = fila.dataset.nombres || '';
    document.getElementById('edit_apellidos').value = fila.dataset.apellidos || '';
    const telefono = document.getElementById('edit_telefono');
    telefono.value = fila.dataset.telefono || '';
    aplicarFormatoNumerico(telefono, [4, 4]);
    document.getElementById('edit_direccion').value = fila.dataset.direccion || '';
    document.getElementById('edit_fecha_nacimiento').value = fila.dataset.fechaNacimiento || '';

    const sexo = (fila.dataset.sexo || '').trim().toLowerCase();
    document.getElementById('edit_sexo').value =
      ['masculino', 'femenino', 'otro'].includes(sexo) ? sexo : '';
    formEditar.classList.remove('was-validated');
    formEditar.querySelector('[data-form-feedback]')?.replaceChildren();
  }
});
