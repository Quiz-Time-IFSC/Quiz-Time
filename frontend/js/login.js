const form = document.getElementById("loginForm");

const email = document.getElementById("email");
const senha = document.getElementById("senha");

const erroEmail = document.getElementById("erro-email");
const erroSenha = document.getElementById("erro-senha");
const mensagemLogin = document.getElementById("mensagem-login");


form.addEventListener("submit", async function (event) {

    event.preventDefault();

    erroEmail.textContent = "";
    erroSenha.textContent = "";
    mensagemLogin.textContent = "";


    if (email.value.trim() === "") {
        erroEmail.textContent = "Informe seu e-mail.";
        return;
    }

    if (senha.value === "") {
        erroSenha.textContent = "Informe sua senha.";
        return;
    }


    try {

        const resposta = await fetch("../../backend/login.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                email: email.value.trim(),
                senha: senha.value
            })

        });


        const dados = await resposta.json();

        if (dados.sucesso) {
            window.location.href = "home.html";
        } else {
            mensagemLogin.textContent = dados.mensagem;
        }


        if (dados.sucesso) {

            window.location.href = "home.html";

        } else {

            mensagemLogin.textContent = dados.mensagem;

        }


    } catch (erro) {

        console.error("Erro",erro);

        mensagemLogin.textContent =
            "Erro ao conectar com o servidor.";

    }

});
