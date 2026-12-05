<?php

require_once __DIR__ . '/partials/pagina.php';
require_once __DIR__ . '/../../backend/tentativas.php';

[$usuario, [$quiz, $tentativa]] = dadosPagina(function (array $aluno) {
    $id = idQuiz($_GET['id'] ?? null);
    return [quizAluno($id, $aluno['id']), tentativaDoQuiz($id, $aluno['id'])];
});
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do quiz - QuizTime IFSC</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/quiz.css">
</head>
<body>
    <?php require __DIR__ . '/partials/aluno-header.php'; ?>
    <main class="quiz-detalhes">
        <a href="dashboard.php" class="link-voltar">Voltar para quizzes disponíveis</a>
        <?php if ($quiz['curso']): ?><p class="tag"><?= escapar($quiz['curso']) ?></p><?php endif; ?>
        <div class="quiz-detalhes-tags">
            <?php if ($quiz['disciplina']): ?><span class="tag"><?= escapar($quiz['disciplina']) ?></span><?php endif; ?>
            <?php if ($quiz['dificuldade']): ?>
                <span class="badge badge-<?= escapar($quiz['dificuldade']) ?>"><?= escapar(DIFICULDADES[$quiz['dificuldade']]) ?></span>
            <?php endif; ?>
        </div>
        <h1><?= escapar($quiz['titulo']) ?></h1>
        <p class="quiz-detalhes-descricao"><?= escapar($quiz['descricao']) ?></p>

        <div class="quiz-meta">
            <div class="quiz-meta-item"><span class="text-muted">Questões</span><strong><?= (int) $quiz['quantidade_atividades'] ?></strong></div>
            <div class="quiz-meta-item"><span class="text-muted">Tempo</span>
                <strong><?= $quiz['tempo_limite_segundos'] ? ceil($quiz['tempo_limite_segundos'] / 60) . ' min' : 'Sem limite' ?></strong>
            </div>
            <div class="quiz-meta-item"><span class="text-muted">Tentativas finalizadas</span><strong><?= (int) $quiz['concluidas'] ?></strong></div>
        </div>

        <section class="quiz-acao">
            <?php if ($tentativa && $tentativa['status'] === 'em_andamento'): ?>
                <a href="responder.php?id=<?= (int) $tentativa['id'] ?>" class="btn btn-primary">Continuar quiz</a>
            <?php elseif ($tentativa && in_array($tentativa['status'], ['concluida', 'tempo_esgotado'], true)): ?>
                <a href="resultado.php?id=<?= (int) $tentativa['id'] ?>" class="btn btn-outline">Ver meu resultado</a>
            <?php elseif (!$tentativa): ?>
                <form id="form-iniciar-quiz" method="post" action="responder.php">
                    <input type="hidden" name="csrf_token" value="<?= escapar(csrf()) ?>">
                    <input type="hidden" name="id_quiz" value="<?= (int) $quiz['id'] ?>">
                    <button type="submit" id="btn-iniciar-quiz" class="btn btn-primary">Iniciar quiz</button>
                </form>
            <?php else: ?>
                <p class="text-muted">A tentativa foi encerrada.</p>
            <?php endif; ?>
        </section>
        <section class="quiz-regras">
            <h2>Antes de começar</h2>
            <ul>
                <li>Você tem uma tentativa e pode navegar entre as questões antes de enviar.</li>
                <li>O tempo limite, quando houver, continua contando ao sair da página.</li>
                <li>Seu resultado entra na classificação do quiz.</li>
            </ul>
        </section>
    </main>
    <script src="../js/api.js" defer></script>
    <script src="../js/quiz-init.js" defer></script>
</body>
</html>
