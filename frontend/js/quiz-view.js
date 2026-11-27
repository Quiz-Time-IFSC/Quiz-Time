
const parametros = new URLSearchParams(window.location.search);
const idQuiz = parametros.get("id");

const tituloPagina = document.getElementById("tituloPagina");
const tituloQuiz = document.getElementById("tituloQuiz");
const descricaoQuiz = document.getElementById("descricaoQuiz");

const visualizacaoQuiz = document.getElementById("visualizacaoQuiz");
const edicaoQuiz = document.getElementById("edicaoQuiz");

const listaAtividades = document.getElementById("listaAtividades");
const editorAtividades = document.getElementById("editorAtividades");

const formQuiz = document.getElementById("formQuiz");
const campoTitulo = document.getElementById("titulo");
const campoDescricao = document.getElementById("descricao");

const mensagemQuiz = document.getElementById("mensagemQuiz");

const botaoEditar = document.getElementById("editarQuiz");
const botaoExcluir = document.getElementById("excluirQuiz");
const botaoCancelar = document.getElementById("cancelarEdicao");
const botaoAdicionar = document.getElementById("adicionarAtividade");

let atividades = [];
let proximoId = 1;

if (!idQuiz || !/^\d+$/.test(idQuiz)) {
    mensagemQuiz.textContent = "ID do quiz inválido.";
    botaoEditar.disabled = true;
    botaoExcluir.disabled = true;
} else {
    carregarQuiz();
}

// Carrega o quiz
async function carregarQuiz() {

    try {

        const resposta = await fetch(
            `../../backend/visualizar-quiz.php?id=${encodeURIComponent(idQuiz)}`,
            {
                method: "GET",
                credentials: "same-origin"
            }
        );

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(dados.mensagem || "Não foi possível carregar o quiz.");
        }

        tituloQuiz.textContent = dados.quiz.titulo;
        descricaoQuiz.textContent = dados.quiz.descricao || "Sem descrição.";

        atividades = dados.atividades.map(atividade => ({
            id: proximoId++,
            tipo: atividade.tipo,
            pergunta: atividade.conteudo.pergunta || "",
            alternativas: atividade.conteudo.alternativas || [],
            resposta: atividade.conteudo.resposta || "",
            pontos: Number(atividade.conteudo.pontos ?? 1)
        }));

        renderizarVisualizacao();

    } catch (erro) {

        mensagemQuiz.textContent = erro.message;

        botaoEditar.disabled = true;
        botaoExcluir.disabled = true;
    }
}

// Exibe as atividades
function renderizarVisualizacao() {

    listaAtividades.innerHTML = "";

    atividades.forEach((atividade, indice) => {

        const card = document.createElement("article");

        const titulo = document.createElement("h3");
        titulo.textContent = `Atividade ${indice + 1}`;

        const pergunta = document.createElement("p");
        pergunta.textContent = atividade.pergunta;

        const tipo = document.createElement("p");
        tipo.textContent = atividade.tipo === "multiple_choice"
            ? "Múltipla escolha"
            : "Resposta em texto";

        const pontos = document.createElement("p");
        pontos.textContent = `Pontos: ${atividade.pontos}`;

        card.appendChild(titulo);
        card.appendChild(pergunta);
        card.appendChild(tipo);
        card.appendChild(pontos);

        if (atividade.tipo === "multiple_choice") {

            const lista = document.createElement("ul");

            atividade.alternativas.forEach(alternativa => {

                const item = document.createElement("li");

                item.textContent = alternativa.texto;

                if (alternativa.correta) {
                    item.textContent += " (Correta)";
                }

                lista.appendChild(item);
            });

            card.appendChild(lista);

        } else {

            const resposta = document.createElement("p");
            resposta.textContent = `Resposta esperada: ${atividade.resposta}`;

            card.appendChild(resposta);
        }

        listaAtividades.appendChild(card);
    });
}

// Abre o modo de edição
botaoEditar.addEventListener("click", function () {

    campoTitulo.value = tituloQuiz.textContent;
    campoDescricao.value =
        descricaoQuiz.textContent === "Sem descrição."
            ? ""
            : descricaoQuiz.textContent;

    renderizarEditor();

    visualizacaoQuiz.hidden = true;
    edicaoQuiz.hidden = false;

    tituloPagina.textContent = "Editar Quiz";
    mensagemQuiz.textContent = "";
});

// Volta para a visualização
botaoCancelar.addEventListener("click", function () {

    edicaoQuiz.hidden = true;
    visualizacaoQuiz.hidden = false;

    tituloPagina.textContent = "Visualizar Quiz";

    carregarQuiz();
});

