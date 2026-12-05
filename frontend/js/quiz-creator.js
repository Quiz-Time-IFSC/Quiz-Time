const campo = id => document.getElementById(id);
const idEdicao = new URLSearchParams(location.search).get("id");
const etapas = [...document.querySelectorAll(".etapa-item")];
const atividades = [];
const editor = campo("editor-pergunta");
const modalPublicacao = campo("modal-publicacao");
const modalPreview = campo("modal-preview");
const continuarCurso = campo("btn-continuar-1");
const trilhas = document.querySelectorAll(".wizard-trilha");
const aviso = campo("erro-publicar");
const tipos = { multiple_choice: "Múltipla escolha", text: "Resposta em texto" };

let cursos = [];
let quizOriginal;
let indiceEdicao = null;
let enviando = false;
let etapaAtual = 1;

function erroCampo(id, mensagem = "") {
    const item = campo(id);
    item.textContent = mensagem;
    item.hidden = !mensagem;
}

function mostrarEtapa(numero) {
    etapaAtual = numero;
    for (const [indice, item] of etapas.entries()) {
        const etapa = indice + 1;
        const ativa = etapa === numero;
        campo(`wizard-step-${etapa}`).hidden = !ativa;
        item.classList.toggle("etapa-atual", ativa);
        item.classList.toggle("etapa-concluida", etapa < numero);
        item.removeAttribute("aria-current");
        if (ativa) item.setAttribute("aria-current", "step");
    }
    const titulo = campo(`wizard-step-${numero}`).querySelector("h1");
    titulo.tabIndex = -1;
    titulo.focus();
}

function marcado(nome) {
    return document.querySelector(`input[name="${nome}"]:checked`)?.value || "";
}

function opcao(nome, id, rotulo, selecionado) {
    const label = elemento("label", "opcao-card");
    const radio = document.createElement("input");
    radio.type = "radio";
    radio.name = nome;
    radio.value = id;
    radio.checked = String(id) === String(selecionado);
    label.append(radio, document.createTextNode(` ${rotulo}`));
    return label;
}

function cursoAtual() {
    return cursos.find(curso => String(curso.id) === marcado("curso"));
}

function mostrarDisciplinas(curso, disciplinaId) {
    const lista = campo("lista-disciplinas");
    lista.replaceChildren();
    campo("grupo-disciplina").hidden = !curso?.id;
    erroCampo("erro-etapa-1");
    if (!curso?.id) return;

    campo("legenda-disciplina").textContent = `Selecione a disciplina de ${curso.nome}`;
    for (const disciplina of curso.disciplinas) {
        lista.append(opcao("disciplina", disciplina.id, disciplina.nome, disciplinaId));
    }
}

function ocultarNovaDisciplina() {
    campo("form-nova-disciplina").hidden = true;
    campo("btn-nova-disciplina").hidden = false;
    campo("campo-nova-disciplina").value = "";
    erroCampo("erro-nova-disciplina");
}

function mostrarCatalogo(cursoId, disciplinaId) {
    const lista = campo("lista-cursos");
    lista.replaceChildren();
    for (const curso of cursos) lista.append(opcao("curso", curso.id, curso.nome, cursoId));
    mostrarDisciplinas(cursoAtual(), disciplinaId);
}

campo("lista-cursos").addEventListener("change", () => {
    ocultarNovaDisciplina();
    mostrarDisciplinas(cursoAtual());
});
campo("lista-disciplinas").addEventListener("change", () => erroCampo("erro-etapa-1"));
campo("btn-nova-disciplina").addEventListener("click", () => {
    campo("form-nova-disciplina").hidden = false;
    campo("btn-nova-disciplina").hidden = true;
    campo("campo-nova-disciplina").focus();
});
campo("btn-cancelar-disciplina").addEventListener("click", () => {
    ocultarNovaDisciplina();
    campo("btn-nova-disciplina").focus();
});
campo("btn-salvar-disciplina").addEventListener("click", async evento => {
    const cursoId = marcado("curso");
    const botao = evento.currentTarget;
    botao.disabled = true;
    try {
        const resposta = await api("disciplina.php", { curso_id: cursoId, nome: campo("campo-nova-disciplina").value });
        cursos = resposta.cursos;
        if (marcado("curso") === cursoId) {
            mostrarDisciplinas(cursoAtual(), resposta.disciplina_id);
            ocultarNovaDisciplina();
        }
    } catch (erro) {
        erroCampo("erro-nova-disciplina", erro.message);
    } finally {
        botao.disabled = false;
    }
});

function selecaoCatalogo() {
    const curso = cursoAtual();
    const disciplina = curso?.disciplinas.find(item => String(item.id) === marcado("disciplina"));
    return { curso, disciplina };
}

