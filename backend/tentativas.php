<?php

require_once __DIR__ . '/quizzes.php';
require_once __DIR__ . '/matriculas.php';

const PUBLICO_ALUNO = 'q.visibilidade = "publico" AND (
    q.curso_id IS NULL OR EXISTS (SELECT 1 FROM clientes_turma m JOIN turma t ON t.id = m.turma_id
        JOIN curso c ON c.id = t.curso_id
        WHERE m.cliente_id = ? AND m.ativo = 1 AND t.ativo = 1 AND c.ativo = 1 AND t.curso_id = q.curso_id))';

const ACESSO_ALUNO = 'q.ativo = 1 AND q.status = "publicado" AND
    ((' . PUBLICO_ALUNO . ') OR (q.visibilidade = "privado" AND EXISTS (SELECT 1 FROM quiz_clientes qc
        WHERE qc.quiz_id = q.id AND qc.cliente_id = ? AND qc.ativo = 1)))';

function quizAluno(int $id, int $aluno, bool $bloquear = false): array
{
    $quiz = consulta(QUIZ_COM_CATALOGO . ' WHERE q.id = ? AND ' . ACESSO_ALUNO . ($bloquear ? ' FOR UPDATE' : ''),
        [$id, $aluno, $aluno])->fetch();
    if (!$quiz) {
        throw new ErroAplicacao('Quiz indisponível ou sem autorização de acesso.', 404);
    }
    return $quiz;
}

function tentativaDoQuiz(int $quiz, int $aluno): ?array
{
    return consulta('SELECT * FROM tentativa_quiz WHERE quiz_id = ? AND cliente_id = ?', [$quiz, $aluno])->fetch() ?: null;
}

