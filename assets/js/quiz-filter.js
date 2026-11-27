//filtra e desenha os cards de quiz dentro de #container-quizzes

//lista de quizzes de exemplo (fixo por enquanto). quando o backend for combinado, isso vem do banco via PHP
const quizzes = [ //const: a lista não vai ser retribuída. [] cria um array(lista) . cada item dele é um objeto { }
    {
        id:12,//número único do quiz(no banco vai ser a chave primária)
        dataCriacao: '2026-09-10',
        titulo: 'Estruturas condicionais e laços',
        disciplina: 'Lógica de Programação',
        dificuldade: 'medio',
        descricao: 'teste seus conhecimentos sobre if/else, switch/case, for/while',
        totalQuestoes: 10,
        alunosResponderam: 27,
        avaliacaoMedia: 4.5 
    },
    {
        id: 13,
        dataCriacao: '2026-09-25',
        titulo: 'Introdução a banco de dados',
        disciplina: 'Banco de Dados',
        dificuldade: 'facil',
        descricao: 'conceitos de tabelas, chaves primárias e relacionamentos',
        totalQuestoes: 8,
        alunosResponderam: 19,
        jaRespondido: true, //este aluno ja fez esse quiz (no banco, vem da tabela de tentativas)
        tentativaId: 501, //id da tentativa dele: é com ele que se abre o resultado (fixo por enquanto)
         percentual: 90, 
         avaliacaoMedia: 4.8
    },
    {
        id: 14, 
        dataCriacao: '2026-10-01',
        titulo: 'Herança e polimorfismo',
        disciplina: 'Programação Orientada a Objetos',
        dificuldade: 'dificil',
        descricao: 'classes, herança, sobrescrita de métodos e polimorfismo',
        totalQuestoes: 12,
        alunosResponderam: 11,
        avaliacaoMedia: 4.2
    },
    {
        id: 15,
        dataCriacao: '2026-10-05', 
        titulo: 'HTML Semântico',
        disciplina: 'Desenvolvimento Web',
        dificuldade: 'facil',
        descricao: 'Tags semânticas, estrutura da página e acessibilidade',
        totalQuestoes: 8,
        alunosResponderam: 31,
        avaliacaoMedia: 3.9
    }
];

//rótulos do bage: objeto usado como "dicionário" (a chave fácil devolve o texto fácil)
const rotulosDificuldade = {
    facil: 'Fácil',
    medio: 'Médio',
    dificil: 'Difícil'
};

//rótulos da ordenação, para escrever no texto de resultados (a chave é o value do select)
const rotulosOrdenacao = {
    recentes: 'mais recentes',
    avaliados: 'melhor avaliados'
};

//cria um elemento, já com a classe e o texto (textContent: o texto nunca é lido como HTML, então é seguro para dados do banco)
function criarElemento(tag, classe, texto) {
    let elemento = document.createElement(tag); //cria a tag na memória, ainda fora da página
    if (classe) {
        elemento.className = classe; //só põe a classe se ela foi passada
    }
    if (texto) {
        elemento.textContent = texto; //só põe o texto se ele foi passado
    }
    return elemento; //devolve o elemento pronto
}