continuarCurso.addEventListener("click", () => {
    const { curso, disciplina } = selecaoCatalogo();
    if (!curso || (curso.id && !disciplina)) {
        erroCampo("erro-etapa-1", "Selecione um curso e uma disciplina.");
        return;
    }
    const trilha = [curso.nome, disciplina?.nome].filter(Boolean).join(" · ");
    trilhas.forEach(item => { item.textContent = trilha; });
    mostrarEtapa(2);
});

campo("btn-continuar-2").addEventListener("click", () => {
    const tempo = campo("quiz-tempo");
    if (!campo("quiz-titulo").value.trim() || !marcado("dificuldade") || !tempo.checkValidity()) {
        erroCampo("erro-etapa-2", "Informe o título, a dificuldade e um tempo válido.");
        return;
    }
    erroCampo("erro-etapa-2");
    mostrarEtapa(3);
});
campo("btn-voltar-2").addEventListener("click", () => mostrarEtapa(1));
campo("btn-voltar-3").addEventListener("click", () => mostrarEtapa(2));

function botaoAcao(texto, classe, acao) {
    const botao = elemento("button", classe, texto);
    botao.type = "button";
    botao.addEventListener("click", acao);
    return botao;
}

function renderizarAtividades() {
    const lista = campo("lista-perguntas");
    lista.replaceChildren();
    campo("mensagem-sem-perguntas").hidden = atividades.length > 0;
    campo("contagem-perguntas").textContent = `${atividades.length} ${atividades.length === 1 ? "atividade" : "atividades"}`;

    atividades.forEach((atividade, indice) => {
        const item = elemento("li", "pergunta-item");
        const corpo = elemento("div", "pergunta-corpo");
        const acoes = elemento("div", "pergunta-acoes");
        corpo.append(
            elemento("p", "pergunta-enunciado", atividade.pergunta),
            elemento("p", "pergunta-meta", `${tipos[atividade.tipo]} · ${atividade.pontos} ponto(s)`),
            acoes
        );
        const editar = botaoAcao("Editar", "btn btn-outline", () => abrirEditor(indice));
        const remover = botaoAcao("Remover", "btn btn-danger", () => {
            atividades.splice(indice, 1);
            renderizarAtividades();
            campo("btn-nova-pergunta").focus();
        });
        const mover = (destino) => {
            [atividades[indice], atividades[destino]] = [atividades[destino], atividades[indice]];
            renderizarAtividades();
            lista.children[destino].querySelector("button").focus();
        };
        const subir = botaoAcao("Subir", "btn btn-outline", () => mover(indice - 1));
        const descer = botaoAcao("Descer", "btn btn-outline", () => mover(indice + 1));
        subir.disabled = !editor.hidden || indice === 0;
        descer.disabled = !editor.hidden || indice === atividades.length - 1;
        editar.disabled = remover.disabled = !editor.hidden;
        acoes.append(editar, subir, descer, remover);
        item.append(elemento("span", "pergunta-numero", String(indice + 1)), corpo);
        lista.append(item);
    });
}

function atualizarRotulosAlternativas() {
    const linhas = [...campo("lista-alternativas").children];
    linhas.forEach((linha, indice) => {
        linha.querySelector(".alternativa-letra").textContent = String(indice + 1);
        linha.querySelector('[type="text"]').setAttribute("aria-label", `Texto da alternativa ${indice + 1}`);
        linha.querySelector('[type="radio"]').setAttribute("aria-label", `Marcar alternativa ${indice + 1} como correta`);
        linha.querySelector("button").disabled = linhas.length <= 2;
    });
}

function adicionarAlternativa(alternativa = { texto: "", correta: false }) {
    const linha = elemento("div", "alternativa-linha");
    const radio = document.createElement("input");
    radio.type = "radio";
    radio.name = "alternativa-correta";
    radio.checked = alternativa.correta;
    const texto = document.createElement("input");
    texto.type = "text";
    texto.value = alternativa.texto;
    texto.maxLength = 200;
    const remover = botaoAcao("Remover", "btn btn-outline", () => {
        linha.remove();
        atualizarRotulosAlternativas();
        campo("btn-add-alternativa").focus();
    });
    linha.append(radio, elemento("span", "alternativa-letra"), texto, remover);
    campo("lista-alternativas").append(linha);
    atualizarRotulosAlternativas();
    return texto;
}

function mostrarTipo() {
    const texto = campo("pergunta-tipo").value === "text";
    campo("grupo-alternativas").hidden = texto;
    campo("grupo-resposta").hidden = !texto;
}

