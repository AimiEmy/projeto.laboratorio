<?php
declare(strict_types=1);

//Apoio ao servidor embutido do PHP: bloqueia /config/ e /sql/.
$caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (preg_match('#/(config|sql)(/|$)#i', $caminho)) {
    http_response_code(404);
    exit;
}

$arquivo = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, rawurldecode($caminho));

if ($caminho !== '/' && is_file($arquivo)) {
    return false;
}

$index = __DIR__ . DIRECTORY_SEPARATOR . 'index.php';
if (is_file($index)) {
    require $index;
    exit;
}

return false;
