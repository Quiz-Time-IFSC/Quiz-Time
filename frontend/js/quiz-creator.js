const titulo = document.getElementById("titulo");
const descricao = document.getElementById("descricao");

const listaAtividades =
    document.getElementById("listaAtividades");

const semAtividades =
    document.getElementById("semAtividades");

const adicionarAtividade =
    document.getElementById("adicionarAtividade");

const visualizarQuiz =
    document.getElementById("visualizarQuiz");

const salvarQuiz =
    document.getElementById("salvarQuiz");

const previewSection =
    document.getElementById("previewSection");

const previewQuiz =
    document.getElementById("previewQuiz");

const mensagemQuiz =
    document.getElementById("mensagemQuiz");


let atividades = [];

let proximoId = 1;


adicionarAtividade.addEventListener(
    "click",
    function () {

        atividades.push({
            id: proximoId++,
            tipo: "multiple_choice",
            pergunta: "",
            alternativas: [
                {
                    texto: "",
                    correta: true
                },
                {
                    texto: "",
                    correta: false
                }
            ],
            pontos: 1
        });

        renderizarAtividades();

    }
);


function renderizarAtividades() {

    listaAtividades.innerHTML = "";

    semAtividades.hidden =
        atividades.length > 0;


    atividades.forEach(
        function (atividade, index) {

            const card =
                criarElementoAtividade(
                    atividade,
                    index
                );

            listaAtividades.appendChild(card);

        }
    );

}


function criarElementoAtividade(
    atividade,
    index
) {

    const card =
        document.createElement("div");

    card.className =
        "activity-card";


    const header =
        document.createElement("div");

    header.className =
        "activity-header";


    const tituloAtividade =
        document.createElement("h3");

    tituloAtividade.textContent =
        `Atividade ${index + 1}`;


    const botoes =
        document.createElement("div");

    botoes.className =
        "activity-actions";


    const botaoSubir =
        document.createElement("button");

    botaoSubir.type = "button";
    botaoSubir.className = "btn btn-outline";
    botaoSubir.textContent = "↑";


    botaoSubir.addEventListener(
        "click",
        function () {

            moverAtividade(
                atividade.id,
                -1
            );

        }
    );


    const botaoDescer =
        document.createElement("button");

    botaoDescer.type = "button";
    botaoDescer.className = "btn btn-outline";
    botaoDescer.textContent = "↓";


    botaoDescer.addEventListener(
        "click",
        function () {

            moverAtividade(
                atividade.id,
                1
            );

        }
    );


    const botaoRemover =
        document.createElement("button");

    botaoRemover.type = "button";
    botaoRemover.className = "btn btn-danger";
    botaoRemover.textContent = "Remover";


    botaoRemover.addEventListener(
        "click",
        function () {

            atividades =
                atividades.filter(
                    function (item) {
                        return item.id !== atividade.id;
                    }
                );

            renderizarAtividades();

        }
    );


    botoes.appendChild(botaoSubir);
    botoes.appendChild(botaoDescer);
    botoes.appendChild(botaoRemover);


    header.appendChild(tituloAtividade);
    header.appendChild(botoes);


    card.appendChild(header);


    const tipoGroup =
        document.createElement("div");

    tipoGroup.className =
        "form-group";


    const tipoLabel =
        document.createElement("label");

    tipoLabel.textContent =
        "Tipo de atividade";


    const tipoSelect =
        document.createElement("select");

    tipoSelect.innerHTML = `
        <option value="multiple_choice">
            Múltipla escolha
        </option>

        <option value="text">
            Resposta de texto
        </option>
    `;


    tipoSelect.value =
        atividade.tipo;


    tipoSelect.addEventListener(
        "change",
        function () {

            alterarTipoAtividade(
                atividade,
                tipoSelect.value
            );

        }
    );


    tipoGroup.appendChild(tipoLabel);
    tipoGroup.appendChild(tipoSelect);

    card.appendChild(tipoGroup);


    if (
        atividade.tipo ===
        "multiple_choice"
    ) {

        card.appendChild(
            criarMultipleChoice(atividade)
        );

    }


    if (
        atividade.tipo ===
        "text"
    ) {

        card.appendChild(
            criarTextActivity(atividade)
        );

    }


    return card;

}


