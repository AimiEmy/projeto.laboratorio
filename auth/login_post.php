<?php
declare(strict_types=1);

//Etapa 1 / 1.7 -- processa o login.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';

$email = mb_strtolower(post('email'));
$senha = post('senha');

if ($email === '' || $senha === '') {
    definir_flash('erro', 'Informe e-mail e senha.');
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

try {
    $pdo = conectar();
    $buscar = $pdo->prepare('SELECT id, nome, senha FROM usuarios WHERE email = :email');
    $buscar->execute([':email' => $email]);
    $usuario = $buscar->fetch();
} catch (PDOException $erro) {
    definir_flash('erro', 'Não foi possível entrar. Tente novamente.');
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

if ($usuario === false || !password_verify($senha, $usuario['senha'])) {
    definir_flash('erro', 'E-mail ou senha incorretos.');
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

fazer_login((int) $usuario['id'], (string) $usuario['nome']);

$destino = $_SESSION['destino_apos_login'] ?? 'index.php';
unset($_SESSION['destino_apos_login']);

if (!is_string($destino) || $destino === '' || str_starts_with($destino, '//')) {
    $destino = 'index.php';
}

header('Location: ' . (str_starts_with($destino, '/') ? $destino : base_url($destino)));
exit;
