document.addEventListener("click", async event => {
    const target = event.target instanceof Element
        ? event.target.closest(".btn-cerrar-sesion")
        : null;

    if (!target || target.disabled) return;

    target.disabled = true;

    try {
        const respuesta = await fetch("logout.php", {
            method: "POST",
            headers: {
                "Accept": "application/json",
                "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]')?.content || ""
            }
        });
        let resultado;

        try {
            resultado = await respuesta.json();
        } catch (error) {
            throw new Error("El servidor devolvió una respuesta no válida.");
        }

        if (!respuesta.ok || resultado.error) {
            throw new Error(resultado.mensaje || "No se pudo cerrar la sesión.");
        }

        window.location.href = "login.php";
    } catch (error) {
        alert(error.message || "Error de conexión al cerrar sesión.");
        target.disabled = false;
    }
});
