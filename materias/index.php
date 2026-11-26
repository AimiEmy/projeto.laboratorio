<?php
declare(strict_types=1);

//Etapa 2 / 2.1 -- listagem de materias.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$pdo = conectar();
$listar = $pdo->prepare(
    'SELECT id, nome, dificuldade, data_prova
       FROM materias
      WHERE usuario_id = :usuario_id
      ORDER BY (data_prova IS NULL), data_prova ASC, dificuldade DESC, nome ASC'
);
$listar->execute([':usuario_id' => usuario_logado_id()]);
$materias = $listar->fetchAll();

$titulo = 'Matérias';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1>Matérias</h1>
  <p><a class="botao" href="<?= h(base_url('materias/form.php')) ?>">Nova matéria</a></p>

  <?php if ($materias === []): ?>
    <p class="vazio">Nenhuma matéria cadastrada.</p>
  <?php else: ?>
    <ul class="lista">
      <?php foreach ($materias as $materia): ?>
        <li class="item-lista">
          <div class="item-lista__titulo"><?= h($materia['nome']) ?></div>
          <div class="item-lista__meta">
            Dificuldade: <?= (int) $materia['dificuldade'] ?> ·
            Próxima prova: <?= $materia['data_prova'] !== null ? h($materia['data_prova']) : '—' ?>
          </div>
          <div class="item-lista__acoes">
            <a class="botao botao--secundario" href="<?= h(base_url('materias/form.php?id=' . (int) $materia['id'])) ?>">Editar</a>
            <form method="post" action="<?= h(base_url('materias/excluir.php')) ?>" data-confirmar="Excluir esta matéria e suas sessões?">
              <input type="hidden" name="id" value="<?= (int) $materia['id'] ?>">
              <button class="botao botao--perigo" type="submit">Excluir</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