//recebe um quiz (objeto) e devolve o card pronto, como elemento
function criarCard(quiz) {
    let card = criarElemento('div', 'quiz-card'); //caixa do card

    //selos numa caixa própria: ficam lado a lado como pílulas e só quebram de linha se não couberem
    let selos = criarElemento('div', 'quiz-card-selos');
    selos.appendChild(criarElemento('span', 'tag', quiz.disciplina));
    selos.appendChild(criarElemento('span', 'badge badge-' + quiz.dificuldade, rotulosDificuldade[quiz.dificuldade]));

    //selo do quiz já feito, com a nota do aluno: "✓ Respondido — 90%"
    if (quiz.jaRespondido) {
        selos.appendChild(criarElemento('span', 'badge badge-respondido', '✓ Respondido — ' + quiz.percentual + '%'));
    }
    card.appendChild(selos); //a caixa entra no card de uma vez, com os selos dentro

    card.appendChild(criarElemento('h3', 'quiz-card-titulo', quiz.titulo));
    card.appendChild(criarElemento('p', 'quiz-card-descricao text-muted', quiz.descricao));

    //linha de informações: "10 questões · 27 alunos · ★ 4,5" (toFixed(1) deixa 1 casa decimal; replace troca o ponto pela vírgula)
    let nota = quiz.avaliacaoMedia.toFixed(1).replace('.', ',');
    card.appendChild(criarElemento('p', 'quiz-card-meta text-muted', quiz.totalQuestoes + ' questões · ' + quiz.alunosResponderam + ' alunos · ★ ' + nota));

    //botão: quiz já feito só tem uma tentativa (regra do projeto), então vira "Ver resultado"
    let botao;
    if (quiz.jaRespondido) {
        botao = criarElemento('a', 'btn btn-outline', 'Ver resultado');
        botao.href = 'resultado.php?id=' + quiz.tentativaId;
        botao.setAttribute('aria-label', 'Ver resultado do quiz ' + quiz.titulo); //leitor de tela diz qual quiz é
    } else {
        botao = criarElemento('a', 'btn btn-primary', 'Iniciar quiz');
        botao.href = 'detalhes-quiz.php?id=' + quiz.id;
    }
    card.appendChild(botao);

    return card; //devolve o elemento para quem chamou a função
}

//recebe uma lista de quizzes e desenha todos os cards dentro do container
function desenharCards(lista) {
    let container = document.getElementById('container-quizzes');
    container.textContent = ''; //esvazia o container antes de desenhar de novo

    if (lista.length === 0) {
        container.appendChild(criarElemento('p', 'text-muted', 'Nenhum quiz encontrado. Tente mudar ou limpar os filtros.'));
        return; //nada mais a desenhar
    }

    for (let i = 0; i < lista.length; i++) {
        container.appendChild(criarCard(lista[i])); //criarCard agora devolve o elemento, então é só encaixar
    }
}

//cria uma pílula de filtro ativo: texto + botão × que chama aoRemover quando clicado
function criarChip(texto, aoRemover) {
    let chip = criarElemento('span', 'chip-filtro');
    chip.appendChild(criarElemento('span', '', texto)); //textContent: seguro para texto digitado pelo usuário
    let botao = criarElemento('button', 'chip-filtro-remover', '×');
    botao.type = 'button'; //não é botão de enviar formulário
    botao.setAttribute('aria-label', 'Remover filtro ' + texto); //leitor de tela diz qual filtro será removido
    botao.addEventListener('click', aoRemover);
    chip.appendChild(botao);
    return chip;
}