function criarMultipleChoice(atividade) {

    const container =
        document.createElement("div");


    const perguntaGroup =
        document.createElement("div");

    perguntaGroup.className =
        "form-group";


    const perguntaLabel =
        document.createElement("label");

    perguntaLabel.textContent =
        "Pergunta";


    const pergunta =
        document.createElement("textarea");

    pergunta.rows = 3;

    pergunta.placeholder =
        "Digite a pergunta...";

    pergunta.value =
        atividade.pergunta;


    pergunta.addEventListener(
        "input",
        function () {

            atividade.pergunta =
                pergunta.value;

        }
    );


    perguntaGroup.appendChild(
        perguntaLabel
    );

    perguntaGroup.appendChild(
        pergunta
    );


    container.appendChild(
        perguntaGroup
    );


    const alternativasGroup =
        document.createElement("div");

    alternativasGroup.className =
        "form-group";


    const alternativasLabel =
        document.createElement("label");

    alternativasLabel.textContent =
        "Alternativas";


    alternativasGroup.appendChild(
        alternativasLabel
    );


    const alternativas =
        document.createElement("div");

    alternativas.className =
        "alternatives";


    atividade.alternativas.forEach(
        function (alternativa, index) {

            alternativas.appendChild(
                criarAlternativa(
                    atividade,
                    alternativa,
                    index
                )
            );

        }
    );


    alternativasGroup.appendChild(
        alternativas
    );


    const adicionar =
        document.createElement("button");

    adicionar.type = "button";
    adicionar.className = "btn btn-outline";
    adicionar.textContent =
        "+ Adicionar alternativa";


    adicionar.addEventListener(
        "click",
        function () {

            atividade.alternativas.push({
                texto: "",
                correta: false
            });

            renderizarAtividades();

        }
    );


    alternativasGroup.appendChild(
        adicionar
    );


    container.appendChild(
        alternativasGroup
    );


    container.appendChild(
        criarCampoPontos(atividade)
    );


    return container;

}


function criarAlternativa(
    atividade,
    alternativa,
    index
) {

    const linha =
        document.createElement("div");

    linha.className =
        "alternative";


    const numero =
        document.createElement("span");

    numero.textContent =
        String.fromCharCode(65 + index);


    const input =
        document.createElement("input");

    input.type = "text";

    input.placeholder =
        "Digite a alternativa...";

    input.value =
        alternativa.texto;


    input.addEventListener(
        "input",
        function () {

            alternativa.texto =
                input.value;

        }
    );


    const correta =
        document.createElement("button");

    correta.type = "button";
    correta.className = "btn btn-outline";

    correta.textContent =
        alternativa.correta
            ? "✓ Correta"
            : "Correta";


    correta.addEventListener(
        "click",
        function () {

            atividade.alternativas.forEach(
                function (item) {
                    item.correta = false;
                }
            );

            alternativa.correta = true;

            renderizarAtividades();

        }
    );


    const remover =
        document.createElement("button");

    remover.type = "button";
    remover.className = "btn btn-danger";
    remover.textContent = "×";


    remover.addEventListener(
        "click",
        function () {

            if (
                atividade.alternativas.length <= 2
            ) {
                return;
            }


            atividade.alternativas =
                atividade.alternativas.filter(
                    function (item) {
                        return item !== alternativa;
                    }
                );


            if (
                !atividade.alternativas.some(
                    function (item) {
                        return item.correta;
                    }
                )
            ) {

                atividade.alternativas[0].correta =
                    true;

            }


            renderizarAtividades();

        }
    );


    linha.appendChild(numero);
    linha.appendChild(input);
    linha.appendChild(correta);
    linha.appendChild(remover);


    return linha;

}


