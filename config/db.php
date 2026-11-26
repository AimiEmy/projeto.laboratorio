<?php
declare(strict_types=1);

//Etapa 1 / 1.2 -- conexao PDO. Este arquivo NAO imprime nada.
//Credenciais locais: root/senha vazia (padrao XAMPP). Para sobrescrever,
//crie config/db.local.php (nao versionado) definindo as constantes abaixo.
if (is_file(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
}

if (!defined('DB_HOST')) {
    define('DB_HOST', '127.0.0.1');
}
if (!defined('DB_NOME')) {
    define('DB_NOME', 'planejador_estudos');
}
if (!defined('DB_USUARIO')) {
    define('DB_USUARIO', 'root');
}
if (!defined('DB_SENHA')) {
    define('DB_SENHA', '');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}

/**
 * Retorna a conexao PDO unica da requisicao.
 */
function conectar(): PDO
{
    static $conexao = null;

    if ($conexao instanceof PDO) {
        return $conexao;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=' . DB_CHARSET;
    $conexao = new PDO($dsn, DB_USUARIO, DB_SENHA, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $conexao;
}
