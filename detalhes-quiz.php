<?php 
//temporário: no backend, isso vira uma consulta ao banco (esse aluno já tem tentativa nesse quiz?)
$jaRespondido = false; //troque para true para ver a tela do aluno que ja fez o quiz
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do quiz - QuizTime IFSC</title>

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
            <a href="ranking.php"><span aria-hidden="true">🏆</span> Ranking Geral</a>
            <span class="avatar-usuario" role="img" aria-label="Rafael Agra">RF</span>
        </div>
    </header>
    
    <main class="quiz-detalhes">
        <a href="dashboard.php" class="link-voltar">&larr; Voltar para quizzes disponíveis</a>

        <p><span class="tag"> Informática para Internet (CTII)</span></p> <!--curso do aluno-->

        <div class="quiz-detalhes-tags">
            <span class="tag"> Lógica de Programação</span>
            <span class="badge badge-medio">Médio</span>
        </div>

        <h1>Estruturas condicionais e laços</h1> <!--por enquanto fixo. depois o PHP preenche conforme o ?id= da URL -->
        <p class="quiz-detalhes-descricao">Este quiz avalia sua compreensão sobre estruturas condicionais (if/else, switch) e estruturas de repetição (for, while, do-while).</p>

        <div class="quiz-meta">
            <div class="quiz-meta-item">
                <span class="text-muted">Questões</span>
                <strong> 10 perguntas</strong>
            </div>
            <div class="quiz-meta-item">
                <span class="text-muted">Tempo</span>
                <strong>Sem limite</strong>
            </div>
            <div class="quiz-meta-item">
                <span class="text-muted">Participação</span>
                <strong>27 alunos já responderam</strong>
            </div>
        </div>

            <section class="quiz-acao">
            <?php if ($jaRespondido): ?>
            <!--aluno que já fez o quiz: o botão fica desabilitado e o motivo aparece em texto-->
            <button type="button" id="btn-iniciar-quiz" class="btn btn-primary" disabled aria-describedby="aviso-ja-respondido">Iniciar quiz</button>
            <a href="resultado.php?id=501" class="btn btn-outline">Ver meu resultado</a> <!--501 fixo por enquanto: é o id da tentativa dele-->
            <p id="aviso-ja-respondido" class="alert-security" role="note">Você já respondeu este quiz. Cada quiz tem apenas uma tentativa.</p>
            <?php else: ?>
                <form id="form-iniciar-quiz" method="post" action="responder.php">
                    <input type="hidden" name="csrf_token" value=""> <!--token CSRF: o backend preenche-->
                    <input type="hidden" name="id_quiz" value="12"> <!--fixo por enquanto. o PHP preenche conforme o ?id= da URL-->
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

<script src="assets/js/quiz-init.js" defer></script> <!--evita envio duplo ao iniciar-->

</body>
</html>