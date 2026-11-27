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

function atualizarProgresso() { //conta as questões respondidas e atualiza a barra e o texto
    let respondidas = 0; //começa em zero
    for (let i = 0; i < questoes.length; i++) { //olha cada questão
        if(respostas[i] > 0) { //tem id de alternativa guardado: está respondida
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

        if(respostas[i] > 0) {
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
        } else if(respostas[i] > 0) {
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
function enviarRespostas() { //monta o pacote do contrato (POST /api/submeter-quiz.php)
    pararTimer(); //se o aluno enviou antes do fim, desliga o relógio: assim o envio não acontece duas vezes
    quizEmAndamento = false; //já esta enviando: sair da página deixa de ser perigoso 
    btnEnviar.disabled = true; //envio único: desabilita na hora, para o duplo clique não enviar duas vezes
    btnEnviar.textContent = 'Enviando...'; //avisa o aluno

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

desenharQuestao(); //desenha a primeira questão assim que a página carrega
iniciarTimer(); //liga o relógio (função do timer.js)