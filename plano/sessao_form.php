<?php
declare(strict_types=1);

//Etapa 4 / 4.1 -- formulario de sessao (criar/editar).
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$pdo = conectar();
$usuario_id = usuario_logado_id();

$config = $pdo->prepare('SELECT bloco_minimo FROM config WHERE usuario_id = :usuario_id');
$config->execute([':usuario_id' => $usuario_id]);
$dados_config = $config->fetch();
$bloco = (int) ($dados_config['bloco_minimo'] ?? 30);

$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$sessao = [
    'id' => 0, 'materia_id' => 0, 'dia_semana' => '1',
    'hora_inicio' => '08:00', 'hora_fim' => minutos_para_hora(8 * 60 + $bloco),
];

if ($id > 0) {
    $buscar = $pdo->prepare(
        'SELECT id, materia_id, dia_semana, hora_inicio, hora_fim
           FROM sessoes
          WHERE id = :id AND usuario_id = :usuario_id'
    );
    $buscar->execute([':id' => $id, ':usuario_id' => $usuario_id]);
    $encontrada = $buscar->fetch();

    if ($encontrada === false) {
        definir_flash('erro', 'Sessão não encontrada.');
        header('Location: ' . base_url('plano/index.php'));
        exit;
    }

    $sessao = $encontrada;
    $sessao['hora_inicio'] = substr($sessao['hora_inicio'], 0, 5);
    $sessao['hora_fim'] = substr($sessao['hora_fim'], 0, 5);
}

$listar_materias = $pdo->prepare('SELECT id, nome FROM materias WHERE usuario_id = :usuario_id ORDER BY nome');
$listar_materias->execute([':usuario_id' => $usuario_id]);
$materias = $listar_materias->fetchAll();

$titulo = $id > 0 ? 'Editar sessão' : 'Nova sessão';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1><?= h($titulo) ?></h1>

  <?php if ($materias === []): ?>
    <p class="vazio">Cadastre uma matéria antes de criar sessões.</p>
  <?php else: ?>
    <form method="post" action="<?= h(base_url('plano/sessao_salvar.php')) ?>" data-sessao-form data-bloco="<?= $bloco ?>">
      <input type="hidden" name="id" value="<?= (int) $sessao['id'] ?>">
      <div class="campo">
        <label for="materia_id">Matéria</label>
        <select id="materia_id" name="materia_id" required>
          <?php foreach ($materias as $materia): ?>
            <option value="<?= (int) $materia['id'] ?>" <?= (int) $sessao['materia_id'] === (int) $materia['id'] ? 'selected' : '' ?>>
              <?= h($materia['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-grid">
        <div class="campo">
          <label for="dia_semana">Dia da semana</label>
          <select id="dia_semana" name="dia_semana" required>
            <?php for ($dia = 0; $dia <= 6; $dia++): ?>
              <option value="<?= $dia ?>" <?= (int) $sessao['dia_semana'] === $dia ? 'selected' : '' ?>>
                <?= h(nome_dia_semana($dia)) ?>
              </option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="campo">
          <label for="hora_inicio">Hora de início</label>
          <input type="time" id="hora_inicio" name="hora_inicio" required value="<?= h($sessao['hora_inicio']) ?>">
        </div>
        <div class="campo">
          <label for="hora_fim">Hora de fim</label>
          <input type="time" id="hora_fim" name="hora_fim" required value="<?= h($sessao['hora_fim']) ?>">
        </div>
      </div>
      <div class="botoes">
        <button class="botao" type="submit">Salvar sessão</button>
        <a class="botao botao--secundario" href="<?= h(base_url('plano/index.php')) ?>">Cancelar</a>
      </div>
    </form>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
