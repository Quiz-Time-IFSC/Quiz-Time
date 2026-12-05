const lista = document.getElementById("listaQuizzes");
const filtros = document.getElementById("filtrosCursos");
const mensagemHome = document.getElementById("mensagemHome");

function link(texto, href) {
    const item = elemento("a", "btn btn-outline", texto);
    item.href = href;
    return item;
}

function cardQuiz(quiz) {
    const card = elemento("article", "quiz-item");
    const titulo = elemento("h3", "", quiz.titulo);
    if (quiz.disciplina) titulo.prepend(elemento("span", "quiz-sigla", quiz.disciplina), " ");
    const acoes = elemento("div", "quiz-acoes");
    const situacao = !quiz.ativo ? "Desativado" : quiz.status === "publicado" ? "Publicado" : "Rascunho";
    acoes.append(elemento("span", `badge badge-${quiz.ativo ? quiz.status : "rascunho"}`, situacao));
    acoes.append(link("Visualizar", `quiz-view.html?id=${quiz.id}`));
    if (quiz.ativo && !Number(quiz.tentativas)) {
        acoes.append(link(quiz.status === "rascunho" ? "Continuar editando" : "Editar", `quiz-creator.html?id=${quiz.id}`));
    }
    if (Number(quiz.concluidas)) acoes.append(link("Ver resultados", `ranking.php?id=${quiz.id}`));
    card.append(titulo, elemento("p", "quiz-meta",
        `${quiz.quantidade_atividades} atividade(s) · ${quiz.concluidas} tentativa(s) finalizada(s) · ${quiz.visibilidade === "privado" ? "Privado" : "Público"}`), acoes);
    return card;
}

function desenharGrupos(quizzes) {
    const grupos = new Map();
    for (const quiz of quizzes) {
        const chave = quiz.curso_id ?? "";
        if (!grupos.has(chave)) grupos.set(chave, []);
        grupos.get(chave).push(quiz);
    }
    const abas = elemento("button", "aba-curso ativo", "Todos os cursos");
    abas.type = "button";
    abas.setAttribute("aria-pressed", "true");
    abas.dataset.curso = "todos";
    filtros.replaceChildren(abas);

    for (const [chave, itens] of grupos) {
        const nome = itens[0].curso || "Sem curso";
        const aba = elemento("button", "aba-curso", nome);
        aba.type = "button";
        aba.dataset.curso = chave;
        aba.setAttribute("aria-pressed", "false");
        filtros.append(aba);
        const secao = elemento("section", "grupo-curso");
        secao.dataset.curso = chave;
        const titulo = elemento("h2", "", nome);
        titulo.append(" ", elemento("span", "grupo-contagem", `${itens.length} quiz(zes)`));
        secao.append(titulo, ...itens.map(cardQuiz));
        lista.append(secao);
    }

    filtros.hidden = grupos.size < 2;
    mensagemHome.textContent = quizzes.length ? "" : "Você ainda não criou nenhum quiz.";
}

filtros.addEventListener("click", evento => {
    const selecionada = evento.target.closest("button");
    if (!selecionada) return;
    for (const aba of filtros.children) {
        aba.classList.toggle("ativo", aba === selecionada);
        aba.setAttribute("aria-pressed", String(aba === selecionada));
    }
    const curso = selecionada.dataset.curso;
    for (const grupo of lista.children) grupo.hidden = curso !== "todos" && grupo.dataset.curso !== curso;
});

api("listar-quizzes.php").then(dados => {
    preencherUsuario(dados.usuario);
    desenharGrupos(dados.quizzes);
}).catch(erro => erroProfessor(erro, mensagemHome));
