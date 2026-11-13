//historico-actions.js
//busca e ordenação da tela "histórico" (historico.php)

//pega o campo de busca e todas as linhas de quiz da tabela
var campoBusca = document.getElementById('input-busca');
var linhas = document.querySelectorAll('.linha-quiz'); 

//função chamada toda vez que o aluno digita no campo de busca
function filtrarLinhas() {
    var textoDigitado = campoBusca.value; //.value é o texto que está no campo agora
    console.log('digitou:', textoDigitado, '| linhas encontradas:', linhas.length);
}

//liga a função ao evento "input", que dispara a cada tecla digitada
campoBusca.addEventListener('input', filtrarLinhas);