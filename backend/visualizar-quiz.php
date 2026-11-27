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

$idQuiz = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$idQuiz) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "ID do quiz inválido."
    ]);

    exit;
}

try {

    $sqlQuiz = "
        SELECT id, titulo, descricao
        FROM Quizzes
        WHERE id = :idQuiz
          AND id_Professor = :idProfessor
        LIMIT 1
    ";

    $stmtQuiz = $pdo->prepare($sqlQuiz);

    $stmtQuiz->execute([
        ":idQuiz" => $idQuiz,
        ":idProfessor" => $_SESSION["usuario_id"]
    ]);

    $quiz = $stmtQuiz->fetch(PDO::FETCH_ASSOC);

    if (!$quiz) {
        http_response_code(404);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Quiz não encontrado."
        ]);

        exit;
    }

    $sqlAtividades = "
        SELECT id, tipo, ordem, conteudo
        FROM Atividades
        WHERE id_Quiz = :idQuiz
        ORDER BY ordem ASC
    ";

    $stmtAtividades = $pdo->prepare($sqlAtividades);

    $stmtAtividades->execute([
        ":idQuiz" => $idQuiz
    ]);

    $atividades = $stmtAtividades->fetchAll(PDO::FETCH_ASSOC);

    foreach ($atividades as &$atividade) {
        $atividade["conteudo"] = json_decode(
            $atividade["conteudo"],
            true
        );

        if (!is_array($atividade["conteudo"])) {
            throw new RuntimeException("Conteúdo de atividade inválido.");
        }
    }

    unset($atividade);

    echo json_encode([
        "sucesso" => true,
        "quiz" => $quiz,
        "atividades" => $atividades
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Não foi possível carregar o quiz."
    ]);
}
