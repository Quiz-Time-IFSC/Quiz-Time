//quiz-engine.js - tela responder.php: desenha as questões na tela

//tudo isto é preenchido por iniciarProva(), com a resposta de api/obter-quiz.php. o servidor nunca manda o gabarito
let questoes = []; //cada questão: { id, enunciado, alternativas: [{id, texto}] }
let tempoLimiteSegundos = 0; //segundos que ainda restam (o servidor já descontou o tempo gasto). 0 = sem limite
let tentativaId = 0; //id da tentativa deste aluno neste quiz
let quizId = 0; //id do quiz
let enviando = false; //true enquanto o envio está em andamento (evita enviar duas vezes: clique duplo ou relógio + clique)
let quizEmAndamento = true; //true enquanto o aluno ainda não enviou: é isso que liga o aviso de saída
let indiceAtual = 0; //posição da questão que está na tela (0 = a primeira)
let btnAnterior = document.getElementById('btn-anterior'); // botão "anterior" da tela
let btnProxima = document.getElementById('btn-proxima'); //botão "próxima" da tela
let btnEnviar = document.getElementById('btn-enviar'); //botão "enviar respostas" da tela

function desenharQuestao() { //monta na tela a questão que está em indiceAtual
    let questao = questoes[indiceAtual]; //pega a questão da vez dentro do array
    let total = questoes.length; //quantas questões existem
    let container = document.getElementById('container-questao'); //a caixa onde a questão aparece

    container.textContent = ''; //esvazia a caixa (textContent vazio apaga tudo que tinha dentro)

    //texto "questão 1 de 3"
    let indicador = document.createElement('p'); //createElement cria um elemento novo, ainda solto, fora da página
    indicador.id = 'indicador-questao';
    indicador.className = 'text-muted';
    indicador.textContent = 'Questão ' + (indiceAtual + 1) + ' de ' + total;
    container.appendChild(indicador); //appendChild coloca o elemento dentro da caixa

    //enunciado: textContent trata o texto como texto puro. se vier uma tag, ela aparece escrita na tela e nunca roda
    let titulo = document.createElement('h2');
    titulo.textContent = questao.enunciado;
    titulo.id = 'titulo-questao'; //id para o JS achar o título depois
    titulo.setAttribute('tabindex', '-1'); //-1: o título pode receber foco pelo JS, mas não entra na ordem do Tab (não é um botão)
    container.appendChild(titulo);

    for (let i = 0; i < questao.alternativas.length; i++) { //uma volta para cada alternativa
        let alternativa = questao.alternativas[i]; //a alternativa da volta atual

        let label = document.createElement('label'); //o bloco clicável da alternativa
        label.id = 'label-' + alternativa.id; //o id permite achar este label depois
        label.className = 'alternativa-item btn-alternativa'; //por padrão, sem marcação

        let radio = document.createElement('input'); //a bolinha de escolha
        radio.type = 'radio';
        radio.id = 'alt-' + alternativa.id;
        radio.name = 'resposta';
        radio.value = alternativa.id; //o value é o id, nunca o gabarito
        radio.addEventListener('click', guardarResposta); //ao clicar, roda guardarResposta (ligado aqui, no momento em que o rádio nasce)

        if (respostas[indiceAtual] == alternativa.id) { //se o aluno já escolheu esta alternativa antes...
            label.className = label.className + ' selected'; //...ela volta com a borda azul
            radio.checked = true; //...e com a bolinha marcada
        }

        let texto = document.createElement('span'); //o texto da alternativa
        texto.textContent = alternativa.texto; //de novo textContent: texto puro

        label.appendChild(radio); //bolinha dentro do label
        label.appendChild(texto); //texto dentro do label, depois da bolinha
        container.appendChild(label); //label pronto dentro da caixa
    }

    atualizarProgresso(); //barra e texto refletem quantas questões já foram respondidas

    //na primeira questão não existe "anterior": o botão fica desabilitado
    if(indiceAtual == 0) {
        btnAnterior.disabled = true;
    } else {
        btnAnterior.disabled = false;
    }

    //na última questão não existe "próxima": o botão fica desabilitado
    if(indiceAtual == total - 1) { //o último índice é sempre o total menos 1 (3 questões = índices 0, 1 e 2)
        btnProxima.disabled = true;
    } else {
        btnProxima.disabled = false;
    }

    desenharChips(); //atualiza os quadradinhos a cada questão nova
}

function temResposta(i) { //a questão i já tem alternativa marcada? o id pode ser número, texto ("a1") ou começar em 0, por isso não dá para usar "> 0"
    return respostas[i] !== undefined && respostas[i] !== null && respostas[i] !== '';
}

