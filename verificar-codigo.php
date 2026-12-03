<?php require_once __DIR__ . '/backend/seguranca.php'; iniciar_sessao(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar código - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css"> <!--mesmo cartão das outras telas de autenticação-->
</head>

<body>
    <main class="auth-wrap">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="auth-logo-mark">Q</span>
                <span class="auth-logo-text">QuizTime IFSC</span>
            </div>

            <h1 class="auth-title">Verificar código</h1>
            <p class="auth-subtitle">Enviamos um código de 6 dígitos para o seu e-mail institucional. Digite-o abaixo para concluir o login.</p> <!--segunda etapa do login do professor (SDI: Código por e-mail)-->

            <form id="form-codigo" method="post" action="#" novalidate> <!--action="#" é temporário, até o backend existir-->

                <input type="hidden" name="csrf_token" value=""> <!--reservado para o token CSRF do backend-->

                <div class="form-group">
                    <label for="codigo">Código de verificação</label>
                    <input
                        type="text"
                        id="codigo"
                        name="codigo"
                        inputmode="numeric"
                        maxlength="6"
                        autocomplete="one-time-code"
                        placeholder="000000"
                    ><!--inputmode="numeric" abre o teclado de números no celular. maxlength="6" limita a 6 caracteres. autocomplete="one-time-code" deixa o navegador sugerir o código recebido-->
                    <span id="erro-codigo" class="mensagem-erro"></span>
                </div>

                <p id="erro-geral" class="mensagem-erro" role="alert" hidden></p> <!--erro geral e aviso de reenvio: o JS escreve aqui-->

                <button type="submit" class="btn btn-primary auth-submit">Confirmar código</button>
            </form>

            <div class="auth-links">
                <a href="#" id="reenviar-codigo">Reenviar código</a> <!--href="#" é temporário: o reenvio depende do backend-->
                <p class="auth-links-cadastro">Não recebeu? Confira a caixa de spam.</p><!--reaproveita a linha secundária do login-->
                <p class="auth-links-cadastro"><a href="login.php">Voltar para o login</a></p>
            </div>
        </div>
    </main> 
    <script src="assets/js/api.js"></script>
    <script src="assets/js/verificar-validation.js"></script>
</body>
</html>