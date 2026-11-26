<?php
declare(strict_types=1);

//Etapa 2 / 2.2 -- formulario de compromisso (criar/editar).
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$compromisso = [
    'id' => 0, 'nome' => '', 'dia_semana' => '1',
    'hora_inicio' => '13:00', 'hora_fim' => '18:00',
];

if ($id > 0) {
    $buscar = conectar()->prepare(
        'SELECT id, nome, dia_semana, hora_inicio, hora_fim
           FROM compromissos
          WHERE id = :id AND usuario_id = :usuario_id'
    );
    $buscar->execute([':id' => $id, ':usuario_id' => usuario_logado_id()]);
    $encontrado = $buscar->fetch();

    if ($encontrado === false) {
        definir_flash('erro', 'Compromisso não encontrado.');
        header('Location: ' . base_url('compromissos/index.php'));
        exit;
    }

    $compromisso = $encontrado;
    $compromisso['hora_inicio'] = substr($compromisso['hora_inicio'], 0, 5);
    $compromisso['hora_fim'] = substr($compromisso['hora_fim'], 0, 5);
}

$titulo = $id > 0 ? 'Editar compromisso' : 'Novo compromisso';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1><?= h($titulo) ?></h1>

  <form method="post" action="<?= h(base_url('compromissos/salvar.php')) ?>">
    <input type="hidden" name="id" value="<?= (int) $compromisso['id'] ?>">
    <div class="campo campo--largo">
      <label for="nome">Nome</label>
      <input type="text" id="nome" name="nome" maxlength="100" required value="<?= h($compromisso['nome']) ?>">
    </div>
    <div class="form-grid">
      <div class="campo">
        <label for="dia_semana">Dia da semana</label>
        <select id="dia_semana" name="dia_semana" required>
          <?php for ($dia = 0; $dia <= 6; $dia++): ?>
            <option value="<?= $dia ?>" <?= (int) $compromisso['dia_semana'] === $dia ? 'selected' : '' ?>>
              <?= h(nome_dia_semana($dia)) ?>
            </option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="campo">
        <label for="hora_inicio">Hora de início</label>
        <input type="time" id="hora_inicio" name="hora_inicio" required value="<?= h($compromisso['hora_inicio']) ?>">
      </div>
      <div class="campo">
        <label for="hora_fim">Hora de fim</label>
        <input type="time" id="hora_fim" name="hora_fim" required value="<?= h($compromisso['hora_fim']) ?>">
      </div>
    </div>
    <div class="botoes">
      <button class="botao" type="submit">Salvar</button>
      <a class="botao botao--secundario" href="<?= h(base_url('compromissos/index.php')) ?>">Cancelar</a>
    </div>
  </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
