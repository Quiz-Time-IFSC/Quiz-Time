<?php

require_once __DIR__ . '/quizzes.php';

api('GET', function (): array {
    return ['usuario' => exigirUsuario('professor'), 'cursos' => catalogo()];
});
