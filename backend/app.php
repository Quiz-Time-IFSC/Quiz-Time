<?php

require_once __DIR__ . '/conexao.php';

class ErroAplicacao extends RuntimeException
{
}

function sessao(): void
{
    session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);
    header('Cache-Control: no-store');
}

function usuario(): ?array
{
    if (!isset($_SESSION['usuario_id'], $_SESSION['usuario_tipo'])) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['usuario_id'],
        'nome' => $_SESSION['usuario_nome'],
        'tipo' => $_SESSION['usuario_tipo']
    ];
}

function exigirUsuario(?string $tipo = null): array
{
    $usuario = usuario();
    if (!$usuario) {
        throw new ErroAplicacao('Entre na sua conta para continuar.', 401);
    }
    if ($tipo !== null && $usuario['tipo'] !== $tipo) {
        throw new ErroAplicacao('Sua conta não tem acesso a esta página.', 403);
    }
    return $usuario;
}

function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function validarCsrf(mixed $token): void
{
    if (!is_string($token) || !hash_equals(csrf(), $token)) {
        throw new ErroAplicacao('Atualize a página e tente novamente.', 403);
    }
}

function api(string $metodo, callable $acao): void
{
    sessao();
    header('Content-Type: application/json; charset=UTF-8');
    try {
        if ($_SERVER['REQUEST_METHOD'] !== $metodo) {
            header("Allow: $metodo");
            throw new ErroAplicacao('Método não permitido.', 405);
        }

        $dados = [];
        if ($metodo === 'POST') {
            if (!preg_match('~^application/json(?:\s*;|$)~i', $_SERVER['CONTENT_TYPE'] ?? '')) {
                throw new ErroAplicacao('Envie os dados em JSON.', 415);
            }
            $dados = json_decode(file_get_contents('php://input'), true);
            if (!is_array($dados)) {
                throw new ErroAplicacao('Dados inválidos.', 400);
            }
        }
        echo json_encode(['sucesso' => true] + $acao($dados), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (ErroAplicacao $erro) {
        http_response_code($erro->getCode());
        echo json_encode(['sucesso' => false, 'mensagem' => $erro->getMessage()], JSON_UNESCAPED_UNICODE);
    } catch (Throwable $erro) {
        error_log((string) $erro);
        http_response_code(500);
        echo json_encode(['sucesso' => false, 'mensagem' => 'O servidor não pôde concluir a operação.']);
    }
}

function consulta(string $sql, array $dados = []): PDOStatement
{
    $stmt = banco()->prepare($sql);
    $stmt->execute($dados);
    return $stmt;
}

function transacao(callable $acao): mixed
{
    $pdo = banco();
    $pdo->beginTransaction();
    try {
        $resultado = $acao();
        $pdo->commit();
        return $resultado;
    } catch (Throwable $erro) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erro;
    }
}

function inteiro(mixed $valor): ?int
{
    return filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
}

function texto(mixed $valor): string
{
    return is_string($valor) ? trim($valor) : '';
}

function tamanho(string $valor): int
{
    return preg_match_all('/./us', $valor);
}
