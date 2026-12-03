// redefinir-validation.js - validação do formulário de nova senha
// A validação aqui só ajuda quem digita. Quem decide de verdade é o servidor (PHP)

//pega os elementos da página pelo id
const formRedefinir = document.getElementById('form-redefinir');
const inputSenha = document.getElementById('senha');
const inputConfirmar = document.getElementById('confirmar-senha');
const erroSenha = document.getElementById('erro-senha');
const erroConfirmar = document.getElementById('erro-confirmar-senha');
const erroGeral = document.getElementById('erro-geral'); //parágrafo do erro geral (link vencido ou já usado cai aqui)

//quando a pessoa volta a digitar em um campo, o erro antigo dele some
inputSenha.addEventListener('input', function () {
    erroSenha.textContent = '';
});

inputConfirmar.addEventListener('input', function() {
    erroConfirmar.textContent = '';
});

formRedefinir.addEventListener('submit', async function (event) {
    event.preventDefault(); //impede o envio do form e a página recarregar
    erroGeral.hidden = true; //some com o erro geral anterior

    const senhaValor = inputSenha.value; //senha não leva trim(): um espaço pode fazer parte dela
    const confirmarValor = inputConfirmar.value;

    erroSenha.textContent = ''; //começa sem erros
    erroConfirmar.textContent = '';
    let formularioValido = true;

    if(senhaValor === '') {
        erroSenha.textContent = 'Crie uma nova senha.';
        formularioValido = false;
    }else if(!senhaForte(senhaValor)) {
        erroSenha.textContent = 'A senha precisa ter no mínimo 8 caracteres, com maiúscula, minúscula, número e caractere especial.';
        formularioValido = false;
    }

    if(confirmarValor === '') {
        erroConfirmar.textContent = 'Confirme sua nova senha.';
        formularioValido = false;
    } else if(confirmarValor !== senhaValor) {
        erroConfirmar.textContent = 'As senhas não são iguais.';
        formularioValido = false;
    }

    if(!formularioValido) {
        return; //para aqui se algo estiver errado
    }

    const token = document.querySelector('input[name="token"]').value; //o PHP colocou o token do link neste campo oculto
    const botao = formRedefinir.querySelector('button[type="submit"]');
    bloquearBotao(botao, true);
    const resposta = await chamarApi('redefinir-senha.php', { token: token, senha: senhaValor, confirmar_senha: confirmarValor });
    bloquearBotao(botao, false);
    if (!resposta.sucesso) {
        if (resposta.campos) { mostrarCamposDoServidor(resposta.campos); }
        else { mostrarMensagem(erroGeral, textoDoErro(resposta)); } //link vencido ou já usado cai aqui
        return;
    }
    irPara(resposta.dados.destino); //senha trocada: vai ao login
});