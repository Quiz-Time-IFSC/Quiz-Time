<?php

require_once __DIR__ . '/quizzes.php';

api('POST', function (array $dados): array {
    $professor = exigirUsuario('professor');
    $id = idQuiz($dados['id'] ?? null);
    quizProfessor($id, $professor['id']);
    consulta('UPDATE quiz SET ativo = 0 WHERE id = ? AND cliente_id = ?', [$id, $professor['id']]);
    return ['mensagem' => 'Quiz desativado.'];
});
