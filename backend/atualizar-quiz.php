<?php

require_once __DIR__ . '/quizzes.php';

api('POST', function (array $dados): array {
    $professor = exigirUsuario('professor');
    return salvarQuiz($dados, $professor['id'], idQuiz($dados['id'] ?? null));
});
