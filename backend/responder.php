<?php

require_once __DIR__ . '/tentativas.php';

api('POST', function (array $dados): array {
    $aluno = exigirUsuario('aluno');
    validarCsrf($dados['csrf_token'] ?? null);
    $id = inteiro($dados['tentativa_id'] ?? null);
    if (!$id || !is_array($dados['respostas'] ?? null)) {
        throw new ErroAplicacao('Dados da tentativa inválidos.', 400);
    }
    return salvarRespostas($id, $aluno['id'], $dados['respostas'], ($dados['finalizar'] ?? false) === true);
});
