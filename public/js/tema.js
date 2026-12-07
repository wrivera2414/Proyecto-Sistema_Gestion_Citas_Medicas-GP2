(() => {
    const claveTema = "medicitas-tema";
    const elementoRaiz = document.documentElement;
    let temaActual = localStorage.getItem(claveTema) === "dark" ? "dark" : "light";

    function aplicarTema(tema) {
        temaActual = tema;
        elementoRaiz.dataset.theme = tema;
        elementoRaiz.setAttribute("data-bs-theme", tema);

        const botonTema = document.getElementById("btnCambiarTema");
        if (!botonTema) return;

        const modoOscuro = tema === "dark";
        botonTema.setAttribute("aria-pressed", String(modoOscuro));
        document.getElementById("iconoTema").className = modoOscuro
            ? "bi bi-sun me-2"
            : "bi bi-moon-stars me-2";
        document.getElementById("textoTema").textContent = modoOscuro
            ? "Activar tema claro"
            : "Activar tema oscuro";
    }

    function conectarBotonTema() {
        const botonTema = document.getElementById("btnCambiarTema");
        if (!botonTema) return;

        botonTema.addEventListener("click", () => {
            const siguienteTema = temaActual === "dark" ? "light" : "dark";
            localStorage.setItem(claveTema, siguienteTema);
            aplicarTema(siguienteTema);
        });
    }

    aplicarTema(temaActual);

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", conectarBotonTema);
    } else {
        conectarBotonTema();
    }
})();
