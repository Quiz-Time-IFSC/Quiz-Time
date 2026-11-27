<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--viewport: obrigatório para responsividad-->
    <title>Quizzes disponíveis - QuizTime IFSC</title>

    <link rel="stylesheet" href="assets/css/global.css"> <!--global.css: tokens e componentes compartilhados (.btn, .badge...)-->
    <link rel="stylesheet" href="assets/css/dashboard.css"> <!--dashboard.css: estilos específicos dessa tela-->
</head>
<body>
    <header class="app-header">
        <a href="dashboard.php" class="app-logo"> <!--o logo vira link para o dashboard-->
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </a>
        <input type="text" id="input-busca" placeholder="Buscar quizzes..." aria-label="Buscar quizzes">
        <div class="app-header-direita"> <!--grupo do canto direito-->
            <a href="ranking.php"><span aria-hidden="true">🏆</span> Ranking Geral</a> <!--o emoji é decorativo: o leitor de tela lê só o texto-->
            <span class="avatar-usuario" role="img" aria-label="Rafael Agra">RF</span> <!--iniciais; o aria-label dá o nome completo-->
        </div>
    </header>

    <div class="app-layout"> <!--duas colunas: menu lateral + conteúdo-->
        <nav class="app-sidebar" aria-label="Menu principal">
            <ul>
                <li><a href="dashboard.php" aria-current="page">Dashboard</a></li> <!--aria-current: marca a página atual-->
                <li><a href="#">Meus Quizzes</a></li> <!--ainda sem tela: destino a definir-->
                <li><a href="historico.php">Histórico</a></li>
                <li><a href="#">Perfil</a></li> <!--ainda sem tela: destino a definir-->
            </ul>
        </nav>

    <main class="dashboard-content">
        <span class="tag">Informática para Internet (CTII)</span> <!--curso do aluno logado-->
        <h1>Quizzes disponíveis</h1>
        <p class="text-muted">Escolha um quiz e teste seus conhecimentos</p>

        <!--barra de filtros (disciplina, dificuldade, botão de limpar)-->
        <div class="filtros-bar">
            <select id="select-disciplina" aria-label="Filtrar por Disciplina"> <!--gancho pro JS filtrar por disciplina-->
                <option value="">Disciplina</option>
                <option value="Lógica de Programação">Lógica de Programação</option>
                <option value="Programação Orientada a Objetos">Programação Orientada a Objetos</option>
                <option value="Desenvolvimento Web">Desenvolvimento Web</option>
                <option value="Banco de Dados">Banco de Dados</option>
                <option value="Segurança da Informação">Segurança da Informação</option>
                <option value="Projetos de Sistema">Projetos de Sistema</option>
            </select>

            <select id="select-dificuldade" aria-label="Filtrar por Dificuldade"> <!--gancho pro JS filtrar por dificuldade-->
                <option value="">Dificuldade</option>
                <option value="facil">Fácil</option>
                <option value="medio">Médio</option>
                <option value="dificil">Difícil</option>
            </select>

            <select id="select-ordenacao" aria-label="Ordenar quizzes">
                <option value="recentes">Ordenar: Mais recentes</option>
                <option value="avaliados">Ordenar: Melhor avaliados</option>
            </select>

            <button type="button" id="btn-limpar-filtros" class="btn btn-outline">Limpar filtros</button>
        </div>

        <div id="filtros-ativos" class="filtros-ativos" hidden></div> <!--o JS desenha aqui as pílulas dos filtros ativos-->

        <p id="contador-resultados" class="text-muted" aria-live="polite"></p> <!--JS escreve aqui quantos quizzes bateram no filtro-->

        <div id="container-quizzes"></div> <!--o JS desenha os cards de quiz aqui dentro-->
    </main>
    </div> <!--fecha .app-layout-->
    <script src="assets/js/quiz-filter.js" defer></script> <!--filtro e desenho dos cards-->
</body>
</html>