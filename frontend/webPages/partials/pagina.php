<?php

require_once __DIR__ . '/../../../backend/app.php';

function escapar(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function jsonPagina(mixed $dados): string
{
    return json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
}

function erroPagina(Throwable $erro, string $voltar): never
{
    $conhecido = $erro instanceof ErroAplicacao;
    $status = $conhecido ? $erro->getCode() : 500;
    if (!$conhecido) {
        error_log((string) $erro);
    }
    http_response_code($status);
    $mensagem = $conhecido ? $erro->getMessage() : 'O servidor não pôde carregar esta página.';
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>QuizTime IFSC</title>
        <link rel="stylesheet" href="../css/global.css">
        <link rel="stylesheet" href="../css/quiz.css">
    </head>
    <body>
        <main class="quiz-detalhes">
            <h1><?= escapar($mensagem) ?></h1>
            <a class="btn btn-outline" href="<?= escapar($voltar) ?>">Voltar</a>
        </main>
    </body>
    </html>
    <?php
    exit;
}

function redirecionar(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function dadosPagina(callable $buscar, ?string $tipo = 'aluno'): array
{
    sessao();
    $usuario = usuario();
    if (!$usuario) {
        redirecionar('login.html');
    }
    if ($tipo === 'aluno' && $usuario['tipo'] === 'professor') {
        redirecionar('home.html');
    }
    try {
        return [$usuario, $buscar($usuario)];
    } catch (Throwable $erro) {
        erroPagina($erro, $usuario['tipo'] === 'professor' ? 'home.html' : 'dashboard.php');
    }
}

function iniciais(string $nome): string
{
    preg_match_all('/(?:^|\s)(\S)/u', trim($nome), $letras);
    return strtr(strtoupper(implode('', array_slice($letras[1], 0, 2))), [
        'á' => 'Á', 'ã' => 'Ã', 'â' => 'Â', 'à' => 'À', 'ç' => 'Ç', 'é' => 'É',
        'ê' => 'Ê', 'í' => 'Í', 'ó' => 'Ó', 'ô' => 'Ô', 'õ' => 'Õ', 'ú' => 'Ú'
    ]);
}

function nomeRanking(string $nome): string
{
    $partes = preg_split('/\s+/u', trim($nome));
    return count($partes) > 1 ? $partes[0] . ' ' . iniciais(end($partes)) . '.' : $partes[0];
}
