<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Quizzes | QuizTime IFSC</title>

<!--caminho com.../ porque esse arquivo esta dentro da pasta professor/-->
<link rel="stylesheet" href="../assets/css/global.css">
<link rel="stylesheet" href="../assets/css/professor.css">
</head>
<body>
     <header class="professor-header">
        <span class="app-logo-mark">Q</span> <!--selo azul, igual ao do aluno-->
        <span class="app-logo-text">QuizTime IFSC</span>
        <span class="tag">Instrutor</span> <!--selo que identifica o perfil, como no protótipo-->
        <span class="professor-usuario">Prof. Marcos André</span> <!--nome fixo por enquanto. o PHP vai preencher depois com a sessão-->
    </header>

    <main class="professor-content">
        <h1>Meus quizzes</h1>
        <p>Gerencie os quizzes que você criou, organizados por curso.</p>

        <!--link com aparência de botão: leva ao wizard de criação (criar-quiz.php esta na mesma pasta professor/)-->
        <a href="criar-quiz.php" class="btn btn-primary">+ Criar novo quiz</a>

        <!--filtro por curso: cada botão guarda o nome do curso em data-curso, para o JS ler depois-->
        <nav class="filtros-cursos" aria-label="Filtrar quizzes por curso">
            <button type="button" class="aba-curso ativo" data-curso="todos">Todos os cursos</button>
            <button type="button" class="aba-curso" data-curso="ADS">ADS</button>
            <button type="button" class="aba-curso" data-curso="Ciência da Computação">Ciência da Computação</button>
            <button type="button" class="aba-curso" data-curso="Informática para Internet">Informática para Internet</button>
            <button type="button" class="aba-curso" data-curso="Gestão da TI">Gestão da TI</button>
        </nav>
    </main>
</body>
</html>