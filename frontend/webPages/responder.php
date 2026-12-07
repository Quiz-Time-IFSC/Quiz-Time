<?php

require_once __DIR__ . '/partials/pagina.php';
require_once __DIR__ . '/../../backend/tentativas.php';

[$usuario, [$tentativa, $questoes, $gravadas]] = dadosPagina(function (array $aluno) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrf($_POST['csrf_token'] ?? null);
        $inicio = iniciarTentativa(idQuiz($_POST['id_quiz'] ?? null), $aluno['id']);
        $destino = $inicio['status'] === 'em_andamento' ? 'responder.php' : 'resultado.php';
        redirecionar($destino . '?id=' . $inicio['id']);
    }

    $id = inteiro($_GET['id'] ?? null) ?? throw new ErroAplicacao('ID de tentativa inválido.', 400);
    $tentativa = dadosTentativa($id, $aluno['id']);
    if ($tentativa['status'] !== 'em_andamento') {
        redirecionar('resultado.php?id=' . $id);
    }
    if ($tentativa['tempo_restante'] === 0) {
        salvarRespostas($id, $aluno['id'], [], true);
        redirecionar('resultado.php?id=' . $id);
    }

    $questoes = [];
    foreach (perguntas((int) $tentativa['quiz_id']) as $questao) {
        $questoes[] = [
            'id' => $questao['id'],
            'tipo' => $questao['tipo'],
            'enunciado' => $questao['conteudo']['pergunta'],
            'alternativas' => array_column($questao['conteudo']['alternativas'] ?? [], 'texto')
        ];
    }
    $gravadas = [];
    foreach (respostas($id) as $pergunta => $resposta) {
        $gravadas[$pergunta] = $resposta['alternativa_ordem'] ?? $resposta['resposta_texto'];
    }
    return [$tentativa, $questoes, $gravadas];
});

$dados = ['questoes' => $questoes, 'respostas' => (object) $gravadas,
    'tentativa' => $tentativa['id'], 'tempo' => $tentativa['tempo_restante'], 'csrf' => csrf()];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respondendo quiz - QuizTime IFSC</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/quiz-runner.css">
</head>
<body>
    <header class="runner-header">
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
        <div class="runner-header-direita">
            <span class="avatar-usuario" role="img" aria-label="<?= escapar($usuario['nome']) ?>"><?= escapar(iniciais($usuario['nome'])) ?></span>
            <a href="dashboard.php" class="btn btn-sair">Sair do quiz</a>
        </div>
    </header>

    <main class="runner">
        <section class="runner-topo">
            <?php if ($tentativa['curso']): ?><p class="text-muted"><?= escapar($tentativa['curso']) ?></p><?php endif; ?>
            <h1><?= escapar($tentativa['titulo']) ?></h1>
            <p id="area-timer" class="text-muted" hidden>Tempo restante <strong id="timer-display"></strong></p>
            <p id="contador-respondidas" class="text-muted"></p>
            <div class="barra-trilho" aria-hidden="true"><div id="barra-progresso" class="barra-preenchida"></div></div>
            <nav id="questao-nav" class="questao-nav" aria-label="Navegação entre as questões"></nav>
            <div id="aviso-tempo" class="aviso-tempo" role="alert" aria-live="assertive"></div>
        </section>

        <form id="form-quiz" autocomplete="off">
            <section id="container-questao"></section>
            <p id="aviso-respostas" aria-live="polite"></p>
            <div class="runner-acoes">
                <button type="button" id="btn-anterior" class="btn btn-outline">Anterior</button>
                <button type="button" id="btn-proxima" class="btn btn-outline">Próxima</button>
                <button type="submit" id="btn-enviar" class="btn btn-primary">Enviar respostas</button>
            </div>
        </form>
    </main>
    <script type="application/json" id="dados-tentativa"><?= jsonPagina($dados) ?></script>
    <script src="../js/api.js" defer></script>
    <script src="../js/timer.js" defer></script>
    <script src="../js/quiz-engine.js" defer></script>
</body>
</html>
