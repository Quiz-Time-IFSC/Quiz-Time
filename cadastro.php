<?php require_once __DIR__ . '/backend/seguranca.php'; iniciar_sessao(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - QuizTime IFSC</title>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/auth.css"> <!--reaproveita o cartão central do login-->
</head>
<body>
    <main class="auth-wrap"> <!--centraliza o cartão na tela, igual ao login-->
        <div class="auth-card"> <!--cartão branco central-->
            <div class="auth-logo"> <!--selo e nome do sistema-->
                <span class="auth-logo-mark">Q</span>
                <span class="auth-logo-text">QuizTime IFSC</span>
            </div>

            <h1 class="auth-title">Criar sua conta</h1> <!--o que o usuário está fazendo aqui-->
            <p class="auth-subtitle">Preencha os dados abaixo para acessar os quizzes.</p> <!--texto de apoio-->

            <p class="alert-security">O QuizTime IFSC nunca solicita sua senha por e-mail, WhatsApp ou SMS. Sua conta é pessoal e intransferível. Não reutilize senhas de outros serviços.</p> <!--aviso fixo de conscientização, exigido pelo SDI-->

            <form id="form-cadastro" method="post" action="#" novalidate> <!--method="post" para a senha não aparecer na URL. action="#" é temporário, vitor vai definir o destino. novalidate desliga as mensagens do navegador, para usarmos as nossas-->
                <input type="hidden" name="csrf_token" value=""> <!--reservado para o token CSRF que o backend vai gerar-->

                <div class="form-group"> <!--agrupa o rótulo, o campo e a mensagem de erro-->
                    <label for="nome">Nome completo</label>
                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        autocomplete="name"
                        required 
                        placeholder="Seu nome completo"
                    > <!--autocomplete="name" ajuda o navegador a preencher o nome sozinho-->
                    <span id="erro-nome" class="mensagem-erro"></span> <!--a mensagem de erro aparece aqui, escrita pelo javascript-->
                </div>
                
                <div class="form-group">
                    <label for="curso">Curso</label>
                    <select id="curso" name="curso" required>
                        <option value="">Selecione seu curso</option>
                        <option value="ADS">Análise e Desenvolvimento de Sistemas (ADS)</option>
                        <option value="Ciência da Computação">Ciência da Computação</option>
                        <option value="Informática para Internet">Informática para Internet (CTII)</option>
                        <option value="Gestão da TI">Gestão da Tecnologia da Informação</option>
                    </select> <!--o texto de cada value é exatamente o nome do curso que o servidor aceita; o servidor confere de novo-->
                    <span id="erro-curso" class="mensagem-erro"></span>
                </div>

                <div class="form-group">
                    <label for="email">E-mail institucional</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        autocomplete="username"
                        required
                        placeholder="seu.nome@ifsc.edu.br"
                    > <!--autocomplete="username": o email é o identificador da conta-->
                    <span id="erro-email" class="mensagem-erro"></span>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        autocomplete="new-password"
                        required 
                        placeholder="Crie uma senha forte"
                    > <!--autocomplete="new-password" avisa o navegador que é uma senha nova: ele pode sugerir uma senha forte e não preenche com a antiga-->
                    <span class="dica-campo">Mínimo de 8 caracteres, com letra maiúscula, letra minúscula, número e caractere especial (como ! @ # $).</span> <!--regra da senha forte (SDI), escrita antes do erro acontecer-->
                    <span id="erro-senha" class="mensagem-erro"></span>
                </div>

                <div class="form-group">
                    <label for="confirmar-senha">Confirmar senha</label>
                    <input
                        type="password"
                        id="confirmar-senha"
                        name="confirmar_senha"
                        autocomplete="new-password"
                        required
                        placeholder="Digite a senha novamente"
                    > <!--evita que o aluno crie a conta com uma senha digitada errada-->
                    <span id="erro-confirmar-senha" class="mensagem-erro"></span>
                </div>

                <div class="grupo-aceite"> <!--agrupa o checkbox de consentimento e a mensagem de erro dele-->
                    <div class="campo-aceite">
                        <input type="checkbox" id="aceite-termos" name="aceite_termos" required> <!--checkbox obrigatório de consentimento (LGPD), exigido pelo SDI-->
                        <label for="aceite-termos">Li e aceito os <a href="termos.php" target="_blank" rel="noopener">Termos de uso e a Política de Privacidade</a></label> <!--target="_blank" abre os termos em outra aba, para o aluno não perder o que já digitou. rel="noopener" é a proteção padrão para esse tipo de link-->
                    </div>
                    <span id="erro-aceite-termos" class="mensagem-erro"></span>
                </div>

                <p id="erro-geral" class="mensagem-erro" role="alert" hidden></p> <!--erro geral do formulário: o JS escreve aqui e mostra-->

                <button type="submit" class="btn btn-primary auth-submit">Criar conta</button> <!--reaproveita .btn, .btn-primary e .auth-submit (100% de largura), iguais ao botão do login-->
            </form>

            <div class="auth-links"> <!--links secundários, abaixo do formulário-->
                <a href="login.php">Já tem uma conta? Entrar</a>
            </div>
        </div>
    </main>
    <script src="assets/js/api.js"></script> <!--comunicação com o servidor-->
    <script src="assets/js/senha-forte.js"></script> <!--regra de senha forte, usada pelo script de baixo-->
    <script src="assets/js/cadastro-validation.js"></script> <!--no fim da página, para o javascript só rodar depois que os campos já existem-->
</body>
</html>