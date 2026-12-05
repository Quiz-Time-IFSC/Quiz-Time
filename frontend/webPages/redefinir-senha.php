<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Redefinir senha - QuizTime IFSC</title>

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

            <h1 class="auth-title">Criar nova senha</h1>
            <p class="auth-subtitle">Escolha uma nova senha para a sua conta.</p>

            <form id="form-redefinir" method="post" data-api="redefinir-senha.php">

                <input type="hidden" name="token" value="">

                <div class="form-group">
                    <label for="senha">Nova senha</label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        autocomplete="new-password"
                        required
                        placeholder="Crie uma senha forte"
                    >
                    <span class="dica-campo">Mínimo de 8 caracteres, com letra maiúscula, minúscula, número e caractere especial (como ! @ # $).</span>
                </div>

                <div class="form-group">
                    <label for="confirmar-senha">Confirmar nova senha</label>
                    <input
                        type="password"
                        id="confirmar-senha"
                        name="confirmar_senha"
                        autocomplete="new-password"
                        required
                        placeholder="Digite a senha novamente"
                    >
                </div>

                <button type="submit" class="btn btn-primary auth-submit" disabled>Salvar nova senha</button>
                <p id="mensagemAuth" class="mensagem-erro" role="alert"></p>
            </form>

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
