<?php
declare(strict_types=1);

//Etapas 3/5 -- tela do plano: grade semanal, lista diaria e arrastar sessoes.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

/**
 * Posiciona um item na grade, limitando-o a faixa das 8h as 21h.
 */
function adicionar_na_grade(
    array &$itens,
    int $dia,
    int $inicio,
    int $fim,
    array $item,
    int $bloco,
    int $faixa_inicio,
    int $faixa_fim
): void {
    $inicio = max($inicio, $faixa_inicio);
    $fim = min($fim, $faixa_fim);

    if ($fim <= $inicio) {
        return;
    }

    $total = intdiv($faixa_fim - $faixa_inicio, $bloco);
    $slot = intdiv($inicio - $faixa_inicio, $bloco);

    if ($slot < 0 || $slot >= $total) {
        return;
    }

    $span = max(1, (int) ceil(($fim - $inicio) / $bloco));
    $item['slot'] = $slot;
    $item['span'] = min($span, $total - $slot);
    $itens[$dia][$slot][] = $item;
}

$pdo = conectar();
$usuario_id = usuario_logado_id();

$buscar_config = $pdo->prepare('SELECT bloco_minimo FROM config WHERE usuario_id = :usuario_id');
$buscar_config->execute([':usuario_id' => $usuario_id]);
$dados_config = $buscar_config->fetch();
$bloco = max(5, (int) ($dados_config['bloco_minimo'] ?? 30));
$faixa_inicio = 8 * 60;
$faixa_fim = 21 * 60;
$total_slots = intdiv($faixa_fim - $faixa_inicio, $bloco);
$linhas = [];
for ($i = 0; $i < $total_slots; $i++) {
    $linhas[] = $faixa_inicio + ($i * $bloco);
}

$dias = [1, 2, 3, 4, 5, 6, 0];
$rotulos = [1 => 'Seg', 2 => 'Ter', 3 => 'Qua', 4 => 'Qui', 5 => 'Sex', 6 => 'Sáb', 0 => 'Dom'];

$buscar_sessoes = $pdo->prepare(
    'SELECT s.id, s.materia_id, s.dia_semana, s.hora_inicio, s.hora_fim, s.concluida,
            m.nome AS materia
       FROM sessoes s
       JOIN materias m ON m.id = s.materia_id
      WHERE s.usuario_id = :usuario_id
      ORDER BY FIELD(s.dia_semana, 1, 2, 3, 4, 5, 6, 0), s.hora_inicio'
);
$buscar_sessoes->execute([':usuario_id' => $usuario_id]);
$sessoes = $buscar_sessoes->fetchAll();

$buscar_compromissos = $pdo->prepare(
    'SELECT id, nome, dia_semana, hora_inicio, hora_fim
       FROM compromissos
      WHERE usuario_id = :usuario_id
      ORDER BY dia_semana, hora_inicio'
);
$buscar_compromissos->execute([':usuario_id' => $usuario_id]);
$compromissos = $buscar_compromissos->fetchAll();

$itens = [];
$contagem_sessoes = array_fill(0, 7, 0);
foreach ($sessoes as $sessao) {
    $dia = (int) $sessao['dia_semana'];
    $inicio = hora_para_minutos(substr($sessao['hora_inicio'], 0, 5));
    $fim = hora_para_minutos(substr($sessao['hora_fim'], 0, 5));
    $contagem_sessoes[$dia]++;
    adicionar_na_grade($itens, $dia, $inicio, $fim, [
        'tipo'       => 'sessao',
        'titulo'     => $sessao['materia'],
        'inicio'     => $inicio,
        'fim'        => $fim,
        'id'         => (int) $sessao['id'],
        'materia_id' => (int) $sessao['materia_id'],
        'duracao'    => $fim - $inicio,
        'concluida'  => (bool) $sessao['concluida'],
    ], $bloco, $faixa_inicio, $faixa_fim);
}

foreach ($compromissos as $compromisso) {
    $dia = (int) $compromisso['dia_semana'];
    $inicio = hora_para_minutos(substr($compromisso['hora_inicio'], 0, 5));
    $fim = hora_para_minutos(substr($compromisso['hora_fim'], 0, 5));
    adicionar_na_grade($itens, $dia, $inicio, $fim, [
        'tipo'   => 'compromisso',
        'titulo' => $compromisso['nome'],
        'inicio' => $inicio,
        'fim'    => $fim,
    ], $bloco, $faixa_inicio, $faixa_fim);
}

