<?php

require_once __DIR__ . '/autenticacao.php';

api('POST', function (array $dados): array {
    $verificacao = $_SESSION['verificacao'] ?? null;
    if (!$verificacao || time() - $verificacao['enviado_em'] >= 600) {
        unset($_SESSION['verificacao']);
        throw new ErroAplicacao('O código expirou. Entre novamente para receber outro.', 401);
    }
    $conta = consulta("SELECT id, nome, email, tipo FROM clientes WHERE id = ? AND ativo = 1 AND tipo = 'professor'",
        [$verificacao['conta']])->fetch();
    if (!$conta) {
        throw new ErroAplicacao('Entre novamente para receber um código.', 401);
    }

    if (($dados['reenviar'] ?? null) === true) {
        if (time() - $verificacao['enviado_em'] < 60) {
            throw new ErroAplicacao('Aguarde um minuto entre os envios.', 429);
        }
        enviarCodigo($conta);
        return ['mensagem' => 'Um novo código foi enviado.'];
    }

    $codigo = texto($dados['codigo'] ?? null);
    if (!preg_match('/^[0-9]{6}$/D', $codigo) || !password_verify($codigo, $verificacao['hash'])) {
        if (++$_SESSION['verificacao']['erros'] >= 5) {
            unset($_SESSION['verificacao']);
            throw new ErroAplicacao('O limite de tentativas foi atingido. Entre novamente.', 401);
        }
        throw new ErroAplicacao('Código inválido.', 400);
    }

    return iniciarLogin($conta);
});
