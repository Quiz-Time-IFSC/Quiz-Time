<?php

require_once __DIR__ . '/app.php';

const DIFICULDADES = ['facil' => 'Fácil', 'medio' => 'Médio', 'dificil' => 'Difícil'];

const QUIZ_COM_CATALOGO = '
    SELECT q.*, c.nome AS curso, d.nome AS disciplina,
        (SELECT COUNT(*) FROM pergunta p WHERE p.quiz_id = q.id) AS quantidade_atividades,
        (SELECT COUNT(*) FROM tentativa_quiz t WHERE t.quiz_id = q.id) AS tentativas,
        (SELECT COUNT(*) FROM tentativa_quiz t WHERE t.quiz_id = q.id AND t.status IN ("concluida", "tempo_esgotado")) AS concluidas
    FROM quiz q
    LEFT JOIN curso c ON c.id = q.curso_id
    LEFT JOIN disciplina d ON d.id = q.disciplina_id
';

function quizProfessor(int $id, int $professor, bool $bloquear = false): array
{
    $quiz = consulta(QUIZ_COM_CATALOGO . ' WHERE q.id = ? AND q.cliente_id = ?' . ($bloquear ? ' FOR UPDATE' : ''),
        [$id, $professor])->fetch();
    if (!$quiz) {
        throw new ErroAplicacao('Quiz não encontrado.', 404);
    }
    return $quiz;
}

function perguntas(int $id): array
{
    $perguntas = consulta('SELECT id, tipo, ordem, enunciado, pontos, conteudo FROM pergunta WHERE quiz_id = ? ORDER BY ordem', [$id])->fetchAll();
    foreach ($perguntas as &$pergunta) {
        $pergunta['conteudo'] = [
            'pergunta' => $pergunta['enunciado'],
            'pontos' => (float) $pergunta['pontos']
        ] + json_decode($pergunta['conteudo'], true, 512, JSON_THROW_ON_ERROR);
        unset($pergunta['enunciado'], $pergunta['pontos']);
    }
    return $perguntas;
}

