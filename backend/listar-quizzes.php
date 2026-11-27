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

try {

    $idProfessor = $_SESSION["usuario_id"];

    $sql = "
        SELECT
            q.id,
            q.titulo,
            q.descricao,
            COUNT(a.id) AS quantidade_atividades
        FROM Quizzes q
        LEFT JOIN Atividades a ON a.id_Quiz = q.id
        WHERE q.id_Professor = :idProfessor
        GROUP BY q.id, q.titulo, q.descricao
        ORDER BY q.id DESC
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":idProfessor" => $idProfessor
    ]);

    $quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "sucesso" => true,
        "usuario" => [
            "nome" => $_SESSION["usuario_nome"]
        ],
        "quizzes" => $quizzes
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Não foi possível carregar os quizzes."
    ]);

}
