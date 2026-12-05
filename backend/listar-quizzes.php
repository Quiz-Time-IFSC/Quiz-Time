<?php

require_once __DIR__ . '/quizzes.php';

api('GET', function (): array {
    $professor = exigirUsuario('professor');
    $quizzes = consulta(QUIZ_COM_CATALOGO . ' WHERE q.cliente_id = ? ORDER BY q.ativo DESC, q.id DESC', [$professor['id']])->fetchAll();
    return ['usuario' => $professor, 'quizzes' => $quizzes];
});
