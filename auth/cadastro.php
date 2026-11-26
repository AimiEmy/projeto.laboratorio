<?php
declare(strict_types=1);

//Etapa 1 / 1.6 -- formulario de cadastro.
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/sessao.php';
require __DIR__ . '/../includes/funcoes.php';

$titulo = 'Criar conta';
include __DIR__ . '/../includes/header.php';
?>

<section class="painel">
  <h1>Criar conta</h1>
  <p class="vazio">E-mail válido e senha com pelo menos 8 caracteres.</p>

  <form method="post" action="<?= h(base_url('auth/cadastro_post.php')) ?>">
    <div class="campo">
      <label for="nome">Nome</label>
      <input type="text" id="nome" name="nome" maxlength="100" required autocomplete="name">
    </div>
    <div class="campo">
      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" maxlength="255" required autocomplete="email">
    </div>
    <div class="campo">
      <label for="senha">Senha (mínimo 8 caracteres)</label>
      <input type="password" id="senha" name="senha" minlength="8" required autocomplete="new-password">
    </div>
    <div class="campo">
      <label for="confirmar_senha">Confirmar senha</label>
      <input type="password" id="confirmar_senha" name="confirmar_senha" minlength="8" required autocomplete="new-password">
    </div>
    <div class="botoes">
      <button class="botao" type="submit">Cadastrar</button>
      <a class="botao botao--secundario" href="<?= h(base_url('auth/login.php')) ?>">Já tenho conta</a>
    </div>
  </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
