//cabecalho.js: o botão Sair do cabeçalho (precisa do api.js carregado antes)
const botaoSair = document.getElementById('btn-sair');
if (botaoSair) {
    botaoSair.addEventListener('click', async function () {
        bloquearBotao(botaoSair, true);
        const resposta = await chamarApi('logout.php', {});
        irPara(resposta.sucesso ? resposta.dados.destino : 'login.php'); //se falhar, vai ao login do mesmo jeito
    });
}
