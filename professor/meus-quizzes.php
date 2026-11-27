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
    <header class="app-header">
        <a href="meus-quizzes.php" class="app-logo"> <!--o logo leva para a tela inicial do professor-->
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </a>
        <span class="tag">Instrutor</span>
        <div class="app-header-direita">
            <span class="app-usuario-nome">Prof. Marcos André</span>
            <span class="avatar-usuario avatar-escuro" role="img" aria-label="Prof. Marcos André">MA</span> <!--duas classes: o círculo do global + a cor escura-->
        </div>
    </header>

    <div class="app-layout">
        <nav class="app-sidebar" aria-label="Menu do instrutor">
            <ul>
                <li><a href="#">Dashboard</a></li> <!--ainda sem tela: destino a definir-->
                <li><a href="meus-quizzes.php" aria-current="page">Meus Quizzes</a></li>
                <li><a href="#">Alunos</a></li> <!--ainda sem tela: destino a definir-->
                <li><a href="#">Perfil</a></li> <!--ainda sem tela: destino a definir-->
            </ul>
        </nav>

    <main class="professor-content">
        <h1>Meus quizzes</h1>
        <p>Gerencie os quizzes que você criou, organizados por curso.</p>

        <!--link com aparência de botão: leva ao wizard de criação (criar-quiz.php esta na mesma pasta professor/)-->
        <a href="criar-quiz.php" class="btn btn-primary btn-criar">+ Criar novo quiz</a>

        <!--filtro por curso: cada botão guarda o nome do curso em data-curso, para o JS ler depois-->
        <nav class="filtros-cursos" aria-label="Filtrar quizzes por curso">
            <button type="button" class="aba-curso ativo" data-curso="todos" aria-pressed="true">Todos os cursos</button>
            <button type="button" class="aba-curso" data-curso="ADS" aria-pressed="false">ADS</button>
            <button type="button" class="aba-curso" data-curso="Ciência da Computação" aria-pressed="false">Ciência da Computação</button>
            <button type="button" class="aba-curso" data-curso="Informática para Internet" aria-pressed="false">Informática para Internet</button>
            <button type="button" class="aba-curso" data-curso="Gestão da TI" aria-pressed="false">Gestão da TI</button>
        </nav>

        <!--aviso quando nenhum grupo aparece. aria-live faz o leitor de tela anunciar a mudança-->
        <p id="mensagem-vazia" class="mensagem-vazia" aria-live="polite"></p>
        <!--grupo de um curso: data-curso igual ao das abas, para o JS saber qual grupo mostrar ou esconder-->
        <section class="grupo-curso" data-curso="ADS">
            <h2>Análise e Desenvolvimento de Sistemas (ADS) <span class="grupo-contagem">2 quizzes</span></h2>

            <article class="quiz-item">
                <h3><span class="quiz-sigla">LP</span> Lógica de Programação - Estruturas Condicionais e Laços</h3>
                <p class="quiz-meta">10 perguntas - 27 alunos responderam - público</p>
                <div class="quiz-acoes">
                    <span class="badge badge-publicado">Publicado</span>
                    <button type="button" class="btn btn-outline" disabled aria-describedby="bloqueado-1">Editar</button> <!--desabilitado: o quiz já tem respostas. o aria-describedby liga o botão ao texto de explicação logo abaixo-->
                    <a href="#" class="btn btn-outline">Ver resultados</a>
                    <button type="button" class="btn btn-danger btn-desativar">Desativar</button> <!--desativar tira o quiz da vista dos alunos, sem apagar o histórico deles-->
                </div>
                <p id="bloqueado-1" class="quiz-bloqueado">Edição bloqueada: este quiz já tem respostas de alunos.</p> <!--visível para todos, porque um botão desabilitado não recebe foco e o leitor de tela poderia não ler a explicação-->
                <div class="quiz-confirmar oculto" role="alert"> <!--escondido por padrão (oculto). o JS mostra quando o professor clica em desativar. role="alert" faz o leitor de tela anunciar a pergunta quando ela aparece-->
                    <p>Desativar este quiz? Ele deixa de aparecer para os alunos, mas o histórico deles continua.</p>
                    <button type="button" class="btn btn-danger btn-confirmar">Sim, desativar</button>
                    <button type="button" class="btn btn-outline btn-cancelar">Cancelar</button>
                </div>
            </article>

            <article class="quiz-item">
                <h3><span class="quiz-sigla">BD</span> Banco de Dados - Modelagem Relacional</h3>
                <p class="quiz-meta">6 perguntas cadastradas - ainda não publicado</p>
                <div class="quiz-acoes">
                    <span class="badge badge-rascunho">Rascunho</span>
                    <a href="criar-quiz.php" class="btn btn-outline">Continuar editando</a>
                    <button type="button" class="btn btn-danger btn-desativar">Desativar</button>
                </div>
                <div class="quiz-confirmar oculto" role="alert"> <!--escondido por padrão (oculto). o JS mostra quando o professor clica em Desativar. role="alert" faz o leitor de tela anunciar a pergunta quando ela aparece-->
                    <p>Desativar este quiz? Ele deixa de aparecer para os alunos, mas o histórico deles continua.</p>
                    <button type="button" class="btn btn-danger btn-confirmar">Sim, desativar</button>
                    <button type="button" class="btn btn-outline btn-cancelar">Cancelar</button>
                </div>
            </article>
        </section>
        <section class="grupo-curso" data-curso="Informática para Internet">
            <h2>Informática para Internet (CTII) <span class="grupo-contagem">1 quiz</span></h2>

            <article class="quiz-item">
                <h3><span class="quiz-sigla">DW</span> Desenvolvimento Web - HTML, CSS e Requisições HTTP</h3>
                <p class="quiz-meta">12 perguntas - 22 alunos responderam - público</p>
                <div class="quiz-acoes">
                    <span class="badge badge-publicado">Publicado</span>
                    <button type="button" class="btn btn-outline" disabled aria-describedby="bloqueado-2">Editar</button>
                    <a href="#" class="btn btn-outline">Ver resultados</a>
                    <button type="button" class="btn btn-danger btn-desativar">Desativar</button>
                </div>
                <p id="bloqueado-2" class="quiz-bloqueado">Edição bloqueada: este quiz já tem respostas de alunos.</p>
                <div class="quiz-confirmar oculto" role="alert"> <!--escondido por padrão (oculto). o JS mostra quando o professor clica em Desativar. role="alert" faz o leitor de tela anunciar a pergunta quando ela aparece-->
                    <p>Desativar este quiz? Ele deixa de aparecer para os alunos, mas o histórico deles continua.</p>
                    <button type="button" class="btn btn-danger btn-confirmar">Sim, desativar</button>
                    <button type="button" class="btn btn-outline btn-cancelar">Cancelar</button>
                </div>
            </article>
        </section>

        <section class="grupo-curso" data-curso="Ciência da Computação">
            <h2>Ciência da Computação <span class="grupo-contagem">1 quiz</span></h2>

            <article class="quiz-item">
                <h3><span class="quiz-sigla">LP</span> Lógica de Programação - Algoritmos e Complexidade</h3>
                <p class="quiz-meta">9 perguntas - 18 alunos responderam - privado</p>
                <div class="quiz-acoes">
                    <span class="badge badge-publicado">Publicado</span>
                    <button type="button" class="btn btn-outline" disabled aria-describedby="bloqueado-3">Editar</button>
                    <a href="#" class="btn btn-outline">Ver resultados</a>
                    <button type="button" class="btn btn-danger btn-desativar">Desativar</button>
                </div>
                <p id="bloqueado-3" class="quiz-bloqueado">Edição bloqueada: este quiz já tem respostas de alunos.</p>
                <div class="quiz-confirmar oculto" role="alert"> <!--escondido por padrão (oculto). o JS mostra quando o professor clica em Desativar. role="alert" faz o leitor de tela anunciar a pergunta quando ela aparece-->
                    <p>Desativar este quiz? Ele deixa de aparecer para os alunos, mas o histórico deles continua.</p>
                    <button type="button" class="btn btn-danger btn-confirmar">Sim, desativar</button>
                    <button type="button" class="btn btn-outline btn-cancelar">Cancelar</button>
                </div>
            </article>
        </section>
    </main>
    </div>
    <script src="../assets/js/professor-actions.js" defer></script> <!--../ por causa da pasta professor/; defer espera o HtML carregar antes de rodar-->
</body>
</html>