<?php

require_once __DIR__ . '/quizzes.php';

api('GET', function (): array {
    $professor = exigirUsuario('professor');
    $id = idQuiz($_GET['id'] ?? null);
    return transacao(function () use ($professor, $id) {
        $quiz = quizProfessor($id, $professor['id']);
        $quiz['convites'] = consulta('SELECT c.email FROM quiz_clientes qc JOIN clientes c ON c.id = qc.cliente_id
            WHERE qc.quiz_id = ? AND qc.ativo = 1 ORDER BY c.email', [$id])->fetchAll(PDO::FETCH_COLUMN);
        return ['quiz' => $quiz, 'atividades' => perguntas($id), 'usuario' => $professor];
    });
});