function criarTextActivity(atividade) {

    const container =
        document.createElement("div");


    const perguntaGroup =
        document.createElement("div");

    perguntaGroup.className =
        "form-group";


    const perguntaLabel =
        document.createElement("label");

    perguntaLabel.textContent =
        "Pergunta";


    const pergunta =
        document.createElement("textarea");

    pergunta.rows = 4;

    pergunta.placeholder =
        "Digite a pergunta...";

    pergunta.value =
        atividade.pergunta;


    pergunta.addEventListener(
        "input",
        function () {

            atividade.pergunta =
                pergunta.value;

        }
    );


    perguntaGroup.appendChild(
        perguntaLabel
    );

    perguntaGroup.appendChild(
        pergunta
    );


    container.appendChild(
        perguntaGroup
    );


    const respostaGroup =
        document.createElement("div");

    respostaGroup.className =
        "form-group";


    const respostaLabel =
        document.createElement("label");

    respostaLabel.textContent =
        "Resposta esperada";


    const resposta =
        document.createElement("textarea");

    resposta.rows = 4;

    resposta.placeholder =
        "Digite a resposta esperada...";

    resposta.value =
        atividade.resposta || "";


    resposta.addEventListener(
        "input",
        function () {

            atividade.resposta =
                resposta.value;

        }
    );


    respostaGroup.appendChild(
        respostaLabel
    );

    respostaGroup.appendChild(
        resposta
    );


    container.appendChild(
        respostaGroup
    );


    container.appendChild(
        criarCampoPontos(atividade)
    );


    return container;

}


function criarCampoPontos(atividade) {

    const grupo =
        document.createElement("div");

    grupo.className =
        "form-group";


    const label =
        document.createElement("label");

    label.textContent =
        "Pontos";


    const input =
        document.createElement("input");

    input.type = "number";
    input.min = "1";
    input.step = "1";
    input.value = atividade.pontos;


    input.addEventListener(
        "input",
        function () {

            atividade.pontos =
                Number(input.value);

        }
    );


    grupo.appendChild(label);
    grupo.appendChild(input);


    return grupo;

}


function alterarTipoAtividade(
    atividade,
    novoTipo
) {

    atividade.tipo =
        novoTipo;


    atividade.pergunta =
        atividade.pergunta || "";


    atividade.pontos =
        atividade.pontos || 1;


    if (
        novoTipo ===
        "multiple_choice"
    ) {

        atividade.alternativas =
            atividade.alternativas || [
                {
                    texto: "",
                    correta: true
                },
                {
                    texto: "",
                    correta: false
                }
            ];

        delete atividade.resposta;

    }


    if (
        novoTipo === "text"
    ) {

        atividade.resposta =
            atividade.resposta || "";

        delete atividade.alternativas;

    }


    renderizarAtividades();

}


function moverAtividade(
    id,
    direcao
) {

    const indice =
        atividades.findIndex(
            function (atividade) {
                return atividade.id === id;
            }
        );


    const novoIndice =
        indice + direcao;


    if (
        novoIndice < 0 ||
        novoIndice >= atividades.length
    ) {
        return;
    }


    const atual =
        atividades[indice];


    atividades[indice] =
        atividades[novoIndice];


    atividades[novoIndice] =
        atual;


    renderizarAtividades();

}


