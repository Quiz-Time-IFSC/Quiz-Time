<?php
require_once __DIR__ . '/backend/seguranca.php';
require_once __DIR__ . '/backend/conexao.php';
exigir_papel('aluno'); //só aluno logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$iniciaisUsuario = iniciais($nomeUsuario);
$cursoUsuario = $_SESSION['usuario_curso'] ?? '';

//bloco do Vitor (copiado do guia, passo D2): lê o quiz do banco. quiz que não existe, não está publicado ou não é público dá 404
$idQuiz = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT q.*, d.nome AS disciplina, p.nome AS professor,
        (SELECT COUNT(*) FROM Questoes z WHERE z.id_Quiz = q.id) AS total_questoes,
        (SELECT COUNT(*) FROM Tentativas t WHERE t.id_Quiz = q.id AND t.status = 'finalizada') AS participantes
    FROM Quizzes q
    LEFT JOIN Disciplinas d ON d.id = q.id_Disciplina
    JOIN Clientes p ON p.id = q.id_Professor
    WHERE q.id = :id AND q.status = 'publicado' AND q.visibilidade = 'publico'");
$st->execute([':id' => $idQuiz]);
$quiz = $st->fetch();
if (!$quiz) { http_response_code(404); exit('Quiz não encontrado.'); }

//esse aluno já tem tentativa neste quiz? (uma tentativa só por aluno)
$st = $pdo->prepare('SELECT id, status FROM Tentativas WHERE id_Quiz = :q AND id_Cliente = :c');
$st->execute([':q' => $idQuiz, ':c' => $_SESSION['usuario_id']]);
$tentativa = $st->fetch();
$jaRespondido = $tentativa && $tentativa['status'] === 'finalizada';

//textos prontos para o HTML
$rotulosDificuldade = ['facil' => 'Fácil', 'medio' => 'Médio', 'dificil' => 'Difícil'];
$tempoTexto = $quiz['tempo_limite_segundos'] ? round($quiz['tempo_limite_segundos'] / 60) . ' min' : 'Sem limite';
$qtdQuestoes = (int)$quiz['total_questoes'];
$qtdParticipantes = (int)$quiz['participantes'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do quiz - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/quiz.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="app-header">
        <a href="dashboard.php" class="app-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </a>
        <form action="dashboard.php" method="get" role="search" class="app-busca-form"> <!--a busca leva ao dashboard (a leitura do termo entra no Bloco 3)-->
            <input type="search" name="busca" class="app-busca" placeholder="Buscar quizzes..." aria-label="Buscar quizzes">
        </form>
        <div class="app-header-direita">
            <span class="avatar-usuario" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span>
            <button type="button" id="btn-sair" class="btn btn-outline">Sair</button>
        </div>
    </header>
    
    <main class="quiz-detalhes">
        <a href="dashboard.php" class="link-voltar">&larr; Voltar para quizzes disponíveis</a>

        <p><span class="tag"><?= e($cursoUsuario) ?></span></p> <!--curso do aluno-->

        <div class="quiz-detalhes-tags">
            <span class="tag"><?= e($quiz['disciplina'] ?? '') ?></span>
            <span class="badge badge-<?= e($quiz['dificuldade']) ?>"><?= e($rotulosDificuldade[$quiz['dificuldade']] ?? '') ?></span>
        </div>

        <h1><?= e($quiz['titulo']) ?></h1>
        <p class="quiz-detalhes-descricao"><?= e($quiz['descricao'] ?? '') ?></p>

        <div class="quiz-meta">
            <div class="quiz-meta-item">
                <span class="text-muted">Questões</span>
                <strong><?= $qtdQuestoes ?> <?= $qtdQuestoes === 1 ? 'pergunta' : 'perguntas' ?></strong>
            </div>
            <div class="quiz-meta-item">
                <span class="text-muted">Tempo</span>
                <strong><?= e($tempoTexto) ?></strong>
            </div>
            <div class="quiz-meta-item">
                <span class="text-muted">Participação</span>
                <strong><?= $qtdParticipantes ?> <?= $qtdParticipantes === 1 ? 'aluno já respondeu' : 'alunos já responderam' ?></strong>
            </div>
        </div>

            <section class="quiz-acao">
            <?php if ($jaRespondido): ?>
            <!--aluno que já fez o quiz: o botão fica desabilitado e o motivo aparece em texto-->
            <button type="button" id="btn-iniciar-quiz" class="btn btn-primary" disabled aria-describedby="aviso-ja-respondido">Iniciar quiz</button>
            <a href="resultado.php?tentativa=<?= (int)$tentativa['id'] ?>" class="btn btn-outline">Ver meu resultado</a>
            <p id="aviso-ja-respondido" class="alert-security" role="note">Você já respondeu este quiz. Cada quiz tem apenas uma tentativa.</p>
            <?php else: ?>
                <form id="form-iniciar-quiz" method="post" action="iniciar-quiz.php"> <!--iniciar-quiz.php cria a tentativa e leva a responder.php?id=...-->
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id_quiz" value="<?= (int)$quiz['id'] ?>">
                    <button type="submit" id="btn-iniciar-quiz" class="btn btn-primary">Iniciar quiz</button>
                </form>
                <p class="alert-security">Atenção: você terá apenas uma tentativa. Sua pontuação entrará no ranking deste quiz.</p>
                <p id="erro-iniciar" class="alert-security" role="alert" hidden></p> <!--mensagem de erro ao iniciar: o JS preenche e mostra-->
            <?php endif; ?>
        </section>

        <section class="quiz-regras">
            <h2>Antes de começar</h2>
            <ul>
                <li>Você pode navegar livremente entre as questões antes de enviar.</li>
                <li>Se sair do quiz antes de enviar, seu progresso será perdido.</li>
                <li>Após o envio, suas respostas não poderão ser alteradas.</li>
                <li>Seu resultado será comparado aos demais alunos no ranking deste quiz.</li>
            </ul>
        </section>
    </main> 

<script src="assets/js/api.js" defer></script> <!--tabela de mensagens de erro e botão Sair-->
<script src="assets/js/cabecalho.js" defer></script>
<script src="assets/js/quiz-init.js" defer></script> <!--evita envio duplo ao iniciar e mostra o erro que veio na URL (?erro=...)-->

</body>
</html>