<?php
declare(strict_types=1);

//Etapa 2 / 2.2 -- listagem de compromissos fixos.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$listar = conectar()->prepare(
    'SELECT id, nome, dia_semana, hora_inicio, hora_fim
       FROM compromissos
      WHERE usuario_id = :usuario_id
      ORDER BY dia_semana, hora_inicio, nome'
);
$listar->execute([':usuario_id' => usuario_logado_id()]);
$compromissos = $listar->fetchAll();

$titulo = 'Compromissos';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1>Compromissos fixos</h1>
  <p><a class="botao" href="<?= h(base_url('compromissos/form.php')) ?>">Novo compromisso</a></p>

  <?php if ($compromissos === []): ?>
    <p class="vazio">Nenhum compromisso cadastrado.</p>
  <?php else: ?>
    <ul class="lista">
      <?php foreach ($compromissos as $compromisso): ?>
        <li class="item-lista">
          <div class="item-lista__titulo"><?= h($compromisso['nome']) ?></div>
          <div class="item-lista__meta">
            <?= h(nome_dia_semana((int) $compromisso['dia_semana'])) ?> ·
            <?= h(substr($compromisso['hora_inicio'], 0, 5)) ?> às
            <?= h(substr($compromisso['hora_fim'], 0, 5)) ?>
          </div>
          <div class="item-lista__acoes">
            <a class="botao botao--secundario" href="<?= h(base_url('compromissos/form.php?id=' . (int) $compromisso['id'])) ?>">Editar</a>
            <form method="post" action="<?= h(base_url('compromissos/excluir.php')) ?>" data-confirmar="Excluir este compromisso?">
              <input type="hidden" name="id" value="<?= (int) $compromisso['id'] ?>">
              <button class="botao botao--perigo" type="submit">Excluir</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
