<?php

$consulta = http_build_query($_GET);
header('Location: frontend/webPages/login.html' . ($consulta ? '?' . $consulta : ''), true, 307);
exit;
