//api.js: ferramentas que TODAS as telas usam para falar com o servidor
const RAIZ = window.location.pathname.indexOf('/professor/') !== -1 ? '../' : ''; //páginas da pasta professor/ precisam subir um nível
const PASTA_API = RAIZ + 'api/';

//cada erro_codigo do contrato tem uma mensagem própria. a mensagem que vem do servidor nunca é mostrada
const MENSAGENS_ERRO = {
    NAO_AUTENTICADO: 'Sua sessão expirou. Entre novamente.',
    ACESSO_NEGADO: 'Você não tem permissão para fazer isso.',
    CSRF_INVALIDO: 'Sua sessão expirou. Recarregue a página e tente de novo.',
    DADOS_INVALIDOS: 'Confira os campos e tente de novo.',
    CREDENCIAIS_INVALIDAS: 'E-mail ou senha incorretos.',
    EMAIL_JA_CADASTRADO: 'Este e-mail já está cadastrado.',
    CODIGO_INVALIDO: 'Código inválido, vencido ou já usado.',
    TENTATIVA_JA_REALIZADA: 'Você já respondeu este quiz. Cada quiz tem apenas uma tentativa.',
    TEMPO_ESGOTADO: 'O tempo do quiz acabou.',
    RATE_LIMIT_EXCEEDED: 'Muitas tentativas em pouco tempo. Aguarde um instante e tente de novo.',
    ERRO_INTERNO: 'Algo deu errado do nosso lado. Tente novamente em instantes.',
    REDE: 'Não foi possível falar com o servidor. Confira sua conexão e tente de novo.'
};

//lê o token CSRF que o PHP colocou na página (<meta name="csrf-token">)
function lerCsrf() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : '';
}

//transforma a resposta de erro em texto para o aluno
function textoDoErro(resposta) {
    if (resposta.erro_codigo === 'RATE_LIMIT_EXCEEDED' && resposta.espera_segundos) {
        return 'Muitas tentativas. Tente de novo em ' + resposta.espera_segundos + ' segundos.';
    }
    return MENSAGENS_ERRO[resposta.erro_codigo] || MENSAGENS_ERRO.ERRO_INTERNO;
}

//chama um endpoint. sem 'dados' é GET; com 'dados' é POST em JSON, já com o token CSRF. Nunca lança erro: devolve sempre um objeto
async function chamarApi(arquivo, dados) {
    try {
        let r;
        if (dados === undefined) {
            r = await fetch(PASTA_API + arquivo, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
        } else {
            dados.csrf_token = lerCsrf();
            r = await fetch(PASTA_API + arquivo, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify(dados)
            });
        }
        const resposta = await r.json();
        //sessão vencida em qualquer tela: volta ao login com aviso
        if (resposta.erro_codigo === 'NAO_AUTENTICADO' && !window.location.pathname.endsWith('login.php')) {
            window.location.href = RAIZ + 'login.php?sessao=expirada';
        }
        return resposta;
    } catch (erro) {
        return { sucesso: false, erro_codigo: 'REDE' }; //servidor fora do ar, resposta que não é JSON etc.
    }
}

//mostra um texto de erro num parágrafo (textContent: nunca interpreta HTML)
function mostrarMensagem(elemento, texto) {
    elemento.textContent = texto;
    elemento.hidden = false;
}

//liga e desliga um botão durante o envio (evita duplo clique)
function bloquearBotao(botao, bloquear) {
    botao.disabled = bloquear;
}

//vai para outra página, mas só se o endereço for relativo e simples (protege contra redirecionamento para site de fora)
function irPara(destino) {
    if (typeof destino !== 'string' || !/^[A-Za-z0-9_\/.\-?=&]+$/.test(destino) || destino.indexOf('//') !== -1 || destino.charAt(0) === '/') {
        destino = 'dashboard.php';
    }
    window.location.href = RAIZ + destino;
}

//escreve os erros por campo que o servidor mandou em 'campos'. o id do <span> é "erro-" + nome do campo (com "_" trocado por "-")
function mostrarCamposDoServidor(campos) {
    for (const nome in campos) {
        const span = document.getElementById('erro-' + nome.replace(/_/g, '-'));
        if (span) { span.textContent = campos[nome]; } //textContent: seguro
    }
}