// Renderiza o editor
function renderizarEditor() {

    editorAtividades.innerHTML = "";

    atividades.forEach((atividade, indice) => {

        const card = document.createElement("fieldset");

        const titulo = document.createElement("legend");
        titulo.textContent = `Atividade ${indice + 1}`;

        card.appendChild(titulo);

        const labelTipo = document.createElement("label");
        labelTipo.textContent = "Tipo de atividade";

        const selectTipo = document.createElement("select");

        const opcaoMultipla = new Option("Múltipla escolha", "multiple_choice");
        const opcaoTexto = new Option("Resposta em texto", "text");

        selectTipo.add(opcaoMultipla);
        selectTipo.add(opcaoTexto);

        selectTipo.value = atividade.tipo;

        selectTipo.addEventListener("change", function () {

            const tipoAnterior = atividade.tipo;

            atividade.tipo = selectTipo.value;

            if (atividade.tipo === "multiple_choice" && tipoAnterior !== "multiple_choice") {
                atividade.alternativas = [
                    { texto: "", correta: true },
                    { texto: "", correta: false }
                ];
                atividade.resposta = "";
            }

            if (atividade.tipo === "text" && tipoAnterior !== "text") {
                atividade.resposta = "";
                atividade.alternativas = [];
            }

            renderizarEditor();
        });

        labelTipo.appendChild(selectTipo);
        card.appendChild(labelTipo);

        const labelPergunta = document.createElement("label");
        labelPergunta.textContent = "Pergunta";

        const inputPergunta = document.createElement("textarea");
        inputPergunta.value = atividade.pergunta;

        inputPergunta.addEventListener("input", function () {
            atividade.pergunta = inputPergunta.value;
        });

        labelPergunta.appendChild(inputPergunta);
        card.appendChild(labelPergunta);

        if (atividade.tipo === "multiple_choice") {

            const tituloAlternativas = document.createElement("h4");
            tituloAlternativas.textContent = "Alternativas";

            card.appendChild(tituloAlternativas);

            atividade.alternativas.forEach((alternativa, indiceAlternativa) => {

                const linha = document.createElement("div");

                const inputAlternativa = document.createElement("input");
                inputAlternativa.type = "text";
                inputAlternativa.placeholder = "Texto da alternativa";
                inputAlternativa.value = alternativa.texto;

                inputAlternativa.addEventListener("input", function () {
                    alternativa.texto = inputAlternativa.value;
                });

                const labelCorreta = document.createElement("label");
                labelCorreta.textContent = "Correta";

                const radioCorreta = document.createElement("input");
                radioCorreta.type = "radio";
                radioCorreta.name = `correta-${atividade.id}`;
                radioCorreta.checked = alternativa.correta;

                radioCorreta.addEventListener("change", function () {

                    atividade.alternativas.forEach(item => {
                        item.correta = false;
                    });

                    alternativa.correta = true;

                    renderizarEditor();
                });

                labelCorreta.appendChild(radioCorreta);

                const botaoRemover = document.createElement("button");
                botaoRemover.type = "button";
                botaoRemover.textContent = "Remover alternativa";

                botaoRemover.disabled = atividade.alternativas.length <= 2;

                botaoRemover.addEventListener("click", function () {

                    atividade.alternativas.splice(indiceAlternativa, 1);

                    if (!atividade.alternativas.some(item => item.correta)) {
                        atividade.alternativas[0].correta = true;
                    }

                    renderizarEditor();
                });

                linha.appendChild(inputAlternativa);
                linha.appendChild(labelCorreta);
                linha.appendChild(botaoRemover);

                card.appendChild(linha);
            });

            const botaoAdicionarAlternativa = document.createElement("button");
            botaoAdicionarAlternativa.type = "button";
            botaoAdicionarAlternativa.textContent = "Adicionar alternativa";

            botaoAdicionarAlternativa.addEventListener("click", function () {

                atividade.alternativas.push({
                    texto: "",
                    correta: false
                });

                renderizarEditor();
            });

            card.appendChild(botaoAdicionarAlternativa);

        } else {

            const labelResposta = document.createElement("label");
            labelResposta.textContent = "Resposta esperada";

            const inputResposta = document.createElement("textarea");
            inputResposta.value = atividade.resposta;

            inputResposta.addEventListener("input", function () {
                atividade.resposta = inputResposta.value;
            });

            labelResposta.appendChild(inputResposta);
            card.appendChild(labelResposta);
        }

        const labelPontos = document.createElement("label");
        labelPontos.textContent = "Pontos";

        const inputPontos = document.createElement("input");
        inputPontos.type = "number";
        inputPontos.min = "1";
        inputPontos.value = atividade.pontos;

        inputPontos.addEventListener("input", function () {
            atividade.pontos = Number(inputPontos.value);
        });

        labelPontos.appendChild(inputPontos);
        card.appendChild(labelPontos);

        const botaoSubir = document.createElement("button");
        botaoSubir.type = "button";
        botaoSubir.textContent = "Subir";

        botaoSubir.disabled = indice === 0;

        botaoSubir.addEventListener("click", function () {
            moverAtividade(indice, -1);
        });

        const botaoDescer = document.createElement("button");
        botaoDescer.type = "button";
        botaoDescer.textContent = "Descer";

        botaoDescer.disabled = indice === atividades.length - 1;

        botaoDescer.addEventListener("click", function () {
            moverAtividade(indice, 1);
        });

        const botaoRemover = document.createElement("button");
        botaoRemover.type = "button";
        botaoRemover.textContent = "Excluir atividade";

        botaoRemover.addEventListener("click", function () {

            atividades.splice(indice, 1);

            renderizarEditor();
        });

        card.appendChild(botaoSubir);
        card.appendChild(botaoDescer);
        card.appendChild(botaoRemover);

        editorAtividades.appendChild(card);
    });
}

