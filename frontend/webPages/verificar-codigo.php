<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar código - QuizTime IFSC</title>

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

            <h1 class="auth-title">Verificar código</h1>
            <p class="auth-subtitle">Enviamos um código de 6 dígitos para o seu e-mail institucional. Digite-o abaixo para concluir o login.</p>

            <form id="form-codigo" method="post" data-api="verificar-codigo.php">

                <div class="form-group">
                    <label for="codigo">Código de verificação</label>
                    <input
                        type="text"
                        id="codigo"
                        name="codigo"
                        inputmode="numeric"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        required
                        autocomplete="one-time-code"
                        placeholder="000000"
                    >
                </div>

                <button type="submit" class="btn btn-primary auth-submit" disabled>Confirmar código</button>
                <p id="mensagemAuth" class="mensagem-erro" role="alert"></p>
            </form>

            <div class="auth-links">
                <button type="button" class="btn btn-outline" id="reenviar-codigo" disabled>Reenviar código</button>
                <p id="mensagem-enviado" class="aviso-enviado" role="status"></p>
                <p class="auth-links-cadastro">Não recebeu? Confira a caixa de spam.</p>
                <p class="auth-links-cadastro"><a href="login.html">Voltar para o login</a></p>
            </div>
        </div>
    </main>

    <script src="../js/api.js" defer></script>
    <script src="../js/senha-forte.js" defer></script>
    <script src="../js/auth-validation.js" defer></script>
</body>
</html>
