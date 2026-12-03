<?php
require_once __DIR__ . '/backend/seguranca.php';
require_once __DIR__ . '/backend/conexao.php';
exigir_papel('aluno'); //só aluno logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$iniciaisUsuario = iniciais($nomeUsuario);
$cursoUsuario = $_SESSION['usuario_curso'] ?? '';

//bloco do Vitor (guia, passo D5): lê a tentativa DESTE aluno. a tentativa de outro aluno dá 404, sem revelar que existe
$idT = (int)($_GET['tentativa'] ?? 0);
$st = $pdo->prepare("SELECT t.*, q.titulo, q.id AS quiz_id FROM Tentativas t JOIN Quizzes q ON q.id = t.id_Quiz
    WHERE t.id = :t AND t.id_Cliente = :c AND t.status = 'finalizada'");
$st->execute([':t' => $idT, ':c' => $_SESSION['usuario_id']]);
$t = $st->fetch();
if (!$t) { http_response_code(404); exit('Resultado não encontrado.'); }

//posição no ranking e total de participantes
$sp = $pdo->prepare("SELECT COUNT(*) + 1 FROM Tentativas WHERE id_Quiz = :q AND status = 'finalizada' AND percentual > :p");
$sp->execute([':q' => $t['quiz_id'], ':p' => $t['percentual']]);
$posicao = (int)$sp->fetchColumn();
$sn = $pdo->prepare("SELECT COUNT(*) FROM Tentativas WHERE id_Quiz = :q AND status = 'finalizada'");
$sn->execute([':q' => $t['quiz_id']]);
$participantes = (int)$sn->fetchColumn();

//gabarito: para cada questão, o que o aluno marcou (NULL = em branco) e todas as alternativas com a marca de correta.
//só aparece DEPOIS de finalizar, então não entrega a resposta de quem ainda está fazendo o quiz
$sg = $pdo->prepare("SELECT z.id AS questao_id, z.enunciado, r.id_Alternativa AS marcada
    FROM Respostas r JOIN Questoes z ON z.id = r.id_Questao
    WHERE r.id_Tentativa = :t ORDER BY z.ordem, z.id");
$sg->execute([':t' => $idT]);
$gabarito = $sg->fetchAll();
$sa = $pdo->prepare('SELECT id, texto, correta FROM Alternativas WHERE id_Questao = :z ORDER BY id');
foreach ($gabarito as $i => $g) {
    $sa->execute([':z' => $g['questao_id']]);
    $gabarito[$i]['alternativas'] = $sa->fetchAll();
}

$acertos = (int)$t['acertos'];
$erros = (int)$t['total'] - $acertos;
$percentual = (int)round($t['percentual']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/resultado.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="runner-header">
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
        <div class="runner-header-direita">
            <span class="avatar-usuario" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span>
            <button type="button" id="btn-sair" class="btn btn-outline">Sair</button>
        </div>
    </header>

    <main class="resultado"> <!--coluna central que guarda todo o conteúdo da tela-->
        <p class="selo-curso"><?= e($cursoUsuario) ?></p> <!--curso, em destaque escuro-->
        <div class="resultado-icone" aria-hidden="true">✓</div> <!--círculo verde decorativo. O leitor da tela ignora-->
        <h1>Quiz concluído!</h1> <!--título da tela-->
        <p class="text-muted"><?= e($t['titulo']) ?></p>
        <?php if ($t['tempo_esgotado']): ?>
        <p class="alert-security" role="note">O tempo acabou. Respostas enviadas depois do prazo não contam.</p>
        <?php endif; ?>
        <section class="card-resultado"> <!--card branco que reúne a nota do aluno-->
            <div class="grafico-percentual" style="--percentual: <?= $percentual ?>%;" role="img" aria-label="Percentual de acerto: <?= $percentual ?>%"> <!--anel: quanto fica verde vem do style-->
                <div class="grafico-miolo"> <!--circulo branco no centro: esconde o meio e deixa só o anel-->
                    <span class="percentual-numero"><?= $percentual ?>%</span> <!--número grande dentro do anel-->
                </div>
            </div>
            <div class="placar"> <!--acertos e erros lado a lado-->
                <div class="placar-item"> <!--bloco dos acertos-->
                    <strong class="placar-acertos"><?= $acertos ?></strong> <!--número de acertos, em verde-->
                    <span class="text-muted">Acertos</span> <!--legenda-->
                </div>
                <div class="placar-item"> <!--bloco dos erros-->
                    <strong class="placar-erros"><?= $erros ?></strong> <!--número de erros, em vermelho-->
                    <span class="text-muted">Erros</span> <!--legenda--> 
                </div>
            </div>
            <p class="posicao-ranking"><span aria-hidden="true">🏆</span> Sua posição no ranking: <?= $posicao ?>º de <?= $participantes ?> <?= $participantes === 1 ? 'aluno' : 'alunos' ?></p>
        </section>
        <nav class="resultado-acoes" aria-label="Próximos passos"> <!--botões de navegação abaixo do card-->
            <a class="btn btn-primary" href="ranking.php?quiz=<?= (int)$t['quiz_id'] ?>">Ver ranking completo</a> <!--ação principal, em azul-->
            <a class="btn btn-outline" href="#gabarito">Ver gabarito detalhado</a> <!--leva à seção do gabarito, nessa mesma página-->
            <a class="btn btn-outline" href="dashboard.php">Voltar ao dashboard</a> <!--volta à lista de quizzes-->
        </nav>

        <section id="gabarito" class="gabarito"> <!--o id é o destino do botão "ver gabarito detalhado" (href="#gabarito")-->
            <h2>Gabarito detalhado</h2> <!--título da seção-->

            <?php foreach ($gabarito as $n => $g): ?>
            <div class="card-resultado gabarito-questao"> <!--um card por questão, reaproveitando o card da nota-->
                <p class="text-muted">Questão <?= $n + 1 ?> de <?= count($gabarito) ?></p>
                <h3><?= e($g['enunciado']) ?></h3>
                <?php if ($g['marcada'] === null): ?>
                <p class="text-muted">Você não respondeu essa questão.</p> <!--questão em branco: nenhuma alternativa fica vermelha-->
                <?php endif; ?>

                <?php foreach ($g['alternativas'] as $a):
                    $marcou = ($g['marcada'] !== null && (int)$g['marcada'] === (int)$a['id']);
                    $correta = ((int)$a['correta'] === 1);
                    $classe = $correta ? ' correta' : ($marcou ? ' incorreta' : '');
                    $selo = '';
                    if ($correta && $marcou) { $selo = 'Sua resposta - correta'; }
                    elseif ($correta) { $selo = 'Resposta correta'; }
                    elseif ($marcou) { $selo = 'Sua resposta'; } //o selo escrito acompanha a cor: ninguém depende só dela
                ?>
                <div class="gabarito-item<?= $classe ?>"><?= e($a['texto']) ?><?php if ($selo !== ''): ?> <span class="gabarito-selo"><?= e($selo) ?></span><?php endif; ?></div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </section>
    </main>
    <script src="assets/js/api.js" defer></script>
    <script src="assets/js/cabecalho.js" defer></script>
</body>
</html>
