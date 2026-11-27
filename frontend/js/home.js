

const botaoLogout = document.getElementById("logout");
const listaQuizzes = document.getElementById("listaQuizzes");
const mensagemHome = document.getElementById("mensagemHome");
const nomeProfessor = document.getElementById("nomeProfessor");

// Carrega os quizzes do professor
async function carregarQuizzes() {

    try {

        const resposta = await fetch("../../backend/listar-quizzes.php", {
            method: "GET",
            credentials: "same-origin"
        });

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(dados.mensagem || "Não foi possível carregar os quizzes.");
        }

        nomeProfessor.textContent = `Olá, ${dados.usuario.nome}!`;

        listaQuizzes.innerHTML = "";

        if (dados.quizzes.length === 0) {
            listaQuizzes.textContent = "Você ainda não criou nenhum quiz.";
            return;
        }

        dados.quizzes.forEach(quiz => {

            const card = document.createElement("article");

            const titulo = document.createElement("h3");
            titulo.textContent = quiz.titulo;

            const descricao = document.createElement("p");
            descricao.textContent = quiz.descricao || "Sem descrição.";

            const quantidade = document.createElement("p");
            quantidade.textContent =
                `${quiz.quantidade_atividades} atividade(s)`;

            const botaoVisualizar = document.createElement("a");
            botaoVisualizar.textContent = "Visualizar";
            botaoVisualizar.href =
                `quiz-view.html?id=${encodeURIComponent(quiz.id)}`;

            card.appendChild(titulo);
            card.appendChild(descricao);
            card.appendChild(quantidade);
            card.appendChild(botaoVisualizar);

            listaQuizzes.appendChild(card);

        });

    } catch (erro) {

        listaQuizzes.innerHTML = "";
        mensagemHome.textContent = erro.message;

    }
}

// Logout
botaoLogout.addEventListener("click", async function () {

    try {

        const resposta = await fetch("../../backend/logout.php", {
            method: "POST",
            credentials: "same-origin"
        });

        const dados = await resposta.json();

        if (dados.sucesso) {
            window.location.href = "login.html";
        } else {
            mensagemHome.textContent = dados.mensagem;
        }

    } catch (erro) {

        mensagemHome.textContent = "Não foi possível sair da conta.";

    }

});

carregarQuizzes();
