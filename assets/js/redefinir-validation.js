// redefinir-validation.js - validação do formulário de nova senha
// A validação aqui só ajuda quem digita. Quem decide de verdade é o servidor (PHP)

//pega os elementos da página pelo id
const formRedefinir = document.getElementById('form-redefinir');
const inputSenha = document.getElementById('senha');
const inputConfirmar = document.getElementById('confirmar-senha');
const erroSenha = document.getElementById('erro-senha');
const erroConfirmar = document.getElementById('erro-confirmar-senha');

//quando a pessoa volta a digitar em um campo, o erro antigo dele some
inputSenha.addEventListener('input', function () {
    erroSenha.textContent = '';
});

inputConfirmar.addEventListener('input', function() {
    erroConfirmar.textContent = '';
});

//confere se a senha é forte: percorre os caracteres um a um, sem regex
function senhaForte() {
    const senha = inputSenha.value;
    const maiusculas = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const minusculas = "abcdefghijklmnopqrstuvwxyz";
    const numeros = '0123456789';

    let temMaiuscula = false;
    let temMinuscula = false;
    let temNumero = false;
    let temEspecial = false;

    for (let i = 0; i < senha.length; i++) {
        const letra = senha.charAt(i); //charAt(i) pega o caractere da posição i
        if(maiusculas.indexOf(letra) !== -1) {
            temMaiuscula = true;
        } else if (minusculas.indexOf(letra) !== -1) {
            temMinuscula = true;
        } else if (numeros.indexOf(letra) !== -1) {
            temNumero = true;
        } else {
            temEspecial = true; //o que não é letra nem número conta como especial
        }
    }

    return senha.length >= 8 && temMaiuscula && temMinuscula && temNumero && temEspecial;
}

formRedefinir.addEventListener('submit', function (event) {
    event.preventDefault(); //impede o envio do form e a página recarregar

    const senhaValor = inputSenha.value; //senha não leva trim(): um espaço pode fazer parte dela
    const confirmarValor = inputConfirmar.value;

    erroSenha.textContent = ''; //começa sem erros
    erroConfirmar.textContent = '';
    let formularioValido = true;

    if(senhaValor === '') {
        erroSenha.textContent = 'Crie uma nova senha.';
        formularioValido = false;
    }else if(!senhaForte()) {
        erroSenha.textContent = 'A senha precisa ter no mínimo 8 caracteres, com maiúscula, minúscula, número e caractere especial.';
        formularioValido = false;
    }

    if(confirmarValor === '') {
        erroConfirmar.textContent = 'Confirme sua nova senha.';
        formularioValido = false;
    } else if(confirmarValor !== senhaValor) {
        erroConfirmar.textContent = 'As senhas não são iguais';
        formularioValido = false;
    }

    if(!formularioValido) {
        return; //para aqui se algo estiver errado
    }

    console.log('Formulário válido (envio real ainda não implementado)');
})


