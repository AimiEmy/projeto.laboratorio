<?php
declare(strict_types=1);

//Etapa 2 / 2.1 -- salva materia (criar/editar) com validacao R9.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$id = post('id');
$id = ctype_digit($id) ? (int) $id : 0;
$nome = post('nome');
$dificuldade = post('dificuldade');
$data_prova = post('data_prova');

if (!validar_nome($nome) || !validar_dificuldade($dificuldade) || !validar_data_prova($data_prova)) {
    definir_flash('erro', 'Verifique nome, dificuldade (1 a 3) e data da prova (não pode estar no passado).');
    header('Location: ' . base_url('materias/form.php' . ($id > 0 ? '?id=' . $id : '')));
    exit;
}

$pdo = conectar();
$usuario_id = usuario_logado_id();

try {
    if ($id > 0) {
        $atualizar = $pdo->prepare(
            'UPDATE materias
                SET nome = :nome, dificuldade = :dificuldade, data_prova = :data_prova
              WHERE id = :id AND usuario_id = :usuario_id'
        );
        $atualizar->execute([
            ':nome'       => $nome,
            ':dificuldade' => (int) $dificuldade,
            ':data_prova' => normalizar_data_prova($data_prova),
            ':id'         => $id,
            ':usuario_id' => $usuario_id,
        ]);
        definir_flash('sucesso', 'Matéria atualizada.');
    } else {
        $inserir = $pdo->prepare(
            'INSERT INTO materias (usuario_id, nome, dificuldade, data_prova)
             VALUES (:usuario_id, :nome, :dificuldade, :data_prova)'
        );
        $inserir->execute([
            ':usuario_id'  => $usuario_id,
            ':nome'        => $nome,
            ':dificuldade' => (int) $dificuldade,
            ':data_prova'  => normalizar_data_prova($data_prova),
        ]);
        definir_flash('sucesso', 'Matéria criada.');
    }
} catch (PDOException $erro) {
    definir_flash('erro', 'Não foi possível salvar a matéria.');
}

header('Location: ' . base_url('materias/index.php'));
exit;