$renderizar_item = static function (array $item, string $estilo = ''): string {
    $classe = 'item-grade item-grade--' . $item['tipo'];
    $atributos = $estilo === '' ? '' : ' style="' . $estilo . '"';

    if ($item['tipo'] === 'sessao') {
        $atributos .= ' draggable="true"'
            . ' data-sessao-id="' . (int) $item['id'] . '"'
            . ' data-materia-id="' . (int) $item['materia_id'] . '"'
            . ' data-duracao="' . (int) $item['duracao'] . '"';
        if ($item['concluida']) {
            $classe .= ' item-grade--concluida';
        }
    }

    $html = '<div class="' . $classe . '"' . $atributos . '>';
    $html .= '<strong>' . h($item['titulo']) . '</strong>';
    $html .= '<small>' . h(minutos_para_hora($item['inicio'])) . '–' . h(minutos_para_hora($item['fim'])) . '</small>';

    if ($item['tipo'] === 'sessao') {
        $html .= '<span class="item-grade__acoes">';
        $html .= '<a href="' . h(base_url('plano/sessao_form.php?id=' . $item['id'])) . '">Editar</a>';
        $html .= '<form method="post" action="' . h(base_url('plano/sessao_status.php')) . '">';
        $html .= '<input type="hidden" name="id" value="' . (int) $item['id'] . '">';
        $html .= '<input type="hidden" name="concluida" value="' . ($item['concluida'] ? '0' : '1') . '">';
        $html .= '<button type="submit">' . ($item['concluida'] ? 'Desmarcar' : 'Concluir') . '</button>';
        $html .= '</form>';
        $html .= '<form method="post" action="' . h(base_url('plano/sessao_excluir.php')) . '" data-confirmar="Excluir esta sessão?">';
        $html .= '<input type="hidden" name="id" value="' . (int) $item['id'] . '">';
        $html .= '<button type="submit">Excluir</button>';
        $html .= '</form>';
        $html .= '</span>';
    } else {
        $html .= '<span class="etiqueta etiqueta--compromisso">Fixo</span>';
    }

    return $html . '</div>';
};

$dia_selecionado = isset($_GET['dia']) && ctype_digit((string) $_GET['dia'])
    ? (int) $_GET['dia']
    : (int) date('w');
if ($dia_selecionado < 0 || $dia_selecionado > 6) {
    $dia_selecionado = 1;
}

$diario = [];
foreach ($sessoes as $sessao) {
    if ((int) $sessao['dia_semana'] === $dia_selecionado) {
        $diario[] = [
            'tipo'      => 'sessao',
            'titulo'    => $sessao['materia'],
            'inicio'    => hora_para_minutos(substr($sessao['hora_inicio'], 0, 5)),
            'fim'       => hora_para_minutos(substr($sessao['hora_fim'], 0, 5)),
            'id'        => (int) $sessao['id'],
            'materia_id' => (int) $sessao['materia_id'],
            'duracao'   => hora_para_minutos(substr($sessao['hora_fim'], 0, 5))
                - hora_para_minutos(substr($sessao['hora_inicio'], 0, 5)),
            'concluida' => (bool) $sessao['concluida'],
        ];
    }
}
foreach ($compromissos as $compromisso) {
    if ((int) $compromisso['dia_semana'] === $dia_selecionado) {
        $diario[] = [
            'tipo'   => 'compromisso',
            'titulo' => $compromisso['nome'],
            'inicio' => hora_para_minutos(substr($compromisso['hora_inicio'], 0, 5)),
            'fim'    => hora_para_minutos(substr($compromisso['hora_fim'], 0, 5)),
        ];
    }
}
usort($diario, static fn (array $a, array $b): int => $a['inicio'] <=> $b['inicio']);

$concluidas = 0;
foreach ($sessoes as $sessao) {
    $concluidas += (int) $sessao['concluida'];
}

$titulo = 'Plano semanal';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1>Plano semanal</h1>
  <div class="botoes">
    <form method="post" action="<?= h(base_url('plano/gerar.php')) ?>">
      <button class="botao" type="submit">Gerar plano</button>
    </form>
    <a class="botao botao--secundario" href="<?= h(base_url('plano/sessao_form.php')) ?>">Nova sessão</a>
    <a class="botao botao--secundario" href="<?= h(base_url('config_app/preferencias.php')) ?>">Preferências</a>
  </div>
  <p class="vazio">
    Progresso: <?= $concluidas ?> concluída(s),
    <?= count($sessoes) - $concluidas ?> pendente(s) de <?= count($sessoes) ?> sessão(ões).
  </p>
