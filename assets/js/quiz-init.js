//quiz-init.js - tela detalhes-quiz.php: impede o duplo clique ao iniciar o quiz
const formIniciar = document.getElementById('form-iniciar-quiz'); // o formulário que envia o início da tentativa
const btnIniciar = document.getElementById('btn-iniciar-quiz'); //o botão dentro dele

formIniciar.addEventListener('submit', function () { //dispara quando o formulário está sendo enviado
    btnIniciar.disabled = true; //desabilita o botão na hora: um segundo clique não envia de novo
    btnIniciar.innerHTML = 'Iniciando...'; //avisa o aluno que algo está acontecendo
});