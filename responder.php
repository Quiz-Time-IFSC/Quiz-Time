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
        <a href="dashboard.php" class="btn btn-outline">Sair do quiz</a>
    </header>

    <main class="runner">
        <section class="runner-topo">
            <p class="text-muted">Informática para Internet (CTII) </p>
            <h1>Estruturas condicionais e laços</h1>

            <div class="barra-trilho">
                <div id="barra-progresso" class="barra-preenchida" style="width: 50%;"></div> <!--o JS vai atualizar essa largura--> 
            </div>

            <nav class="questao-nav" aria-label="Navegação entre as questões">
                <button type="button" class="questao-chip">1</button>
                <button type="button" class="questao-chip">2</button>
                <button type="button" class="questao-chip">3</button>
                <button type="button" class="questao-chip">4</button>
                <button type="button" class="questao-chip">5</button>
                <button type="button" class="questao-chip">6</button>
                <button type="button" class="questao-chip">7</button>
                <button type="button" class="questao-chip">8</button>
                <button type="button" class="questao-chip">9</button>
                <button type="button" class="questao-chip">10</button>
            </nav>
        </section>

        <form id="form-quiz" method="post" action="resultado.php"> <!--destino ainda a definir com o backend-->
            <input type="hidden" name="csrf_token" value=""> <!--token CSRF: o backend preenche-->
            <input type="hidden" name="id_quiz" value="12"> <!--fixo por enquanto-->
            <input type="hidden" name="tentativa_id" value=""> <!--id da tentativa: o backend preenche-->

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
                <button type="submit" id="btn-enviar" class="btn btn-primary">Enviar respostas</button>
            </div>
        </form>
    </main>
    <script src="assets/js/quiz-engine.js" defer></script> <!--desenha as questões na tela--> 
</body>
</html>