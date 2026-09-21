const botaoLogout = document.getElementById("logout");

botaoLogout.addEventListener("click", async function () {

    const resposta = await fetch("../../backend/logout.php");

    const dados = await resposta.json();

    if (dados.sucesso) {
        window.location.href = "login.html";
    }

});