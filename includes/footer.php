<?php
declare(strict_types=1);

//Etapa 1 / 1.4 -- rodape comum.
?>
  </main>

  <footer class="rodape">
    <p>Planejador de Estudos — MVP</p>
  </footer>

  <?php if (!empty($usar_flyonui)): ?>
    <script src="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.js"></script>
  <?php endif; ?>
  <script src="<?= h(base_url('assets/app.js')) ?>"></script>
</body>
</html>
