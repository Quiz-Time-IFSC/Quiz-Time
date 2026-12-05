<?php

require_once __DIR__ . '/autenticacao.php';

api('POST', function (array $dados): array {
    $nome = texto($dados['nome'] ?? null);
    $email = texto($dados['email'] ?? null);
    $tipo = $dados['tipo'] ?? null;
    $senha = $dados['senha'] ?? null;

    if ($nome === '' || tamanho($nome) > 150 || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new ErroAplicacao('Informe um nome e um e-mail válidos.', 400);
    }
    if (!in_array($tipo, ['aluno', 'professor'], true) || ($dados['aceite_termos'] ?? null) !== true) {
        throw new ErroAplicacao('Selecione o tipo de conta e aceite os termos de uso.', 400);
    }
    if (is_string($senha) && strlen($senha) > 72) {
        throw new ErroAplicacao('A senha excede o limite de 72 bytes.', 400);
    }
    if (!senhaValida($senha)) {
        throw new ErroAplicacao('A senha precisa ter no mínimo 8 caracteres, com maiúscula, minúscula, número e caractere especial.', 400);
    }

    try {
        consulta('INSERT INTO clientes (nome, email, senha_hash, tipo) VALUES (?, ?, ?, ?)',
            [$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $tipo]);
    } catch (PDOException $erro) {
        if (($erro->errorInfo[1] ?? null) === 1062) {
            throw new ErroAplicacao('Este e-mail já está cadastrado.', 409);
        }
        throw $erro;
    }
    return ['destino' => 'login.html'];
});
