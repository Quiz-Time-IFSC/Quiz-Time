const dados = JSON.parse(document.getElementById("dados-tentativa").textContent);
const { questoes, respostas } = dados;
const container = document.getElementById("container-questao");
const anterior = document.getElementById("btn-anterior");
const proxima = document.getElementById("btn-proxima");
const enviar = document.getElementById("btn-enviar");
const nav = document.getElementById("questao-nav");
const aviso = document.getElementById("aviso-respostas");
let indice = 0;
let pendentes = {};
let lotesEmCurso = 0;
let fila = Promise.resolve();
let envioProgramado;
let finalizando = false;
let tempoEsgotado = false; // vira true quando o relógio chega a 00:00
let confirmouEnvio = false; // true depois que o aluno viu o aviso de questões em branco
const avisoTempo = document.getElementById("aviso-tempo");

function respondida(questao) {
    return String(respostas[questao.id] ?? "").trim() !== "";
}

function abrirQuestao(novoIndice, focar = true) {
    indice = novoIndice;
    const questao = questoes[indice];
    const titulo = elemento("h2", "", questao.enunciado);
    titulo.id = "titulo-questao";
    titulo.tabIndex = -1;
    const indicador = elemento("p", "text-muted", `Questão ${indice + 1} de ${questoes.length}`);
    indicador.id = "indicador-questao";
    container.replaceChildren(indicador, titulo);

    if (questao.tipo === "text") {
        const entrada = document.createElement("textarea");
        entrada.className = "runner-resposta";
        entrada.setAttribute("aria-label", "Sua resposta");
        entrada.rows = 4;
        entrada.maxLength = 2000;
        entrada.value = respostas[questao.id] ?? "";
        entrada.addEventListener("input", () => guardar(questao.id, entrada.value.trim()));
        entrada.addEventListener("blur", enviarPendentes);
        container.append(entrada);
    } else {
        questao.alternativas.forEach((opcao, posicao) => {
            const label = elemento("label", "alternativa-item btn-alternativa");
            const radio = document.createElement("input");
            radio.type = "radio";
            radio.name = "resposta";
            radio.value = String(posicao + 1);
            radio.checked = Number(respostas[questao.id]) === posicao + 1;
            label.classList.toggle("selected", radio.checked);
            radio.addEventListener("change", () => {
                for (const item of container.querySelectorAll(".alternativa-item")) {
                    item.classList.toggle("selected", item.querySelector("input").checked);
                }
                guardar(questao.id, radio.value, true);
            });
            label.append(radio, elemento("span", "", opcao));
            container.append(label);
        });
    }

    anterior.disabled = indice === 0;
    proxima.disabled = indice === questoes.length - 1;
    atualizarProgresso();
    if (tempoEsgotado) travarTela(); // mesmo trocando de questão, nada pode ser editado depois do 00:00
    if (focar) titulo.focus();
}

function travarTela() { // 00:00: ninguém mais seleciona nem digita (regra do projeto: pointer-events none)
    document.getElementById("form-quiz").classList.add("tempo-esgotado");
    for (const item of container.querySelectorAll("input, textarea")) item.disabled = true;
    anterior.disabled = true;
    proxima.disabled = true;
    for (const chip of nav.children) chip.disabled = true;
}

function atualizarProgresso() {
    const total = questoes.filter(respondida).length;
    document.getElementById("contador-respondidas").textContent = `${total} de ${questoes.length} questões respondidas`;
    document.getElementById("barra-progresso").style.width = `${100 * total / questoes.length}%`;

    questoes.forEach((questao, posicao) => {
        const chip = nav.children[posicao];
        const respondidaAtual = respondida(questao);
        chip.classList.toggle("respondida", respondidaAtual);
        chip.classList.toggle("atual", posicao === indice);
        chip.setAttribute("aria-label", `Questão ${posicao + 1}${respondidaAtual ? ", respondida" : ""}`);
        if (posicao === indice) chip.setAttribute("aria-current", "step");
        else chip.removeAttribute("aria-current");
    });
}

function guardar(questao, resposta, imediato = false) {
    if (tempoEsgotado) return;
    if (confirmouEnvio) { // mudou uma resposta depois do aviso: o aviso deixa de valer
        confirmouEnvio = false;
        enviar.textContent = "Enviar respostas";
        aviso.textContent = "";
    }
    respostas[questao] = resposta;
    pendentes[questao] = resposta;
    atualizarProgresso();
    clearTimeout(envioProgramado);
    if (imediato) enviarPendentes();
    else envioProgramado = setTimeout(enviarPendentes, 350);
}

function irParaResultado() {
    window.removeEventListener("beforeunload", antesDeSair);
    location.replace(`resultado.php?id=${dados.tentativa}`);
}

function enviarPendentes() {
    const lote = pendentes;
    if (!Object.keys(lote).length) return;
    pendentes = {};
    lotesEmCurso++;
    fila = fila.then(async () => {
        try {
            const retorno = await api("responder.php", {
                tentativa_id: dados.tentativa,
                csrf_token: dados.csrf,
                respostas: lote
            });
            aviso.textContent = "";
            if (retorno.finalizada) irParaResultado();
        } catch (erro) {
            for (const [id, resposta] of Object.entries(lote)) {
                if (respostas[id] === resposta) pendentes[id] = resposta;
            }
            aviso.textContent = "O progresso ainda não foi salvo. " + erro.message;
        } finally {
            lotesEmCurso--;
        }
    });
}

function tempoAcabou() { // chamado pelo timer.js quando o relógio zera
    if (tempoEsgotado) return;
    tempoEsgotado = true;
    travarTela();
    avisoTempo.textContent = "Tempo esgotado! Enviando suas respostas...";
    finalizar();
}

async function finalizar() {
    if (finalizando) return;
    clearTimeout(envioProgramado);
    finalizando = true;
    enviar.disabled = true;
    try {
        await fila;
        await api("responder.php", {
            tentativa_id: dados.tentativa,
            csrf_token: dados.csrf,
            respostas,
            finalizar: true
        });
        irParaResultado();
    } catch (erro) {
        aviso.textContent = erro.message;
        if (tempoEsgotado) avisoTempo.textContent = "Tempo esgotado! Não foi possível enviar. Clique em Enviar respostas para tentar de novo.";
        enviar.disabled = false;
        finalizando = false;
    }
}

function antesDeSair(evento) { // quiz em andamento: o navegador pergunta antes de fechar ou atualizar a aba
    evento.preventDefault();
    evento.returnValue = true;
}

questoes.forEach((questao, posicao) => {
    const chip = elemento("button", "questao-chip", String(posicao + 1));
    chip.type = "button";
    chip.addEventListener("click", () => abrirQuestao(posicao));
    nav.append(chip);
});
anterior.addEventListener("click", () => abrirQuestao(indice - 1));
proxima.addEventListener("click", () => abrirQuestao(indice + 1));
document.getElementById("form-quiz").addEventListener("submit", evento => {
    evento.preventDefault();
    const faltam = questoes.filter(questao => !respondida(questao)).length;
    if (faltam && !confirmouEnvio && !tempoEsgotado) { // aviso na própria página, sem janela que trava a tela
        confirmouEnvio = true;
        aviso.textContent = `Há ${faltam} questão(ões) sem resposta. Clique em "Enviar mesmo assim" para enviar assim mesmo ou continue respondendo.`;
        enviar.textContent = "Enviar mesmo assim";
        return;
    }
    finalizar();
});
window.addEventListener("beforeunload", antesDeSair);
abrirQuestao(0, false);
iniciarTimer(dados.tempo, tempoAcabou);
