<?php

require_once __DIR__ . '/partials/pagina.php';
require_once __DIR__ . '/../../backend/tentativas.php';

[$usuario, [$quiz, $ranking, $voltar]] = dadosPagina(function (array $pessoa) {
    $professor = $pessoa['tipo'] === 'professor';
    if (!isset($_GET['id'])) {
        if ($professor) {
            redirecionar('home.html');
        }
        $ranking = consulta('SELECT c.id AS cliente_id, c.nome, SUM(t.pontuacao) AS pontuacao,
            SUM(t.total_acertos) AS total_acertos, SUM(t.total_questoes) AS total_questoes,
            RANK() OVER (ORDER BY SUM(t.pontuacao) DESC, SUM(t.total_acertos) DESC) AS posicao
            FROM tentativa_quiz t JOIN clientes c ON c.id = t.cliente_id JOIN quiz q ON q.id = t.quiz_id
            WHERE t.status IN ("concluida", "tempo_esgotado") AND q.status = "publicado"
                AND q.ativo = 1 AND ' . PUBLICO_ALUNO . '
            GROUP BY c.id, c.nome ORDER BY posicao, c.nome, c.id', [$pessoa['id']])->fetchAll();
        return [null, $ranking, 'dashboard.php'];
    }

    $id = idQuiz($_GET['id']);
    if ($professor) {
        return [quizProfessor($id, $pessoa['id']), rankingQuiz($id), 'home.html'];
    }
    $tentativa = tentativaDoQuiz($id, $pessoa['id']);
    if ($tentativa && in_array($tentativa['status'], ['concluida', 'tempo_esgotado'], true)) {
        $quiz = consulta('SELECT q.titulo, c.nome AS curso FROM quiz q LEFT JOIN curso c ON c.id = q.curso_id WHERE q.id = ?', [$id])->fetch();
        return [$quiz, rankingQuiz($id), 'resultado.php?id=' . $tentativa['id']];
    }
    return [quizAluno($id, $pessoa['id']), rankingQuiz($id), 'dashboard.php'];
}, null);

$meu = null;
foreach ($ranking as $linha) {
    if ((int) $linha['cliente_id'] === $usuario['id']) {
        $meu = $linha;
        break;
    }
}
$medalhas = [1 => 'ouro', 2 => 'prata', 3 => 'bronze'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking - QuizTime IFSC</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/ranking.css">
</head>
<body>
    <header class="runner-header">
        <a href="<?= escapar($voltar) ?>" class="app-logo"><span class="app-logo-mark">Q</span><span class="app-logo-text">QuizTime IFSC</span></a>
        <span class="avatar-usuario" role="img" aria-label="<?= escapar($usuario['nome']) ?>"><?= escapar(iniciais($usuario['nome'])) ?></span>
    </header>
    <main class="ranking">
        <a class="ranking-voltar" href="<?= escapar($voltar) ?>">Voltar</a>
        <?php if ($quiz && $quiz['curso']): ?><p class="selo-curso"><?= escapar($quiz['curso']) ?></p><?php endif; ?>
        <h1><?= $quiz ? 'Ranking de ' . escapar($quiz['titulo']) : 'Ranking geral' ?></h1>
        <p class="text-muted"><?= $quiz ? 'Classificação por pontos neste quiz' : 'Classificação por pontos nos quizzes públicos disponíveis para você' ?></p>

        <?php if ($meu): ?>
            <section class="ranking-destaque" aria-label="Sua posição no ranking">
                <span class="ranking-destaque-pos"><?= (int) $meu['posicao'] ?>º</span>
                <span class="ranking-destaque-nome"><?= escapar(nomeRanking($meu['nome'])) ?> <span class="tag">Você</span></span>
                <strong class="ranking-destaque-pct"><?= percentual($meu) ?>%</strong>
            </section>
        <?php endif; ?>

        <?php if (!$ranking): ?>
            <p class="text-muted">Ainda não há tentativas finalizadas.</p>
        <?php else: ?>
            <div class="ranking-tabela-area">
                <table class="ranking-tabela" aria-label="Classificação dos alunos">
                    <thead><tr>
                        <th scope="col">Pos.</th>
                        <th scope="col">Aluno</th>
                        <th scope="col" class="col-num">Pontos</th>
                        <th scope="col" class="col-num">Acertos</th>
                        <th scope="col" class="col-num">%</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($ranking as $linha):
                        $posicao = (int) $linha['posicao'];
                        $propria = (int) $linha['cliente_id'] === $usuario['id'];
                        ?>
                        <tr class="<?= $propria ? 'linha-voce' : '' ?>">
                            <td><span class="<?= isset($medalhas[$posicao]) ? 'medalha medalha-' . $medalhas[$posicao] : '' ?>"><?= $posicao ?>º</span></td>
                            <td><span class="avatar" aria-hidden="true"><?= escapar(iniciais($linha['nome'])) ?></span>
                                <?= escapar($usuario['tipo'] === 'professor' ? $linha['nome'] : nomeRanking($linha['nome'])) ?>
                                <?php if ($propria): ?><span class="tag">Você</span><?php endif; ?>
                            </td>
                            <td class="col-num"><?= number_format((float) $linha['pontuacao'], 2, ',', '.') ?></td>
                            <td class="col-num"><?= (int) $linha['total_acertos'] ?></td>
                            <td class="col-num"><?= percentual($linha) ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
