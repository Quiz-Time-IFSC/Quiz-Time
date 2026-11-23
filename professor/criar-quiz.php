<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar quiz - QuizTime IFSC</title>

    <link rel="stylesheet" href="../assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="../assets/css/professor.css"> <!--cabeçalho do professor (o mesmo do Meus quizzes)-->
    <link rel="stylesheet" href="../assets/css/wizard.css"> <!--estilos específicos do assistente de criação-->
</head>
<body>
    <header class="professor-header">
        <span class="app-logo-mark">Q</span> <!--selo azul, igual ao do aluno-->
        <span class="app-logo-text">QuizTime IFSC</span>
        <span class="tag">Instrutor</span> <!--selo que identifica o perfil, como no protótipo-->
        <span class="professor-usuario">Prof. Marcos André</span> <!--nome fixo por enquanto. o PHP vai preencher depois com a sessão-->
    </header>

    <main class="professor-content wizard">
        <a href="meus-quizzes.php" class="wizard-cancelar">&larr; Cancelar criação</a>

        <!--indicador de etapas: lista ordenada, a etapa atual leva aria-current-->
        <ol class="wizard-etapas" aria-label="Etapas da criação do quiz">
            <li class="etapa-item etapa-atual" aria-current="step"><span class="etapa-numero">1</span> Curso e disciplina</li>
            <li class="etapa-item"><span class="etapa-numero">2</span> Informações</li>
            <li class="etapa-item"><span class="etapa-numero">3</span> Perguntas</li>
        </ol>

        <!--ETAPA 1: curso e disciplina-->
        <section id="wizard-step-1" class="wizard-etapa">
            <h1>Criar novo quiz</h1>
            <p class="text-muted">Selecione o curso e a disciplina para os quais este quiz será criado.</p>

            <fieldset class="campo-grupo">
                <legend>Selecione o curso</legend>
                <label class="opcao-card"><input type="radio" name="curso" value="ADS"> Análise e Desenvolvimento de Sistemas (ADS)</label>
                <label class="opcao-card"><input type="radio" name="curso" value="Ciência da Computação"> Ciência da Computação</label>
                <label class="opcao-card"><input type="radio" name="curso" value="Informática para Internet"> Informática para Internet (CTII)</label>
                <label class="opcao-card"><input type="radio" name="curso" value="Gestão da TI"> Gestão da Tecnologia da Informação</label>
            </fieldset>

            <!--disciplinas do curso escolhido: o JS preenche a lista e mostra este grupo-->
            <fieldset id="grupo-disciplina" class="campo-grupo" hidden>
                <legend id="legenda-disciplina">Selecione a disciplina</legend>
                <div id="lista-disciplinas"></div>
            </fieldset>

            <p id="erro-etapa-1" class="wizard-erro" role="alert" hidden></p> <!--mensagem de erro da etapa 1-->

            <div class="wizard-acoes">
                <a href="meus-quizzes.php" class="btn btn-outline">Cancelar</a>
                <button type="button" id="btn-continuar-1" class="btn btn-primary">Continuar &rarr;</button>
            </div>
        </section>

                <!--ETAPA 2: informações do quiz (começa escondida, o JS mostra)-->
        <section id="wizard-step-2" class="wizard-etapa" hidden>
            <h1>Informações do quiz</h1>
            <p class="text-muted">Dê um título ao quiz e escolha o nível de dificuldade.</p>

            <div class="campo">
                <label for="quiz-titulo">Título do quiz</label>
                <input type="text" id="quiz-titulo" maxlength="100" autocomplete="off">
            </div>

            <div class="campo">
                <label for="quiz-descricao">Descrição <span class="campo-dica">(opcional)</span></label>
                <textarea id="quiz-descricao" rows="3" maxlength="300"></textarea>
            </div>

            <fieldset class="campo-grupo">
                <legend>Dificuldade</legend>
                <div class="dificuldade-opcoes">
                    <label class="opcao-card"><input type="radio" name="dificuldade" value="facil"> Fácil</label>
                    <label class="opcao-card"><input type="radio" name="dificuldade" value="medio"> Médio</label>
                    <label class="opcao-card"><input type="radio" name="dificuldade" value="dificil"> Difícil</label>
                </div>
            </fieldset>

            <p id="erro-etapa-2" class="wizard-erro" role="alert" hidden></p>

            <div class="wizard-acoes">
                <button type="button" id="btn-voltar-2" class="btn btn-outline">&larr; Voltar</button>
                <button type="button" id="btn-continuar-2" class="btn btn-primary">Continuar &rarr;</button>
            </div>
        </section>

                <!--ETAPA 3: perguntas-->
        <section id="wizard-step-3" class="wizard-etapa" hidden>
            <h1>Perguntas</h1>
            <p class="text-muted">Escreva a pergunta, preencha as alternativas e marque a correta.</p>

            <!--lista das perguntas já adicionadas ao quiz-->
            <h2 id="titulo-lista-perguntas">Perguntas do quiz <span id="contagem-perguntas" class="campo-dica">(0)</span></h2>
            <p id="mensagem-sem-perguntas" class="text-muted">Nenhuma pergunta adicionada ainda.</p>
            <ol id="lista-perguntas" class="lista-perguntas"></ol>

            <div id="editor-pergunta">
                <h2 id="titulo-editor" class="editor-titulo">Nova pergunta</h2>
                <div class="campo">
                    <label for="pergunta-enunciado">Enunciado da pergunta</label>
                    <textarea id="pergunta-enunciado" rows="3" maxlength="500"></textarea>
                </div>

                <fieldset class="campo-grupo">
                    <legend>Alternativas <span class="campo-dica">(de 2 a 5, marque a correta)</span></legend>
                    <div id="lista-alternativas"></div> <!--o JS monta as linhas-->
                    <button type="button" id="btn-add-alternativa" class="btn btn-outline">+ Adicionar alternativa</button>
                </fieldset>

                <p id="erro-etapa-3" class="wizard-erro" role="alert" hidden></p>

                <p id="status-pergunta" class="wizard-status" role="status"></p> <!--aviso de pergunta adicionada, lido pelo leitor de tela-->

                <div class="editor-acoes">
                    <button type="button" id="btn-add-pergunta" class="btn btn-primary">+ Adicionar pergunta ao quiz</button>
                    <button type="button" id="btn-cancelar-edicao" class="btn btn-outline" hidden>Cancelar edição</button>
                </div>

            </div>

            <p id="erro-publicar" class="wizard-erro" role="alert" hidden></p>

            <div class="wizard-acoes">
                <button type="button" id="btn-voltar-3" class="btn btn-outline">&larr; Voltar</button>
                <button type="button" id="btn-continuar-3" class="btn btn-primary">Revisar e publicar &rarr;</button>
            </div>
        </section>

        <!--MODAL DE PUBLICAÇÃO: janela nativa (dialog), aberta pelo JS-->
        <dialog id="modal-publicacao" class="modal" aria-labelledby="modal-titulo">
            <h2 id="modal-titulo">Publicar quiz</h2>
            <p class="text-muted">Confira o resumo e escolha quem poderá ver este quiz.</p>

            <dl class="modal-resumo">
                <dt>Curso</dt>
                <dd id="resumo-curso"></dd>
                <dt>Disciplina</dt>
                <dd id="resumo-disciplina"></dd>
                <dt>Título</dt>
                <dd id="resumo-titulo"></dd>
                <dt>Dificuldade</dt>
                <dd id="resumo-dificuldade"></dd>
                <dt>Perguntas</dt>
                <dd id="resumo-perguntas"></dd>
            </dl>

            <fieldset class="campo-grupo">
                <legend>Visibilidade</legend>
                <label class="opcao-card">
                    <input type="radio" name="visibilidade" value="privado" checked>
                    <strong>Privado</strong>
                    <span class="opcao-detalhe">Não aparece na lista dos alunos.</span>
                </label>
                <label class="opcao-card">
                    <input type="radio" name="visibilidade" value="publico">
                    <strong>Público</strong>
                    <span class="opcao-detalhe">Aparece para os alunos do curso.</span>
                </label>
            </fieldset>

            <div class="wizard-acoes">
                <button type="button" id="btn-cancelar-publicacao" class="btn btn-outline">Cancelar</button>
                <button type="button" id="btn-confirmar-publicacao" class="btn btn-primary">Publicar quiz</button>
            </div>
        </dialog>

        <!--TELA DE CONFIRMAÇÃO: aparece depois de publicar (o JS mostra)-->
        <section id="wizard-confirmacao" class="wizard-etapa" hidden>
            <h1>Quiz criado com sucesso!</h1>
            <p id="confirmacao-texto" class="text-muted"></p>

            <div class="wizard-acoes">
                <a href="meus-quizzes.php" class="btn btn-outline">Ver meus quizzes</a>
                <a href="criar-quiz.php" class="btn btn-primary">Criar outro quiz</a>
            </div>
        </section>
    </main>

    <script src="../assets/js/quiz-builder.js" defer></script>
</body>
</html>