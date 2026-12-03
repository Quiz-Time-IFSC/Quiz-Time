<?php
require_once __DIR__ . '/../backend/seguranca.php';
require_once __DIR__ . '/../backend/conexao.php';
exigir_papel('professor', '../'); //só professor logado entra aqui
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$iniciaisUsuario = iniciais($nomeUsuario);

//bloco do Vitor (guia, passo E1): SÓ os quizzes do professor logado (um professor nunca vê o quiz de outro). quiz desativado não é listado
$st = $pdo->prepare("SELECT q.id, q.titulo, q.status, q.visibilidade, d.nome AS disciplina, d.curso,
        (SELECT COUNT(*) FROM Questoes z WHERE z.id_Quiz = q.id) AS total_questoes,
        (SELECT COUNT(*) FROM Tentativas t WHERE t.id_Quiz = q.id AND t.status = 'finalizada') AS respondentes,
        (SELECT COUNT(*) FROM Tentativas t WHERE t.id_Quiz = q.id) AS tentativas
    FROM Quizzes q LEFT JOIN Disciplinas d ON d.id = q.id_Disciplina
    WHERE q.id_Professor = :p AND q.status <> 'desativado'
    ORDER BY q.criado_em DESC");
$st->execute([':p' => $_SESSION['usuario_id']]);
$meus = $st->fetchAll();

//agrupa por curso, na mesma ordem das abas. quem tem curso fora da lista vai para o fim, com o nome que veio do banco
$nomesCursos = [
    'ADS' => 'Análise e Desenvolvimento de Sistemas (ADS)',
    'Ciência da Computação' => 'Ciência da Computação',
    'Informática para Internet' => 'Informática para Internet (CTII)',
    'Gestão da TI' => 'Gestão da Tecnologia da Informação',
];
$grupos = [];
foreach ($meus as $m) {
    $grupos[$m['curso'] ?? 'Sem curso'][] = $m;
}
$ordenados = [];
foreach ($nomesCursos as $curso => $nomeCompleto) {
    if (isset($grupos[$curso])) { $ordenados[$curso] = $grupos[$curso]; unset($grupos[$curso]); }
}
foreach ($grupos as $curso => $lista) { $ordenados[$curso] = $lista; }

//sigla de duas ou três letras para o selo do quiz: "Banco de Dados" vira "BD" (ignora palavras de até 2 letras)
function sigla_disciplina(?string $nome): string {
    $sigla = '';
    foreach (preg_split('/\s+/', trim((string)$nome)) as $palavra) {
        if (mb_strlen($palavra) > 2 && !in_array(mb_strtolower($palavra), ['dos', 'das'], true)) {
            $sigla .= mb_strtoupper(mb_substr($palavra, 0, 1));
        }
    }
    return mb_substr($sigla, 0, 3);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Quizzes | QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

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
            <span class="app-usuario-nome"><?= e($nomeUsuario) ?></span>
            <span class="avatar-usuario avatar-escuro" role="img" aria-label="<?= e($nomeUsuario) ?>"><?= e($iniciaisUsuario) ?></span> <!--duas classes: o círculo do global + a cor escura-->
            <button type="button" id="btn-sair" class="btn btn-outline">Sair</button>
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
        <p id="mensagem-vazia" class="mensagem-vazia" aria-live="polite"><?= $meus ? '' : 'Você ainda não criou nenhum quiz.' ?></p>
        <p id="erro-geral" class="alert-security" role="alert" hidden></p> <!--erro ao desativar (sem permissão, falha de rede): o JS escreve aqui-->
        <!--um grupo por curso (só os cursos que têm quiz): data-curso igual ao das abas, para o JS saber qual grupo mostrar ou esconder-->
        <?php foreach ($ordenados as $curso => $lista): $qtd = count($lista); ?>
        <section class="grupo-curso" data-curso="<?= e($curso) ?>">
            <h2><?= e($nomesCursos[$curso] ?? $curso) ?> <span class="grupo-contagem"><?= $qtd ?> <?= $qtd === 1 ? 'quiz' : 'quizzes' ?></span></h2>

            <?php foreach ($lista as $m): $id = (int)$m['id']; ?>
            <article class="quiz-item" data-quiz-id="<?= $id ?>">
                <h3><span class="quiz-sigla"><?= e(sigla_disciplina($m['disciplina'])) ?></span> <?= e(($m['disciplina'] ? $m['disciplina'] . ' - ' : '') . $m['titulo']) ?></h3>
                <?php if ($m['status'] === 'publicado'): ?>
                <p class="quiz-meta"><?= (int)$m['total_questoes'] ?> perguntas - <?= (int)$m['respondentes'] ?> alunos responderam - <?= $m['visibilidade'] === 'publico' ? 'público' : 'privado' ?></p>
                <?php else: ?>
                <p class="quiz-meta"><?= (int)$m['total_questoes'] ?> perguntas cadastradas - ainda não publicado</p>
                <?php endif; ?>
                <div class="quiz-acoes">
                    <?php if ($m['status'] === 'publicado'): ?>
                    <span class="badge badge-publicado">Publicado</span>
                    <?php if ((int)$m['tentativas'] > 0): ?>
                    <button type="button" class="btn btn-outline" disabled aria-describedby="bloqueado-<?= $id ?>">Editar</button> <!--desabilitado: o quiz já tem respostas (o servidor também recusa)-->
                    <?php else: ?>
                    <a href="criar-quiz.php?editar=<?= $id ?>" class="btn btn-outline">Editar</a>
                    <?php endif; ?>
                    <a href="resultados.php?quiz=<?= $id ?>" class="btn btn-outline">Ver resultados</a>
                    <?php else: ?>
                    <span class="badge badge-rascunho">Rascunho</span>
                    <a href="criar-quiz.php?editar=<?= $id ?>" class="btn btn-outline">Continuar editando</a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-danger btn-desativar">Desativar</button> <!--desativar tira o quiz da vista dos alunos, sem apagar o histórico deles-->
                </div>
                <?php if ($m['status'] === 'publicado' && (int)$m['tentativas'] > 0): ?>
                <p id="bloqueado-<?= $id ?>" class="quiz-bloqueado">Edição bloqueada: este quiz já tem respostas de alunos.</p>
                <?php endif; ?>
                <div class="quiz-confirmar oculto" role="alert">
                    <p>Desativar este quiz? Ele deixa de aparecer para os alunos, mas o histórico deles continua.</p>
                    <button type="button" class="btn btn-danger btn-confirmar">Sim, desativar</button>
                    <button type="button" class="btn btn-outline btn-cancelar">Cancelar</button>
                </div>
            </article>
            <?php endforeach; ?>
        </section>
        <?php endforeach; ?>
    </main>
    </div>
    <script src="../assets/js/api.js" defer></script> <!--comunicação com o servidor: vem antes dos outros-->
    <script src="../assets/js/cabecalho.js" defer></script> <!--botão Sair-->
    <script src="../assets/js/professor-actions.js" defer></script> <!--../ por causa da pasta professor/; defer espera o HtML carregar antes de rodar-->
</body>
</html>