<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexao.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Método não permitido."
    ]);

    exit;
}


$dados = json_decode(
    file_get_contents("php://input"),
    true
);


$nome = trim($dados["nome"] ?? "");
$email = trim($dados["email"] ?? "");
$senha = $dados["senha"] ?? "";
$tipo = $dados["tipo"] ?? "";


if ($nome === "" || $email === "" || $senha === "" || $tipo === "") {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Preencha todos os campos."
    ]);

    exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Informe um e-mail válido."
    ]);

    exit;
}


if (!in_array($tipo, ["aluno", "professor"], true)) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Tipo de usuário inválido."
    ]);

    exit;
}


if (strlen($senha) < 6) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "A senha deve ter pelo menos 6 caracteres."
    ]);

    exit;
}


try {

    $sql = "
        SELECT id
        FROM Clientes
        WHERE email = :email
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":email" => $email
    ]);

    if ($stmt->fetch()) {

        http_response_code(409);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Este e-mail já está cadastrado."
        ]);

        exit;
    }


    $senhaHash = password_hash(
        $senha,
        PASSWORD_DEFAULT
    );


    $sql = "
        INSERT INTO Clientes
        (nome, email, senha, tipo)
        VALUES
        (:nome, :email, :senha, :tipo)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nome" => $nome,
        ":email" => $email,
        ":senha" => $senhaHash,
        ":tipo" => $tipo
    ]);


    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Cadastro realizado com sucesso."
    ]);


} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro interno do servidor."
    ]);
}