function iniciarTentativa(int $quizId, int $aluno): array
{
    return transacao(function () use ($quizId, $aluno) {
        $quiz = quizAluno($quizId, $aluno, true);
        $existente = consulta('SELECT id, status FROM tentativa_quiz WHERE quiz_id = ? AND cliente_id = ? FOR UPDATE',
            [$quizId, $aluno])->fetch();
        if ($existente) {
            return $existente;
        }
        if (!$quiz['quantidade_atividades']) {
            throw new ErroAplicacao('Este quiz ainda não tem atividades.', 409);
        }
        $turma = matricula($aluno)['id'] ?? null;
        consulta('INSERT INTO tentativa_quiz (cliente_id, quiz_id, turma_id, data_inicio, status, total_questoes)
            VALUES (?, ?, ?, UTC_TIMESTAMP(), "em_andamento", ?)', [$aluno, $quizId, $turma, $quiz['quantidade_atividades']]);
        return ['id' => (int) banco()->lastInsertId(), 'status' => 'em_andamento'];
    });
}

function dadosTentativa(int $id, int $aluno, bool $bloquear = false): array
{
    $tentativa = consulta('SELECT t.*, q.titulo, q.tempo_limite_segundos, q.disciplina_id,
        c.nome AS curso, d.nome AS disciplina,
        IF(q.tempo_limite_segundos IS NULL, NULL,
           GREATEST(0, q.tempo_limite_segundos - TIMESTAMPDIFF(SECOND, t.data_inicio, UTC_TIMESTAMP()))) AS tempo_restante
        FROM tentativa_quiz t JOIN quiz q ON q.id = t.quiz_id
        LEFT JOIN curso c ON c.id = q.curso_id
        LEFT JOIN disciplina d ON d.id = q.disciplina_id
        WHERE t.id = ? AND t.cliente_id = ?' . ($bloquear ? ' FOR UPDATE OF t' : ''), [$id, $aluno])->fetch();
    if (!$tentativa) {
        throw new ErroAplicacao('Tentativa não encontrada.', 404);
    }
    return $tentativa;
}

function respostas(int $id): array
{
    return consulta('SELECT pergunta_id, alternativa_ordem, resposta_texto, correta FROM resposta_usuario WHERE tentativa_quiz_id = ?',
        [$id])->fetchAll(PDO::FETCH_UNIQUE);
}

function salvarRespostas(int $id, int $aluno, array $entradas, bool $finalizar): array
{
    return transacao(function () use ($id, $aluno, $entradas, $finalizar) {
        $tentativa = dadosTentativa($id, $aluno, true);
        if ($tentativa['status'] !== 'em_andamento') {
            return ['finalizada' => true];
        }

        $expirou = $tentativa['tempo_restante'] === 0;
        $questoes = perguntas((int) $tentativa['quiz_id']);
        if (!$expirou && $entradas) {
            $gravar = banco()->prepare('INSERT INTO resposta_usuario
                (tentativa_quiz_id, pergunta_id, alternativa_ordem, resposta_texto, data_resposta, correta)
                VALUES (?, ?, ?, ?, UTC_TIMESTAMP(), ?) AS nova
                ON DUPLICATE KEY UPDATE alternativa_ordem = nova.alternativa_ordem, resposta_texto = nova.resposta_texto,
                data_resposta = nova.data_resposta, correta = nova.correta');

            foreach ($questoes as $questao) {
                if (!array_key_exists($questao['id'], $entradas)) {
                    continue;
                }

                $resposta = $entradas[$questao['id']];
                if ($resposta === '' || $resposta === null) {
                    consulta('DELETE FROM resposta_usuario WHERE tentativa_quiz_id = ? AND pergunta_id = ?', [$id, $questao['id']]);
                    continue;
                }

                $ordem = null;
                $valor = null;
                if ($questao['tipo'] === 'multiple_choice') {
                    $ordem = inteiro($resposta);
                    $opcao = $ordem ? ($questao['conteudo']['alternativas'][$ordem - 1] ?? null) : null;
                    if (!$opcao) {
                        throw new ErroAplicacao('Selecione uma alternativa válida.', 400);
                    }
                    $correta = $opcao['correta'];
                } else {
                    $valor = preg_replace('/\s+/u', ' ', texto($resposta));
                    if ($valor === '' || tamanho($valor) > 2000) {
                        throw new ErroAplicacao('A resposta deve ter até 2.000 caracteres.', 400);
                    }
                    $esperada = preg_replace('/\s+/u', ' ', texto($questao['conteudo']['resposta']));
                    $correta = preg_match('/^' . preg_quote($esperada, '/') . '$/iuD', $valor) === 1;
                }

                $gravar->execute([$id, $questao['id'], $ordem, $valor, (int) $correta]);
            }
        }

        if (!$finalizar && !$expirou) {
            return ['finalizada' => false];
        }

        $acertos = 0;
        $pontos = 0.0;
        $salvas = respostas($id);
        foreach ($questoes as $questao) {
            if ($salvas[$questao['id']]['correta'] ?? false) {
                $acertos++;
                $pontos += $questao['conteudo']['pontos'];
            }
        }
        $status = $expirou ? 'tempo_esgotado' : 'concluida';
        consulta('UPDATE tentativa_quiz SET data_fim = UTC_TIMESTAMP(), status = ?, pontuacao = ?, total_acertos = ? WHERE id = ?',
            [$status, $pontos, $acertos, $id]);

        return ['finalizada' => true];
    });
}

function rankingQuiz(int $id): array
{
    return consulta('SELECT t.id, t.cliente_id, c.nome, t.pontuacao, t.total_acertos, t.total_questoes, t.data_fim,
        RANK() OVER (ORDER BY t.pontuacao DESC, t.total_acertos DESC) AS posicao
        FROM tentativa_quiz t JOIN clientes c ON c.id = t.cliente_id
        WHERE t.quiz_id = ? AND t.status IN ("concluida", "tempo_esgotado")
        ORDER BY posicao, t.data_fim, t.id', [$id])->fetchAll();
}

function percentual(array $tentativa): int
{
    return (int) round(100 * $tentativa['total_acertos'] / max(1, $tentativa['total_questoes']));
}
