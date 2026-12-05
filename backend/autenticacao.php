<?php

require_once __DIR__ . '/app.php';

function senhaValida(mixed $senha): bool
{
    return is_string($senha)
        && strlen($senha) <= 72
        && !str_contains($senha, "\0")
        && tamanho($senha) >= 8
        && preg_match('/[A-Z]/', $senha)
        && preg_match('/[a-z]/', $senha)
        && preg_match('/[0-9]/', $senha)
        && preg_match('/[^a-zA-Z0-9]/', $senha);
}

function iniciarLogin(array $conta): array
{
    session_regenerate_id(true);
    $_SESSION = [
        'usuario_id' => (int) $conta['id'],
        'usuario_nome' => $conta['nome'],
        'usuario_tipo' => $conta['tipo']
    ];
    return ['destino' => $conta['tipo'] === 'professor' ? 'home.html' : 'dashboard.php'];
}

function enviarEmail(string $email, string $assunto, string $mensagem): void
{
    $remetente = configuracao('MAIL_FROM');
    if (!filter_var($remetente, FILTER_VALIDATE_EMAIL)) {
        throw new ErroAplicacao('O envio de e-mail ainda não foi configurado para esta instalação.', 503);
    }
    if (!mail($email, $assunto, $mensagem, [
        'From' => $remetente,
        'Content-Type' => 'text/plain; charset=UTF-8'
    ])) {
        throw new ErroAplicacao('Não foi possível enviar o e-mail. Tente novamente mais tarde.', 503);
    }
}

function enviarCodigo(array $conta): void
{
    $codigo = (string) random_int(100000, 999999);
    enviarEmail($conta['email'], 'Codigo de acesso ao QuizTime IFSC', "Seu código de acesso é $codigo.\nEle vale por 10 minutos.");
    $_SESSION['verificacao'] = [
        'conta' => (int) $conta['id'],
        'hash' => password_hash($codigo, PASSWORD_DEFAULT),
        'enviado_em' => time(),
        'erros' => 0
    ];
}
