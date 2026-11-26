<?php
declare(strict_types=1);

//Etapa 1 / 1.7 -- formulario de login.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';

$titulo = 'Entrar';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1>Entrar</h1>

  <form method="post" action="<?= h(base_url('auth/login_post.php')) ?>">
    <div class="campo">
      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" maxlength="255" required autocomplete="email">
    </div>
    <div class="campo">
      <label for="senha">Senha</label>
      <input type="password" id="senha" name="senha" required autocomplete="current-password">
    </div>
    <div class="botoes">
      <button class="botao" type="submit">Entrar</button>
      <a class="botao botao--secundario" href="<?= h(base_url('auth/cadastro.php')) ?>">Criar conta</a>
    </div>
  </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
