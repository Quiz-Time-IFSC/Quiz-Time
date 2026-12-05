<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../backend/app.php';

$origem = $argv[1] ?? '';
if (!preg_match('/^[A-Za-z0-9_]+$/D', $origem) || strcasecmp($origem, configuracao('DB_NAME', 'quiz_time_db')) === 0) {
    fwrite(STDERR, "Informe o nome do banco legado, separado do banco de destino.\n");
    exit(1);
}

try {
    transacao(function () use ($origem) {
        if (consulta('SELECT EXISTS (SELECT 1 FROM clientes) OR EXISTS (SELECT 1 FROM quiz)')->fetchColumn()) {
            throw new RuntimeException('O banco de destino já contém contas ou quizzes.');
        }

        consulta("INSERT INTO clientes (id, nome, email, senha_hash, tipo)
            SELECT id, nome, email, senha, tipo FROM `$origem`.Clientes");
        consulta("INSERT INTO quiz (id, titulo, descricao, cliente_id, status, visibilidade)
            SELECT id, titulo, descricao, id_Professor, 'rascunho', 'privado' FROM `$origem`.Quizzes");
        $linhas = consulta("SELECT id_Quiz, tipo, ordem, conteudo FROM `$origem`.Atividades ORDER BY id_Quiz, ordem");
        $inserir = banco()->prepare('INSERT INTO pergunta (quiz_id, enunciado, tipo, conteudo, pontos, ordem) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($linhas as $linha) {
            $conteudo = json_decode($linha['conteudo'], true, 512, JSON_THROW_ON_ERROR);
            $inserir->execute([$linha['id_Quiz'], $conteudo['pergunta'], $linha['tipo'], $linha['conteudo'],
                max(0.01, (float) ($conteudo['pontos'] ?? 1)), $linha['ordem']]);
        }
    });
    fwrite(STDOUT, "Contas e quizzes importados. Os quizzes legados foram mantidos como rascunhos privados.\n");
} catch (Throwable $erro) {
    fwrite(STDERR, "A importação foi cancelada. " . $erro->getMessage() . "\n");
    exit(1);
}