</section>

<section class="painel">
  <h2>Grade semanal</h2>
  <p class="vazio">Arraste uma sessão para outro horário livre (desktop).</p>

  <div class="grade" data-salvar-url="<?= h(base_url('plano/sessao_salvar.php')) ?>">
    <div class="grade__canto">Horário</div>
    <?php foreach ($dias as $dia): ?>
      <div class="grade__cabecalho">
        <?= h($rotulos[$dia]) ?>
        <small><?= $contagem_sessoes[$dia] ?> sessão(ões)</small>
      </div>
    <?php endforeach; ?>

    <?php foreach ($linhas as $indice => $minuto): ?>
      <div class="grade__hora"><?= h(minutos_para_hora($minuto)) ?></div>
      <?php foreach ($dias as $coluna => $dia): ?>
        <?php if (isset($itens[$dia][$indice])): ?>
          <?php foreach ($itens[$dia][$indice] as $item): ?>
            <?= $renderizar_item($item, 'grid-column:' . ($coluna + 2) . ';grid-row:' . ($indice + 2) . '/span ' . $item['span']) ?>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="grade__celula" style="grid-column:<?= $coluna + 2 ?>;grid-row:<?= $indice + 2 ?>"
               data-dia="<?= $dia ?>" data-hora="<?= h(minutos_para_hora($minuto)) ?>"></div>
        <?php endif; ?>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>

  <div class="grade-mobile">
    <?php foreach ($dias as $dia): ?>
      <section class="dia-bloco">
        <h3><?= h(nome_dia_semana($dia)) ?> <small><?= $contagem_sessoes[$dia] ?> sessão(ões)</small></h3>
        <?php
        $itens_dia = [];
        foreach ($itens[$dia] ?? [] as $lista_de_itens) {
            foreach ($lista_de_itens as $item) {
                $itens_dia[] = $item;
            }
        }
        usort($itens_dia, static fn (array $a, array $b): int => $a['slot'] <=> $b['slot']);
        ?>
        <?php if ($itens_dia === []): ?>
          <p class="vazio">Sem itens neste dia.</p>
        <?php else: ?>
          <div class="lista">
            <?php foreach ($itens_dia as $item): ?>
              <?= $renderizar_item($item) ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>
</section>

<section class="painel">
  <h2>Lista diária</h2>
  <form method="get" action="<?= h(base_url('plano/index.php')) ?>" class="campo">
    <label for="dia">Dia</label>
    <select id="dia" name="dia" onchange="this.form.submit()">
      <?php foreach ($dias as $dia): ?>
        <option value="<?= $dia ?>" <?= $dia === $dia_selecionado ? 'selected' : '' ?>>
          <?= h(nome_dia_semana($dia)) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <?php if ($diario === []): ?>
    <p class="vazio">Nenhum item neste dia.</p>
  <?php else: ?>
    <ul class="lista">
      <?php foreach ($diario as $item): ?>
        <li class="item-lista">
          <div class="item-lista__titulo">
            <?= h(minutos_para_hora($item['inicio'])) ?>–<?= h(minutos_para_hora($item['fim'])) ?>
            <?= h($item['titulo']) ?>
            <?php if ($item['tipo'] === 'compromisso'): ?>
              <span class="etiqueta etiqueta--compromisso">Compromisso</span>
            <?php else: ?>
              <span class="etiqueta">Sessão</span>
            <?php endif; ?>
          </div>
          <?php if ($item['tipo'] === 'sessao'): ?>
            <div class="item-lista__acoes">
              <a class="botao botao--secundario" href="<?= h(base_url('plano/sessao_form.php?id=' . $item['id'])) ?>">Editar</a>
              <form method="post" action="<?= h(base_url('plano/sessao_status.php')) ?>">
                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                <input type="hidden" name="concluida" value="<?= $item['concluida'] ? '0' : '1' ?>">
                <button class="botao botao--secundario" type="submit">
                  <?= $item['concluida'] ? 'Desmarcar' : 'Concluir' ?>
                </button>
              </form>
              <form method="post" action="<?= h(base_url('plano/sessao_excluir.php')) ?>" data-confirmar="Excluir esta sessão?">
                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                <button class="botao botao--perigo" type="submit">Excluir</button>
              </form>
            </div>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
