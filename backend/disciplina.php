<?php

require_once __DIR__ . '/quizzes.php';

api('POST', function (array $dados): array {
    exigirUsuario('professor');
    $curso = inteiro($dados['curso_id'] ?? null);
    $nome = texto($dados['nome'] ?? null);
    if (!$curso || tamanho($nome) < 3 || tamanho($nome) > 150) {
        throw new ErroAplicacao('Informe um curso e um nome de 3 a 150 caracteres.', 400);
    }
    return transacao(function () use ($curso, $nome) {
        if (!consulta('SELECT 1 FROM curso WHERE id = ? AND ativo = 1 FOR UPDATE', [$curso])->fetchColumn()) {
            throw new ErroAplicacao('Curso não encontrado.', 404);
        }
        $id = consulta('SELECT d.id FROM curso_disciplina cd JOIN disciplina d ON d.id = cd.disciplina_id
            WHERE cd.curso_id = ? AND d.nome = ? AND d.ativo = 1', [$curso, $nome])->fetchColumn();
        if (!$id) {
            consulta('INSERT INTO disciplina (nome) VALUES (?)', [$nome]);
            $id = (int) banco()->lastInsertId();
            consulta('INSERT INTO curso_disciplina (curso_id, disciplina_id) VALUES (?, ?)', [$curso, $id]);
        }
        return ['cursos' => catalogo(), 'disciplina_id' => $id];
    });
});
