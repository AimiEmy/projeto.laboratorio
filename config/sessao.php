<?php
declare(strict_types=1);

//Etapa 1 / 1.3 -- helpers de sessao. Este arquivo NAO imprime nada.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Usuario autenticado na sessao atual, ou null.
 */
function usuario_logado(): ?array
{
    if (!isset($_SESSION['usuario_id'], $_SESSION['usuario_nome'])) {
        return null;
    }

    return [
        'id'   => (int) $_SESSION['usuario_id'],
        'nome' => (string) $_SESSION['usuario_nome'],
    ];
}

/**
 * Verifica se ha sessao ativa.
 */
function esta_logado(): bool
{
    return usuario_logado() !== null;
}

/**
 * Id do usuario logado, ou 0 quando nao ha sessao.
 */
function usuario_logado_id(): int
{
    $usuario = usuario_logado();
    return $usuario['id'] ?? 0;
}

/**
 * Impede que paginas internas sejam exibidas pelo botao "voltar" apos logout.
 */
function impedir_cache(): void
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

/**
 * Exige sessao ativa; redireciona ao login caso contrario.
 */
function exigir_login(): void
{
    impedir_cache();

    if (esta_logado()) {
        return;
    }

    $_SESSION['destino_apos_login'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

/**
 * Registra o usuario na sessao apos autenticacao.
 */
function fazer_login(int $usuario_id, string $nome): void
{
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['usuario_nome'] = $nome;
    unset($_SESSION['destino_apos_login']);
}

/**
 * Encerra a sessao e remove o cookie de sessao.
 */
function fazer_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

/**
 * URL absoluta a partir da raiz do projeto (para links e redirecionamentos).
 */
function base_url(string $caminho = ''): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $diretorio = str_replace('\\', '/', dirname($script));
    $partes = array_values(array_filter(
        explode('/', trim($diretorio, '/')),
        static fn (string $parte): bool => $parte !== ''
    ));
    $pastas_internas = [
        'auth', 'config', 'includes', 'materias', 'compromissos',
        'plano', 'config_app', 'sql', 'assets',
    ];

    while ($partes !== [] && in_array(end($partes), $pastas_internas, true)) {
        array_pop($partes);
    }

    $raiz = $partes === [] ? '' : '/' . implode('/', $partes);

    return $raiz . '/' . ltrim($caminho, '/');
}

/**
 * Grava mensagem flash (erro/sucesso) para a proxima pagina.
 */
function definir_flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

/**
 * Consome e remove a mensagem flash atual.
 */
function consumir_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
