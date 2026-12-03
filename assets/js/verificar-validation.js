// verificar-validation.js - validação do formulário do código de verificação (MFA)
// A validação aqui só ajuda quem digita. Quem confere o código de verdade é o servidor (PHP)

//pega os elementos da página pelo id
const formCodigo = document.getElementById('form-codigo');
const inputCodigo = document.getElementById('codigo');
const erroCodigo = document.getElementById('erro-codigo');
const linkReenviar = document.getElementById('reenviar-codigo');
const erroGeral = document.getElementById('erro-geral'); //parágrafo do erro geral e do aviso de reenvio

//quando a pessoa voltar a digitar, o erro antigo some
inputCodigo.addEventListener('input', function () {
    erroCodigo.textContent = '';
});

//confere se o código tem só números: percorre os caracteres um a um, sem regex
function soNumeros() {
    const numeros = '0123456789';
    const codigo = inputCodigo.value.trim();

    for(let i = 0; i < codigo.length; i++) {
        if (numeros.indexOf(codigo.charAt(i)) === -1) {//-1 quer dizer que o caractere não é um número
            return false;
        } 
    }
    return true;
}

formCodigo.addEventListener('submit', async function (event) {
    event.preventDefault(); //impede o envio do form e a página recarregar
    erroGeral.hidden = true; //some com o erro geral anterior

    const codigoValor = inputCodigo.value.trim(); //trim() tira espaços do começo e do fim

    erroCodigo.textContent = ''; //começa sem erro
    let formularioValido = true;

    if(codigoValor === '') {
        erroCodigo.textContent = 'Digite o código recebido por e-mail.';
        formularioValido = false;
    } else if(codigoValor.length !== 6 || !soNumeros()) {
        erroCodigo.textContent = 'O código tem 6 números.';
        formularioValido = false;
    }

    if(!formularioValido) {
        return; //para aqui se algo estiver errado
    }

    const botao = formCodigo.querySelector('button[type="submit"]');
    bloquearBotao(botao, true);
    const resposta = await chamarApi('verificar-codigo.php', { codigo: codigoValor });
    bloquearBotao(botao, false);
    if (!resposta.sucesso) {
        mostrarMensagem(erroGeral, textoDoErro(resposta));
        return;
    }
    irPara(resposta.dados.destino); //professor segue para Meus quizzes
});

//pede ao servidor um novo código (o antigo deixa de valer)
linkReenviar.addEventListener('click', async function (event) {
    event.preventDefault(); //impede o # de levar a página para o topo
    const resposta = await chamarApi('reenviar-codigo.php', {});
    mostrarMensagem(erroGeral, resposta.sucesso ? 'Enviamos um novo código para o seu e-mail.' : textoDoErro(resposta));
});