function abrirEditor(indice = null) {
    indiceEdicao = indice;
    const atividade = atividades[indice] ?? {};
    campo("titulo-editor").textContent = indice === null ? "Nova atividade" : `Editar atividade ${indice + 1}`;
    campo("pergunta-tipo").value = atividade.tipo ?? "multiple_choice";
    campo("pergunta-pontos").value = atividade.pontos ?? 1;
    campo("pergunta-enunciado").value = atividade.pergunta ?? "";
    campo("pergunta-resposta").value = atividade.resposta ?? "";
    campo("lista-alternativas").replaceChildren();
    (atividade.alternativas ?? [{ texto: "" }, { texto: "" }]).forEach(adicionarAlternativa);
    mostrarTipo();
    erroCampo("erro-etapa-3");
    editor.hidden = false;
    campo("area-nova-pergunta").hidden = true;
    renderizarAtividades();
    campo("pergunta-enunciado").focus();
}

function fecharEditor() {
    editor.hidden = true;
    campo("area-nova-pergunta").hidden = false;
    renderizarAtividades();
    campo("btn-nova-pergunta").focus();
}

campo("btn-nova-pergunta").addEventListener("click", () => abrirEditor());
campo("pergunta-tipo").addEventListener("change", mostrarTipo);
campo("btn-add-alternativa").addEventListener("click", () => adicionarAlternativa().focus());
campo("btn-cancelar-edicao").addEventListener("click", fecharEditor);

function lerAtividade() {
    const tipo = campo("pergunta-tipo").value;
    const pergunta = campo("pergunta-enunciado").value.trim();
    const pontos = Number(campo("pergunta-pontos").value);
    if (!pergunta || !campo("pergunta-pontos").checkValidity()) throw new Error("Preencha o enunciado e a pontuação.");
    if (tipo === "text") {
        const resposta = campo("pergunta-resposta").value.trim();
        if (!resposta) throw new Error("Informe a resposta esperada.");
        return { tipo, pergunta, pontos, resposta };
    }
    const alternativas = [...campo("lista-alternativas").children].map(linha => ({
        texto: linha.querySelector('[type="text"]').value.trim(),
        correta: linha.querySelector('[type="radio"]').checked
    }));
    if (alternativas.some(item => !item.texto) || !alternativas.some(item => item.correta)) {
        throw new Error("Preencha todas as alternativas e marque a correta.");
    }
    return { tipo, pergunta, pontos, alternativas };
}

editor.addEventListener("submit", evento => {
    evento.preventDefault();
    try {
        const atividade = lerAtividade();
        if (indiceEdicao === null) atividades.push(atividade);
        else atividades[indiceEdicao] = atividade;
        fecharEditor();
    } catch (erro) {
        erroCampo("erro-etapa-3", erro.message);
    }
});

function validarAcao(publicar) {
    erroCampo("erro-publicar");
    if (!editor.hidden) {
        erroCampo("erro-etapa-3", "Salve ou cancele a atividade que está aberta.");
        campo("pergunta-enunciado").focus();
        return false;
    }
    if (publicar && atividades.length === 0) {
        erroCampo("erro-publicar", "Adicione pelo menos uma atividade.");
        return false;
    }
    return true;
}

campo("btn-preview").addEventListener("click", () => {
    if (!validarAcao(true)) return;
    const preview = campo("preview-quiz");
    preview.replaceChildren(
        elemento("h3", "", campo("quiz-titulo").value),
        elemento("p", "text-muted", campo("quiz-descricao").value)
    );
    atividades.forEach((atividade, indice) => {
        const grupo = elemento("fieldset", "campo-grupo");
        grupo.append(elemento("legend", "", `${indice + 1}. ${atividade.pergunta}`));
        if (atividade.tipo === "text") {
            const entrada = document.createElement("textarea");
            entrada.rows = 2;
            entrada.setAttribute("aria-label", "Sua resposta");
            grupo.append(entrada);
        } else {
            atividade.alternativas.forEach((item, ordem) => grupo.append(opcao(`preview-${indice}`, ordem, item.texto)));
        }
        preview.append(grupo);
    });
    modalPreview.showModal();
});

function mostrarConvites() {
    campo("grupo-convites").hidden = marcado("visibilidade") !== "privado";
}

modalPublicacao.addEventListener("change", mostrarConvites);
campo("btn-cancelar-publicacao").addEventListener("click", () => modalPublicacao.close());
modalPublicacao.addEventListener("cancel", evento => {
    if (enviando) evento.preventDefault();
});
campo("btn-continuar-3").addEventListener("click", () => {
    if (!validarAcao(true)) return;
    const { curso } = selecaoCatalogo();
    campo("descricao-publico").textContent = curso.id
        ? `Disponível para os alunos de ${curso.nome}.`
        : "Disponível para todos os alunos.";
    campo("resumo-titulo").textContent = campo("quiz-titulo").value;
    campo("resumo-curso-disciplina").textContent = trilhas[0].textContent;
    campo("resumo-perguntas").textContent = atividades.length;
    erroCampo("erro-publicacao");
    mostrarConvites();
    modalPublicacao.showModal();
});

