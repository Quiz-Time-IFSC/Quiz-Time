const form = document.getElementById("cadastroForm");

const nome = document.getElementById("nome");
const email = document.getElementById("email");
const senha = document.getElementById("senha");
const tipo = document.getElementById("tipo");

const erroNome = document.getElementById("erro-nome");
const erroEmail = document.getElementById("erro-email");
const erroSenha = document.getElementById("erro-senha");
const erroTipo = document.getElementById("erro-tipo");

const mensagemCadastro =
    document.getElementById("mensagem-cadastro");


form.addEventListener("submit", async function (event) {

    event.preventDefault();


    erroNome.textContent = "";
    erroEmail.textContent = "";
    erroSenha.textContent = "";
    erroTipo.textContent = "";
    mensagemCadastro.textContent = "";


    if (nome.value.trim() === "") {

        erroNome.textContent = "Informe seu nome.";
        return;
    }


    if (email.value.trim() === "") {

        erroEmail.textContent = "Informe seu e-mail.";
        return;
    }


    if (senha.value === "") {

        erroSenha.textContent = "Informe sua senha.";
        return;
    }


    if (senha.value.length < 6) {

        erroSenha.textContent =
            "A senha deve ter pelo menos 6 caracteres.";

        return;
    }


    if (tipo.value === "") {

        erroTipo.textContent =
            "Selecione o tipo de conta.";

        return;
    }


    try {

        const resposta = await fetch("../../backend/cadastro.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                nome: nome.value.trim(),
                email: email.value.trim(),
                senha: senha.value,
                tipo: tipo.value
            })

        });


        const dados = await resposta.json();


        if (dados.sucesso) {

            window.location.href = "login.html";

            return;
        }


        mensagemCadastro.textContent = dados.mensagem;


    } catch (erro) {

        console.error("Erro na requisição:", erro);

        mensagemCadastro.textContent =
            "Não foi possível conectar ao servidor.";
    }

});