function atualizarProgresso() { //conta as questões respondidas e atualiza a barra e o texto
    let respondidas = 0; //começa em zero
    for (let i = 0; i < questoes.length; i++) { //olha cada questão
        if(temResposta(i)) { //tem id de alternativa guardado: está respondida
            respondidas = respondidas + 1; //soma um
        }
    }
    let porcentagem = (respondidas / questoes.length) * 100; //quanto da barra deve ficar azul 
    document.getElementById('barra-progresso').setAttribute('style', 'width: ' + porcentagem + '%;'); //aplica a largura
    document.getElementById('contador-respondidas').textContent = respondidas + ' de ' + questoes.length + ' questões respondidas'; //texto do protótipo
}

function desenharChips() { //desenha um quadradinho por questão, com a cor do estado dela
    let nav = document.getElementById('questao-nav'); //a caixa dos quadradinhos
    nav.textContent = ''; //esvazia os quadradinhos antigos

    for (let i = 0; i < questoes.length; i++) { //uma volta para cada questão
        let classeChip = 'questao-chip'; //estado normal
        let estado = 'não respondida'; //texto que o leitor de tela lê junto com o número

        if(temResposta(i)) {
            estado = 'respondida';
        }

        let chip = document.createElement('button'); //cria o botão ainda solto, fora da página
        chip.type = 'button';
        chip.textContent = i + 1; //o número que aparece dentro do quadradinho
        chip.setAttribute('data-indice', i); //guarda a posição da questão (0, 1, 2...) para o clique saber para onde ir
        chip.setAttribute('aria-label', 'Questão ' + (i + 1) + ', ' + estado); //sem ele o leitor de tela diria só "1", "2", "3"

        if(i == indiceAtual) { //é a questão que está na tela
            classeChip = classeChip + ' atual'; //azul
            chip.setAttribute('aria-current', 'true'); //avisa o leitor de tela: "este é o item atual"
        } else if(temResposta(i)) {
            classeChip = classeChip + ' respondida'; //verde
        }

        chip.className = classeChip;
        nav.appendChild(chip); //coloca o quadradinho pronto dentro da caixa
    }
}

function guardarResposta() { //descobre qual rádio está marcado, guarda no array e pinta o bloco
    let questao = questoes[indiceAtual]; //a questão que está na tela
    for (let i = 0; i < questao.alternativas.length; i++) { //olha cada alternativa
        let alternativa = questao.alternativas[i];
        let radio = document.getElementById('alt-' + alternativa.id); //o rádio dela
        let label = document.getElementById('label-' + alternativa.id); //o bloco dela
        if (radio.checked == true) { //este é o escolhido
            respostas[indiceAtual] = alternativa.id; //guarda o id na posição desta questão
            label.className = 'alternativa-item btn-alternativa selected'; //borda azul
        } else {
            label.className = 'alternativa-item btn-alternativa'; //sem destaque
        }
    }
    atualizarProgresso();
    desenharChips();
}
async function enviarRespostas() { //manda as respostas ao servidor (POST api/submeter-quiz.php); o servidor corrige
    if (enviando) { //já está enviando: ignora o segundo disparo
        return;
    }
    enviando = true;
    pararTimer(); //se o aluno enviou antes do fim, desliga o relógio: assim o envio não acontece duas vezes
    quizEmAndamento = false; //já esta enviando: sair da página deixa de ser perigoso
    window.onbeforeunload = null; //enviar não é "sair sem querer": tira o aviso do navegador
    btnEnviar.disabled = true; //envio único: desabilita na hora, para o duplo clique não enviar duas vezes
    btnEnviar.textContent = 'Enviando...'; //avisa o aluno

    //uma entrada por questão, na ordem; sem resposta vai null (o servidor conta como erro). respostas[i] guarda o ID da alternativa, nunca a posição
    let listaRespostas = [];
    for (let i = 0; i < questoes.length; i++) {
        listaRespostas[listaRespostas.length] = {
            questao_id: questoes[i].id,
            alternativa_id: temResposta(i) ? respostas[i] : null
        };
    }

    const resposta = await chamarApi('submeter-quiz.php', {
        tentativa_id: tentativaId,
        quiz_id: quizId,
        respostas: listaRespostas
    });

    if (!resposta.sucesso) {
        if (resposta.erro_codigo === 'TENTATIVA_JA_REALIZADA' || resposta.erro_codigo === 'TEMPO_ESGOTADO') {
            irPara('dashboard.php?erro=' + resposta.erro_codigo); //não há mais o que enviar: volta ao início
            return;
        }
        //falha que pode ser repetida (rede, servidor): devolve o botão e o aviso de saída, e diz ao aluno que NÃO salvou
        enviando = false;
        quizEmAndamento = true;
        window.onbeforeunload = avisarSaida;
        btnEnviar.disabled = false;
        btnEnviar.textContent = 'Enviar respostas';
        let aviso = document.createElement('p');
        aviso.className = 'alert-security';
        aviso.textContent = 'Suas respostas ainda NÃO foram salvas. ' + textoDoErro(resposta);
        let areaAviso = document.getElementById('aviso-tempo');
        areaAviso.textContent = '';
        areaAviso.appendChild(aviso);
        return;
    }
    irPara(resposta.dados.redirecionar_url); //vai para a tela de resultado
}

