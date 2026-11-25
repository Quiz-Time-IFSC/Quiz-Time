//filtra e desenha os cards de quiz dentro de #container-quizzes

//lista de quizzes de exemplo (fixo por enquanto). quando o backend for combinado, isso vem do banco via PHP
const quizzes = [ //const: a lista não vai ser retribuída. [] cria um array(lista) . cada item dele é um objeto { }
    {
        id:12, //número único do quiz(no banco vai ser a chave primária)
        titulo: 'Estruturas condicionais e laços',
        disciplina: 'Lógica de Programação',
        dificuldade: 'medio',
        descricao: 'teste seus conhecimentos sobre if/else, switch/case, for/while',
        totalQuestoes: 10,
        alunosResponderam: 27
    },
    {
        id: 13, 
        titulo: 'Introdução a banco de dados',
        disciplina: 'Banco de Dados',
        dificuldade: 'facil',
        descricao: 'conceitos de tabelas, chaves primárias e relacionamentos',
        totalQuestoes: 8,
        alunosResponderam: 19,
        jaRespondido: true, //este aluno ja fez esse quiz (no banco, vem da tabela de tentativas)
        tentativaId: 501 //id da tentativa dele: é com ele que se abre o resultado (fixo por enquanto)
    },
    {
        id: 14, 
        titulo: 'Herança e polimorfismo',
        disciplina: 'Programação Orientada a Objetos',
        dificuldade: 'dificil',
        descricao: 'classes, herança, sobrescrita de métodos e polimorfismo',
        totalQuestoes: 12,
        alunosResponderam: 11
    },
    {
        id: 15, 
        titulo: 'HTML Semântico',
        disciplina: 'Desenvolvimento Web',
        dificuldade: 'facil',
        descricao: 'Tags semânticas, estrutura da página e acessibilidade',
        totalQuestoes: 8,
        alunosResponderam: 31
    }
];

//rótulos do bage: objeto usado como "dicionário" (a chave fácil devolve o texto fácil)
const rotulosDificuldade = {
    facil: 'Fácil',
    medio: 'Médio',
    dificil: 'Difícil'
};

//recebe um quiz (um objeto array) e devolve o HTML do card, como texto
function criarCard(quiz) {
    let html = '<div class="quiz-card">'; //let: a variável vai ser acrescentada várias vezes
    html += '<span  class="tag">' + quiz.disciplina + '</span> ';
    html += '<span class="badge badge-' + quiz.dificuldade + '">' + rotulosDificuldade[quiz.dificuldade] + '</span>';
    //selo ao lado da dificuldade, só nos quizzes que o aluno ja fez
    if(quiz.jaRespondido) {
        html += '<span class="badge badge-respondido">Já respondido</span>';
    }
    html += '<h3 class="quiz-card-titulo">' + quiz.titulo + '</h3>';
    html += '<p class="quiz-card-descricao text-muted">' + quiz.descricao + '</p>';
    html += '<p class="quiz-card-meta text-muted">' + quiz.totalQuestoes + ' questões . ' + quiz.alunosResponderam + ' alunos</p>';
    //quiz já feito: só uma tentativa (regra do projeto), então o botão vira "ver resultado"
    if(quiz.jaRespondido) {
        html += '<a class="btn btn-outline" href="resultado.php?id=' + quiz.tentativaId + '" aria-label="Ver resultado do quiz ' + quiz.titulo + '">Ver resultado</a>';
    } else {
        html += '<a class="btn btn-primary" href="detalhes-quiz.php?id=' + quiz.id + '">Iniciar quiz</a>';
    }
    html += '</div>';
    return html; //devolve o texto do card para quem chamou a função
}

//recebe uma lista de quizzes e desenha todos os cards dentro do container
function desenharCards(lista) {
    let html = ''; //começa vazio e vai juntando o texto de cada card
    for (let i = 0; i< lista.length; i++) { //i vai de 0 até o último item da lista
        html += criarCard(lista[i]); //lista[i] é o quiz da vez
    }
    if(lista.length === 0) {
        html = '<p class="text-muted">Nenhum quiz encontrado. Tente mudar ou limpar os filtros.</p>';
    }
    document.getElementById('container-quizzes').innerHTML = html; //coloca tudo na página de uma vez só
}

//le o que ta escolhido nos filtros e desenha só os quizzes que combinam
function aplicarFiltros() {
    let dificuldadeEscolhida = document.getElementById('select-dificuldade').value; // '', 'facil', 'medio', 'dificil'
    let disciplinaEscolhida = document.getElementById('select-disciplina').value; // '' ou o nome da disciplina
    let textoBusca = document.getElementById('input-busca').value.trim().toLowerCase(); //o que foi digitado, sem espaços nas pontas e em minúsculas
    let filtrados = []; //lista nova, começa vazia

    for(let i = 0; i < quizzes.length; i++) {
        //cada filtro vira uma pergunta de sim ou não (true ou false)
        let passaDificuldade = (dificuldadeEscolhida === '' || quizzes[i].dificuldade === dificuldadeEscolhida);
        let passaDisciplina = (disciplinaEscolhida === '' || quizzes[i].disciplina === disciplinaEscolhida);
        //a busca passa se estiver vazia ou se o texto aparece no título ou na descrição (-1 significa "não achou")
        let passaBusca = (textoBusca === '' || quizzes[i].titulo.toLowerCase().indexOf(textoBusca) !== -1 || quizzes[i].descricao.toLowerCase().indexOf(textoBusca) !== -1);

        //só entra na lista se passar nos dois filtros
        if(passaDificuldade && passaDisciplina && passaBusca) {
            filtrados[filtrados.length] = quizzes[i];
        }
    }
    let contador = document.getElementById('contador-resultados');
    if (filtrados.length === 1) {
        contador.innerHTML = '1 quiz encontrado'; //singular
    } else {
        contador.innerHTML = filtrados.length + ' quizzes encontrados'; //plural (inclui 0)
    }
    desenharCards(filtrados); //desenha só os que passaram
}

document.getElementById('select-dificuldade').addEventListener('change', aplicarFiltros);
document.getElementById('select-disciplina').addEventListener('change', aplicarFiltros);
document.getElementById('input-busca').addEventListener('input', aplicarFiltros);

//volta os selects para o primeiro item(disciplina e dificuldade) e redesenha a lista completa
function limparFiltros() {
    document.getElementById('select-disciplina').value = ''; // '' é o value da opção disciplina
    document.getElementById('select-dificuldade').value = ''; //é o value da opção dificuldade
    document.getElementById('input-busca').value = ''; //esvazia o campo de texto
    aplicarFiltros(); //le os selects de novo (agora vazios) e desenha os 4 quizzes
}

document.getElementById('btn-limpar-filtros').addEventListener('click', limparFiltros);

aplicarFiltros(); //desenha lista assim que a página abre

