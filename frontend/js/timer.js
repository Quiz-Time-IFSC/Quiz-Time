function iniciarTimer(segundos, aoTerminar) {
    if (segundos === null) return;

    const area = document.getElementById("area-timer");
    const texto = document.getElementById("timer-display");
    const limite = Date.now() + segundos * 1000;
    area.hidden = false;
    const atualizar = () => {
        const restante = Math.max(0, Math.ceil((limite - Date.now()) / 1000));
        texto.textContent = `${Math.floor(restante / 60)}:${String(restante % 60).padStart(2, "0")}`;
        if (restante === 0) {
            clearInterval(relógio);
            aoTerminar();
        }
    };
    const relógio = setInterval(atualizar, 250);
    atualizar();
}
