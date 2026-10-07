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
    <header class="dashboard-header">
        <span class="app-logo-mark">Q</span> <!--selo azul com a letra Q-->
        <span class="app-logo-text">QuizTime IFSC</span>
        <input type="text" id="input-busca" placeholder="Buscar quizzes..." aria-label="Buscar quizzes"> 
    </header>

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

            <button type="button" id="btn-limpar-filtros" class="btn btn-outline">Limpar filtros</button>
        </div>

        <p id="contador-resultados" class="text-muted" aria-live="polite"></p> <!--JS escreve aqui quantos quizzes bateram no filtro-->

        <div id="container-quizzes"></div> <!--o JS desenha os cards de quiz aqui dentro-->
    </main>
    <script src="assets/js/quiz-filter.js" defer></script> <!--filtro e desenho dos cards-->
</body>
</html>