// Altera a ordem das atividades
function moverAtividade(indice, direcao) {

    const novoIndice = indice + direcao;

    if (novoIndice < 0 || novoIndice >= atividades.length) {
        return;
    }

    [atividades[indice], atividades[novoIndice]] =
        [atividades[novoIndice], atividades[indice]];

    renderizarEditor();
}

// Adiciona uma atividade
botaoAdicionar.addEventListener("click", function () {

    atividades.push({
        id: proximoId++,
        tipo: "multiple_choice",
        pergunta: "",
        alternativas: [
            { texto: "", correta: true },
            { texto: "", correta: false }
        ],
        resposta: "",
        pontos: 1
    });

    renderizarEditor();
});

// Valida os dados antes de salvar
function validarQuiz() {

    if (!campoTitulo.value.trim()) {
        return "Informe o título do quiz.";
    }

    if (atividades.length === 0) {
        return "Adicione pelo menos uma atividade.";
    }

    for (const atividade of atividades) {

        if (!atividade.pergunta.trim()) {
            return "Todas as atividades precisam ter uma pergunta.";
        }

        if (!Number.isInteger(Number(atividade.pontos)) || atividade.pontos < 1) {
            return "Os pontos precisam ser números inteiros maiores que zero.";
        }

        if (atividade.tipo === "multiple_choice") {

            if (atividade.alternativas.length < 2) {
                return "Cada questão precisa de pelo menos duas alternativas.";
            }

            if (atividade.alternativas.some(item => !item.texto.trim())) {
                return "Preencha todas as alternativas.";
            }

            const corretas = atividade.alternativas.filter(item => item.correta);

            if (corretas.length !== 1) {
                return "Cada questão precisa ter exatamente uma alternativa correta.";
            }
        }

        if (atividade.tipo === "text" && !atividade.resposta.trim()) {
            return "Informe a resposta esperada para as questões de texto.";
        }
    }

    return null;
}

// Salva as alterações
formQuiz.addEventListener("submit", async function (evento) {

    evento.preventDefault();

    const erro = validarQuiz();

    if (erro) {
        mensagemQuiz.textContent = erro;
        return;
    }

    const dados = {
        id: Number(idQuiz),
        titulo: campoTitulo.value.trim(),
        descricao: campoDescricao.value.trim(),
        atividades: atividades
    };

    try {

        const resposta = await fetch("../../backend/atualizar-quiz.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(resultado.mensagem || "Não foi possível atualizar o quiz.");
        }

        mensagemQuiz.textContent = resultado.mensagem;

        await carregarQuiz();

        edicaoQuiz.hidden = true;
        visualizacaoQuiz.hidden = false;

        tituloPagina.textContent = "Visualizar Quiz";

    } catch (erro) {

        mensagemQuiz.textContent = erro.message;
    }
});

// Exclui o quiz
botaoExcluir.addEventListener("click", async function () {

    const confirmar = window.confirm(
        "Tem certeza de que deseja excluir este quiz? Todas as atividades associadas também serão excluídas."
    );

    if (!confirmar) {
        return;
    }

    try {

        const resposta = await fetch("../../backend/excluir-quiz.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                id: Number(idQuiz)
            })
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(resultado.mensagem || "Não foi possível excluir o quiz.");
        }

        window.location.href = "home.html";

    } catch (erro) {

        mensagemQuiz.textContent = erro.message;
    }
});
