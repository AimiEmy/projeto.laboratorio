<?php
declare(strict_types=1);

//Etapa 6 / 6.1 -- marca/desmarca sessao concluida (R12).
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$id = post('id');
$id = ctype_digit($id) ? (int) $id : 0;
$concluida = post('concluida');

if ($id === 0 || !in_array($concluida, ['0', '1'], true)) {
    definir_flash('erro', 'Status inválido.');
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['erro' => 'Status inválido.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Location: ' . base_url('plano/index.php'));
    exit;
}

$atualizar = conectar()->prepare(
    'UPDATE sessoes SET concluida = :concluida WHERE id = :id AND usuario_id = :usuario_id'
);
$atualizar->execute([
    ':concluida'  => (int) $concluida,
    ':id'         => $id,
    ':usuario_id' => usuario_logado_id(),
]);

if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'concluida' => (int) $concluida], JSON_UNESCAPED_UNICODE);
    exit;
}

definir_flash('sucesso', 'Status atualizado.');
header('Location: ' . base_url('plano/index.php'));
exit;
