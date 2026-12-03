<?php require_once __DIR__ . '/backend/seguranca.php'; iniciar_sessao(); ?>
<!DOCTYPE html> <!--declara que o documento usa HTML5-->
<html lang="pt-BR"> <!--define que o conteúdo da página está em português BR--> 

<head>
    <meta charset="UTF-8"> <!-- garante que acentos e caracteres especiais apareçam corretamente-->

    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--faz a página se adaptar á largura da tela do dispositivo-->

    <title>Login - QuizTime IFSC</title> <!--texto que aparece na aba do navegador--> 
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css"> <!--importa as regras gerais do site (cores, botões, tipografia) que ja construi-->

    <link rel="stylesheet" href="assets/css/auth.css"> <!--importa as regras específicas dessa tela de login-->
</head>

<body>
    <main class="auth-wrap"> <!--main é a tag semântiga do HTML5 pro conteúdo principal da página (só pode 1 por página) ajuda leitores de tela a identificar onde está o conteúdo importante-->

    <div class="auth-card"> <!--vai ser o cartão branco central onde o formulário de login vai morar-->
        <div class="auth-logo"> <!--bloco com o selo e o nome do sistema, mostrado no topo do cartão-->
            <span class="auth-logo-mark">Q</span> <!--"selo" quadrado colorido com a inicial do sistema-->
            <span class="auth-logo-text">QuizTime IFSC</span> <!--nome completo do sistema, ao lado do selo-->
        </div>

        <h1 class="auth-title"> Entrar na sua conta</h1> <!--título principal da tela. O que o usuário está fazendo aqui-->
        <p class="auth-subtitle"> Acesse com seu e-mail institucional e sua senha.</p> <!-- texto de apoio, complementa o título--> 
        <p class="alert-security"> <!--mesmo aviso fixo do cadastro. O SDI exige que ele apareça no login e no cadastro, então reaproveita a classe .alert-security do global.css-->
            O QuizTime IFSC nunca solicita sua senha por e-mail, whatsapp ou SMS. Sua conta é pessoal e intransferível: não compartilhe sua senha.
        </p>

        <form id="form-login" method="post" action="#" novalidate> <!--method="post" evita que a senha apareça na URL/histórico do navegador. O action="#" é temporário-->

        <input type="hidden" name="csrf_token" value=""> <!--campo reservado pro token CSRF que o back-end vai gerar. Protege contra requisições falsificadas vindas de outro site.-->

        <div class="form-group"> <!--agrupa o rótulo e o campo-->
            <label for="email">E-mail institucional</label>
            <input
                type="email"
                id="email"
                name="email"
                autocomplete="username"
                required
                placeholder="seu.nome@ifsc.edu.br"
                > <!--type="email" ativa a validação básica de formato do navegador (não substitui a validação real, que tem que acontecer no servidor); 
                autocomplete="username" é o valor padrão recomendado pra campos de login, ajuda o navegador/ gerenciador de senhas a saber que isso aqui ´é oidentificador da conta-->
                <span id="erro-email" class="mensagem-erro"></span>
        </div>
        <div class="form-group">
            <label for="senha">Senha</label>
            <input
                type="password"
                id="senha"
                name="senha"
                autocomplete="current-password"
                required
                placeholder="Digite sua senha"
            > <!--type="Password" só mascara visualmente (mostra bolinhas em vez de texto)--> 
            <span id="erro-senha" class="mensagem-erro"></span>
        </div>

        <p id="erro-geral" class="mensagem-erro" role="alert" hidden></p> <!--erro geral do formulário (login recusado, limite de tentativas, sessão vencida): o JS escreve aqui-->

        <button type="submit" class="btn btn-primary auth-submit">Entrar</button>
<!--type="submit" faz esse botão disparar o envio do formulário quando clicado. Reaproveita .btn e .btn-primary que já existem no global.css 
(fundo azul, texto branco). A classe extra "auth-submit" é só um gancho precise, no auth.css, fazer esse botão específico ocupar 100% da largura do cartão-->

        </form>

        <div class="auth-links"> <!--agrupa links secundários que ficam abaixo do formulário, fora dele-->
            <a href="recuperar-senha.php">Esqueci minha senha</a>
            <p class="auth-links-cadastro"> <!--parágrafo é elemento de bloco, então vai para a linha de baixo-->
                Não tem conta? <a href="cadastro.php">Criar conta</a>
            </p>
        </div>
    </div>
  </main>
    <script src="assets/js/api.js"></script> <!--ferramentas de comunicação com o servidor: vem antes do script da tela-->
    <script src="assets/js/auth-validation.js"></script>
</body>

</html>