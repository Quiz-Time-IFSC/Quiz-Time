//professor-actions.js 
//filtro por curso da tela "meus quizzes" (professor/meus-quizzes.php)

//pega todas as abas de curso (botões) e todos os grupos de curso (seções)
var abas = document.querySelectorAll('.aba-curso');
var grupos = document.querySelectorAll('.grupo-curso');

console.log('Abas encontradas:', abas.length);
console.log('Grupos encontrados:', grupos.length);

//função chamada quando uma aba é clicada
function trocarAba() {
    //"this" é o botão que recebeu o clique
    var cursoEscolhido = this.getAttribute('data-curso');
    console.log('Curso escolhido:', cursoEscolhido);
}

//liga a função a cada aba: percorre a lista com for
for (var i = 0; i < abas.length; i++) {
    abas[i].addEventListener('click', trocarAba);
}