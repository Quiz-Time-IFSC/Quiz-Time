<?php

require_once __DIR__ . '/partials/pagina.php';
require_once __DIR__ . '/../../backend/tentativas.php';

[$usuario, [$tentativa, $questoes, $gravadas, $ranking]] = dadosPagina(function (array $aluno) {
    $id = inteiro($_GET['id'] ?? null) ?? throw new ErroAplicacao('ID de tentativa inválido.', 400);
    $tentativa = dadosTentativa($id, $aluno['id']);
    if ($tentativa['status'] === 'em_andamento') {
        redirecionar('responder.php?id=' . $id);
    }
    if (!in_array($tentativa['status'], ['concluida', 'tempo_esgotado'], true)) {
        throw new ErroAplicacao('O resultado desta tentativa não está disponível.', 404);
    }
    return [$tentativa, perguntas((int) $tentativa['quiz_id']), respostas($id), rankingQuiz((int) $tentativa['quiz_id'])];
});

$taxa = percentual($tentativa);
$posicao = array_column($ranking, 'posicao', 'id')[$tentativa['id']] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - QuizTime IFSC</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/resultado.css">
</head>
<body>
    <header class="runner-header">
        <a href="dashboard.php" class="app-logo"><span class="app-logo-mark">Q</span><span class="app-logo-text">QuizTime IFSC</span></a>
        <span class="avatar-usuario" role="img" aria-label="<?= escapar($usuario['nome']) ?>"><?= escapar(iniciais($usuario['nome'])) ?></span>
    </header>

    <main class="resultado">
        <?php if ($tentativa['curso']): ?><p class="selo-curso"><?= escapar($tentativa['curso']) ?></p><?php endif; ?>
        <div class="resultado-icone" aria-hidden="true">✓</div>
        <h1><?= $tentativa['status'] === 'tempo_esgotado' ? 'Tempo esgotado' : 'Quiz concluído!' ?></h1>
        <p class="text-muted"><?= escapar($tentativa['titulo']) ?></p>

        <section class="card-resultado">
            <div class="grafico-percentual" style="--percentual: <?= $taxa ?>%;" role="img" aria-label="<?= $taxa ?>% de acertos">
                <div class="grafico-miolo"><span class="percentual-numero"><?= $taxa ?>%</span></div>
            </div>
            <div class="placar">
                <div class="placar-item">
                    <strong class="placar-acertos"><?= (int) $tentativa['total_acertos'] ?></strong>
                    <span class="text-muted">Acertos</span>
                </div>
                <div class="placar-item">
                    <strong class="placar-erros"><?= (int) $tentativa['total_questoes'] - (int) $tentativa['total_acertos'] ?></strong>
                    <span class="text-muted">Erros ou em branco</span>
                </div>
            </div>
            <p><strong><?= number_format((float) $tentativa['pontuacao'], 2, ',', '.') ?></strong> pontos</p>
            <?php if ($posicao): ?>
                <p class="posicao-ranking">Sua posição no ranking: <?= (int) $posicao ?>º de <?= count($ranking) ?> participantes</p>
            <?php endif; ?>
        </section>

        <nav class="resultado-acoes" aria-label="Próximos passos">
            <a class="btn btn-primary" href="ranking.php?id=<?= (int) $tentativa['quiz_id'] ?>">Ver ranking completo</a>
            <a class="btn btn-outline" href="#gabarito">Ver gabarito detalhado</a>
            <a class="btn btn-outline" href="dashboard.php">Voltar ao dashboard</a>
        </nav>

        <section id="gabarito" class="gabarito">
            <h2>Gabarito detalhado</h2>
            <?php foreach ($questoes as $questao):
                $conteudo = $questao['conteudo'];
                $resposta = $gravadas[$questao['id']] ?? null;
                ?>
                <div class="card-resultado gabarito-questao">
                    <p class="text-muted">Questão <?= (int) $questao['ordem'] ?></p>
                    <h3><?= escapar($conteudo['pergunta']) ?></h3>
                    <?php if (!$resposta): ?><p class="text-muted">Questão deixada em branco.</p><?php endif; ?>
                    <?php if ($questao['tipo'] === 'multiple_choice'): ?>
                        <?php foreach ($conteudo['alternativas'] as $indice => $alternativa):
                            $marcada = (int) ($resposta['alternativa_ordem'] ?? 0) === $indice + 1;
                            $classe = $alternativa['correta'] ? 'correta' : ($marcada ? 'incorreta' : '');
                            ?>
                            <div class="gabarito-item <?= $classe ?>">
                                <?= escapar($alternativa['texto']) ?>
                                <?php if ($marcada): ?><span class="gabarito-selo">Sua resposta</span><?php endif; ?>
                                <?php if ($alternativa['correta']): ?><span class="gabarito-selo">Resposta correta</span><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php if ($resposta): ?>
                            <div class="gabarito-item <?= $resposta['correta'] ? 'correta' : 'incorreta' ?>">
                                <span class="gabarito-selo">Sua resposta</span> <?= escapar($resposta['resposta_texto']) ?>
                            </div>
                        <?php endif; ?>
                        <div class="gabarito-item correta">
                            <span class="gabarito-selo">Resposta esperada</span> <?= escapar($conteudo['resposta']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
