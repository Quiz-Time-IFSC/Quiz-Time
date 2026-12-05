const formulario = document.querySelector("form[data-api]");
const mensagemAuth = document.getElementById("mensagemAuth");
const avisoEnviado = document.getElementById("mensagem-enviado");
const reenviar = document.getElementById("reenviar-codigo");
const enviar = formulario.querySelector("[type=submit]");
const destino = formulario.dataset.api;
const params = new URLSearchParams(location.search);

if (destino === "redefinir-senha.php") {
    formulario.elements.token.value = params.get("token") || "";
}
if (destino === "login.php" && params.get("senha") === "alterada") {
    avisoEnviado.style.display = "block";
}

async function enviarAuth(botao, dados) {
    enviar.disabled = true;
    if (reenviar) reenviar.disabled = true;
    mensagemAuth.textContent = "";
    try {
        const retorno = await api(destino, dados);
        if (retorno.destino) {
            location.assign(retorno.destino);
            return;
        }
        if (avisoEnviado) {
            if (retorno.mensagem) avisoEnviado.textContent = retorno.mensagem;
            avisoEnviado.style.display = "block";
        }
    } catch (erro) {
        if (avisoEnviado) avisoEnviado.style.display = "none";
        mensagemAuth.textContent = erro.message;
        botao.focus();
    } finally {
        enviar.disabled = false;
        if (reenviar) reenviar.disabled = false;
    }
}

formulario.addEventListener("submit", (evento) => {
    evento.preventDefault();
    const dados = Object.fromEntries(new FormData(formulario));
    if (formulario.elements.aceite_termos) {
        dados.aceite_termos = formulario.elements.aceite_termos.checked;
    }
    if (formulario.elements.confirmar_senha) {
        const excedeLimite = new TextEncoder().encode(dados.senha).length > 72;
        if (excedeLimite || !senhaForte(dados.senha)) {
            mensagemAuth.textContent = excedeLimite
                ? "A senha excede o limite de 72 bytes."
                : "A senha precisa ter no mínimo 8 caracteres, com maiúscula, minúscula, número e caractere especial.";
            formulario.elements.senha.focus();
            return;
        }
        if (dados.senha !== dados.confirmar_senha) {
            mensagemAuth.textContent = "As senhas precisam ser iguais.";
            formulario.elements.confirmar_senha.focus();
            return;
        }
        delete dados.confirmar_senha;
    }
    enviarAuth(evento.submitter || enviar, dados);
});

reenviar?.addEventListener("click", () => enviarAuth(reenviar, { reenviar: true }));

enviar.disabled = false;
if (reenviar) reenviar.disabled = false;
