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

let indiceAtual = 0; //posição da questão que está na tela (0 = a primeira)

function desenharQuestao() { //monta o html da questão que está em indiceAtual
    let questao = questoes[indiceAtual]; //pega a questão da vez dentro do array
    let total = questoes.length; //quantas questões existem

    //texto "questão 1 de 3". 
    let html = '<p id="indicador-questao" class="text-muted">Questão ' + (indiceAtual + 1) + ' de ' + total + '</p>';
    html += '<h2>' + questao.enunciado + '</h2>'; //no backend real, virá tratado com htmlspecialchars()

    for (let i = 0; i < questao.alternativas.length; i++) { //uma volta para cada alternativa
        let alternativa = questao.alternativas[i]; //a alternativa da volta atual
        html += '<label class="alternativa-item btn-alternativa">' //label ligado ao rádio (acessibilidade)
        html += '<input type="radio" name="resposta" value="' + alternativa.id + '">'; //o value é o id, nunca o gabarito
        html += '<span>' + alternativa.texto + '</span>';
        html += '</label>';
    }

    document.getElementById('container-questao').innerHTML = html; //troca o conteúdo da tela de uma vez

    let porcentagem = ((indiceAtual + 1) / total) * 100; //quanto da barra deve ficar azul
    document.getElementById('barra-progresso').setAttribute('style', 'width: ' + porcentagem + '%;'); //aplica a largura
}

desenharQuestao(); //desenha a primeira questão assim que a página carrega