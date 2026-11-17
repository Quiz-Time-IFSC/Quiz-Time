<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

require_once "conexao.php";

// Verifica se o usuário está autenticado
if (!isset($_SESSION["usuario_id"])) {
    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Você precisa estar logado para criar um quiz."
    ]);

    exit;
}

// Recebe os dados enviados pelo JavaScript
$dados = json_decode(file_get_contents("php://input"), true);

if (!is_array($dados)) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Dados inválidos."
    ]);

    exit;
}

// Recupera os dados principais
$titulo = trim($dados["titulo"] ?? "");
$descricao = trim($dados["descricao"] ?? "");
$atividades = $dados["atividades"] ?? [];

// O professor é identificado pela sessão
$idProfessor = $_SESSION["usuario_id"];

// Validação dos dados
if ($titulo === "") {
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Informe o título do quiz."
    ]);

    exit;
}

if (!is_array($atividades) || count($atividades) === 0) {
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Adicione pelo menos uma atividade."
    ]);

    exit;
}

// Valida cada atividade antes de iniciar a transação
foreach ($atividades as $atividade) {

    if (!is_array($atividade)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Uma das atividades possui dados inválidos."
        ]);

        exit;
    }

    $tipo = $atividade["tipo"] ?? "";
    $pergunta = trim($atividade["pergunta"] ?? "");

    if ($pergunta === "") {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Todas as atividades precisam ter uma pergunta."
        ]);

        exit;
    }

    if (!in_array($tipo, ["multiple_choice", "text"], true)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Tipo de atividade inválido."
        ]);

        exit;
    }

    if ($tipo === "multiple_choice") {

        $alternativas = $atividade["alternativas"] ?? [];

        if (!is_array($alternativas) || count($alternativas) < 2) {
            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Uma questão de múltipla escolha precisa de pelo menos duas alternativas."
            ]);

            exit;
        }

        $quantidadeCorretas = 0;

        foreach ($alternativas as $alternativa) {

            if (
                !is_array($alternativa) ||
                trim($alternativa["texto"] ?? "") === ""
            ) {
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
            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Cada questão precisa ter exatamente uma alternativa correta."
            ]);

            exit;
        }
    }

    if ($tipo === "text" && trim($atividade["resposta"] ?? "") === "") {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe a resposta esperada para a questão de texto."
        ]);

        exit;
    }
}

// Inicia a transação
try {

    $pdo->beginTransaction();

    // Insere o quiz
    $sqlQuiz = "
        INSERT INTO Quizzes (titulo, descricao, id_Professor)
        VALUES (:titulo, :descricao, :idProfessor)
    ";

    $stmtQuiz = $pdo->prepare($sqlQuiz);

    $stmtQuiz->execute([
        ":titulo" => $titulo,
        ":descricao" => $descricao,
        ":idProfessor" => $idProfessor
    ]);

    // Recupera o ID do quiz recém-criado
    $idQuiz = $pdo->lastInsertId();

    // Prepara a inserção das atividades
    $sqlAtividade = "
        INSERT INTO Atividades (id_Quiz, tipo, ordem, conteudo)
        VALUES (:idQuiz, :tipo, :ordem, :conteudo)
    ";

    $stmtAtividade = $pdo->prepare($sqlAtividade);

    // Insere cada atividade
    foreach ($atividades as $indice => $atividade) {

        $tipo = $atividade["tipo"];

        // Monta o conteúdo específico de cada tipo
        if ($tipo === "multiple_choice") {

            $conteudo = [
                "pergunta" => trim($atividade["pergunta"]),
                "alternativas" => $atividade["alternativas"],
                "pontos" => (int) ($atividade["pontos"] ?? 1)
            ];

        } else {

            $conteudo = [
                "pergunta" => trim($atividade["pergunta"]),
                "resposta" => trim($atividade["resposta"]),
                "pontos" => (int) ($atividade["pontos"] ?? 1)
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

    // Confirma todas as inserções
    $pdo->commit();

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Quiz cadastrado com sucesso!",
        "idQuiz" => $idQuiz
    ]);

} catch (Throwable $e) {

    // Desfaz as inserções em caso de erro
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Não foi possível salvar o quiz."
    ]);
}
