<?php
require_once __DIR__ . '/../backend/seguranca.php';
require_once __DIR__ . '/../backend/conexao.php';
exigir_papel('professor', '../'); //só professor logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$iniciaisUsuario = iniciais($nomeUsuario);

//bloco do Vitor (guia, passo E5): só abre o quiz que é DESTE professor (quiz de outro professor dá 404)
$idQuiz = (int)($_GET['quiz'] ?? 0);
$st = $pdo->prepare('SELECT id, titulo FROM Quizzes WHERE id = :q AND id_Professor = :p');
$st->execute([':q' => $idQuiz, ':p' => $_SESSION['usuario_id']]);
$quiz = $st->fetch();
if (!$quiz) { http_response_code(404); exit('Quiz não encontrado.'); }

//quem respondeu
$sr = $pdo->prepare("SELECT c.nome, c.curso, t.acertos, t.total, t.percentual, t.data_fim, t.tempo_esgotado
    FROM Tentativas t JOIN Clientes c ON c.id = t.id_Cliente
    WHERE t.id_Quiz = :q AND t.status = 'finalizada' ORDER BY t.percentual DESC, c.nome");
$sr->execute([':q' => $idQuiz]);
$respondentes = $sr->fetchAll();

//resumo
$n = count($respondentes);
$media = $n ? round(array_sum(array_column($respondentes, 'percentual')) / $n, 1) : 0;

//questões mais erradas: quantas respostas foram dadas e quantas estavam erradas
$se = $pdo->prepare("SELECT z.ordem, z.enunciado, COUNT(*) AS respondidas, SUM(r.correta = 0) AS erradas
    FROM Respostas r JOIN Questoes z ON z.id = r.id_Questao JOIN Tentativas t ON t.id = r.id_Tentativa
    WHERE z.id_Quiz = :q AND t.status = 'finalizada'
    GROUP BY z.id, z.ordem, z.enunciado ORDER BY erradas DESC, z.ordem");
$se->execute([':q' => $idQuiz]);
$maisErradas = $se->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados do quiz - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <!--caminho com ../ porque este arquivo está dentro da pasta professor/-->
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/professor.css">
    <link rel="stylesheet" href="../assets/css/resultados.css"> <!--estilos específicos desta tela-->
</head>
<body>
    <header class="app-header">
        <a href="meus-quizzes.php" class="app-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </a>
        <span class="tag">Instrutor</span>
        <div class="app-header-direita">
            <span class="app-usuario-nome"><?= e($nomeUsuario) ?></span>
            <span class="avatar-usuario avatar-escuro" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span>
            <button type="button" id="btn-sair" class="btn btn-outline">Sair</button>
        </div>
    </header>

    <main class="professor-content resultados">
        <a href="meus-quizzes.php" class="resultados-voltar">&larr; Voltar para Meus quizzes</a>
        <h1>Resultados: <?= e($quiz['titulo']) ?></h1>
        <p class="text-muted"><?= $n ?> <?= $n === 1 ? 'respondente' : 'respondentes' ?><?php if ($n > 0): ?>, média de <?= e(str_replace('.', ',', (string)$media)) ?>%<?php endif; ?></p>

        <a href="exportar-pdf.php?quiz=<?= (int)$quiz['id'] ?>" class="btn btn-primary">Exportar PDF</a> <!--professor/exportar-pdf.php gera o relatório com a biblioteca TCPDF-->

        <?php if ($n === 0): ?>
        <p class="resultados-vazio">Nenhum aluno respondeu este quiz ainda.</p>
        <?php else: ?>
        <h2>Quem respondeu</h2>
        <div class="resultados-tabela-area" role="region" aria-label="Tabela dos alunos que responderam" tabindex="0">
            <table class="resultados-tabela">
                <tr>
                    <th scope="col">Aluno</th>
                    <th scope="col">Curso</th>
                    <th scope="col" class="col-num">Acertos</th>
                    <th scope="col" class="col-num">%</th>
                    <th scope="col">Data</th>
                </tr>
                <?php foreach ($respondentes as $r): ?>
                <tr>
                    <td><?= e($r['nome']) ?></td>
                    <td><?= e($r['curso'] ?? '') ?></td>
                    <td class="col-num"><?= (int)$r['acertos'] ?>/<?= (int)$r['total'] ?></td>
                    <td class="col-num"><?= (int)round($r['percentual']) ?>%</td>
                    <td><?= e(date('d/m/Y H:i', strtotime($r['data_fim']))) ?><?php if ($r['tempo_esgotado']): ?> <span class="resultados-selo">tempo esgotado</span><?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <h2>Questões mais erradas</h2>
        <ol class="resultados-erradas">
            <?php foreach ($maisErradas as $q): $pctErro = $q['respondidas'] > 0 ? (int)round(100 * $q['erradas'] / $q['respondidas']) : 0; ?>
            <li><span class="resultados-erro-pct"><?= $pctErro ?>% erraram</span> <?= e($q['enunciado']) ?></li>
            <?php endforeach; ?>
        </ol>
        <?php endif; ?>
    </main>
    <script src="../assets/js/api.js" defer></script>
    <script src="../assets/js/cabecalho.js" defer></script>
</body>
</html>
