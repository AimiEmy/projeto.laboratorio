<?php
declare(strict_types=1);

//Etapa 2 / 2.2 -- salva compromisso com validacao R9.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$id = post('id');
$id = ctype_digit($id) ? (int) $id : 0;
$nome = post('nome');
$dia = post('dia_semana');
$inicio = post('hora_inicio');
$fim = post('hora_fim');

if (!validar_nome($nome) || !validar_dia_semana($dia) || !validar_intervalo($inicio, $fim)) {
    definir_flash('erro', 'Verifique nome, dia da semana e horários (fim deve ser maior que início).');
    header('Location: ' . base_url('compromissos/form.php' . ($id > 0 ? '?id=' . $id : '')));
    exit;
}

$pdo = conectar();
$usuario_id = usuario_logado_id();

try {
    if ($id > 0) {
        $atualizar = $pdo->prepare(
            'UPDATE compromissos
                SET nome = :nome, dia_semana = :dia_semana,
                    hora_inicio = :hora_inicio, hora_fim = :hora_fim
              WHERE id = :id AND usuario_id = :usuario_id'
        );
        $atualizar->execute([
            ':nome'        => $nome,
            ':dia_semana'  => (int) $dia,
            ':hora_inicio' => $inicio,
            ':hora_fim'    => $fim,
            ':id'          => $id,
            ':usuario_id'  => $usuario_id,
        ]);
        definir_flash('sucesso', 'Compromisso atualizado.');
    } else {
        $inserir = $pdo->prepare(
            'INSERT INTO compromissos (usuario_id, nome, dia_semana, hora_inicio, hora_fim)
             VALUES (:usuario_id, :nome, :dia_semana, :hora_inicio, :hora_fim)'
        );
        $inserir->execute([
            ':usuario_id'  => $usuario_id,
            ':nome'        => $nome,
            ':dia_semana'  => (int) $dia,
            ':hora_inicio' => $inicio,
            ':hora_fim'    => $fim,
        ]);
        definir_flash('sucesso', 'Compromisso criado.');
    }
} catch (PDOException $erro) {
    definir_flash('erro', 'Não foi possível salvar o compromisso.');
}

header('Location: ' . base_url('compromissos/index.php'));
exit;