function catalogo(): array
{
    $cursos = consulta('SELECT id, nome FROM curso WHERE ativo = 1 ORDER BY nome')->fetchAll();
    $disciplinas = consulta('SELECT cd.curso_id, d.id, d.nome FROM curso_disciplina cd
        JOIN disciplina d ON d.id = cd.disciplina_id WHERE d.ativo = 1 ORDER BY d.nome')->fetchAll();
    $porCurso = [];
    foreach ($disciplinas as $disciplina) {
        $porCurso[$disciplina['curso_id']][] = ['id' => $disciplina['id'], 'nome' => $disciplina['nome']];
    }
    foreach ($cursos as &$curso) {
        $curso['disciplinas'] = $porCurso[$curso['id']] ?? [];
    }
    return $cursos;
}

function salvarQuiz(array $dados, int $professor, ?int $id = null): array
{
    $titulo = texto($dados['titulo'] ?? null);
    $descricao = texto($dados['descricao'] ?? null);
    $atividades = $dados['atividades'] ?? null;
    $curso = inteiro($dados['curso_id'] ?? null);
    $disciplina = inteiro($dados['disciplina_id'] ?? null);
    $dificuldade = $dados['dificuldade'] ?? null;
    $status = $dados['status'] ?? null;
    $visibilidade = $dados['visibilidade'] ?? null;
    $tempo = inteiro($dados['tempo_limite_segundos'] ?? null);
    $convites = array_unique(preg_split('/[\s,;]+/', texto($dados['convites'] ?? null), -1, PREG_SPLIT_NO_EMPTY));

    if ($titulo === '' || tamanho($titulo) > 150 || strlen($descricao) > 65000 || !is_array($atividades) || !array_is_list($atividades)) {
        throw new ErroAplicacao('Verifique o título, a descrição e as atividades.', 400);
    }
    if ($status !== null && !in_array($status, ['publicado', 'rascunho'], true)
        || $visibilidade !== null && !in_array($visibilidade, ['publico', 'privado'], true)
        || $dificuldade !== null && !in_array($dificuldade, array_keys(DIFICULDADES), true)
        || isset($dados['tempo_limite_segundos']) && (!$tempo || $tempo > 86400)) {
        throw new ErroAplicacao('Verifique a dificuldade, a visibilidade e o tempo limite.', 400);
    }

    $perguntas = [];
    $totalPontos = 0;
    foreach ($atividades as $indice => $atividade) {
        $numero = $indice + 1;
        $tipo = $atividade['tipo'] ?? null;
        $pergunta = texto($atividade['pergunta'] ?? null);
        $pontos = filter_var($atividade['pontos'] ?? 1, FILTER_VALIDATE_FLOAT);
        if ($pergunta === '' || strlen($pergunta) > 65000 || $pontos === false || $pontos < 0.01 || $pontos > 9999) {
            throw new ErroAplicacao("Verifique o enunciado e a pontuação da questão $numero.", 400);
        }
        if ($tipo === 'multiple_choice') {
            $alternativas = $atividade['alternativas'] ?? null;
            if (!is_array($alternativas) || !array_is_list($alternativas) || count($alternativas) < 2) {
                throw new ErroAplicacao("Inclua ao menos duas alternativas na questão $numero.", 400);
            }
            $conteudo = ['alternativas' => []];
            $corretas = 0;
            foreach ($alternativas as $alternativa) {
                $opcao = texto($alternativa['texto'] ?? null);
                if ($opcao === '' || tamanho($opcao) > 200) {
                    throw new ErroAplicacao("Preencha todas as alternativas da questão $numero com até 200 caracteres.", 400);
                }
                $correta = ($alternativa['correta'] ?? false) === true;
                $corretas += (int) $correta;
                $conteudo['alternativas'][] = ['texto' => $opcao, 'correta' => $correta];
            }
            if ($corretas !== 1) {
                throw new ErroAplicacao("Marque uma alternativa correta na questão $numero.", 400);
            }
        } elseif ($tipo === 'text') {
            $resposta = texto($atividade['resposta'] ?? null);
            if ($resposta === '' || tamanho($resposta) > 2000) {
                throw new ErroAplicacao("Informe a resposta esperada para a questão $numero, com até 2.000 caracteres.", 400);
            }
            $conteudo = ['resposta' => $resposta];
        } else {
            throw new ErroAplicacao("O tipo da questão $numero é inválido.", 400);
        }
        $pontos = round($pontos, 2);
        $totalPontos += (int) round($pontos * 100);
        $perguntas[] = [$pergunta, $tipo, json_encode($conteudo, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), $pontos, $numero];
    }

    if ($totalPontos > 99999999) {
        throw new ErroAplicacao('A soma dos pontos ultrapassa o limite de 999.999,99.', 400);
    }

    return transacao(function () use ($dados, $id, $professor, $titulo, $descricao, $disciplina, $curso, $status, $visibilidade, $dificuldade, $tempo, $perguntas, $convites) {
        if ($id !== null) {
            $anterior = quizProfessor($id, $professor, true);
            // A leitura com bloqueio compartilha a ordem de locks com o início de uma tentativa.
            $tentativa = consulta('SELECT id FROM tentativa_quiz WHERE quiz_id = ? LIMIT 1 FOR UPDATE', [$id])->fetch();
            if ($tentativa || !$anterior['ativo']) {
                throw new ErroAplicacao('Este quiz está desativado ou já tem tentativas e não pode ser editado.', 409);
            }
        }

        $cursoId = array_key_exists('curso_id', $dados) ? $curso : ($anterior['curso_id'] ?? null);
        $disciplinaId = array_key_exists('disciplina_id', $dados) ? $disciplina : ($anterior['disciplina_id'] ?? null);
        if ($cursoId !== null && !consulta('SELECT 1 FROM curso_disciplina cd JOIN curso c ON c.id = cd.curso_id
            JOIN disciplina d ON d.id = cd.disciplina_id
            WHERE c.id = ? AND d.id = ? AND c.ativo = 1 AND d.ativo = 1', [$cursoId, $disciplinaId])->fetchColumn()) {
            throw new ErroAplicacao('Selecione uma disciplina do curso escolhido.', 400);
        }

        $situacao = $status ?? $anterior['status'] ?? 'rascunho';
        if ($situacao === 'publicado' && !$perguntas) {
            throw new ErroAplicacao('Adicione pelo menos uma atividade para publicar o quiz.', 400);
        }
        $acesso = $visibilidade ?? $anterior['visibilidade'] ?? 'publico';
        $limite = array_key_exists('tempo_limite_segundos', $dados) ? $tempo : ($anterior['tempo_limite_segundos'] ?? null);
        $nivel = $dificuldade ?? $anterior['dificuldade'] ?? null;

        $alunos = [];
        if ($acesso === 'privado') {
            foreach ($convites as $email) {
                $aluno = consulta("SELECT id FROM clientes WHERE email = ? AND tipo = 'aluno' AND ativo = 1", [$email])->fetchColumn();
                if (!$aluno) {
                    throw new ErroAplicacao("Aluno cadastrado não encontrado para o e-mail $email.", 400);
                }
                $alunos[(int) $aluno] = true;
            }
        }

        if ($id === null) {
            consulta("INSERT INTO quiz (titulo, descricao, curso_id, disciplina_id, dificuldade, tempo_limite_segundos, status, visibilidade, cliente_id, data_publicacao)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, IF(? = 'publicado', UTC_TIMESTAMP(), NULL))",
                [$titulo, $descricao, $cursoId, $disciplinaId, $nivel, $limite, $situacao, $acesso, $professor, $situacao]);
            $id = (int) banco()->lastInsertId();
        } else {
            consulta("UPDATE quiz SET titulo = ?, descricao = ?, curso_id = ?, disciplina_id = ?, dificuldade = ?, tempo_limite_segundos = ?,
                status = ?, visibilidade = ?, data_publicacao = IF(? = 'publicado', COALESCE(data_publicacao, UTC_TIMESTAMP()), NULL)
                WHERE id = ?", [$titulo, $descricao, $cursoId, $disciplinaId, $nivel, $limite, $situacao, $acesso, $situacao, $id]);
            consulta('DELETE FROM pergunta WHERE quiz_id = ?', [$id]);
        }

        $inserir = banco()->prepare('INSERT INTO pergunta (quiz_id, enunciado, tipo, conteudo, pontos, ordem) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($perguntas as $pergunta) {
            $inserir->execute([$id, ...$pergunta]);
        }

        if (array_key_exists('convites', $dados) || $acesso === 'publico') {
            consulta('DELETE FROM quiz_clientes WHERE quiz_id = ?', [$id]);
            foreach (array_keys($alunos) as $aluno) {
                consulta('INSERT INTO quiz_clientes (quiz_id, cliente_id) VALUES (?, ?)', [$id, $aluno]);
            }
        }
        return ['idQuiz' => $id, 'mensagem' => $situacao === 'publicado' ? 'Quiz publicado.' : 'Rascunho salvo.'];
    });
}

function idQuiz(mixed $valor): int
{
    return inteiro($valor) ?? throw new ErroAplicacao('ID do quiz inválido.', 400);
}
