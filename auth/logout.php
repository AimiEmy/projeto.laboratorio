<?php
declare(strict_types=1);

//Etapa 1 / 1.8 -- encerra a sessao.
require __DIR__ . '/../config/sessao.php';

fazer_logout();

impedir_cache();
header('Location: ' . base_url('auth/login.php'));
exit;
