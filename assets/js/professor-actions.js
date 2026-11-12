//professor-actions.js 
//filtro por curso da tela "meus quizzes" (professor/meus-quizzes.php)

//pega todas as abas de curso (botões) e todos os grupos de curso (seções)
var abas = document.querySelectorAll('.aba-curso');
var grupos = document.querySelectorAll('.grupo-curso');

console.log('Abas encontradas:', abas.length);
console.log('Grupos encontrados:', grupos.length);

//função chamada quando uma aba é clicada
function trocarAba() {
    var cursoEscolhido = this.getAttribute('data-curso');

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
        mensagemVazia.innerHTML = 'Nenhum quiz cadastrado neste curso.';
    } else {
        mensagemVazia.innerHTML = '';
    }
}

//liga a função a cada aba: percorre a lista com for
for (var i = 0; i < abas.length; i++) {
    abas[i].addEventListener('click', trocarAba);
}