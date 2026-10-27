<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking - QuizTime IFSC</title>

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/ranking.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="runner-header"> <!--cabeçalho compartilhado (regras no global.css)-->
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
    </header>

    <main class="ranking"> <!--coluna central que guarda todo o conteúdo da tela-->
         <a class="ranking-voltar" href="resultado.php">&larr; Voltar para o resultado</a> <!--volta para a tela anterior-->
         <p class="selo-curso">Informática para Internet (CTII)</p> <!--curso, em destaque escuro-->
         <h1>Ranking &mdash; Estruturas Condicionais e Laços</h1> <!--título com o nome do quiz. vai vir do backend -->
         <p class="text-muted">Classificação geral dos alunos que já responderam este quiz</p> <!--legenda-->
    </main>
</body>
</html>