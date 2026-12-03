//professor-actions.js 
//filtro por curso da tela "meus quizzes" (professor/meus-quizzes.php)

//pega todas as abas de curso (botões) e todos os grupos de curso (seções)
var abas = document.querySelectorAll('.aba-curso');
var grupos = document.querySelectorAll('.grupo-curso');

//função chamada quando uma aba é clicada
function trocarAba() {
    var cursoEscolhido = this.getAttribute('data-curso');

    //relê os grupos: um grupo pode ter sido removido ao desativar o último quiz dele
    grupos = document.querySelectorAll('.grupo-curso');

    var gruposVisiveis = 0;

    //passa por cada grupo e decide se ele fica visível ou escondido
    for (var j = 0; j < grupos.length; j++) {
        var cursoDoGrupo = grupos[j].getAttribute('data-curso');

        //mostra se a aba é "todos" ou se o curso do grupo é o escolhido
        if(cursoEscolhido == 'todos' || cursoDoGrupo == cursoEscolhido) {
            grupos[j].className = 'grupo-curso';
            gruposVisiveis = gruposVisiveis + 1;
        } else {
            grupos[j].className = 'grupo-curso oculto';
        }
    }

    //passa por cada aba: só a clicada fica "ativa"
    for(var k = 0; k < abas.length; k++) {
        if(abas[k] == this) {
            abas[k].className = 'aba-curso ativo';
            abas[k].setAttribute('aria-pressed', 'true');
        } else {
            abas[k].className = 'aba-curso';
            abas[k].setAttribute('aria-pressed','false'); 
        }
    }

    //se nenhum grupo ficou visível, avisa. senão, limpa o aviso
    var mensagemVazia = document.getElementById('mensagem-vazia');
    if(gruposVisiveis == 0) {
        mensagemVazia.textContent = 'Nenhum quiz cadastrado neste curso.';
    } else {
        mensagemVazia.textContent = '';
    }
}

//liga a função a cada aba: percorre a lista com for
for (var i = 0; i < abas.length; i++) {
    abas[i].addEventListener('click', trocarAba);
}

/*=========== desativar quiz: abrir e cancelar a confirmação ============*/

var botoesDesativar = document.querySelectorAll('.btn-desativar');
var botoesCancelar = document.querySelectorAll('.btn-cancelar')

//mostra a caixa de confirmação do card onde o botão foi clicado
function abrirConfirmacao() {
    //closest() sobe na árvore até achar o card (article) que contém o botão
    var card = this.closest('.quiz-item');
    var caixa = card.querySelector('.quiz-confirmar');

    caixa.className = 'quiz-confirmar';

    //foco no "cancelar": a opção segura vem primeiro para quem usa teclado
    card.querySelector('.btn-cancelar').focus();
}

//esconde a caixa de confirmação e devolve o foco ao botão "Desativar"
function fecharConfirmacao() {
    var card = this.closest('.quiz-item')
    var caixa = card.querySelector('.quiz-confirmar');

    caixa.className = 'quiz-confirmar oculto';

    card.querySelector('.btn-desativar').focus();
}

for (var i = 0; i < botoesDesativar.length; i++) {
    botoesDesativar[i].addEventListener('click', abrirConfirmacao);
}

for (var j = 0; j < botoesCancelar.length; j++) {
    botoesCancelar[j].addEventListener('click', fecharConfirmacao);
}

/*========= desativar quiz: confirmar (chama o servidor) =========*/
var botoesConfirmar = document.querySelectorAll('.btn-confirmar');
var erroGeral = document.getElementById('erro-geral'); //parágrafo do erro (sem permissão, falha de rede)

//pede ao servidor para desativar e SÓ SE DER CERTO remove o card da tela e atualiza a contagem do grupo
async function confirmarDesativacao() {
    var botao = this;
    var card = botao.closest('.quiz-item');
    var grupo = card.closest('.grupo-curso');
    var idDoQuiz = parseInt(card.getAttribute('data-quiz-id')); //o PHP colocou o id do quiz no card

    erroGeral.hidden = true;
    bloquearBotao(botao, true); //evita duplo clique durante o envio
    var resposta = await chamarApi('desativar-quiz.php', { quiz_id: idDoQuiz });
    bloquearBotao(botao, false);
    if (!resposta.sucesso) {
        mostrarMensagem(erroGeral, textoDoErro(resposta)); //a mensagem vem da tabela do api.js
        return; //o card continua na tela: nada foi desativado
    }

    //deu certo no servidor: tira o card da página
    card.parentNode.removeChild(card);

    //quantos quizzes sobraram neste grupo?
    var restantes = grupo.querySelectorAll('.quiz-item').length;

    if (restantes == 0) {
        //grupo vazio: remove o grupo inteiro (título e contagem junto)
        grupo.parentNode.removeChild(grupo);
    } else {
        //atualiza o texto "N quizzes" (singular quando for 1)
        var contagem = grupo.querySelector('.grupo-contagem');
        if(restantes == 1) {
            contagem.textContent = '1 quiz';
        } else {
            contagem.textContent = restantes + ' quizzes';
        }
    }

    //se não sobrou nenhum grupo visível, mostra o aviso de lista vazia
    var visiveis = document.querySelectorAll('.grupo-curso:not(.oculto)').length;
    if(visiveis == 0) {
        document.getElementById('mensagem-vazia').textContent = 'Nenhum quiz cadastrado neste curso.';
    }

    //o botão clicado sumiu junto com o card: devolve o foco para a aba ativa
    document.querySelector('.aba-curso.ativo').focus();
}

for(var m = 0; m < botoesConfirmar.length; m++) {
    botoesConfirmar[m].addEventListener('click', confirmarDesativacao);
}