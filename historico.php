<?php
require_once __DIR__ . '/backend/seguranca.php';
require_once __DIR__ . '/backend/conexao.php';
exigir_papel('aluno'); //só aluno logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? ''; //nome completo (vai no aria-label do avatar)
$iniciaisUsuario = iniciais($nomeUsuario);
$cursoUsuario = $_SESSION['usuario_curso'] ?? '';

//bloco do Vitor (guia, passo D5): só as tentativas FINALIZADAS deste aluno, da mais recente para a mais antiga
$sh = $pdo->prepare("SELECT t.id, t.acertos, t.total, t.percentual, t.data_fim, q.titulo, d.nome AS disciplina,
        (SELECT COUNT(*) + 1 FROM Tentativas t2 WHERE t2.id_Quiz = t.id_Quiz AND t2.status = 'finalizada' AND t2.percentual > t.percentual) AS posicao,
        (SELECT COUNT(*) FROM Tentativas t3 WHERE t3.id_Quiz = t.id_Quiz AND t3.status = 'finalizada') AS participantes
    FROM Tentativas t JOIN Quizzes q ON q.id = t.id_Quiz LEFT JOIN Disciplinas d ON d.id = q.id_Disciplina
    WHERE t.id_Cliente = :c AND t.status = 'finalizada'
    ORDER BY t.data_fim DESC");
$sh->execute([':c' => $_SESSION['usuario_id']]);
$historico = $sh->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/historico.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="app-header">
        <a href="dashboard.php" class="app-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </a>
        <form action="dashboard.php" method="get" role="search" class="app-busca-form">
            <input type="search" name="busca" class="app-busca" placeholder="Buscar quizzes..." aria-label="Buscar quizzes">
        </form>
        <div class="app-header-direita">
            <span class="avatar-usuario" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span>
            <button type="button" id="btn-sair" class="btn btn-outline">Sair</button> <!--encerra a sessão no servidor (cabecalho.js)-->
        </div>
    </header>

    <div class="app-layout">
        <nav class="app-sidebar" aria-label="Menu principal">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="#">Meus Quizzes</a></li>
                <li><a href="historico.php" aria-current="page">Histórico</a></li> <!--aqui a página atual é o histórico-->
                <li><a href="#">Perfil</a></li>
            </ul>
        </nav>

    <main class="historico"> <!--coluna central que guarda todo o conteúdo da tela-->
        <a class="historico-voltar" href="dashboard.php">&larr; Voltar para quizzes disponíveis</a> <!--volta para a lista de quizzes-->
        <p class="selo-curso"><?= e($cursoUsuario) ?></p> <!--curso, em destaque escuro-->
        <h1>Meu histórico de quizzes</h1>
        <p class="text-muted">Resultados definitivos de todos os quizzes respondidos</p> <!--legenda-->

        <div class="historico-filtros"> <!--barra com a busca e a ordenação-->
            <input type="text" id="input-busca" placeholder="Buscar quiz..." aria-label="Buscar quiz no histórico"> <!--campo de busca. o aria-label dá um nome para o leitor de tela-->
            <select id="select-ordenacao" aria-label="Ordenar histórico"> <!--gancho pro JS ordenar a tabela-->
                <option value="recentes">Ordenar: Mais recentes</option>
                <option value="percentual">Ordenar: Maior percentual</option>
                <option value="nome">Ordenar: Nome do quiz (A-Z)</option>
            </select>
        </div>
        <div class="historico-tabela-area" role="region" aria-label="Tabela com o histórico de quizzes" tabindex="0"> <!--caixa da tabela. em tela estreita é ela que rola para o lado, não a página. tabindex permite rolar com o teclado-->
            <table class="historico-tabela">
                <tr> <!--linha de títulos-->
                    <th scope="col">Quiz</th>
                    <th scope="col">Disciplina</th>
                    <th scope="col" class="col-num">Acertos</th>
                    <th scope="col" class="col-num">%</th>
                    <th scope="col" class="col-num">Posição no ranking</th>
                </tr>
                <?php foreach ($historico as $n => $h):
                    $pct = (int)round($h['percentual']);
                    $classePct = $pct >= 70 ? 'pct-alto' : ($pct >= 50 ? 'pct-medio' : 'pct-baixo'); //verde, laranja, vermelho
                ?>
                <tr class="linha-quiz" data-ordem="<?= $n + 1 ?>" data-percentual="<?= $pct ?>"> <!--data-ordem: 1 é a mais recente (o historico-actions.js lê estes dois atributos)-->
                    <td class="quiz-nome"><a href="resultado.php?tentativa=<?= (int)$h['id'] ?>"><?= e($h['titulo']) ?></a></td>
                    <td><span class="tag"><?= e($h['disciplina'] ?? '') ?></span></td>
                    <td class="col-num"><?= (int)$h['acertos'] ?>/<?= (int)$h['total'] ?></td>
                    <td class="col-num <?= $classePct ?>"><?= $pct ?>%</td>
                    <td class="col-num posicao"><?= (int)$h['posicao'] ?>º de <?= (int)$h['participantes'] ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        <p id="mensagem-sem-resultado" class="mensagem-sem-resultado" aria-live="polite"></p> <!--o JS escreve aqui quando a busca não acha nenhum quiz. aria-live faz o leitor de tela avisar a mudança-->

        <section class="historico-vazio" hidden> <!--aparece no lugar da tabela quando o aluno ainda não respondeu nenhum quiz. depois o PHP escolhe qual dos dois mostrar-->
            <h2>Você ainda não respondeu nenhum quiz</h2>
            <p class="text-muted">Quando você finalizar um quiz, o resultado aparece aqui.</p>
            <a class="btn btn-primary" href="dashboard.php">Ver quizzes disponíveis</a> <!--leva para a lista de quizzes-->
        </section>  
    </main>
    </div> <!--fecha .app-layout-->
    <script src="assets/js/api.js" defer></script>
    <script src="assets/js/cabecalho.js" defer></script>
    <script src="assets/js/historico-actions.js" defer></script>
</body>
</html>