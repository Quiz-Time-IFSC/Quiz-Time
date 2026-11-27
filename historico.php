<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico - QuizTime IFSC</title>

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
            <a href="ranking.php"><span aria-hidden="true">🏆</span> Ranking Geral</a>
            <span class="avatar-usuario" role="img" aria-label="Rafael Agra">RF</span>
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
        <p class="selo-curso">Informática para Internet (CTII)</p> <!--curso, em destaque escuro-->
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
                <tr class="linha-quiz" data-ordem="1" data-percentual="80">
                    <td class="quiz-nome"><a href="resultado.php?id=501">Estruturas Condicionais e Laços</a></td>
                    <td><span class="tag">Lógica de Programação</span></td>
                    <td class="col-num">8/10</td>
                    <td class="col-num pct-alto">80%</td> <!--pct-alto: 70% ou mais, verde-->
                    <td class="col-num posicao">12º de 27</td>
                </tr>
                <tr class="linha-quiz" data-ordem="2" data-percentual="88">
                    <td class="quiz-nome"><a href="resultado.php?id=502">Classes, Objetos e Herança</a></td>
                    <td><span class="tag">Programação Orientada a Objetos</span></td>
                    <td class="col-num">7/8</td>
                    <td class="col-num pct-alto">88%</td>
                    <td class="col-num posicao">5º de 24</td>
                </tr>
                <tr class="linha-quiz" data-ordem="3" data-percentual="90">
                   <td class="quiz-nome"><a href="resultado.php?id=503">Modelagem Relacional</a></td>
                   <td><span class="tag">Banco de Dados</span></td>
                   <td class="col-num">9/10</td>
                   <td class="col-num pct-alto">90%</td>
                   <td class="col-num posicao">3º de 29</td>
                </tr>
                <tr class="linha-quiz" data-ordem="4" data-percentual="56">
                    <td class="quiz-nome"><a href="resultado.php?id=504">Criptografia e Boas Práticas</a></td>
                    <td><span class="tag">Segurança da Informação</span></td>
                    <td class="col-num">5/9</td>
                    <td class="col-num pct-medio">56%</td> <!--pct-medio: de 50 a 69%, laranja-->
                    <td class="col-num posicao">19º de 26</td>
                </tr>
                <tr class="linha-quiz" data-ordem="5" data-percentual="40">
                    <td class="quiz-nome"><a href="resultado.php?id=505">Levantamento de Requisitos</a></td>
                    <td><span class="tag">Projetos de Sistema</span></td>
                    <td class="col-num">6/15</td>
                    <td class="col-num pct-baixo">40%</td> <!--pct-baixo: abaixo de 50%, vermelho-->
                    <td class="col-num posicao">18º de 20</td>
                </tr>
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
    <script src="assets/js/historico-actions.js" defer></script>
</body>
</html>