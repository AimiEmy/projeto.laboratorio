<?php
declare(strict_types=1);

//Etapa 3 / 3.1 -- salva preferencias do usuario autenticado.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$bloco = post('bloco_minimo');

if (!validar_bloco_minimo($bloco)) {
    definir_flash('erro', 'Bloco mínimo deve estar entre 5 e 480 minutos.');
    header('Location: ' . base_url('config_app/preferencias.php'));
    exit;
}

$atualizar = conectar()->prepare(
    'UPDATE config SET bloco_minimo = :bloco_minimo WHERE usuario_id = :usuario_id'
);
$atualizar->execute([
    ':bloco_minimo' => (int) $bloco,
    ':usuario_id'   => usuario_logado_id(),
]);

definir_flash('sucesso', 'Preferências salvas.');
header('Location: ' . base_url('config_app/preferencias.php'));
exit;
