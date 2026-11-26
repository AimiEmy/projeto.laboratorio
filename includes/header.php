<?php
declare(strict_types=1);

//Etapa 1 / 1.4 -- topo comum (nav, mensagens).
/** @var string $titulo */
/** @var array|null $flash */
/** @var bool $usar_flyonui */
$flash = consumir_flash();
$usar_flyonui = !empty($usar_flyonui);
?>
<!doctype html>
<html lang="pt-BR"<?= $usar_flyonui ? ' data-theme="light"' : '' ?>>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($titulo ?? 'Planejador de Estudos') ?></title>
  <?php if ($usar_flyonui): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <?php endif; ?>
  <link rel="stylesheet" href="<?= h(base_url('assets/style.css')) ?>">
</head>
<body>
  <header class="topo">
    <div class="topo__interno">
      <a class="topo__marca" href="<?= h(base_url('index.php')) ?>">Planejador de Estudos</a>
      <nav aria-label="Navegação principal" class="topo__nav">
        <?php foreach (['materias' => 'Matérias', 'compromissos' => 'Compromissos', 'plano' => 'Plano'] as $pasta => $rotulo): ?>
          <?php if (is_file(__DIR__ . '/../' . $pasta . '/index.php')): ?>
            <a href="<?= h(base_url($pasta . '/index.php')) ?>"><?= h($rotulo) ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
      <div class="topo__usuario">
        <span><?= h(usuario_logado()['nome'] ?? '') ?></span>
        <a href="<?= h(base_url('auth/logout.php')) ?>">Sair</a>
      </div>
    </div>
  </header>

  <main class="conteudo">
    <?php if ($flash !== null): ?>
      <p class="aviso aviso--<?= h($flash['tipo']) ?>" role="status">
        <?= h($flash['mensagem']) ?>
      </p>
    <?php endif; ?>
