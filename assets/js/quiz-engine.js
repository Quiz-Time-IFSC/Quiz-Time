//quiz-engine.js - tela responder.php: desenha as questões na tela

//dados de teste, no mesmo formato do contrato (/api/obter-quiz.php). Depois virão do backend
//não existe nenhum campo "correto" aqui. o gabarito nunca vai para o navegador
let questoes = [
    {
        id: 101, //id da questão no banco
        enunciado: 'Qual estrutura de repetição é mais indicada quando não se sabe previamente quantas vezes o laço será executado, mas existe uma condição de parada?',
        alternativas: [
            {id: 401, texto: 'for' }, //cada alternativa tem seu id e seu texto
            {id: 402, texto: 'switch / case' },
            {id: 403, texto: 'while' },
            {id: 404, texto: 'if / else' }
        ]
    },
    {
        id: 102,
        enunciado: 'Qual estrutura é mais indicada para escolher entre vários valores fixos de uma mesma variável?',
        alternativas: [
            {id: 405, texto: 'for' },
            {id: 406, texto: 'while' },
            {id: 407, texto: 'do / while' },
            {id: 408, texto: 'switch / case' }
        ]
    },
    {
        id: 103,
        enunciado: 'Qual laço executa o bloco de código pelo menos uma vez, antes de testar a condição?',
        alternativas: [
            {id: 409, texto: 'for' },
            {id: 410, texto: 'while' },
            {id: 411, texto: 'do / while' },
            {id: 412, texto: 'switch / case'}
        ]
    }
];
let tempoLimiteSegundos = 30; //Em 30 só para testar; o real seria 600
let quizEmAndamento = true; //true enquanto o aluno ainda não enviou: é isso que liga o aviso de saída
let indiceAtual = 0; //posição da questão que está na tela (0 = a primeira)
let btnAnterior = document.getElementById('btn-anterior'); // botão "anterior" da tela
let btnProxima = document.getElementById('btn-proxima'); //botão "próxima" da tela
let btnEnviar = document.getElementById('btn-enviar'); //botão "enviar respostas" da tela

