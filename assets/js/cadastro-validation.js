//cadastro-validation.js - valida os campos do formulário de cadastro antes de enviar, mostrando as mensagens de erro na hora, sem recarregar a página
//a validação definitiva acontece no servidor (PHP). esta aqui só ajuda o usuário a corrigir rápido

const formCadastro = document.getElementById('form-cadastro'); //captura o formulário pelo id definido no cadastro.php
const inputNome = document.getElementById('nome'); //campo do nome
const inputEmail = document.getElementById('email'); //campo do email
const erroNome = document.getElementById('erro-nome'); //<span> reservado para a mensagem de erro do nome
const erroEmail = document.getElementById('erro-email');//<span> reservado para a mensagem de erro do email
const inputSenha = document.getElementById('senha'); //campo da senha
const inputConfirmar = document.getElementById('confirmar-senha'); //campo de confirmar a senha
const inputAceite = document.getElementById('aceite-termos'); //checkbox do aceite da LGPD
const erroSenha = document.getElementById('erro-senha');//<span> do erro da senha
const erroConfirmar = document.getElementById('erro-confirmar-senha'); //<span> do erro da confirmação
const erroAceite = document.getElementById('erro-aceite'); //<span> do erro do aceite

inputNome.addEventListener('input', function () {//dispara a cada tecla digitada no campo do nome
    erroNome.textContent = ''; //apaga o erro assim que o usuário volta a mexer no campo
});

inputEmail.addEventListener('input', function () {
    erroEmail.textContent = '';
});

inputSenha.addEventListener('input', function () {
    erroSenha.textContent = '';
});

inputConfirmar.addEventListener('input', function () {
    erroConfirmar.textContent = '';
});

inputAceite.addEventListener('change', function () {//checkbox não tem "digitar": o evento certo é "change", que dispara quando ele é marcado ou desmarcado
    erroAceite.textContent = '';
});

function senhaForte() {//devolve true se a senha segue a regra do SDI, ou false se não segue
    const senha = inputSenha.value; //a senha digitada. aqui não usamos trim(): um espaço no fim pode fazer parte da senha
    const maiusculas = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'; //lista de letras que contam como maiúsculas
    const minusculas = 'abcdefghijklmnopqrstuvwxyz'; 
    const numeros = '0123456789';

    let temMaiuscula = false; //começam todos como "não achei ainda"
    let temMinuscula = false;
    let temNumero = false;
    let temEspecial = false; 

    for(let i = 0; i < senha.length; i++) {//passa por cada posição da senha, da primeira até a última
        const letra = senha.charAt(i); //pega a letra que está na posição i
        if(maiusculas.indexOf(letra) !== -1) {//indexOf devolve -1 quando a letra não está na lista
            temMaiuscula = true;
        } else if (minusculas.indexOf(letra) !== -1) {
            temMinuscula = true;
        } else if (numeros.indexOf(letra) !== -1) {
            temNumero = true;
        } else {
            temEspecial = true; //se não é maiuscula, minúscula nem número, conta como caractere especial
        }
    }

    return senha.length >= 8 && temMaiuscula && temMinuscula && temNumero && temEspecial; //só é forte se todas as condições forem verdadeiras
}

formCadastro.addEventListener('submit', function (event) {
    event.preventDefault();//impede o envio normal do formulário: quem decide se envia é o nosso código

    const nomeValor = inputNome.value.trim(); //.value pega o texto digitado. .trim() tira os espaços do início e do fim
    const emailValor = inputEmail.value.trim(); 
    const senhaValor = inputSenha.value; 
    const confirmarValor = inputConfirmar.value;

    erroNome.textContent = ''; //limpa os erros antigos antes de validar de novo
    erroEmail.textContent = '';
    erroSenha.textContent = '';
    erroConfirmar.textContent = '';
    erroAceite.textContent = '';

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
        erroEmail.textContent = 'Preencha seu email institucional.';
        formularioValido = false; 
    } else if (posicaoArroba < 1 || posicaoPonto < posicaoArroba + 2 || posicaoPonto === emailValor.length -1) {
        //o e-mail é inválido se: não tem @ ou ele é a primeira letra; ou não existe um ponto depois do @ com pelo menos uma letra entre eles; ou o ponto é a última letra
        erroEmail.textContent = 'Digite um email válido, com seu.nome@ifsc.edu.br.';
        formularioValido = false;
    }

    if(senhaValor === '') {
        erroSenha.textContent = 'Crie uma senha.';
        formularioValido = false; 
    } else if (!senhaForte()) {
        erroSenha.textContent = 'A senha precisa ter no mínimo 8 caracteres, com maiúscula, minúscula, número e caractere especial.';
        formularioValido = false;
    }

    if(confirmarValor === '') {
        erroConfirmar.textContent = 'Confirme sua senha.';
        formularioValido = false;
    } else if(confirmarValor !== senhaValor) {
        erroConfirmar.textContent = 'As senhas não são iguais.';
        formularioValido = false;
    }

    if(!inputAceite.checked) {
        erroAceite.textContent = 'Para criar a conta, aceite os Termos de uso e a Política de Privacidade.';
        formularioValido = false;
    }

    if(!formularioValido) {
        return; //interrompe aqui, sem deixar o envio prosseguir
    }

    console.log('Formulário válido (envio real ainda não implementado)');
});