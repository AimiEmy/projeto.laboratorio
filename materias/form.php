<?php
declare(strict_types=1);

//Etapa 2 / 2.1 -- formulario de materia (criar/editar).
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$materia = ['id' => 0, 'nome' => '', 'dificuldade' => '2', 'data_prova' => ''];

if ($id > 0) {
    $buscar = conectar()->prepare(
        'SELECT id, nome, dificuldade, data_prova FROM materias WHERE id = :id AND usuario_id = :usuario_id'
    );
    $buscar->execute([':id' => $id, ':usuario_id' => usuario_logado_id()]);
    $encontrada = $buscar->fetch();

    if ($encontrada === false) {
        definir_flash('erro', 'Matéria não encontrada.');
        header('Location: ' . base_url('materias/index.php'));
        exit;
    }

    $materia = $encontrada;
}

$titulo = $id > 0 ? 'Editar matéria' : 'Nova matéria';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1><?= h($titulo) ?></h1>

  <form method="post" action="<?= h(base_url('materias/salvar.php')) ?>">
    <input type="hidden" name="id" value="<?= (int) $materia['id'] ?>">
    <div class="campo">
      <label for="nome">Nome</label>
      <input type="text" id="nome" name="nome" maxlength="100" required value="<?= h($materia['nome']) ?>">
    </div>
    <div class="campo">
      <label for="dificuldade">Dificuldade (1 a 3)</label>
      <select id="dificuldade" name="dificuldade" required>
        <?php for ($valor = 1; $valor <= 3; $valor++): ?>
          <option value="<?= $valor ?>" <?= (int) $materia['dificuldade'] === $valor ? 'selected' : '' ?>>
            <?= $valor ?>
          </option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="campo">
      <label for="data_prova">Próxima prova (opcional)</label>
      <input type="date" id="data_prova" name="data_prova" value="<?= h($materia['data_prova'] ?? '') ?>">
    </div>
    <div class="botoes">
      <button class="botao" type="submit">Salvar</button>
      <a class="botao botao--secundario" href="<?= h(base_url('materias/index.php')) ?>">Cancelar</a>
    </div>
  </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
