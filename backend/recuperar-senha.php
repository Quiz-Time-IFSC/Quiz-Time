<?php

require_once __DIR__ . '/autenticacao.php';

api('POST', function (array $dados): array {
    $email = texto($dados['email'] ?? null);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        throw new ErroAplicacao('Informe um e-mail válido.', 400);
    }

    $url = rtrim(configuracao('APP_URL'), '/');
    if (!preg_match('~^https?://~', $url) || !filter_var($url, FILTER_VALIDATE_URL)
        || !filter_var(configuracao('MAIL_FROM'), FILTER_VALIDATE_EMAIL)) {
        throw new ErroAplicacao('A recuperação por e-mail ainda não foi configurada para esta instalação.', 503);
    }

    $conta = consulta('SELECT id, email FROM clientes WHERE email = ? AND ativo = 1', [$email])->fetch();
    if ($conta) {
        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $gravado = transacao(function () use ($conta, $hash) {
            consulta('SELECT id FROM clientes WHERE id = ? FOR UPDATE', [$conta['id']]);
            $anterior = consulta('SELECT expira_em > UTC_TIMESTAMP() + INTERVAL 14 MINUTE FROM recuperacao_senha WHERE cliente_id = ?',
                [$conta['id']])->fetchColumn();
            if ($anterior) {
                return false;
            }
            consulta('REPLACE INTO recuperacao_senha (cliente_id, token_hash, expira_em) VALUES (?, ?, UTC_TIMESTAMP() + INTERVAL 15 MINUTE)',
                [$conta['id'], $hash]);
            return true;
        });
        if ($gravado) {
            $link = "$url/frontend/webPages/redefinir-senha.php?token=$token";
            try {
                enviarEmail($conta['email'], 'Recuperacao de senha do QuizTime IFSC', "Crie uma nova senha neste link, válido por 15 minutos:\n$link");
            } catch (ErroAplicacao $erro) {
                consulta('DELETE FROM recuperacao_senha WHERE token_hash = ?', [$hash]);
                error_log($erro->getMessage());
            }
        }
    }
    return [];
});
