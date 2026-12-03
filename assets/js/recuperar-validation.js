// recuperar-validation.js - validação do formulário de recuperação de senha
// A validação aqui só ajuda quem digita. Quem decide de verdade é o servidor (PHP)

//pega os elementos da página pelo id
const formRecuperar = document.getElementById('form-recuperar');
const inputEmail = document.getElementById('email');
const erroEmail = document.getElementById('erro-email');
const mensagemEnviado = document.getElementById('mensagem-enviado');
const erroGeral = document.getElementById('erro-geral'); //parágrafo do erro geral (limite de tentativas, falha de rede)

//quando a pessoa volta a digitar, o erro antigo some
inputEmail.addEventListener('input', function () {
    erroEmail.textContent = '';
});

formRecuperar.addEventListener('submit', async function (event) {
    event.preventDefault(); //impede o envio do form e a página recarregar
    erroGeral.hidden = true; //some com o erro geral anterior

    const emailValor = inputEmail.value.trim(); //trim() tira espaços do começo e do fim
    const posicaoArroba = emailValor.indexOf('@'); //posição do @ no texto. -1 se não existir
    const posicaoPonto = emailValor.lastIndexOf('.'); //posição do último ponto no texto

    erroEmail.textContent = ''; //começa sem erro
    mensagemEnviado.style.display = 'none'; //esconde o aviso de um envio anterior antes de validar de novo
    let formularioValido = true;

    if(emailValor === '') {
        erroEmail.textContent = 'Preencha seu e-mail institucional.';
        formularioValido = false;
    } else if(posicaoArroba < 1 || posicaoPonto < posicaoArroba + 2 || posicaoPonto === emailValor.length -1) {
         // inválido se: não tem @ ou ele é a primeira letra; ou não há ponto depois do @ com pelo menos uma letra entre eles; ou o ponto é a última letra
         erroEmail.textContent = 'Digite um e-mail válido, com seu.nome@ifsc.edu.br.';
         formularioValido = false;
    }

    if(!formularioValido) {
        return; //para aqui se algo estiver errado
    }

    const botao = formRecuperar.querySelector('button[type="submit"]');
    bloquearBotao(botao, true);
    const resposta = await chamarApi('recuperar-senha.php', { email: emailValor });
    bloquearBotao(botao, false);
    if (!resposta.sucesso) {
        mostrarMensagem(erroGeral, textoDoErro(resposta));
        return;
    }

    mensagemEnviado.style.display = 'block'; //mostra o aviso neutro (o CSS deixa ele escondido até aqui). é o mesmo texto exista o e-mail ou não
});