async function salvar(status) {
    if (enviando) return;
    const { curso, disciplina } = selecaoCatalogo();
    const visibilidade = marcado("visibilidade");
    const tempo = campo("quiz-tempo").value;
    const titulo = campo("quiz-titulo").value.trim();
    const controles = [campo("btn-rascunho"), campo("btn-cancelar-publicacao"), campo("btn-confirmar-publicacao")];
    enviando = true;
    controles.forEach(item => { item.disabled = true; });

    try {
        const retorno = await api(idEdicao ? "atualizar-quiz.php" : "cadastro-quiz.php", {
            id: idEdicao,
            curso_id: curso.id || null,
            disciplina_id: disciplina?.id || quizOriginal?.disciplina_id || null,
            titulo,
            descricao: campo("quiz-descricao").value,
            dificuldade: marcado("dificuldade"),
            tempo_limite_segundos: tempo ? Number(tempo) * 60 : null,
            status,
            visibilidade,
            convites: campo("quiz-convites").value,
            atividades
        });
        if (status === "rascunho") {
            location.assign(`quiz-view.html?id=${retorno.idQuiz}`);
            return;
        }

        modalPublicacao.close();
        campo(`wizard-step-${etapaAtual}`).hidden = true;
        campo("wizard-confirmacao").hidden = false;
        document.querySelector(".wizard-etapas").hidden = true;
        document.querySelector(".wizard-cancelar").hidden = true;
        campo("confirmacao-titulo").textContent = titulo;
        campo("confirmacao-curso").textContent = curso.nome;
        campo("confirmacao-disciplina").textContent = disciplina?.nome ?? quizOriginal?.disciplina ?? "Sem disciplina";
        campo("confirmacao-perguntas").textContent = atividades.length;
        campo("confirmacao-visibilidade").textContent = visibilidade === "privado" ? "Privado" : "Público";
        campo("confirmacao-visibilidade").classList.toggle("pill-privado", visibilidade === "privado");
        campo("confirmacao-link").href = `quiz-view.html?id=${retorno.idQuiz}`;
        campo("confirmacao-link").focus();
    } catch (erro) {
        erroProfessor(erro, status === "publicado" ? campo("erro-publicacao") : aviso);
        campo("erro-publicacao").hidden = false;
        aviso.hidden = false;
    } finally {
        enviando = false;
        controles.forEach(item => { item.disabled = false; });
    }
}

campo("btn-rascunho").addEventListener("click", () => {
    if (validarAcao(false)) salvar("rascunho");
});
campo("btn-confirmar-publicacao").addEventListener("click", () => salvar("publicado"));

async function carregarCriador() {
    continuarCurso.disabled = true;
    try {
        const catalogo = await api("quiz-creator.php");
        cursos = catalogo.cursos;
        preencherUsuario(catalogo.usuario);
        if (idEdicao) {
            const dados = await api(`visualizar-quiz.php?id=${encodeURIComponent(idEdicao)}`);
            quizOriginal = dados.quiz;
            if (!quizOriginal.ativo || Number(quizOriginal.tentativas)) {
                location.replace(`quiz-view.html?id=${encodeURIComponent(idEdicao)}`);
                return;
            }
            campo("wizard-step-1").querySelector("h1").textContent = "Editar quiz";
            campo("quiz-titulo").value = quizOriginal.titulo;
            campo("quiz-descricao").value = quizOriginal.descricao ?? "";
            campo("quiz-tempo").value = quizOriginal.tempo_limite_segundos ? Math.ceil(quizOriginal.tempo_limite_segundos / 60) : "";
            campo("quiz-convites").value = quizOriginal.convites.join("\n");
            const dificuldade = quizOriginal.dificuldade || "medio";
            document.querySelector(`[name="dificuldade"][value="${dificuldade}"]`).checked = true;
            document.querySelector(`[name="visibilidade"][value="${quizOriginal.visibilidade}"]`).checked = true;
            atividades.push(...dados.atividades.map(item => ({ tipo: item.tipo, ...item.conteudo })));
            if (quizOriginal.curso_id === null) {
                cursos.push({ id: "", nome: "Sem curso", disciplinas: [] });
            }
            if (quizOriginal.status === "publicado") campo("btn-rascunho").hidden = true;
            document.querySelector(".wizard-cancelar").href = `quiz-view.html?id=${encodeURIComponent(idEdicao)}`;
        }
        if (cursos.length === 0) {
            campo("aviso-catalogo").textContent = "O catálogo ainda não tem cursos cadastrados.";
            return;
        }
        mostrarCatalogo(quizOriginal?.curso_id ?? "", quizOriginal?.disciplina_id);
        renderizarAtividades();
        continuarCurso.disabled = false;
    } catch (erro) {
        erroProfessor(erro, campo("aviso-catalogo"));
    }
}

carregarCriador();
