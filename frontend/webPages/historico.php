<?php

require_once __DIR__ . '/partials/pagina.php';
require_once __DIR__ . '/../../backend/tentativas.php';

[$usuario, $tentativas] = dadosPagina(function (array $aluno) {
    return consulta('SELECT t.id, t.total_acertos, t.total_questoes, t.data_fim, q.titulo,
        d.nome AS disciplina, classificados.posicao, classificados.participantes
        FROM tentativa_quiz t
        JOIN quiz q ON q.id = t.quiz_id
        LEFT JOIN disciplina d ON d.id = q.disciplina_id
        JOIN (
            SELECT id,
                RANK() OVER (PARTITION BY quiz_id ORDER BY pontuacao DESC, total_acertos DESC) AS posicao,
                COUNT(*) OVER (PARTITION BY quiz_id) AS participantes
            FROM tentativa_quiz
            WHERE status IN ("concluida", "tempo_esgotado")
              AND quiz_id IN (SELECT quiz_id FROM tentativa_quiz WHERE cliente_id = ?)
        ) classificados ON classificados.id = t.id
        WHERE t.cliente_id = ? ORDER BY t.data_fim DESC, t.id DESC', [$aluno['id'], $aluno['id']])->fetchAll();
});
$pagina = 'historico';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico - QuizTime IFSC</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/historico.css">
</head>
<body>
    <?php require __DIR__ . '/partials/aluno-header.php'; ?>
    <div class="app-layout">
        <?php require __DIR__ . '/partials/aluno-menu.php'; ?>
        <main class="historico">
            <h1>Histórico de quizzes</h1>
            <div class="historico-filtros">
                <input type="search" id="input-busca" placeholder="Buscar quiz..." aria-label="Buscar quiz no histórico">
                <select id="select-ordenacao" aria-label="Ordenar histórico">
                    <option value="recentes">Mais recentes</option>
                    <option value="percentual">Maior percentual</option>
                    <option value="nome">Nome do quiz</option>
                </select>
            </div>

            <div class="historico-tabela-area" role="region" aria-label="Tabela com o histórico de quizzes" tabindex="0">
                <table class="historico-tabela">
                    <thead><tr>
                        <th scope="col">Quiz</th>
                        <th scope="col">Disciplina</th>
                        <th scope="col" class="col-num">Acertos</th>
                        <th scope="col" class="col-num">%</th>
                        <th scope="col" class="col-num">Ranking</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($tentativas as $indice => $tentativa):
                        $taxa = percentual($tentativa);
                        $nivel = $taxa >= 70 ? 'alto' : ($taxa >= 50 ? 'medio' : 'baixo');
                        ?>
                        <tr class="linha-quiz" data-ordem="<?= $indice + 1 ?>" data-percentual="<?= $taxa ?>">
                            <td class="quiz-nome"><a href="resultado.php?id=<?= (int) $tentativa['id'] ?>"><?= escapar($tentativa['titulo']) ?></a></td>
                            <td><span class="tag"><?= escapar($tentativa['disciplina'] ?? 'Sem disciplina') ?></span></td>
                            <td class="col-num"><?= (int) $tentativa['total_acertos'] ?>/<?= (int) $tentativa['total_questoes'] ?></td>
                            <td class="col-num pct-<?= $nivel ?>"><?= $taxa ?>%</td>
                            <td class="col-num posicao"><?= (int) $tentativa['posicao'] ?>º de <?= (int) $tentativa['participantes'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p id="mensagem-sem-resultado" class="mensagem-sem-resultado" aria-live="polite"></p>
            <section class="historico-vazio" hidden>
                <h2>Você ainda não respondeu nenhum quiz</h2>
                <a class="btn btn-primary" href="dashboard.php">Ver quizzes disponíveis</a>
            </section>
        </main>
    </div>
    <script src="../js/api.js" defer></script>
    <script src="../js/historico-actions.js" defer></script>
</body>
</html>
