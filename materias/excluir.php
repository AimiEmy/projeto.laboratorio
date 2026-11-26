<?php
declare(strict_types=1);

//Etapa 2 / 2.1 -- exclui materia do usuario autenticado.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$id = post('id');
$id = ctype_digit($id) ? (int) $id : 0;

if ($id > 0) {
    $excluir = conectar()->prepare('DELETE FROM materias WHERE id = :id AND usuario_id = :usuario_id');
    $excluir->execute([':id' => $id, ':usuario_id' => usuario_logado_id()]);
    definir_flash('sucesso', 'Matéria excluída.');
} else {
    definir_flash('erro', 'Matéria inválida.');
}

header('Location: ' . base_url('materias/index.php'));
exit;
