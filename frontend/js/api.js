async function api(arquivo, dados) {
    const opcoes = dados === undefined ? {} : {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(dados)
    };
    const resposta = await fetch(`../../backend/${arquivo}`, opcoes);
    let resultado;
    try {
        resultado = await resposta.json();
    } catch {
        throw new Error("O servidor retornou uma resposta inválida.");
    }
    if (!resposta.ok || !resultado.sucesso) {
        const erro = new Error(resultado.mensagem || "Não foi possível concluir a operação.");
        erro.status = resposta.status;
        throw erro;
    }
    return resultado;
}

function elemento(tag, classe, texto = "") {
    const item = document.createElement(tag);
    item.className = classe;
    item.textContent = texto;
    return item;
}

function preencherUsuario(usuario) {
    const nome = document.querySelector(".app-usuario-nome");
    const avatar = document.querySelector(".avatar-usuario");
    if (nome) nome.textContent = usuario.nome;
    if (avatar) {
        avatar.textContent = usuario.nome.split(/\s+/).slice(0, 2).map(parte => parte[0]).join("").toUpperCase();
        avatar.setAttribute("aria-label", usuario.nome);
    }
}

document.querySelector("[data-logout]")?.addEventListener("click", async (evento) => {
    const botao = evento.currentTarget;
    botao.disabled = true;
    try {
        await api("logout.php", {});
        window.location.replace("login.html");
    } catch (erro) {
        botao.disabled = false;
        document.getElementById("mensagemLogout").textContent = erro.message;
    }
});

function erroProfessor(erro, aviso) {
    if (erro.status === 401 || erro.status === 403) {
        window.location.replace(erro.status === 401 ? "login.html" : "dashboard.php");
        return;
    }
    aviso.textContent = erro.message;
}
