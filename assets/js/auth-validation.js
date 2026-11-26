//auth-validation.js - valida os campos do formulário de login antes de enviar, mostrando mensagens de erro na hora, sem precisar recarregar a página
const formLogin = document.getElementById('form-login'); //busca no HTML o elemento id="form-login" e guarda ele numa variável, pra gente poder trabalhar com ele
const inputEmail = document.getElementById('email'); //captura o campo de email pelo id definido no login.php
const inputSenha = document.getElementById('senha'); //captura o campo de senha pelo pelo id definido no login.php
const erroEmail = document.getElementById('erro-email'); //captura o <span> reservado pra mensagem de erro do email
const erroSenha = document.getElementById('erro-senha'); //captura o <span> reservado pra mensagem de erro na senha

inputEmail.addEventListener('input', function () { //dispara toda vez que o valor do campo de email muda (cada tecla digitada, colar texto, apagar, etc.)
    erroEmail.textContent = ''; //limpa a mensagem de erro desse campo assim que o usuário volta a mexer nele
});

inputSenha.addEventListener('input', function () {
    erroSenha.textContent = '';
});

formLogin.addEventListener('submit', function (event) {
    event.preventDefault(); //impede o comportamento padrão do navegador de enviar o formulário e recarregar a página

    const emailValor = inputEmail.value.trim(); //.value pega o texto que o usuário digitou no campo. .trim()remove os espaços em branco do inicio e do fim
    const senhaValor = inputSenha.value; //senha não leva trim(): um espaço pode fazer parte dela (igual ao cadastro)
    erroEmail.textContent = ''; //limpa qualquer mensagem de erro antiga antes de validar de novo
    erroSenha.textContent = '';

    let formularioValido = true; //começa assumindo que está tudo certo. qualquer erro encontrado abaixo muda isso para false

    if(emailValor === '') {
        erroEmail.textContent = 'Preencha seu e-mail institucional.'; //escreve o texto de erro dentro do <span>, que passa a aparecer na tela
        formularioValido = false;
    }

    if(senhaValor === '') {
        erroSenha.textContent = 'Preencha sua senha.';
        formularioValido = false;
    }

    if(!formularioValido) { //"!" inverte o valor: se formularioValido é false, "!formularioValido" vira true
        return; //interrompe aqui, sem deixar o envio prosseguir
    }

    console.log('Formulário válido (envio real ainda não implementado)');
});