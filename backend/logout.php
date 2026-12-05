<?php

require_once __DIR__ . '/app.php';

api('POST', function (): array {
    $_SESSION = [];
    session_destroy();
    return [];
});
