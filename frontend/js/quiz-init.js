const formIniciar = document.getElementById("form-iniciar-quiz");
const btnIniciar = document.getElementById("btn-iniciar-quiz");

formIniciar?.addEventListener("submit", () => {
    btnIniciar.disabled = true;
    btnIniciar.textContent = "Iniciando...";
});

window.addEventListener("pageshow", () => {
    if (btnIniciar) {
        btnIniciar.disabled = false;
        btnIniciar.textContent = "Iniciar quiz";
    }
});
