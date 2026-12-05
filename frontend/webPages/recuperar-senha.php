<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recuperar senha - QuizTime IFSC</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/auth.css">
</head>

<body>
    <main class="auth-wrap">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="auth-logo-mark">Q</span>
                <span class="auth-logo-text">QuizTime IFSC</span>
            </div>

            <h1 class="auth-title">Recuperar senha</h1>
            <p class="auth-subtitle">Informe seu e-mail institucional. Se ele estiver cadastrado, enviaremos um link para você criar uma nova senha.</p>

            <form id="form-recuperar" method="post" data-api="recuperar-senha.php">

                <div class="form-group">
                    <label for="email">E-mail institucional</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        autocomplete="username"
                        placeholder="seu.nome@ifsc.edu.br"
                    >
                    <span class="dica-campo">O link enviado vale por 15 minutos e só pode ser usado uma vez.</span>
                </div>

                <button type="submit" class="btn btn-primary auth-submit" disabled>Enviar instruções</button>
                <p id="mensagemAuth" class="mensagem-erro" role="alert"></p>
            </form>

            <p id="mensagem-enviado" class="aviso-enviado" role="status">
                Se o e-mail informado estiver cadastrado, você receberá um link em instantes. Confira também a caixa de spam.
            </p>

            <div class="auth-links">
                <a href="login.html">Voltar para o login</a>
            </div>
        </div>
    </main>

    <script src="../js/api.js" defer></script>
    <script src="../js/senha-forte.js" defer></script>
    <script src="../js/auth-validation.js" defer></script>
</body>
</html>
