//historico-actions.js
//busca e ordenação da tela "histórico" (historico.php)

//pega o campo de busca e todas as linhas de quiz da tabela
var campoBusca = document.getElementById('input-busca');
var linhas = document.querySelectorAll('.linha-quiz'); 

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
        mensagem.innerHTML = 'Nenhum quiz encontrado.';
    } else {
        mensagem.innerHTML = '';
    }
}

//liga a função ao evento "input", que dispara a cada tecla digitada
campoBusca.addEventListener('input', filtrarLinhas);