<?php require_once __DIR__ . '/backend/seguranca.php'; iniciar_sessao(); ?>
<!DOCTYPE html> <!--declara que o documento usa HTML5-->
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recuperar senha - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css"> <!--mesmo cartão do login e do cadastro, então não precisa de CSS novo-->
</head>

<body>
    <main class="auth-wrap">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="auth-logo-mark">Q</span>
                <span class="auth-logo-text">QuizTime IFSC</span>
            </div>

            <h1 class="auth-title">Recuperar senha</h1>
            <p class="auth-subtitle">Informe seu e-mail institucional. Se ele estiver cadastrado, enviaremos um link para você criar uma nova senha.</p> <!--a frase começa com "se": a tela não confirma se o email existe ou não, para ninguém descobrir quem tem conta no sistema-->

            <form id="form-recuperar" method="post" action="#" novalidate> <!--action="#" é temporário, até o back-end existir-->
                
                <input type="hidden" name="csrf_token" value=""> <!--reservado para o token CSRF do backend, igual ao login-->

                <div class="form-group">
                    <label for="email">E-mail institucional</label>
                    <input 
                        type="email"
                        id="email"
                        name="email"
                        autocomplete="username"
                        placeholder="seu.nome@ifsc.edu.br"
                    >
                    <span class="dica-campo">O link enviado vale por 15 minutos e só pode ser usado uma vez.</span> <!--regra do SDI para o token de recuperação-->
                    <span id="erro-email" class="mensagem-erro"></span>
                </div>

                <p id="erro-geral" class="mensagem-erro" role="alert" hidden></p> <!--erro geral do formulário: o JS escreve aqui e mostra-->

                <button type="submit" class="btn btn-primary auth-submit">Enviar instruções</button>
            </form>

            <p id="mensagem-enviado" class="aviso-enviado" role="status"> <!--começa escondido (o CSS faz isso). O javascript mostra depois de um envio válido. role="status" faz o leitor de tela anunciar o texto quando ele aparece-->
                Se o e-mail informado estiver cadastrado, você receberá um link em instantes. Confira também a caixa de spam.
            </p> <!--a mensagem é a mesma exista o email ou não: assim a tela não revela quem tem conta no sistema-->

            <div class="auth-links">
                <a href="login.php">Voltar para o login</a>
            </div>
        </div>
    </main>
    <script src="assets/js/api.js"></script>
    <script src="assets/js/recuperar-validation.js"></script>
</body>
</html>