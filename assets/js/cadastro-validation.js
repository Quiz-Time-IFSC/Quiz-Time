//cadastro-validation.js - valida os campos do formulário de cadastro antes de enviar, mostrando as mensagens de erro na hora, sem recarregar a página
//a validação definitiva acontece no servidor (PHP). esta aqui só ajuda o usuário a corrigir rápido

const formCadastro = document.getElementById('form-cadastro'); //captura o formulário pelo id definido no cadastro.php
const inputNome = document.getElementById('nome'); //campo do nome
const inputEmail = document.getElementById('email'); //campo do email
const erroNome = document.getElementById('erro-nome'); //<span> reservado para a mensagem de erro do nome
const erroEmail = document.getElementById('erro-email');//<span> reservado para a mensagem de erro do email

inputNome.addEventListener('input', function () {//dispara a cada tecla digitada no campo do nome
    erroNome.textContent = ''; //apaga o erro assim que o usuário volta a mexer no campo
});

inputEmail.addEventListener('input', function () {
    erroEmail.textContent = '';
});

formCadastro.addEventListener('submit', function (event) {
    event.preventDefault();//impede o envio normal do formulário: quem decide se envia é o nosso código

    const nomeValor = inputNome.value.trim(); //.value pega o texto digitado. .trim() tira os espaços do início e do fim
    const emailValor = inputEmail.value.trim(); 

    erroNome.textContent = ''; //limpa os erros antigos antes de validar de novo
    erroEmail.textContent = '';

    let formularioValido = true; //começa assumindo que está tudo certo. qualquer erro abaixo muda para false

    if (nomeValor === '') {
        erroNome.textContent = 'Preencha seu nome completo.';
        formularioValido = false;
    } else if (nomeValor.indexOf(' ') === -1) {
        erroNome.textContent = 'Digite seu nome e sobrenome.';
        formularioValido = false;
    }

    const posicaoArroba = emailValor.indexOf('@');//posição do @ no texto. -1 se não existir
    const posicaoPonto = emailValor.lastIndexOf('.'); //posição do último ponto no texto

    if (emailValor === '') {
        erroEmail.textContent = 'Preencha seu email institucional.'
        formularioValido = false; 
    } else if (posicaoArroba < 1 || posicaoPonto < posicaoArroba + 2 || posicaoPonto === emailValor.length -1) {
        //o e-mail é inválido se: não tem @ ou ele é a primeira letra; ou não existe um ponto depois do @ com pelo menos uma letra entre eles; ou o ponto é a última letra
        erroEmail.textContent = 'Digite um email válido, com seu.nome@ifsc.edu.br.';
        formularioValido = false;
    }

    if(!formularioValido) {
        return; //interrompe aqui, sem deixar o envio prosseguir
    }

    console.log('Formulário válido (envio real ainda não implementado)');
});