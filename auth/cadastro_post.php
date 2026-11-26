<?php
declare(strict_types=1);

//Etapa 1 / 1.6 -- processa o cadastro.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';

$nome = post('nome');
$email = mb_strtolower(post('email'));
$senha = post('senha');
$confirmar = post('confirmar_senha');

if (!validar_nome($nome) || !validar_email($email)) {
    definir_flash('erro', 'Informe um nome e um e-mail válidos.');
    header('Location: ' . base_url('auth/cadastro.php'));
    exit;
}

if (!validar_senha($senha)) {
    definir_flash('erro', 'A senha deve ter pelo menos 8 caracteres.');
    header('Location: ' . base_url('auth/cadastro.php'));
    exit;
}

if ($senha !== $confirmar) {
    definir_flash('erro', 'As senhas não coincidem.');
    header('Location: ' . base_url('auth/cadastro.php'));
    exit;
}

try {
    $pdo = conectar();

    $verificar = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
    $verificar->execute([':email' => $email]);
    if ($verificar->fetch() !== false) {
        definir_flash('erro', 'Esse e-mail já está cadastrado.');
        header('Location: ' . base_url('auth/cadastro.php'));
        exit;
    }

    $pdo->beginTransaction();

    $inserir = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)'
    );
    $inserir->execute([
        ':nome'  => $nome,
        ':email' => $email,
        ':senha' => password_hash($senha, PASSWORD_DEFAULT),
    ]);
    $id = (int) $pdo->lastInsertId();

    $config = $pdo->prepare(
        'INSERT INTO config (usuario_id, bloco_minimo, hora_limite) VALUES (:usuario_id, 30, 21)'
    );
    $config->execute([':usuario_id' => $id]);

    $pdo->commit();
} catch (PDOException $erro) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    definir_flash('erro', 'Não foi possível cadastrar. Tente novamente.');
    header('Location: ' . base_url('auth/cadastro.php'));
    exit;
}

fazer_login($id, $nome);
definir_flash('sucesso', 'Conta criada com sucesso.');
header('Location: ' . base_url('index.php'));
exit;
