//historico-actions.js
//busca e ordenação da tela "histórico" (historico.php)

//pega o campo de busca e todas as linhas de quiz da tabela
var campoBusca = document.getElementById('input-busca');
var linhas = document.querySelectorAll('.linha-quiz'); 
var selectOrdenacao = document.getElementById('select-ordenacao'); //seletor "ordenar"
var areaTabela = document.querySelector('.historico-tabela-area'); //caixa da tabela
var barraFiltros = document.querySelector('.historico-filtros'); //busca e ordenação
var secaoVazia = document.querySelector('.historico-vazio'); //"você ainda não respondeu nenhum quiz"

//mostra a tabela OU a mensagem de vazio, nunca os dois juntos (no futuro o PHP só vai imprimir um dos dois)
function mostrarEstado() {
    if (linhas.length === 0) {
        areaTabela.hidden = true; //sem quizzes respondidos: some a tabela...
        barraFiltros.hidden = true; //...e a barra de busca, que não teria o que filtrar...
        secaoVazia.hidden = false; //...e aparece a mensagem
    } else {
        secaoVazia.hidden = true; //com quizzes: a mensagem de vazio fica escondida
    }
}
mostrarEstado(); //roda uma vez, ao abrir a página

//função chamada toda vez que o aluno digita no campo de busca
function filtrarLinhas() {
    //texto digitado: sem espaços nas pontas e em minúsculas, para "Mod" e "mod" valerem igual
    var termo = campoBusca.value.trim().toLowerCase();

    var linhasVisiveis = 0; //conta quantas linhas ficaram à mostra

    //passa por cada linha de quiz e decide se ela fica visível ou escondida
    for(var i = 0; i < linhas.length; i++) {
        //nome do quiz dessa linha, também em minúsculas
        var nomeDoQuiz = linhas[i].querySelector('.quiz-nome').textContent.toLowerCase();

        //indexOf devolve -1 quando o termo não aparece dentro do nome
        if(nomeDoQuiz.indexOf(termo) !== -1) {
            linhas[i].className = 'linha-quiz';
            linhasVisiveis = linhasVisiveis + 1;
        } else {
            linhas[i].className = 'linha-quiz oculto';
        }
    }

    //se nenhuma linha ficou visível, avisa. senão, limpa o aviso
    var mensagem = document.getElementById('mensagem-sem-resultado');
        if(linhasVisiveis == 0) {
        mensagem.textContent = 'Nenhum quiz encontrado.';
    } else {
        mensagem.textContent = '';
    }
}

//função chamada quando o aluno escolhe outra opção no seletor "Ordenar"
function ordenarLinhas() {
        if (linhas.length === 0) {
        return; //sem linhas não há o que ordenar (e o lista[0] mais abaixo daria erro)
    }
    var criterio = selectOrdenacao.value; //recentes, percentual ou nome

    //copia as linhas para uma lista comum, que podemos reordenar
    var lista = [];
    for(var j = 0; j < linhas.length; j++) {
        lista.push(linhas[j]);
    }

    //sort() reordena a lista usando uma função que compara duas linhas (a e b):
    //número negativo = "a" vem antes de "b"; positivo = "b" vem antes de "a"
    lista.sort(function (a, b) {
        if(criterio == 'percentual') {
            //maior percentual primeiro: b menos a
            return Number(b.getAttribute('data-percentual')) - Number(a.getAttribute('data-percentual'));
        }
        if(criterio == 'nome') {
            //ordem alfabética (A-Z), respeitando os acentos do português
            var nomeA = a.querySelector('.quiz-nome').textContent;
            var nomeB = b.querySelector('.quiz-nome').textContent;
            return nomeA.localeCompare(nomeB, 'pt-BR');
        }
        //"recentes": a ordem original, guardada em data-ordem (1 é a mais recente)
        return Number(a.getAttribute('data-ordem')) - Number(b.getAttribute('data-ordem'));
    });

    //appendChild move a linha para o fim da tabela. repetindo na ordem da lista, a tabela ficou ordenada
    //a linha de títulos não entra na lista, então continua no topo
    var tabela = lista[0].parentNode;
    for(var k = 0; k < lista.length; k++) {
        tabela.appendChild(lista[k]);
    }
}

//liga a função ao evento "input", que dispara a cada tecla digitada
campoBusca.addEventListener('input', filtrarLinhas);

//"change" dispara quando a opção escolhida muda(o "input" é para campos de texto)
selectOrdenacao.addEventListener('change', ordenarLinhas);