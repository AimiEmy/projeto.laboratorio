<?php
declare(strict_types=1);

//Etapa 4 / 4.1-4.2 -- salva sessao com validacao R3/R4/R5.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

/**
 * Retorna null quando a sessao e valida, ou a mensagem de erro correspondente.
 */
function validar_sessao(
    PDO $pdo,
    int $usuario_id,
    int $materia_id,
    int $dia,
    string $inicio,
    string $fim,
    int $id_atual
): ?string {
    $buscar_config = $pdo->prepare(
        'SELECT bloco_minimo, hora_limite FROM config WHERE usuario_id = :usuario_id'
    );
    $buscar_config->execute([':usuario_id' => $usuario_id]);
    $config = $buscar_config->fetch();
    $bloco = max(5, (int) ($config['bloco_minimo'] ?? 30));
    $limite = ((int) ($config['hora_limite'] ?? 21)) * 60;

    if (!validar_dia_semana((string) $dia)) {
        return 'Dia da semana inválido.';
    }

    if (!validar_intervalo($inicio, $fim)) {
        return 'Horários inválidos: a hora de fim deve ser maior que a de início.';
    }

    $min_inicio = hora_para_minutos($inicio);
    $min_fim = hora_para_minutos($fim);

    if ($min_fim - $min_inicio < $bloco) {
        return 'A sessão deve durar pelo menos ' . $bloco . ' minutos.';
    }

    if ($min_fim > $limite) {
        return 'A sessão não pode terminar após as 21h.';
    }

    $buscar_materia = $pdo->prepare(
        'SELECT id FROM materias WHERE id = :id AND usuario_id = :usuario_id'
    );
    $buscar_materia->execute([':id' => $materia_id, ':usuario_id' => $usuario_id]);
    if ($buscar_materia->fetch() === false) {
        return 'Matéria inválida.';
    }

    $buscar_compromissos = $pdo->prepare(
        'SELECT hora_inicio, hora_fim
           FROM compromissos
          WHERE usuario_id = :usuario_id AND dia_semana = :dia'
    );
    $buscar_compromissos->execute([':usuario_id' => $usuario_id, ':dia' => $dia]);
    foreach ($buscar_compromissos->fetchAll() as $compromisso) {
        $ini = hora_para_minutos(substr($compromisso['hora_inicio'], 0, 5));
        $fim_c = hora_para_minutos(substr($compromisso['hora_fim'], 0, 5));
        if (intervalos_sobrepoem($min_inicio, $min_fim, $ini, $fim_c)) {
            return 'Horário conflita com um compromisso fixo.';
        }
    }

    $buscar_sessoes = $pdo->prepare(
        'SELECT id, hora_inicio, hora_fim
           FROM sessoes
          WHERE usuario_id = :usuario_id AND dia_semana = :dia AND id <> :id_atual'
    );
    $buscar_sessoes->execute([
        ':usuario_id' => $usuario_id,
        ':dia'        => $dia,
        ':id_atual'   => $id_atual,
    ]);
    foreach ($buscar_sessoes->fetchAll() as $sessao) {
        $ini = hora_para_minutos(substr($sessao['hora_inicio'], 0, 5));
        $fim_s = hora_para_minutos(substr($sessao['hora_fim'], 0, 5));
        if (intervalos_sobrepoem($min_inicio, $min_fim, $ini, $fim_s)) {
            return 'Horário conflita com outra sessão.';
        }
    }

    return null;
}

$id = post('id');
$id = ctype_digit($id) ? (int) $id : 0;
$materia_id = post('materia_id');
$materia_id = ctype_digit($materia_id) ? (int) $materia_id : 0;
$dia = post('dia_semana');
$inicio = post('hora_inicio');
$fim = post('hora_fim');

$pdo = conectar();
$usuario_id = usuario_logado_id();
$erro = validar_sessao($pdo, $usuario_id, $materia_id, (int) $dia, $inicio, $fim, $id);

if ($erro !== null) {
    definir_flash('erro', $erro);
    $destino = $id > 0 ? 'plano/sessao_form.php?id=' . $id : 'plano/sessao_form.php';
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['erro' => $erro], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Location: ' . base_url($destino));
    exit;
}

try {
    if ($id > 0) {
        $atualizar = $pdo->prepare(
            'UPDATE sessoes
                SET materia_id = :materia_id, dia_semana = :dia_semana,
                    hora_inicio = :inicio, hora_fim = :fim
              WHERE id = :id AND usuario_id = :usuario_id'
        );
        $atualizar->execute([
            ':materia_id'  => $materia_id,
            ':dia_semana'  => (int) $dia,
            ':inicio'      => $inicio,
            ':fim'         => $fim,
            ':id'          => $id,
            ':usuario_id'  => $usuario_id,
        ]);
    } else {
        $inserir = $pdo->prepare(
            'INSERT INTO sessoes (usuario_id, materia_id, dia_semana, hora_inicio, hora_fim, concluida)
             VALUES (:usuario_id, :materia_id, :dia_semana, :inicio, :fim, 0)'
        );
        $inserir->execute([
            ':usuario_id'  => $usuario_id,
            ':materia_id'  => $materia_id,
            ':dia_semana'  => (int) $dia,
            ':inicio'      => $inicio,
            ':fim'         => $fim,
        ]);
    }
} catch (PDOException $erro_bd) {
    definir_flash('erro', 'Não foi possível salvar a sessão.');
    header('Location: ' . base_url('plano/index.php'));
    exit;
}

if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

definir_flash('sucesso', 'Sessão salva.');
header('Location: ' . base_url('plano/index.php'));
exit;
