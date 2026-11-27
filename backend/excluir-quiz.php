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

$idQuiz = filter_var(
    $dados["id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$idQuiz) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "ID do quiz inválido."
    ]);

    exit;
}

try {

    $pdo->beginTransaction();

    // Verifica se o quiz pertence ao professor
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

    // Exclui as atividades associadas
    $sqlAtividades = "
        DELETE FROM Atividades
        WHERE id_Quiz = :idQuiz
    ";

    $stmtAtividades = $pdo->prepare($sqlAtividades);

    $stmtAtividades->execute([
        ":idQuiz" => $idQuiz
    ]);

    // Exclui o quiz
    $sqlQuiz = "
        DELETE FROM Quizzes
        WHERE id = :idQuiz
          AND id_Professor = :idProfessor
    ";

    $stmtQuiz = $pdo->prepare($sqlQuiz);

    $stmtQuiz->execute([
        ":idQuiz" => $idQuiz,
        ":idProfessor" => $_SESSION["usuario_id"]
    ]);

    $pdo->commit();

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Quiz excluído com sucesso."
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Não foi possível excluir o quiz."
    ]);
}
