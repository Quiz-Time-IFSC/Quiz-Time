<?php

require_once __DIR__ . '/app.php';

function matricula(int $aluno): ?array
{
    return consulta('SELECT t.id, t.nome AS turma, c.nome AS curso FROM clientes_turma m
        JOIN turma t ON t.id = m.turma_id JOIN curso c ON c.id = t.curso_id
        WHERE m.cliente_id = ? AND m.ativo = 1 AND t.ativo = 1 AND c.ativo = 1', [$aluno])->fetch() ?: null;
}

function turmasAbertas(): array
{
    return consulta('SELECT t.id, t.nome AS turma, c.nome AS curso FROM turma t JOIN curso c ON c.id = t.curso_id
        WHERE t.ativo = 1 AND c.ativo = 1 ORDER BY c.nome, t.nome')->fetchAll();
}

function matricularAluno(int $aluno, int $turma): void
{
    transacao(function () use ($aluno, $turma) {
        consulta('SELECT id FROM clientes WHERE id = ? FOR UPDATE', [$aluno]);
        if (!consulta('SELECT t.id FROM turma t JOIN curso c ON c.id = t.curso_id
            WHERE t.id = ? AND t.ativo = 1 AND c.ativo = 1', [$turma])->fetchColumn()) {
            throw new ErroAplicacao('Selecione uma turma disponível.', 400);
        }
        if (matricula($aluno)) {
            return;
        }
        consulta('UPDATE clientes_turma SET ativo = 0 WHERE cliente_id = ? AND ativo = 1', [$aluno]);
        consulta('INSERT INTO clientes_turma (cliente_id, turma_id) VALUES (?, ?)', [$aluno, $turma]);
    });
}
