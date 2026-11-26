//esse relógio serve só para a experiência do aluno (UX). O controle de verdade do tempo é do backend,
//que compara a hora de início (dataInicio) com a hora do servidor. esse relógio não vale como prova

let tempoRestante = 0; //quantos segundos ainda faltam
let controleTimer = 0; //guarda o "número" do relógio que o navegador da, para podermos desligá-lo depois

function mostrarTempo() {//escreve o tempo restante na tela, no formato 00:00
    let minutos = parseInt(tempoRestante / 60); //parseInt corta a parte decimal: 90 / 60 = 1.5 vira 1 minuto
    let segundos = tempoRestante - (minutos * 60); //o que sobra depois dos minutos inteiros

    let textoMinutos = minutos; //começa igual ao número
    let textoSegundos = segundos;
    if(minutos < 10) { //menos de 10: coloca um zero na frente (5 vira "05")
        textoMinutos = '0' + minutos;
    }
    if(segundos < 10) {
        textoSegundos = '0' + segundos;
    }

    let display = document.getElementById('timer-display'); //o lugar do relógio na tela
    display.textContent = textoMinutos + ':' + textoSegundos; //ex: 01:05

    if (tempoRestante <= 10) {
        display.setAttribute('style', 'color: var(--color-error);'); //o guia de estilo manda usar vermelho em contadores críticos
    }
}

function passarUmSegundo() { //roda uma vez por segundo
    tempoRestante = tempoRestante - 1; //um segundo a menos
    mostrarTempo(); //atualiza a tela
    if(tempoRestante <= 0) {
        pararTimer(); //desliga o relógio, para ele não continuar abaixo de zero.
        tempoEsgotado(); //executa as regras do 00:00
    }
}

function tempoEsgotado() {
    document.getElementById('container-questao').setAttribute('style', 'pointer-events: none;'); //1- nenhum clique chega nas alternativas
    document.getElementById('questao-nav').setAttribute('style', 'pointer-events: none;'); //os quadradinhos também travam: com o tempo esgotado, ninguém navega
    btnAnterior.disabled = true; //a navegação também trava
    btnProxima.disabled = true;
    let aviso = document.createElement('p'); //3- avisa o aluno: cria o parágrafo
    aviso.className = 'alert-security';
    aviso.textContent = 'Tempo esgotado! Enviando suas respostas...';
    let areaAviso = document.getElementById('aviso-tempo');
    areaAviso.textContent = ''; //limpa o que tinha antes
    areaAviso.appendChild(aviso); //coloca o aviso na tela
    enviarRespostas(); //2- envia o que foi marcado até agora (função do quiz-engine.js)
}

function pararTimer() {//desliga o relógio
    clearInterval(controleTimer);//cancela a repetição que o setInterval criou
}

function iniciarTimer() {//liga o relógio, se o quiz tiver limite de tempo
    if(tempoLimiteSegundos > 0) {//0 significa sem limite(a tela de detalhes mostra "sem limite")
        tempoRestante = tempoLimiteSegundos; //começa com o tempo total
        mostrarTempo(); //mostra já o valor inicial, sem esperar 1 segundo
        controleTimer = setInterval(passarUmSegundo, 1000); //manda rodar passarUmSegundo a cada 1000 ms(1 segundo)
    } else {
        document.getElementById('area-timer').setAttribute('style', 'display: none;'); //sem limite: esconde a linha do relógio
    }
}