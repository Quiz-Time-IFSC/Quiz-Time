<?php
require_once __DIR__ . '/backend/seguranca.php';
require_once __DIR__ . '/backend/conexao.php';
exigir_papel('aluno'); //só aluno logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$iniciaisUsuario = iniciais($nomeUsuario);
$cursoUsuario = $_SESSION['usuario_curso'] ?? '';

//bloco do Vitor (guia, passo D5): o ranking é POR QUIZ (?quiz=ID) e só abre para quem já finalizou esse quiz
$idQuiz = (int)($_GET['quiz'] ?? 0);
$eu = (int)$_SESSION['usuario_id'];

$st = $pdo->prepare("SELECT id FROM Tentativas WHERE id_Quiz = :q AND id_Cliente = :c AND status = 'finalizada'");
$st->execute([':q' => $idQuiz, ':c' => $eu]);
$minhaTentativa = $st->fetchColumn();
if (!$minhaTentativa) { http_response_code(403); exit('Acesso negado.'); }

$st = $pdo->prepare('SELECT titulo FROM Quizzes WHERE id = :q');
$st->execute([':q' => $idQuiz]);
$tituloQuiz = (string)$st->fetchColumn();

//RANK() dá a mesma posição a quem empata (desempate pelo menor tempo gasto)
$sr = $pdo->prepare("SELECT * FROM (
        SELECT RANK() OVER (ORDER BY t.percentual DESC, TIMESTAMPDIFF(SECOND, t.data_inicio, t.data_fim) ASC) AS posicao,
               c.id AS id_cliente, c.nome, t.acertos, t.percentual
        FROM Tentativas t JOIN Clientes c ON c.id = t.id_Cliente
        WHERE t.id_Quiz = :q AND t.status = 'finalizada'
    ) r ORDER BY posicao, nome");
$sr->execute([':q' => $idQuiz]);
$todos = $sr->fetchAll();

$participantes = count($todos);
$minha = null;
foreach ($todos as $linha) { if ((int)$linha['id_cliente'] === $eu) { $minha = $linha; } }
$top = array_slice($todos, 0, 10);
$euNoTop = false;
foreach ($top as $linha) { if ((int)$linha['id_cliente'] === $eu) { $euNoTop = true; } }

$totalTurma = (int)$pdo->query("SELECT COUNT(*) FROM Clientes WHERE tipo = 'aluno' AND ativo = 1")->fetchColumn();
$medalhas = [1 => 'medalha-ouro', 2 => 'medalha-prata', 3 => 'medalha-bronze'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/ranking.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="runner-header"> <!--cabeçalho compartilhado (regras no global.css)-->
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
        <div class="runner-header-direita">
            <span class="avatar-usuario" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span>
            <button type="button" id="btn-sair" class="btn btn-outline">Sair</button>
        </div>
    </header>

    <main class="ranking"> <!--coluna central que guarda todo o conteúdo da tela-->
         <a class="ranking-voltar" href="resultado.php?tentativa=<?= (int)$minhaTentativa ?>">&larr; Voltar para o resultado</a> <!--volta para o resultado deste aluno neste quiz-->
         <p class="selo-curso"><?= e($cursoUsuario) ?></p> <!--curso, em destaque escuro-->
         <h1>Ranking &mdash; <?= e($tituloQuiz) ?></h1>
         <p class="text-muted">Classificação geral dos alunos que já responderam este quiz</p> <!--legenda-->

         <section class="ranking-destaque" aria-label="Sua posição no ranking"> <!--faixa azul com a posição do aluno logado-->
            <span class="ranking-destaque-pos"><?= (int)$minha['posicao'] ?>º</span>
            <span class="avatar avatar-voce" aria-hidden="true"><?= e(iniciais($minha['nome'])) ?></span> <!--decorativo: o leitor de tela ignora-->
            <span class="ranking-destaque-nome"><?= e(nome_curto($minha['nome'])) ?> <span class="tag">Você</span></span>
            <span class="ranking-destaque-acertos"><?= (int)$minha['acertos'] ?> <?= (int)$minha['acertos'] === 1 ? 'acerto' : 'acertos' ?></span>
            <strong class="ranking-destaque-pct"><?= (int)round($minha['percentual']) ?>%</strong>
        </section>

        <p class="text-muted ranking-resumo"><?= (int)$minha['posicao'] ?>ª posição entre <?= $participantes ?> <?= $participantes === 1 ? 'participante' : 'participantes' ?>. A turma tem <?= $totalTurma ?> <?= $totalTurma === 1 ? 'aluno' : 'alunos' ?>.</p>

        <table class="ranking-tabela" aria-label="Classificação dos alunos"> <!--o aluno só vê o nome abreviado dos colegas (nome_curto)-->
            <tr>
                <th scope="col">Pos.</th>
                <th scope="col">Aluno</th>
                <th scope="col" class="col-num">Acertos</th>
                <th scope="col" class="col-num">%</th>
            </tr>
            <?php foreach ($top as $linha): $souEu = ((int)$linha['id_cliente'] === $eu); $pos = (int)$linha['posicao']; ?>
            <tr<?= $souEu ? ' class="linha-voce"' : '' ?>>
                <td><?php if (isset($medalhas[$pos])): ?><span class="medalha <?= $medalhas[$pos] ?>"><?= $pos ?>º</span><?php else: ?><?= $pos ?>º<?php endif; ?></td>
                <td><span class="avatar<?= $souEu ? ' avatar-voce' : '' ?>" aria-hidden="true"><?= e(iniciais($linha['nome'])) ?></span><?= e(nome_curto($linha['nome'])) ?><?php if ($souEu): ?> <span class="tag">Você</span><?php endif; ?></td>
                <td class="col-num"><?= (int)$linha['acertos'] ?></td>
                <td class="col-num"><?= (int)round($linha['percentual']) ?>%</td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$euNoTop): ?>
            <tr class="linha-separador" aria-hidden="true"> <!--existem posições entre o 10º e o aluno-->
                <td colspan="4">&hellip;</td>
            </tr>
            <tr class="linha-voce">
                <td><?= (int)$minha['posicao'] ?>º</td>
                <td><span class="avatar avatar-voce" aria-hidden="true"><?= e(iniciais($minha['nome'])) ?></span><?= e(nome_curto($minha['nome'])) ?> <span class="tag">Você</span></td>
                <td class="col-num"><?= (int)$minha['acertos'] ?></td>
                <td class="col-num"><?= (int)round($minha['percentual']) ?>%</td>
            </tr>
            <?php endif; ?>
        </table>
    </main>
    <script src="assets/js/api.js" defer></script>
    <script src="assets/js/cabecalho.js" defer></script>
</body>
</html>