function focarQuestao() { //leva o foco para o título da questão que acabou de aparecer
    document.getElementById('titulo-questao').focus(); //leitor de tela lê a pergunta e quem usa teclado não perde o lugar
}

function irParaAnterior() { //volta uma questão
    if (indiceAtual > 0) { //proteção: nunca deixa o índice ficar negativo
        indiceAtual = indiceAtual - 1; //recua uma posição no array
        desenharQuestao(); //redesenha a tela com a nova questão
        focarQuestao();
    }
}

function irParaProxima() { //avança uma questão
    if(indiceAtual < questoes.length - 1) { //proteção: não passa da última questão
        indiceAtual = indiceAtual + 1; //avança uma posição no array
        desenharQuestao(); //redesenha a tela com a nova questão
        focarQuestao();
    } 
}

btnAnterior.addEventListener('click', irParaAnterior); //quando clicar em anterior, roda irParaAnterior
btnProxima.addEventListener('click', irParaProxima); //quando clicar em próxima, roda irParaproxima
btnEnviar.addEventListener('click', enviarRespostas); //quando clicar em enviar, roda enviarRespostas

//um único "ouvinte" no nav serve para todos os quadradinhos (os botões são recriados a cada desenho, então não dá para ligar um por um)
document.getElementById('questao-nav').addEventListener('click', function(evento) {
    let chip = evento.target.closest('.questao-chip'); //sobe da parte clicada até achar o quadradinho (null se clicou fora de um)
    if(chip === null) { //clique no espaço entre quadradinhos: ignora
        return;
    }
    indiceAtual = parseInt(chip.getAttribute('data-indice')); //data-indice é texto: parseInt vira número
    desenharQuestao(); //redesenha a tela na questão escolhida
    focarQuestao();
});

let respostas = []; //guarda a escolha do aluno: a posição é a da questão, o valor é o id da alternativa (ex.: [403, 408])

function avisarSaida() { //o navegador chama esta função quando o aluno tenta sair da página
    if(quizEmAndamento == true) { //só avisa se o quiz ainda não foi enviado
        return 'Seu progresso não salvo será perdido.'; //qualquer texto aqui liga a caixa de confirmação do navegador(ele mostra a mensagem dele, não esta)
    }
    //sem return, o navegador deixa a página sair normalmente
}

window.onbeforeunload = avisarSaida; //liga o aviso: window é a janela do navegador

//ao voltar pelo botão Voltar do navegador, a página pode vir do cache (bfcache) exatamente como estava
//se o quiz já foi enviado, o aluno não pode ficar numa tela de prova que já acabou: manda de volta ao dashboard
window.addEventListener('pageshow', function(evento) {
    if(evento.persisted && quizEmAndamento == false) { //persisted: veio do cache de navegação
        window.location.replace('dashboard.php'); //replace: troca a página no histórico, sem criar mais um passo de "voltar"
    }
});

//busca as questões no servidor e SÓ DEPOIS desenha a tela e liga o relógio. o id do quiz vem da URL (responder.php?id=12)
async function iniciarProva() {
    const id = new URLSearchParams(window.location.search).get('id');
    const resposta = await chamarApi('obter-quiz.php?id=' + encodeURIComponent(id));

    if (!resposta.sucesso) {
        window.onbeforeunload = null; //sair por erro não precisa de aviso
        quizEmAndamento = false;
        if (resposta.erro_codigo === 'NAO_AUTENTICADO') { //o api.js já está mandando para o login
            return;
        }
        //volta aos detalhes do quiz, que mostra a mensagem do código (?erro=)
        irPara('detalhes-quiz.php?id=' + encodeURIComponent(id) + '&erro=' + encodeURIComponent(resposta.erro_codigo || 'ERRO_INTERNO'));
        return;
    }

    const d = resposta.dados;
    questoes = d.questoes;
    tentativaId = d.tentativa_id;
    quizId = d.quiz_id;
    tempoLimiteSegundos = d.tempo_restante_segundos; //o servidor já descontou o tempo gasto (recarregar a página não reinicia o relógio)
    document.getElementById('titulo-quiz').textContent = d.titulo; //textContent: título vindo do banco nunca é lido como HTML

    if (questoes.length === 0) { //quiz sem questões: não há o que responder
        irPara('detalhes-quiz.php?id=' + encodeURIComponent(id) + '&erro=ERRO_INTERNO');
        return;
    }

    desenharQuestao(); //desenha a primeira questão
    if (tempoLimiteSegundos > 0) {
        document.getElementById('area-timer').hidden = false; //só mostra a linha do relógio se existe limite
    }
    iniciarTimer(); //liga o relógio (função do timer.js; com 0 ele esconde a linha)
}

//o formulário nunca é enviado pelo navegador: Enter ou outro gatilho não deve recarregar a página
document.getElementById('form-quiz').addEventListener('submit', function (evento) {
    evento.preventDefault();
});

iniciarProva();