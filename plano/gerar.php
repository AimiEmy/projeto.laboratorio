<?php
declare(strict_types=1);

//Etapa 3 / 3.2 -- geracao do plano semanal (R3, R4, R5, R6, R7).
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';

/**
 * Reserva o primeiro slot livre, descartando os que ficaram sobrepostos.
 *
 * @param array<int, array{dia: int, inicio: int, fim: int}> $slots
 * @param array<int, array<int, array{0: int, 1: int}>> $ocupados
 * @return array{dia: int, inicio: int, fim: int}|null
 */
function reservar_proximo_slot(array &$slots, array &$ocupados): ?array
{
    foreach ($slots as $indice => $slot) {
        if (!slot_livre($slot['inicio'], $slot['fim'], $ocupados[$slot['dia']] ?? [])) {
            unset($slots[$indice]);
            continue;
        }

        unset($slots[$indice]);
        $slots = array_values($slots);
        $ocupados[$slot['dia']][] = [$slot['inicio'], $slot['fim']];
        return $slot;
    }

    $slots = [];
    return null;
}

/**
 * Substitui o plano anterior por um novo, respeitando as regras do MVP.
 *
 * @return array{criadas: int, sem_espaco: bool, total_materias: int}
 */
function gerar_plano(PDO $pdo, int $usuario_id): array
{
    $buscar_config = $pdo->prepare(
        'SELECT bloco_minimo, hora_limite FROM config WHERE usuario_id = :usuario_id'
    );
    $buscar_config->execute([':usuario_id' => $usuario_id]);
    $config = $buscar_config->fetch();

    $bloco = max(5, (int) ($config['bloco_minimo'] ?? 30));
    $limite = ((int) ($config['hora_limite'] ?? 21)) * 60;

    $pdo->beginTransaction();

    try {
        //R7: o novo plano substitui o anterior.
        $limpar = $pdo->prepare('DELETE FROM sessoes WHERE usuario_id = :usuario_id');
        $limpar->execute([':usuario_id' => $usuario_id]);

        //R6: prova mais proxima primeiro; depois maior dificuldade.
        $buscar_materias = $pdo->prepare(
            'SELECT id, dificuldade, data_prova
               FROM materias
              WHERE usuario_id = :usuario_id
              ORDER BY (data_prova IS NULL) ASC, data_prova ASC, dificuldade DESC, id ASC'
        );
        $buscar_materias->execute([':usuario_id' => $usuario_id]);
        $materias = $buscar_materias->fetchAll();

        //R5: compromissos fixos ja ocupam seus intervalos.
        $buscar_compromissos = $pdo->prepare(
            'SELECT dia_semana, hora_inicio, hora_fim
               FROM compromissos
              WHERE usuario_id = :usuario_id'
        );
        $buscar_compromissos->execute([':usuario_id' => $usuario_id]);
        $ocupados = [];
        foreach ($buscar_compromissos->fetchAll() as $compromisso) {
            $dia = (int) $compromisso['dia_semana'];
            $ocupados[$dia][] = [
                hora_para_minutos(substr($compromisso['hora_inicio'], 0, 5)),
                hora_para_minutos(substr($compromisso['hora_fim'], 0, 5)),
            ];
        }

        //R3 e R4: slots a partir das 8h, com duracao = bloco minimo, ate a hora limite.
        $dias = [1, 2, 3, 4, 5, 6, 0]; //segunda a domingo
        $slots = [];
        foreach ($dias as $dia) {
            for ($inicio = 8 * 60; $inicio + $bloco <= $limite; $inicio += $bloco) {
                $slots[] = [
                    'dia'    => $dia,
                    'inicio' => $inicio,
                    'fim'    => $inicio + $bloco,
                ];
            }
        }

        $inserir = $pdo->prepare(
            'INSERT INTO sessoes (usuario_id, materia_id, dia_semana, hora_inicio, hora_fim, concluida)
             VALUES (:usuario_id, :materia_id, :dia_semana, :hora_inicio, :hora_fim, 0)'
        );

        $criadas = 0;
        $sem_espaco = false;

        foreach ($materias as $materia) {
            $alvo = max(1, min(3, (int) $materia['dificuldade']));
            if ($materia['data_prova'] !== null) {
                $alvo++; //materia com prova recebe uma sessao extra e vem primeiro
            }

            for ($n = 0; $n < $alvo; $n++) {
                $slot = reservar_proximo_slot($slots, $ocupados);
                if ($slot === null) {
                    $sem_espaco = true;
                    break 2;
                }

                $inserir->execute([
                    ':usuario_id'  => $usuario_id,
                    ':materia_id'  => (int) $materia['id'],
                    ':dia_semana'  => $slot['dia'],
                    ':hora_inicio' => minutos_para_hora($slot['inicio']),
                    ':hora_fim'    => minutos_para_hora($slot['fim']),
                ]);
                $criadas++;
            }
        }

        $pdo->commit();

        return [
            'criadas'       => $criadas,
            'sem_espaco'    => $sem_espaco,
            'total_materias' => count($materias),
        ];
    } catch (Throwable $erro) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erro;
    }
}

//Processamento da tela "Gerar plano".
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    exigir_login();

    try {
        $resultado = gerar_plano(conectar(), usuario_logado_id());
        $mensagem = $resultado['criadas'] . ' sessão(ões) gerada(s).';
        if ($resultado['sem_espaco']) {
            $mensagem .= ' Sem horário livre suficiente: foi gerado o que couber.';
            definir_flash('aviso', $mensagem);
        } else {
            definir_flash('sucesso', $mensagem);
        }
    } catch (Throwable $erro) {
        definir_flash('erro', 'Não foi possível gerar o plano.');
    }

    header('Location: ' . base_url('plano/index.php'));
    exit;
}
