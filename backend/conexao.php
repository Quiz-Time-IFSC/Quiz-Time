<?php

function configuracao(string $nome, string $padrao = ''): string
{
    static $arquivo;
    $arquivo ??= is_file(__DIR__ . '/../.env')
        ? (parse_ini_file(__DIR__ . '/../.env', false, INI_SCANNER_RAW) ?: [])
        : [];

    $valor = getenv($nome);
    return $valor === false ? ($arquivo[$nome] ?? $padrao) : $valor;
}

function banco(): PDO
{
    static $pdo;
    if ($pdo === null) {
        $host = configuracao('DB_HOST', 'db');
        $porta = configuracao('DB_PORT', '3306');
        $nome = configuracao('DB_NAME', 'quiz_time_db');
        $socket = configuracao('DB_SOCKET');
        $endereco = $socket === '' ? "host=$host;port=$porta" : "unix_socket=$socket";
        $pdo = new PDO(
            "mysql:$endereco;dbname=$nome;charset=utf8mb4",
            configuracao('DB_USER', 'quiz_time_user'),
            configuracao('DB_PASS'),
            [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
        );
        $pdo->exec("SET time_zone = '+00:00'");
    }

    return $pdo;
}
