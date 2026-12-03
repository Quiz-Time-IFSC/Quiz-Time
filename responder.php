<?php
require_once __DIR__ . '/backend/seguranca.php';
exigir_papel('aluno'); //só aluno logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$iniciaisUsuario = iniciais($nomeUsuario);
$cursoUsuario = $_SESSION['usuario_curso'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respondendo quiz - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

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
            <span class="avatar-usuario" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span>
            <a href="dashboard.php" class="btn btn-sair"><span aria-hidden="true">&times;</span> Sair do quiz</a> <!--o × é decorativo: o leitor de tela lê só "Sair do quiz"-->
        </div>
    </header>

    <main class="runner">
        <section class="runner-topo">
            <p class="text-muted"><?= e($cursoUsuario) ?></p>
            <h1 id="titulo-quiz">Carregando quiz...</h1> <!--o quiz-engine.js troca pelo título que vem do servidor-->

            <p id="area-timer" class="text-muted" hidden>Tempo restante: <strong id="timer-display"></strong></p> <!--o timer.js escreve o relógio aqui-->

            <p id="contador-respondidas" class="text-muted"></p> <!-- o JS escreve aqui: "0 de 3 questões respondidas"-->
            <div class="barra-trilho">
                <div id="barra-progresso" class="barra-preenchida" style="width: 0%;"></div> <!--o JS vai atualizar essa largura--> 
            </div>

            <nav id="questao-nav" class="questao-nav" aria-label="Navegação entre as questões"></nav> <!--o JS desenha os quadradinhos aqui-->

            <div id="aviso-tempo" aria-live="assertive"></div> <!--o timer.js escreve aqui o aviso de tempo esgotado; aria-live faz o eleitor de tela avisar na hora-->
        </section>

        <form id="form-quiz" method="post" action="#" autocomplete="off"> <!--o envio é feito pelo JS (api/submeter-quiz.php), nunca pelo form. autocomplete off: o navegador não restaura marcações, porque quem manda no que está marcado é o JS-->
            <section id="container-questao"></section> <!--o JS desenha a questão aqui, a partir das questões que vêm do servidor-->

            <div class="runner-acoes">
                <button type="button" id="btn-anterior" class="btn btn-outline">&larr; Anterior</button>
                <button type="button" id="btn-proxima" class="btn btn-outline">Próxima &rarr;</button>
                <button type="button" id="btn-enviar" class="btn btn-primary">Enviar respostas</button>
            </div>
        </form>
    </main>
    <script src="assets/js/api.js" defer></script> <!--comunicação com o servidor: vem antes dos outros-->
    <script src="assets/js/timer.js" defer></script> <!--relógio regressivo-->
    <script src="assets/js/quiz-engine.js" defer></script> <!--desenha as questões na tela--> 
</body>
</html>