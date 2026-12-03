//quiz-init.js - tela detalhes-quiz.php: impede o duplo clique ao iniciar o quiz e mostra erros ao iniciar

const formIniciar = document.getElementById('form-iniciar-quiz'); //o formulário que envia o início da tentativa (null se o aluno já respondeu)
const btnIniciar = document.getElementById('btn-iniciar-quiz'); //o botão dentro dele
const avisoErro = document.getElementById('erro-iniciar'); //parágrafo onde aparece a mensagem de erro (null se o aluno já respondeu)

//mostra a mensagem do código recebido, usando a tabela única do api.js (MENSAGENS_ERRO). código desconhecido usa um texto genérico
function mostrarErroIniciar(codigo) {
    if (avisoErro === null) { //tela do aluno que já respondeu: não há onde mostrar
        return;
    }
    let texto = MENSAGENS_ERRO[codigo];
    if (texto === undefined) { //código desconhecido (ex.: valor inventado na URL)
        texto = 'Não foi possível iniciar o quiz. Tente novamente em instantes.';
    }
    avisoErro.textContent = texto; //textContent: o texto nunca é interpretado como HTML
    avisoErro.hidden = false; //mostra o parágrafo
    btnIniciar.disabled = false; //devolve o botão ao aluno, para poder tentar de novo
    btnIniciar.textContent = 'Iniciar quiz';
}

//só liga o evento se o formulário existe na página (na versão "já respondido" ele não existe)
if (formIniciar !== null) {
    formIniciar.addEventListener('submit', function () { //dispara quando o formulário está sendo enviado
        avisoErro.hidden = true; //some com um erro antigo, se houver
        btnIniciar.disabled = true; //desabilita o botão na hora: um segundo clique não envia de novo
        btnIniciar.textContent = 'Iniciando...'; //avisa o aluno que algo está acontecendo
    });
}

//ao voltar pelo botão Voltar do navegador, a página pode vir do cache com o botão preso em "Iniciando...": devolve o botão ao normal
window.addEventListener('pageshow', function (evento) {
    if (evento.persisted && formIniciar !== null) { //persisted: a página veio do cache de navegação
        btnIniciar.disabled = false;
        btnIniciar.textContent = 'Iniciar quiz';
    }
});

//o servidor devolve para esta página com ?erro=CODIGO quando não deixou iniciar (iniciar-quiz.php ou responder.php)
const erroDaUrl = new URLSearchParams(window.location.search).get('erro');
if (erroDaUrl) {
    mostrarErroIniciar(erroDaUrl);
}