//desenha a linha "Filtros ativos": uma pílula para cada filtro em uso (e some se não há nenhum)
function desenharFiltrosAtivos() {
    let area = document.getElementById('filtros-ativos');
    let selectDisciplina = document.getElementById('select-disciplina');
    let selectDificuldade = document.getElementById('select-dificuldade');
    let inputBusca = document.getElementById('input-busca');
    let busca = inputBusca.value.trim(); //o que foi digitado, com a mesma limpeza usada no filtro

    area.textContent = ''; //esvazia a linha antes de desenhar de novo
    if (selectDisciplina.value === '' && selectDificuldade.value === '' && busca === '') {
        area.hidden = true; //nenhum filtro ativo: esconde a linha toda
        return;
    }
    area.hidden = false;
    area.appendChild(criarElemento('span', 'filtros-ativos-titulo', 'Filtros ativos:'));

    if (selectDisciplina.value !== '') {
        area.appendChild(criarChip(selectDisciplina.value, function() {
            selectDisciplina.value = ''; //remove só este filtro
            aplicarFiltros();
            selectDisciplina.focus(); //o × sumiu: o foco volta para o campo, para o teclado não se perder
        }));
    }
    if (selectDificuldade.value !== '') {
        area.appendChild(criarChip(rotulosDificuldade[selectDificuldade.value], function() {
            selectDificuldade.value = '';
            aplicarFiltros();
            selectDificuldade.focus();
        }));
    }
    if (busca !== '') {
        area.appendChild(criarChip('Busca: ' + busca, function() {
            inputBusca.value = '';
            aplicarFiltros();
            inputBusca.focus();
        }));
    }

    let botaoLimpar = criarElemento('button', 'btn-limpar-todos', 'Limpar todos os filtros');
    botaoLimpar.type = 'button';
    botaoLimpar.addEventListener('click', function() {
        limparFiltros(); //a função que já existe lá embaixo
        document.getElementById('btn-limpar-filtros').focus();
    });
    area.appendChild(botaoLimpar);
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

        //só entra na lista se passar nos três filtros
        if(passaDificuldade && passaDisciplina && passaBusca) {
            filtrados[filtrados.length] = quizzes[i];
        }
    } //fecha o for: o laço termina aqui

    //ordena a lista já filtrada, conforme o select de ordenação
    let ordemEscolhida = document.getElementById('select-ordenacao').value; // 'recentes' ou 'avaliados'
    filtrados.sort(function(a, b) { //sort compara dois quizzes (a e b) de cada vez
        if (ordemEscolhida === 'avaliados') {
            return b.avaliacaoMedia - a.avaliacaoMedia; //resultado positivo: b vem antes de a, ou seja, a maior nota fica no topo
        }
        if (a.dataCriacao < b.dataCriacao) {
            return 1; //a é mais antigo: desce
        }
        if (a.dataCriacao > b.dataCriacao) {
            return -1; //a é mais novo: sobe
        }
        return 0; //datas iguais: mantém a ordem
    });

    let contador = document.getElementById('contador-resultados');
    let textoQuantidade; //"1 quiz encontrado" ou "N quizzes encontrados"
    if (filtrados.length === 1) {
        textoQuantidade = '1 quiz encontrado'; //singular
    } else {
        textoQuantidade = filtrados.length + ' quizzes encontrados'; //plural (inclui 0)
    }
    contador.textContent = textoQuantidade + ' · ordenado por ' + rotulosOrdenacao[ordemEscolhida]; //a ordem vem do select, lida mais acima
    desenharCards(filtrados); //desenha só os que passaram
    desenharFiltrosAtivos(); //atualiza a linha de pílulas
}

document.getElementById('select-dificuldade').addEventListener('change', aplicarFiltros);
document.getElementById('select-disciplina').addEventListener('change', aplicarFiltros);
document.getElementById('input-busca').addEventListener('input', aplicarFiltros);
document.getElementById('select-ordenacao').addEventListener('change', aplicarFiltros);

//volta os selects para o primeiro item(disciplina e dificuldade) e redesenha a lista completa
function limparFiltros() {
    document.getElementById('select-disciplina').value = ''; // '' é o value da opção disciplina
    document.getElementById('select-dificuldade').value = ''; //é o value da opção dificuldade
    document.getElementById('input-busca').value = ''; //esvazia o campo de texto
    aplicarFiltros(); //le os selects de novo (agora vazios) e desenha os 4 quizzes
}

document.getElementById('btn-limpar-filtros').addEventListener('click', limparFiltros);

//se a página foi aberta pela busca do cabeçalho de outra tela (dashboard.php?busca=...), já preenche o campo
let parametrosUrl = new URLSearchParams(window.location.search); //lê o que vem depois do "?" no endereço
let buscaDaUrl = parametrosUrl.get('busca'); //texto do parâmetro busca (ou null, se não existir)
if (buscaDaUrl) {
    document.getElementById('input-busca').value = buscaDaUrl; //.value trata como texto, nunca como HTML
}

aplicarFiltros(); //desenha lista assim que a página abre

