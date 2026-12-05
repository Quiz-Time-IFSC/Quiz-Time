<?php

require_once __DIR__ . '/partials/pagina.php';
require_once __DIR__ . '/../../backend/tentativas.php';

[$usuario, [$quizzes, $matricula, $turmas]] = dadosPagina(function (array $aluno) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrf($_POST['csrf_token'] ?? null);
        $turma = inteiro($_POST['turma_id'] ?? null) ?? throw new ErroAplicacao('Selecione uma turma disponível.', 400);
        matricularAluno($aluno['id'], $turma);
        redirecionar('dashboard.php');
    }
    $matricula = matricula($aluno['id']);
    $quizzes = consulta('SELECT q.id, q.titulo, COALESCE(q.descricao, "") AS descricao, q.dificuldade,
        COALESCE(d.nome, "Sem disciplina") AS disciplina, c.nome AS curso,
        COALESCE(q.data_publicacao, q.data_criacao) AS dataCriacao,
        (SELECT COUNT(*) FROM pergunta p WHERE p.quiz_id = q.id) AS totalQuestoes,
        (SELECT COUNT(*) FROM tentativa_quiz r WHERE r.quiz_id = q.id AND r.status IN ("concluida", "tempo_esgotado")) AS alunosResponderam,
        t.id AS tentativaId, t.status, ROUND(100 * t.total_acertos / NULLIF(t.total_questoes, 0)) AS percentual
        FROM quiz q LEFT JOIN disciplina d ON d.id = q.disciplina_id
        LEFT JOIN curso c ON c.id = q.curso_id
        LEFT JOIN tentativa_quiz t ON t.quiz_id = q.id AND t.cliente_id = ?
        WHERE ' . ACESSO_ALUNO . ' ORDER BY dataCriacao DESC, q.id DESC', [$aluno['id'], $aluno['id'], $aluno['id']])->fetchAll();
    return [$quizzes, $matricula, $matricula ? [] : turmasAbertas()];
});
$pagina = 'dashboard';
$disciplinas = array_unique(array_column($quizzes, 'disciplina'));
sort($disciplinas, SORT_LOCALE_STRING);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzes disponíveis - QuizTime IFSC</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <?php require __DIR__ . '/partials/aluno-header.php'; ?>
    <div class="app-layout">
        <?php require __DIR__ . '/partials/aluno-menu.php'; ?>
        <main class="dashboard-content">
            <?php if ($matricula): ?><p class="tag"><?= escapar($matricula['curso']) ?></p><?php endif; ?>
            <h1>Quizzes disponíveis</h1>
            <?php if ($turmas): ?>
                <form method="post" class="filtros-bar" id="form-turma">
                    <input type="hidden" name="csrf_token" value="<?= escapar(csrf()) ?>">
                    <select name="turma_id" aria-label="Sua turma" required>
                        <option value="">Selecione sua turma</option>
                        <?php foreach ($turmas as $turma): ?>
                            <option value="<?= (int) $turma['id'] ?>"><?= escapar($turma['curso'] . ' · ' . $turma['turma']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary">Acessar quizzes do meu curso</button>
                </form>
            <?php elseif (!$matricula): ?>
                <p class="text-muted">Ainda não há turmas disponíveis para selecionar.</p>
            <?php endif; ?>
            <div class="filtros-bar">
                <select id="select-disciplina" aria-label="Filtrar por disciplina">
                    <option value="">Disciplina</option>
                    <?php foreach ($disciplinas as $disciplina): ?>
                        <option><?= escapar($disciplina) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="select-dificuldade" aria-label="Filtrar por dificuldade">
                    <option value="">Dificuldade</option>
                    <?php foreach (DIFICULDADES as $valor => $rotulo): ?>
                        <option value="<?= escapar($valor) ?>"><?= escapar($rotulo) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="select-ordenacao" aria-label="Ordenar quizzes">
                    <option value="recentes">Mais recentes</option>
                    <option value="participacao">Mais respondidos</option>
                </select>
                <button type="button" id="btn-limpar-filtros" class="btn btn-outline">Limpar filtros</button>
            </div>

            <div id="filtros-ativos" class="filtros-ativos" hidden></div>
            <p id="contador-resultados" class="text-muted" aria-live="polite"></p>
            <div id="container-quizzes"></div>
        </main>
    </div>
    <script type="application/json" id="dados-quizzes"><?= jsonPagina($quizzes) ?></script>
    <script src="../js/api.js" defer></script>
    <script src="../js/quiz-filter.js" defer></script>
</body>
</html>
