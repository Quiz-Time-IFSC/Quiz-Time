<?php

require_once __DIR__ . '/autenticacao.php';

api('POST', function (array $dados): array {
    $token = texto($dados['token'] ?? null);
    $senha = $dados['senha'] ?? null;
    if (is_string($senha) && strlen($senha) > 72) {
        throw new ErroAplicacao('A senha excede o limite de 72 bytes.', 400);
    }
    if (!senhaValida($senha)) {
        throw new ErroAplicacao('A senha precisa ter no mínimo 8 caracteres, com maiúscula, minúscula, número e caractere especial.', 400);
    }

    return transacao(function () use ($token, $senha): array {
        $hash = hash('sha256', $token);
        $id = consulta('SELECT cliente_id FROM recuperacao_senha WHERE token_hash = ?', [$hash])->fetchColumn();
        if ($id) {
            consulta('SELECT id FROM clientes WHERE id = ? FOR UPDATE', [$id]);
        }
        if (!$id || !consulta('DELETE FROM recuperacao_senha WHERE token_hash = ? AND expira_em >= UTC_TIMESTAMP()', [$hash])->rowCount()) {
            throw new ErroAplicacao('O link de recuperação é inválido ou expirou.', 400);
        }
        consulta('UPDATE clientes SET senha_hash = ? WHERE id = ? AND ativo = 1', [password_hash($senha, PASSWORD_DEFAULT), $id]);
        return ['destino' => 'login.html?senha=alterada'];
    });
});