function validarQuiz() {

    mensagemQuiz.textContent = "";


    if (
        titulo.value.trim() === ""
    ) {

        mensagemQuiz.textContent =
            "Informe o título do quiz.";

        titulo.focus();

        return false;

    }


    if (
        atividades.length === 0
    ) {

        mensagemQuiz.textContent =
            "Adicione pelo menos uma atividade.";

        return false;

    }


    for (
        let i = 0;
        i < atividades.length;
        i++
    ) {

        const atividade =
            atividades[i];


        if (
            atividade.pergunta.trim() === ""
        ) {

            mensagemQuiz.textContent =
                `Informe a pergunta da atividade ${i + 1}.`;

            return false;

        }


        if (
            atividade.pontos < 1
        ) {

            mensagemQuiz.textContent =
                `A atividade ${i + 1} precisa ter pelo menos 1 ponto.`;

            return false;

        }


        if (
            atividade.tipo ===
            "multiple_choice"
        ) {

            if (
                atividade.alternativas.length < 2
            ) {

                mensagemQuiz.textContent =
                    `A atividade ${i + 1} precisa ter pelo menos duas alternativas.`;

                return false;

            }


            const alternativaVazia =
                atividade.alternativas.some(
                    function (alternativa) {
                        return alternativa.texto.trim() === "";
                    }
                );


            if (alternativaVazia) {

                mensagemQuiz.textContent =
                    `Preencha todas as alternativas da atividade ${i + 1}.`;

                return false;

            }


            const possuiCorreta =
                atividade.alternativas.some(
                    function (alternativa) {
                        return alternativa.correta;
                    }
                );


            if (!possuiCorreta) {

                mensagemQuiz.textContent =
                    `Selecione a alternativa correta da atividade ${i + 1}.`;

                return false;

            }

        }


        if (
            atividade.tipo === "text"
        ) {

            if (
                !atividade.resposta ||
                atividade.resposta.trim() === ""
            ) {

                mensagemQuiz.textContent =
                    `Informe a resposta esperada da atividade ${i + 1}.`;

                return false;

            }

        }

    }


    return true;

}


visualizarQuiz.addEventListener(
    "click",
    function () {

        if (!validarQuiz()) {
            return;
        }


        renderizarPreview();


        previewSection.hidden = false;


        previewSection.scrollIntoView({
            behavior: "smooth"
        });

    }
);


function renderizarPreview() {

    previewQuiz.innerHTML = "";


    const tituloPreview =
        document.createElement("h3");

    tituloPreview.textContent =
        titulo.value.trim();


    previewQuiz.appendChild(
        tituloPreview
    );


    if (
        descricao.value.trim() !== ""
    ) {

        const descricaoPreview =
            document.createElement("p");

        descricaoPreview.className =
            "text-muted";

        descricaoPreview.textContent =
            descricao.value.trim();


        previewQuiz.appendChild(
            descricaoPreview
        );

    }


    atividades.forEach(
        function (atividade, index) {

            const bloco =
                document.createElement("div");

            bloco.className =
                "activity-card";


            const pergunta =
                document.createElement("h3");

            pergunta.textContent =
                `${index + 1}. ${atividade.pergunta}`;


            bloco.appendChild(
                pergunta
            );


            if (
                atividade.tipo ===
                "multiple_choice"
            ) {

                atividade.alternativas.forEach(
                    function (alternativa, alternativaIndex) {

                        const opcao =
                            document.createElement("p");

                        opcao.textContent =
                            `${String.fromCharCode(65 + alternativaIndex)}. ${alternativa.texto}`;


                        bloco.appendChild(
                            opcao
                        );

                    }
                );

            }


            if (
                atividade.tipo === "text"
            ) {

                const resposta =
                    document.createElement("textarea");

                resposta.rows = 4;

                resposta.disabled = true;

                resposta.placeholder =
                    "Resposta do aluno...";


                bloco.appendChild(
                    resposta
                );

            }


            previewQuiz.appendChild(
                bloco
            );

        }
    );

}


salvarQuiz.addEventListener(
    "click",
    async function () {

        if (!validarQuiz()) {
            return;
        }


        salvarQuiz.disabled = true;

        salvarQuiz.textContent =
            "Salvando...";


        const dados = {
            titulo: titulo.value.trim(),
            descricao: descricao.value.trim(),
            atividades: atividades
        };


        try {

            const resposta =
                await fetch(
                    "../../backend/cadastro-quiz.php",
                    {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type":
                                "application/json"
                        },

                        body: JSON.stringify(dados)
                    }
                );


            const resultado =
                await resposta.json();


            if (
                resultado.sucesso
            ) {

                window.location.href =
                    "home.html";

                return;

            }


            mensagemQuiz.textContent =
                resultado.mensagem;


        } catch (erro) {

            console.error(
                "Erro ao salvar quiz:",
                erro
            );

            mensagemQuiz.textContent =
                "Não foi possível conectar ao servidor.";

        } finally {

            salvarQuiz.disabled = false;

            salvarQuiz.textContent =
                "Salvar Quiz";

        }

    }
);


renderizarAtividades();