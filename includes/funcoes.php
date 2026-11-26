<?php
declare(strict_types=1);

//Etapa 1 -- validacoes e utilidades compartilhadas. NAO imprime nada.

/**
 * Escapa texto para saida HTML.
 */
function h(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Le um campo POST como string (array vira string vazia).
 */
function post(string $chave): string
{
    $valor = $_POST[$chave] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

function validar_nome(string $nome): bool
{
    return $nome !== '' && mb_strlen($nome) <= 100;
}

function validar_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && mb_strlen($email) <= 255;
}

function validar_senha(string $senha): bool
{
    return mb_strlen($senha) >= 8;
}

function validar_dificuldade(string $dificuldade): bool
{
    return in_array($dificuldade, ['1', '2', '3'], true);
}

function validar_dia_semana(string $dia): bool
{
    return ctype_digit($dia) && (int) $dia >= 0 && (int) $dia <= 6;
}

function validar_hora(string $hora): bool
{
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $hora)) {
        return false;
    }
    return true;
}

function hora_para_minutos(string $hora): int
{
    [$horas, $minutos] = array_map('intval', explode(':', $hora));
    return ($horas * 60) + $minutos;
}

function minutos_para_hora(int $minutos): string
{
    $horas = intdiv($minutos, 60);
    $resto = $minutos % 60;
    return sprintf('%02d:%02d', $horas, $resto);
}

function validar_intervalo(string $inicio, string $fim): bool
{
    if (!validar_hora($inicio) || !validar_hora($fim)) {
        return false;
    }
    return hora_para_minutos($fim) > hora_para_minutos($inicio);
}

/**
 * Data da prova: vazia => null; invalida ou passada => null com sinalizacao
 * separada pela funcao validar_data_prova_informada().
 */
function validar_data_prova(string $data): bool
{
    if ($data === '') {
        return true;
    }

    $objeto = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
    if ($objeto === false || $objeto->format('Y-m-d') !== $data) {
        return false;
    }

    return $objeto->format('Y-m-d') >= date('Y-m-d');
}

function normalizar_data_prova(string $data): ?string
{
    return $data === '' ? null : $data;
}

function validar_bloco_minimo(string $bloco): bool
{
    return ctype_digit($bloco) && (int) $bloco >= 5 && (int) $bloco <= 480;
}

/**
 * Verifica sobreposicao entre dois intervalos em minutos [inicio, fim).
 */
function intervalos_sobrepoem(int $inicio1, int $fim1, int $inicio2, int $fim2): bool
{
    return $inicio1 < $fim2 && $inicio2 < $fim1;
}

/**
 * Verifica se um slot esta livre frente aos intervalos ja ocupados do dia.
 *
 * @param array<int, array{0: int, 1: int}> $ocupados
 */
function slot_livre(int $inicio, int $fim, array $ocupados): bool
{
    foreach ($ocupados as $intervalo) {
        if (intervalos_sobrepoem($inicio, $fim, $intervalo[0], $intervalo[1])) {
            return false;
        }
    }
    return true;
}

function nome_dia_semana(int $dia): string
{
    $nomes = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
    return $nomes[$dia] ?? '';
}
