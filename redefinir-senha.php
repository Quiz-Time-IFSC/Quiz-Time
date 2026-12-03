<?php require_once __DIR__ . '/backend/seguranca.php'; iniciar_sessao(); ?>
<!DOCTYPE html> <!--declara que o documento usa HTML5-->
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Redefinir senha - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css"> <!--mesmo cartão do login, cadastro e recuperar senha-->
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

            <form id="form-redefinir" method="post" action="#" novalidate> <!--action="#" é temporário, até o backend existir-->

                <input type="hidden" name="csrf_token" value=""> <!--reservado para o token csrf do backend, igual as outras telas-->
                <input type="hidden" name="token" value="<?= e($_GET['token'] ?? '') ?>"> <!--token de recuperação que vem no link do email (redefinir-senha.php?token=...) o backend preenche este campo e confere se ainda vale (15 minutos, uso único)-->

                <div class="form-group">
                    <label for="senha">Nova senha</label>
                    <input
                        type="password" 
                        id="senha" 
                        name="senha" 
                        autocomplete="new-password" 
                        placeholder="Crie uma senha forte" 
                    >
                    <span class="dica-campo">Mínimo de 8 caracteres, com letra maiúscula, minúscula, número e caractere especial (como ! @ # $).</span>
                    <span id="erro-senha" class="mensagem-erro"></span>
                </div>

                <div class="form-group">
                    <label for="confirmar-senha">Confirmar nova senha</label> 
                    <input
                        type="password"
                        id="confirmar-senha"
                        name="confirmar_senha"
                        autocomplete="new-password"
                        placeholder="Digite a senha novamente"
                    >
                    <span id="erro-confirmar-senha" class="mensagem-erro"></span>
                </div>

                <p id="erro-geral" class="mensagem-erro" role="alert" hidden></p> <!--erro geral do formulário: o JS escreve aqui e mostra-->

                <button type="submit" class="btn btn-primary auth-submit">Salvar nova senha</button>
            </form>

            <div class="auth-links">
                <a href="login.php">Voltar para o login</a>
            </div>
        </div>
    </main>
    <script src="assets/js/api.js"></script>
    <script src="assets/js/senha-forte.js"></script>
    <script src="assets/js/redefinir-validation.js"></script>
</body>
</html>