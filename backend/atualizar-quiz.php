<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

require_once "conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Você precisa estar logado."
    ]);

    exit;
}

$dados = json_decode(file_get_contents("php://input"), true);

if (!is_array($dados)) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Dados inválidos."
    ]);

    exit;
}

$idQuiz = filter_var($dados["id"] ?? null, FILTER_VALIDATE_INT);
$titulo = trim($dados["titulo"] ?? "");
$descricao = trim($dados["descricao"] ?? "");
$atividades = $dados["atividades"] ?? [];

if (!$idQuiz || $titulo === "" || !is_array($atividades) || count($atividades) === 0) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Preencha os dados do quiz e adicione pelo menos uma atividade."
    ]);

    exit;
}

// Valida as atividades antes de iniciar a transação
foreach ($atividades as $atividade) {

    if (!is_array($atividade)) {
        http_response_code(400);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Uma das atividades possui dados inválidos."
        ]);

        exit;
    }

    $tipo = $atividade["tipo"] ?? "";
    $pergunta = trim($atividade["pergunta"] ?? "");
    $pontos = filter_var(
        $atividade["pontos"] ?? 1,
        FILTER_VALIDATE_INT
    );

    if (
        $pergunta === "" ||
        !$pontos ||
        $pontos < 1 ||
        !in_array($tipo, ["multiple_choice", "text"], true)
    ) {
        http_response_code(400);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Verifique o tipo, a pergunta e a pontuação das atividades."
        ]);

        exit;
    }

    if ($tipo === "multiple_choice") {

        $alternativas = $atividade["alternativas"] ?? [];

        if (!is_array($alternativas) || count($alternativas) < 2) {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Cada questão precisa de pelo menos duas alternativas."
            ]);

            exit;
        }

        $quantidadeCorretas = 0;

        foreach ($alternativas as $alternativa) {

            if (
                !is_array($alternativa) ||
                trim($alternativa["texto"] ?? "") === ""
            ) {
                http_response_code(400);

                echo json_encode([
                    "sucesso" => false,
                    "mensagem" => "Preencha todas as alternativas."
                ]);

                exit;
            }

            if (($alternativa["correta"] ?? false) === true) {
                $quantidadeCorretas++;
            }
        }

        if ($quantidadeCorretas !== 1) {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Cada questão precisa ter exatamente uma alternativa correta."
            ]);

            exit;
        }
    }

    if ($tipo === "text" && trim($atividade["resposta"] ?? "") === "") {
        http_response_code(400);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe a resposta esperada para cada questão de texto."
        ]);

        exit;
    }
}

try {

    $pdo->beginTransaction();

    // Confirma que o quiz pertence ao professor autenticado
    $sqlVerificar = "
        SELECT id
        FROM Quizzes
        WHERE id = :idQuiz
          AND id_Professor = :idProfessor
        FOR UPDATE
    ";

    $stmtVerificar = $pdo->prepare($sqlVerificar);

    $stmtVerificar->execute([
        ":idQuiz" => $idQuiz,
        ":idProfessor" => $_SESSION["usuario_id"]
    ]);

    if (!$stmtVerificar->fetch()) {

        $pdo->rollBack();

        http_response_code(404);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Quiz não encontrado."
        ]);

        exit;
    }

    // Atualiza os dados principais do quiz
    $sqlQuiz = "
        UPDATE Quizzes
        SET titulo = :titulo,
            descricao = :descricao
        WHERE id = :idQuiz
          AND id_Professor = :idProfessor
    ";

    $stmtQuiz = $pdo->prepare($sqlQuiz);

    $stmtQuiz->execute([
        ":titulo" => $titulo,
        ":descricao" => $descricao,
        ":idQuiz" => $idQuiz,
        ":idProfessor" => $_SESSION["usuario_id"]
    ]);

    // Remove as atividades anteriores
    $sqlExcluirAtividades = "
        DELETE FROM Atividades
        WHERE id_Quiz = :idQuiz
    ";

    $stmtExcluir = $pdo->prepare($sqlExcluirAtividades);

    $stmtExcluir->execute([
        ":idQuiz" => $idQuiz
    ]);

    // Prepara a inserção das novas atividades
    $sqlAtividade = "
        INSERT INTO Atividades (id_Quiz, tipo, ordem, conteudo)
        VALUES (:idQuiz, :tipo, :ordem, :conteudo)
    ";

    $stmtAtividade = $pdo->prepare($sqlAtividade);

    foreach ($atividades as $indice => $atividade) {

        $tipo = $atividade["tipo"];

        if ($tipo === "multiple_choice") {

            $conteudo = [
                "pergunta" => trim($atividade["pergunta"]),
                "alternativas" => array_map(
                    function ($alternativa) {
                        return [
                            "texto" => trim($alternativa["texto"]),
                            "correta" => $alternativa["correta"] === true
                        ];
                    },
                    $atividade["alternativas"]
                ),
                "pontos" => (int) $atividade["pontos"]
            ];

        } else {

            $conteudo = [
                "pergunta" => trim($atividade["pergunta"]),
                "resposta" => trim($atividade["resposta"]),
                "pontos" => (int) $atividade["pontos"]
            ];
        }

        $stmtAtividade->execute([
            ":idQuiz" => $idQuiz,
            ":tipo" => $tipo,
            ":ordem" => $indice + 1,
            ":conteudo" => json_encode(
                $conteudo,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            )
        ]);
    }

    $pdo->commit();

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Quiz atualizado com sucesso!"
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Não foi possível atualizar o quiz."
    ]);
}
