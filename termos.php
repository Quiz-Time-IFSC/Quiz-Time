<?php require_once __DIR__ . '/backend/seguranca.php'; iniciar_sessao(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos de uso e privacidade - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/termos.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="runner-header"> <!--cabeçalho compartilhado (regras no global.css)-->
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
    </header>

    <main class="termos"> <!--coluna central que guarda todo o conteúdo da tela-->
        <a class="termos-voltar" href="cadastro.php">&larr; Voltar para o cadastro</a> <!--volta para a tela de onde o aluno veio-->
        <h1>Termos de uso e política de privacidade</h1>
        <p class="text-muted">Versão 0.1-rascunho</p> <!--a versão fica registrada no aceite (decisão do grupo). o backend vai gravar esse número-->

        <p class="alert-security" role="note"><strong>Texto provisório.</strong> Este é um rascunho para o desenvolvimento do sistema. O texto final será definido pela equipe do projeto antes da entrega.</p>

        <section>
            <h2>1. Sobre o QuizTime IFSC</h2>
            <p>O QuizTime IFSC é um sistema de quizzes criado como projeto integrador do curso de Informática para Internet do IFSC. Os professores cadastram quizzes e os alunos respondem para praticar o conteúdo das disciplinas.</p>
        </section>

        <section> <!--segunda seção: dados coletados-->
            <h2>2. Quais dados coletamos</h2>
            <p>Para o sistema funcionar, guardamos:</p>
            <ul>
                <li>nome, e-mail institucional e curso;</li>
                <li>as respostas que você marca em cada quiz, o tempo gasto e o resultado;</li>
                <li>a data e a versão destes termos no momento em que você aceita.</li>
            </ul>
        </section>

        <section> <!--terceira seção: para que usamos os dados-->
            <h2>3. Para que usamos seus dados</h2>
            <p>Usamos seus dados para identificar você no sistema, calcular o seu resultado em cada quiz, montar o seu histórico e o ranking da turma.</p>
        </section>

        <section><!--quarta seção: quem enxerga os dados-->
            <h2>4. Quem vê seus dados</h2>
            <p>No ranking, os colegas da turma veem seu nome e a inicial do sobrenome, a sua posição, os acertos e o percentual. Os professores veem os resultados dos alunos nos quizzes que criam. O histórico com todos os seus resultados é só seu.</p>
        </section>

        <section><!--quinta seção: segurança-->
            <h2>5. Como protegemos seus dados</h2>
            <p>[Texto a confirmar com a equipe de desenvolvimento e com o documento de segurança do projeto.]</p>
        </section>

        <section><!--sexta seção: direitos do titular-->
            <h2>6. Seus direitos</h2>
            <p>Pela lei geral de proteção de dados (Lei 13.709/2018), você pode pedir para saber quais dados guardamos de você, corrigi-los ou solicitar a exclusão deles, quando a lei permitir.</p>
        </section>

        <section><!--sétima seção: contato-->
            <h2>7. Contato</h2>
            <p>[Contato do responsável pelo sistema. A ser definido pelo grupo.]</p>
        </section>

    </main>
</body>
</html>