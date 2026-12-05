<?php

require_once __DIR__ . '/autenticacao.php';

api('POST', function (array $dados): array {
    $email = texto($dados['email'] ?? null);
    $senha = $dados['senha'] ?? null;
    $conta = consulta('SELECT id, nome, email, senha_hash, tipo FROM clientes WHERE email = ? AND ativo = 1', [$email])->fetch();

    if (!$conta || !is_string($senha) || !password_verify($senha, $conta['senha_hash'])) {
        throw new ErroAplicacao('E-mail ou senha inválidos.', 401);
    }

    if ($conta['tipo'] === 'professor' && configuracao('PROFESSOR_MFA') === '1') {
        $anterior = $_SESSION['verificacao'] ?? null;
        if ($anterior && $anterior['conta'] === (int) $conta['id'] && time() - $anterior['enviado_em'] < 60) {
            return ['destino' => 'verificar-codigo.php'];
        }
        session_regenerate_id(true);
        $_SESSION = [];
        enviarCodigo($conta);
        return ['destino' => 'verificar-codigo.php'];
    }

    return iniciarLogin($conta);
});
