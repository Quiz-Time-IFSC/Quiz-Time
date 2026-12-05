const campo = id => document.getElementById(id);
const id = new URLSearchParams(location.search).get("id");
const modal = campo("confirmarExclusao");

function renderizarQuiz({ quiz, atividades, usuario }) {
    preencherUsuario(usuario);
    campo("tituloQuiz").textContent = quiz.titulo;
    campo("descricaoQuiz").textContent = quiz.descricao;
    const trilha = campo("trilhaQuiz");
    trilha.textContent = [quiz.curso, quiz.disciplina].filter(Boolean).join(" · ");
    trilha.hidden = !trilha.textContent;
    const estado = !quiz.ativo ? "Desativado" : quiz.status === "rascunho" ? "Rascunho" : "Publicado";
    campo("estadoQuiz").textContent = `${estado} · ${quiz.visibilidade === "privado" ? "Privado" : "Público"}`;

    const lista = campo("listaAtividades");
    for (const { ordem, tipo, conteudo } of atividades) {
        const item = elemento("li", "pergunta-item");
        const corpo = elemento("div", "pergunta-corpo");
        corpo.append(elemento("p", "pergunta-enunciado", conteudo.pergunta),
            elemento("p", "pergunta-meta", `${conteudo.pontos} ponto(s)`));
        if (tipo === "multiple_choice") {
            const alternativas = elemento("ul", "pergunta-alternativas");
            for (const opcao of conteudo.alternativas) {
                alternativas.append(elemento("li", "", opcao.correta ? `${opcao.texto} (correta)` : opcao.texto));
            }
            corpo.append(alternativas);
        } else {
            corpo.append(elemento("p", "", `Resposta esperada: ${conteudo.resposta}`));
        }
        item.append(elemento("span", "pergunta-numero", String(ordem)), corpo);
        lista.append(item);
    }

    const podeEditar = quiz.ativo && !Number(quiz.tentativas);
    campo("editarQuiz").href = `quiz-creator.html?id=${quiz.id}`;
    campo("editarQuiz").hidden = !podeEditar;
    campo("edicaoBloqueada").hidden = !Number(quiz.tentativas);
    campo("excluirQuiz").hidden = !quiz.ativo;
    campo("resultadoQuiz").href = `ranking.php?id=${quiz.id}`;
    campo("resultadoQuiz").hidden = !Number(quiz.concluidas);
    campo("visualizacaoQuiz").hidden = false;
    campo("mensagemQuiz").textContent = "";
}

campo("excluirQuiz").addEventListener("click", () => {
    campo("erroExclusao").textContent = "";
    modal.showModal();
});
campo("desativar").addEventListener("click", async evento => {
    const botao = evento.currentTarget;
    botao.disabled = true;
    try {
        await api("excluir-quiz.php", { id });
        location.assign("home.html");
    } catch (erro) {
        erroProfessor(erro, campo("erroExclusao"));
        botao.disabled = false;
    }
});

if (id) {
    campo("mensagemQuiz").textContent = "Carregando quiz...";
    api(`visualizar-quiz.php?id=${encodeURIComponent(id)}`).then(renderizarQuiz)
        .catch(erro => erroProfessor(erro, campo("mensagemQuiz")));
} else {
    campo("mensagemQuiz").textContent = "ID do quiz inválido.";
}