function desenharQuestao() { //monta o html da questão que está em indiceAtual
    let questao = questoes[indiceAtual]; //pega a questão da vez dentro do array
    let total = questoes.length; //quantas questões existem

    //texto "questão 1 de 3". 
    let html = '<p id="indicador-questao" class="text-muted">Questão ' + (indiceAtual + 1) + ' de ' + total + '</p>';
    html += '<h2>' + questao.enunciado + '</h2>'; //no backend real, virá tratado com htmlspecialchars()

        for (let i = 0; i < questao.alternativas.length; i++) { //uma volta para cada alternativa
        let alternativa = questao.alternativas[i]; //a alternativa da volta atual

        //por padrão a alternativa aparece sem marcação
        let classeLabel = 'alternativa-item btn-alternativa';
        let atributoChecked = '';
        if (respostas[indiceAtual] == alternativa.id) { //se o aluno já escolheu esta alternativa antes...
            classeLabel = classeLabel + ' selected'; //...ela volta com a borda azul
            atributoChecked = ' checked'; //...e com o rádio marcado
        }
        html += '<label id="label-' + alternativa.id + '" class="' + classeLabel + '">'; //o id permite achar este label depois
        html += '<input type="radio" id="alt-' + alternativa.id + '" name="resposta" value="' + alternativa.id + '"' + atributoChecked + '>'; //o value é o id, nunca o gabarito
        html += '<span>' + alternativa.texto + '</span>';
        html += '</label>';
    }

    document.getElementById('container-questao').innerHTML = html; //troca o conteúdo da tela de uma vez
    
    //o innerHTML criou rádios novos, então cada um precisa avisar o JS quando for clicado
    for (let i = 0; i < questao.alternativas.length; i++) {
        document.getElementById('alt-' + questao.alternativas[i].id).addEventListener('click', guardarResposta); //ao clicar, roda guardarResposta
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

function atualizarProgresso() { //conta as questões respondidas e atualiza a barra e o texto
    let respondidas = 0; //começa em zero
    for (let i = 0; i < questoes.length; i++) { //olha cada questão
        if(respostas[i] > 0) { //tem id de alternativa guardado: está respondida
            respondidas = respondidas + 1; //soma um
        }
    }
    let porcentagem = (respondidas / questoes.length) * 100; //quanto da barra deve ficar azul 
    document.getElementById('barra-progresso').setAttribute('style', 'width: ' + porcentagem + '%;'); //aplica a largura
    document.getElementById('contador-respondidas').innerHTML = respondidas + ' de ' + questoes.length + ' questões respondidas'; //texto do protótipo
}

function desenharChips() { //desenha um quadradinho por questão, com a cor do estado dela
    let html = '';
    for (let i = 0; i < questoes.length; i++) { //uma volta para cada questão
        let classeChip = 'questao-chip'; //estado normal
        if(i == indiceAtual) { //é a questão que está na tela
            classeChip = classeChip + ' atual'; //azul
        } else if(respostas[i] > 0) {
            classeChip = classeChip + ' respondida'; //verde 
        }
        html += '<button type="button" class="' + classeChip + '">' + (i + 1) + '</button>'; //o +1 é porque o aluno lê a partir de 1
    }
    document.getElementById('questao-nav').innerHTML = html; //troca os quadradinhos de uma vez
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
function enviarRespostas() { //monta o pacote do contrato (POST /api/submeter-quiz.php)
    pararTimer(); //se o aluno enviou antes do fim, desliga o relógio: assim o envio não acontece duas vezes
    quizEmAndamento = false; //já esta enviando: sair da página deixa de ser perigoso 
    btnEnviar.disabled = true; //envio único: desabilita na hora, para o duplo clique não enviar duas vezes
    btnEnviar.innerHTML = 'Enviando...'; //avisa o aluno

    let listaRespostas = []; //vai receber um item por questão respondida
    for (let i = 0; i < questoes.length; i++) { //olha cada questão
        if (respostas[i] > 0) { //só entra no pacote o que o aluno respondeu
            listaRespostas[listaRespostas.length] = { //coloca o item na próxima posição livre da lista
                questao_id: questoes[i].id, //id da questão
                alternativa_id: respostas[i] //id da alternativa escolhida
            };
        }
    }

    let pacote = { //mesmos nomes de campo do contrato
        tentativa_id: parseInt(document.getElementById('campo-tentativa').value), //parseInt: o campo guarda texto, o contrato quer número
        quiz_id: parseInt(document.getElementById('campo-quiz').value),
        csrf_token: document.getElementById('campo-csrf').value, //o token continua texto
        respostas: listaRespostas
    };

    let textoJson = JSON.stringify(pacote); //transforma o objeto em texto JSON
    alert(textoJson); //simulação: mostra o que seria enviado ao backend
}

function irParaAnterior() { //volta uma questão
    if (indiceAtual > 0) { //proteção: nunca deixa o índice ficar negativo
        indiceAtual = indiceAtual - 1; //recua uma posição no array
        desenharQuestao(); //redesenha a tela com a nova questão
    }
}

function irParaProxima() { //avança uma questão
    if(indiceAtual < questoes.length - 1) { //proteção: não passa da última questão
        indiceAtual = indiceAtual + 1; //avança uma posição no array
        desenharQuestao(); //redesenha a tela com a nova questão
    } 
}

btnAnterior.addEventListener('click', irParaAnterior); //quando clicar em anterior, roda irParaAnterior
btnProxima.addEventListener('click', irParaProxima); //quando clicar em próxima, roda irParaproxima
btnEnviar.addEventListener('click', enviarRespostas); //quando clicar em enviar, roda enviarRespostas
let respostas = []; //guarda a escolha do aluno: a posição é a da questão, o valor é o id da alternativa (ex.: [403, 408])

function avisarSaida() { //o navegador chama esta função quando o aluno tenta sair da página
    if(quizEmAndamento == true) { //só avisa se o quiz ainda não foi enviado
        return 'Seu progresso não salvo será perdido.'; //qualquer texto aqui liga a caixa de confirmação do navegador(ele mostra a mensagem dele, não esta)
    }
    //sem return, o navegador deixa a página sair normalmente
}

window.onbeforeunload = avisarSaida; //liga o aviso: window é a janela do navegador

desenharQuestao(); //desenha a primeira questão assim que a página carrega
iniciarTimer(); //liga o relógio (função do timer.js)