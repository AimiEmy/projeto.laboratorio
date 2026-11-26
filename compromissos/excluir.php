<?php
declare(strict_types=1);

//Etapa 2 / 2.2 -- exclui compromisso do usuario autenticado.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$id = post('id');
$id = ctype_digit($id) ? (int) $id : 0;

if ($id > 0) {
    $excluir = conectar()->prepare('DELETE FROM compromissos WHERE id = :id AND usuario_id = :usuario_id');
    $excluir->execute([':id' => $id, ':usuario_id' => usuario_logado_id()]);
    definir_flash('sucesso', 'Compromisso excluído.');
} else {
    definir_flash('erro', 'Compromisso inválido.');
}

header('Location: ' . base_url('compromissos/index.php'));
exit;
