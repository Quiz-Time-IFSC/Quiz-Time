<?php
require_once __DIR__ . '/../backend/seguranca.php';
require_once __DIR__ . '/../backend/conexao.php';
exigir_papel('professor', '../'); //só professor logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$iniciaisUsuario = iniciais($nomeUsuario);

//bloco do Vitor (guia, passo E4): com ?editar=ID carrega o quiz inteiro, mas SÓ se for do próprio professor e se ninguém respondeu ainda
$editar = (int)($_GET['editar'] ?? 0);
$dadosEdicao = null;
if ($editar > 0) {
    $st = $pdo->prepare('SELECT * FROM Quizzes WHERE id = :q AND id_Professor = :p');
    $st->execute([':q' => $editar, ':p' => $_SESSION['usuario_id']]);
    $quiz = $st->fetch();
    if (!$quiz) { http_response_code(404); exit('Quiz não encontrado.'); }
    $sn = $pdo->prepare('SELECT COUNT(*) FROM Tentativas WHERE id_Quiz = :q');
    $sn->execute([':q' => $editar]);
    if ((int)$sn->fetchColumn() > 0) { exit('Este quiz já tem respostas e não pode ser editado.'); }
    $questoes = [];
    $sq = $pdo->prepare('SELECT id, enunciado FROM Questoes WHERE id_Quiz = :q ORDER BY ordem');
    $sq->execute([':q' => $editar]);
    foreach ($sq->fetchAll() as $z) {
        $sa = $pdo->prepare('SELECT texto, correta FROM Alternativas WHERE id_Questao = :z ORDER BY id');
        $sa->execute([':z' => $z['id']]);
        $alts = array_map(function ($a) { return ['texto' => $a['texto'], 'correta' => (bool)$a['correta']]; }, $sa->fetchAll());
        $questoes[] = ['enunciado' => $z['enunciado'], 'alternativas' => $alts];
    }
    $dadosEdicao = [
        'quiz_id' => (int)$quiz['id'], 'titulo' => $quiz['titulo'], 'descricao' => $quiz['descricao'],
        'disciplina_id' => (int)$quiz['id_Disciplina'], 'dificuldade' => $quiz['dificuldade'],
        'visibilidade' => $quiz['visibilidade'], 'tempo_limite_segundos' => (int)$quiz['tempo_limite_segundos'],
        'permitir_repeticao' => (bool)$quiz['permitir_repeticao'], 'questoes' => $questoes,
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar quiz - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="../assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="../assets/css/professor.css"> <!--cabeçalho do professor (o mesmo do Meus quizzes)-->
    <link rel="stylesheet" href="../assets/css/wizard.css"> <!--estilos específicos do assistente de criação-->
</head>
<body data-edicao="<?= $dadosEdicao ? e(json_encode($dadosEdicao, JSON_UNESCAPED_UNICODE)) : '' ?>"> <!--com ?editar=ID, o quiz inteiro vem aqui como JSON (e() protege as aspas) e o quiz-builder.js preenche o assistente-->
    <header class="app-header">
        <a href="meus-quizzes.php" class="app-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </a>
        <span class="tag">Instrutor</span>
        <div class="app-header-direita">
            <span class="app-usuario-nome"><?= e($nomeUsuario) ?></span>
            <span class="avatar-usuario avatar-escuro" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span>
            <button type="button" id="btn-sair" class="btn btn-outline">Sair</button>
        </div>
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
                <div class="opcoes-grade"> <!--grade de 2 colunas: os cursos ficam 2x2-->
                    <label class="opcao-card"><input type="radio" name="curso" value="ADS"> Análise e Desenvolvimento de Sistemas (ADS)</label>
                    <label class="opcao-card"><input type="radio" name="curso" value="Ciência da Computação"> Ciência da Computação</label>
                    <label class="opcao-card"><input type="radio" name="curso" value="Informática para Internet"> Informática para Internet (CTII)</label>
                    <label class="opcao-card"><input type="radio" name="curso" value="Gestão da TI"> Gestão da Tecnologia da Informação</label>
                </div>
            </fieldset>

            <!--disciplinas do curso escolhido: o JS preenche a lista e mostra este grupo-->
            <fieldset id="grupo-disciplina" class="campo-grupo" hidden>
                <legend id="legenda-disciplina">Selecione a disciplina</legend>
                <div id="lista-disciplinas"></div>

                <button type="button" id="btn-nova-disciplina" class="btn-link-novo">+ Criar nova disciplina para este curso</button>

                <div id="form-nova-disciplina" class="campo nova-disciplina" hidden> <!--aparece ao clicar no botão acima-->
                    <label for="campo-nova-disciplina">Nome da nova disciplina</label>
                    <div class="nova-disciplina-linha">
                        <input type="text" id="campo-nova-disciplina" maxlength="80" autocomplete="off">
                        <button type="button" id="btn-salvar-disciplina" class="btn btn-primary">Adicionar</button>
                        <button type="button" id="btn-cancelar-disciplina" class="btn btn-outline">Cancelar</button>
                    </div>
                    <p id="erro-nova-disciplina" class="wizard-erro" role="alert" hidden></p>
                </div>
            </fieldset>

            <p id="erro-etapa-1" class="wizard-erro" role="alert" hidden></p> <!--mensagem de erro da etapa 1-->

            <div class="wizard-acoes">
                <a href="meus-quizzes.php" class="btn btn-outline">Cancelar</a>
                <button type="button" id="btn-continuar-1" class="btn btn-primary">Continuar &rarr;</button>
            </div>
        </section>

                <!--ETAPA 2: informações do quiz (começa escondida, o JS mostra)-->
        <section id="wizard-step-2" class="wizard-etapa" hidden>
            <p class="tag wizard-trilha"></p> <!--selo "Curso → Disciplina": o JS preenche com o que foi escolhido na etapa 1-->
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

            <p class="campo-dica wizard-dica">A dificuldade ajuda os alunos a escolherem quizzes adequados ao seu nível.</p>

            <p id="erro-etapa-2" class="wizard-erro" role="alert" hidden></p>

            <div class="wizard-acoes">
                <button type="button" id="btn-voltar-2" class="btn btn-outline">&larr; Voltar</button>
                <button type="button" id="btn-continuar-2" class="btn btn-primary">Continuar &rarr;</button>
            </div>
        </section>

                <!--ETAPA 3: perguntas-->
        <section id="wizard-step-3" class="wizard-etapa" hidden>
            <p class="tag wizard-trilha"></p> <!--mesmo selo, repetido na etapa 3-->
            <h1>Perguntas</h1>
            <p class="text-muted">Escreva a pergunta, preencha as alternativas e marque a correta.</p>

            <!--lista das perguntas já adicionadas ao quiz-->
            <div class="perguntas-cabecalho"> <!--título à esquerda, contagem à direita-->
                <h2 id="titulo-lista-perguntas">Perguntas do quiz</h2>
                <span id="contagem-perguntas" class="campo-dica">0 perguntas cadastradas</span>
            </div>
            <p id="mensagem-sem-perguntas" class="text-muted">Nenhuma pergunta adicionada ainda.</p>
            <ol id="lista-perguntas" class="lista-perguntas"></ol>

            <p id="status-pergunta" class="wizard-status" role="status"></p> <!--aviso de pergunta adicionada/removida, lido pelo leitor de tela-->

            <div id="area-nova-pergunta" class="nova-pergunta-centro"> <!--com perguntas salvas, o editor fica escondido e este link o abre-->
                <button type="button" id="btn-nova-pergunta" class="btn-link-novo">+ Adicionar pergunta</button>
            </div>

            <div id="editor-pergunta">
                <h2 id="titulo-editor" class="editor-titulo">Nova pergunta</h2>
                <div class="campo">
                    <label for="pergunta-enunciado">Enunciado da pergunta</label>
                    <textarea id="pergunta-enunciado" rows="3" maxlength="500"></textarea>
                </div>

                <fieldset class="campo-grupo">
                    <legend>Alternativas <span class="campo-dica">(marque a correta)</span></legend>
                    <div id="lista-alternativas"></div> <!--o JS monta as linhas-->
                    <button type="button" id="btn-add-alternativa" class="btn btn-outline">+ Adicionar alternativa</button>
                    <p class="campo-dica wizard-dica">Mínimo de 2 e máximo de 5 alternativas por pergunta</p>
                </fieldset>

                <p id="erro-etapa-3" class="wizard-erro" role="alert" hidden></p>

                <div class="editor-acoes">
                    <button type="button" id="btn-cancelar-edicao" class="btn btn-outline" hidden>Cancelar</button>
                    <button type="button" id="btn-add-pergunta" class="btn btn-primary">Salvar pergunta</button>
                </div>

            </div>

            <p id="erro-publicar" class="wizard-erro" role="alert" hidden></p>

            <p id="status-rascunho" class="wizard-status" role="status"></p> <!--aviso do "Salvar rascunho"-->

            <div class="wizard-acoes wizard-acoes-rascunho">
                <button type="button" id="btn-rascunho" class="btn btn-outline">Salvar rascunho</button>
                <div class="wizard-acoes-direita"> <!--Voltar e Publicar ficam juntos, à direita-->
                    <button type="button" id="btn-voltar-3" class="btn btn-outline">&larr; Voltar</button>
                    <button type="button" id="btn-continuar-3" class="btn btn-primary">Publicar quiz</button>
                </div>
            </div>
        </section>

        <!--MODAL DE PUBLICAÇÃO: janela nativa (dialog), aberta pelo JS-->
        <dialog id="modal-publicacao" class="modal" aria-labelledby="modal-titulo">
            <h2 id="modal-titulo">Publicar quiz</h2>
            <p class="text-muted">Defina quem pode acessar este quiz</p>

            <fieldset class="campo-grupo">
                <legend class="visualmente-oculto">Visibilidade do quiz</legend> <!--só para leitor de tela: o protótipo não mostra este título-->
                <label class="opcao-card">
                    <input type="radio" name="visibilidade" value="publico" checked> <!--Público vem marcado, como no protótipo-->
                    <strong>Público</strong>
                    <span id="descricao-publico" class="opcao-detalhe"></span> <!--o JS escreve o nome do curso-->
                </label>
                <label class="opcao-card">
                    <input type="radio" name="visibilidade" value="privado">
                    <strong>Privado</strong>
                    <span class="opcao-detalhe">Apenas os alunos que você convidar individualmente terão acesso a este quiz.</span>
                </label>
            </fieldset>

            <dl class="modal-resumo">
                <dt>Quiz</dt>
                <dd id="resumo-titulo"></dd>
                <dt>Curso · Disciplina</dt>
                <dd id="resumo-curso-disciplina"></dd>
                <dt>Perguntas cadastradas</dt>
                <dd id="resumo-perguntas"></dd>
            </dl>

            <div class="wizard-acoes">
                <button type="button" id="btn-cancelar-publicacao" class="btn btn-outline">Cancelar</button>
                <button type="button" id="btn-confirmar-publicacao" class="btn btn-primary">Confirmar publicação &rarr;</button>
            </div>
        </dialog>

                <!--TELA DE CONFIRMAÇÃO: aparece depois de publicar (o JS mostra e preenche)-->
        <section id="wizard-confirmacao" class="wizard-etapa confirmacao" hidden>
            <div class="confirmacao-icone" aria-hidden="true">✓</div> <!--decorativo: o título já diz que deu certo-->
            <h1>Quiz publicado com sucesso!</h1>
            <p id="confirmacao-titulo" class="confirmacao-quiz"></p>
            <p id="confirmacao-texto" class="text-muted"></p>

            <dl class="confirmacao-resumo">
                <dt>Curso</dt>
                <dd id="confirmacao-curso"></dd>
                <dt>Disciplina</dt>
                <dd id="confirmacao-disciplina"></dd>
                <dt>Perguntas</dt>
                <dd id="confirmacao-perguntas"></dd>
                <dt>Visibilidade</dt>
                <dd><span id="confirmacao-visibilidade" class="pill-visibilidade"></span></dd>
            </dl>

            <!--os dois levam a Meus quizzes, onde o quiz publicado aparece-->
            <a href="meus-quizzes.php" class="btn btn-primary btn-bloco">Ver quiz publicado</a>
            <a href="meus-quizzes.php" class="btn btn-outline btn-bloco">Voltar para Meus Quizzes</a>
        </section>
    </main>

    <script src="../assets/js/api.js" defer></script> <!--comunicação com o servidor: vem antes do assistente-->
    <script src="../assets/js/cabecalho.js" defer></script> <!--botão Sair-->
    <script src="../assets/js/quiz-builder.js" defer></script>
</body>
</html>