<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respondendo quiz - QuizTime IFSC</title>

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/quiz-runner.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="runner-header">
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
        <div class="runner-header-direita"> <!--avatar e botão sair, lado a lado no canto direito-->
            <span class="avatar-usuario" role="img" aria-label="Rafael Agra">RF</span>
            <a href="dashboard.php" class="btn btn-sair"><span aria-hidden="true">&times;</span> Sair do quiz</a> <!--o × é decorativo: o leitor de tela lê só "Sair do quiz"-->
        </div>
    </header>

    <main class="runner">
        <section class="runner-topo">
            <p class="text-muted">Informática para Internet (CTII) </p>
            <h1>Estruturas condicionais e laços</h1>

            <p id="area-timer" class="text-muted">Tempo restante: <strong id="timer-display"></strong></p> <!--o timer.js escreve o relógio aqui-->

            <p id="contador-respondidas" class="text-muted"></p> <!-- o JS escreve aqui: "0 de 3 questões respondidas"-->
            <div class="barra-trilho">
                <div id="barra-progresso" class="barra-preenchida" style="width: 0%;"></div> <!--o JS vai atualizar essa largura--> 
            </div>

            <nav id="questao-nav" class="questao-nav" aria-label="Navegação entre as questões"></nav> <!--o JS desenha os quadradinhos aqui-->

            <div id="aviso-tempo" aria-live="assertive"></div> <!--o timer.js escreve aqui o aviso de tempo esgotado; aria-live faz o eleitor de tela avisar na hora-->
        </section>

        <form id="form-quiz" method="post" action="resultado.php" autocomplete="off"> <!--off: o navegador não restaura os campos marcados ao voltar/recarregar, porque quem manda no que está marcado é o JS-->
            <input type="hidden" id="campo-csrf" name="csrf_token" value="a8f9c1d2e3b4"> <!--valor de teste: o backend preenche-->
            <input type="hidden" id="campo-quiz" name="id_quiz" value="12"> <!--fixo por enquanto-->
            <input type="hidden" id="campo-tentativa" name="tentativa_id" value="854"> <!--valor de teste: o backend preenche-->

            <section id="container-questao">
                <p id="indicador-questao" class="text-muted">Questão 5 de 10</p>
                <h2>Qual estrutura de repetição é mais indicada quando não se sabe previamente quantas vezes o laço será executado, mas existe uma condição de parada?</h2>

                <label class="alternativa-item btn-alternativa">
                    <input type="radio" name="resposta" value="401">
                    <span>for</span>
                </label>
                <label class="alternativa-item btn-alternativa">
                    <input type="radio" name="resposta" value="402">
                    <span>switch / case</span>
                </label>
                <label class="alternativa-item btn-alternativa">
                    <input type="radio" name="resposta" value="403">
                    <span>while</span>
                </label>
                <label class="alternativa-item btn-alternativa">
                    <input type="radio" name="resposta" value="404">
                    <span>if / else</span>
                </label>
            </section>

            <div class="runner-acoes">
                <button type="button" id="btn-anterior" class="btn btn-outline">&larr; Anterior</button>
                <button type="button" id="btn-proxima" class="btn btn-outline">Próxima &rarr;</button>
                <button type="button" id="btn-enviar" class="btn btn-primary">Enviar respostas</button>
            </div>
        </form>
    </main>
    <script src="assets/js/timer.js" defer></script> <!--relógio regressivo-->
    <script src="assets/js/quiz-engine.js" defer></script> <!--desenha as questões na tela--> 
</body>
</html>