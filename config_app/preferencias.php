<?php
declare(strict_types=1);

//Etapa 3 / 3.1 -- tela de preferencias (bloco minimo configuravel).
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

$buscar = conectar()->prepare('SELECT bloco_minimo, hora_limite FROM config WHERE usuario_id = :usuario_id');
$buscar->execute([':usuario_id' => usuario_logado_id()]);
$config = $buscar->fetch();
$bloco = (int) ($config['bloco_minimo'] ?? 30);
$hora_limite = (int) ($config['hora_limite'] ?? 21);

$titulo = 'Preferências';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1>Preferências</h1>

  <form method="post" action="<?= h(base_url('config_app/preferencias_salvar.php')) ?>">
    <div class="campo">
      <label for="bloco_minimo">Bloco mínimo de estudo (minutos)</label>
      <input type="number" id="bloco_minimo" name="bloco_minimo" min="5" max="480" step="5"
             required value="<?= $bloco ?>">
    </div>
    <div class="campo">
      <label for="hora_limite">Hora limite (fixo no MVP)</label>
      <input type="text" id="hora_limite" value="<?= $hora_limite ?>:00" readonly>
    </div>
    <div class="botoes">
      <button class="botao" type="submit">Salvar preferências</button>
    </div>
  </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
