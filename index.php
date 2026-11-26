<?php
declare(strict_types=1);

//Etapa 1 / 1.9 -- entrada da aplicacao.
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/sessao.php';
require __DIR__ . '/includes/funcoes.php';

if (!esta_logado()) {
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

$usar_flyonui = true;
$titulo = 'Início';

$usuario = usuario_logado();
$nome_usuario = is_array($usuario) && isset($usuario['nome']) ? (string) $usuario['nome'] : 'Ana';

$hoje = new DateTimeImmutable('today');
$dia_semana = (int) $hoje->format('w');
$nomes_dias = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
$nome_dia = $nomes_dias[$dia_semana] ?? 'Hoje';

$resumo = [
    'sessoes_hoje' => 3,
    'concluidas' => 1,
    'pendentes' => 2,
    'horas_planejadas' => '4h 30min',
    'proxima_prova' => 'Algoritmos em 6 dias',
];

$agenda_hoje = [
    [
        'tipo' => 'sessao',
        'titulo' => 'Algoritmos',
        'horario' => '08:00 - 09:30',
        'detalhe' => 'Revisão de listas e pilhas',
        'status' => 'Concluída',
        'status_classe' => 'badge-success',
    ],
    [
        'tipo' => 'sessao',
        'titulo' => 'Banco de Dados',
        'horario' => '10:00 - 11:00',
        'detalhe' => 'Modelo relacional e chaves',
        'status' => 'Pendente',
        'status_classe' => 'badge-warning',
    ],
    [
        'tipo' => 'compromisso',
        'titulo' => 'Inglês',
        'horario' => '15:00 - 17:00',
        'detalhe' => 'Curso extracurricular',
        'status' => 'Fixo',
        'status_classe' => 'badge-info',
    ],
];

$proximas_provas = [
    ['materia' => 'Algoritmos', 'data' => '02/12/2026', 'dificuldade' => 'Alta', 'dias' => 6],
    ['materia' => 'Banco de Dados', 'data' => '09/12/2026', 'dificuldade' => 'Média', 'dias' => 13],
    ['materia' => 'Engenharia de Software', 'data' => '16/12/2026', 'dificuldade' => 'Média', 'dias' => 20],
];

$progresso_semana = 45;

include __DIR__ . '/includes/header.php';
?>

<div class="inicio-flyonui">
  <section class="painel inicio-hero" aria-labelledby="titulo-inicio">
    <div class="inicio-hero__conteudo">
      <p class="inicio-eyebrow">Painel do estudante</p>
      <h1 id="titulo-inicio" class="inicio-titulo">Olá, <?= h($nome_usuario) ?>!</h1>
      <p class="inicio-subtitulo">
        Hoje é <?= h($nome_dia) ?>, <?= h($hoje->format('d/m/Y')) ?>. Aqui está um resumo do seu plano de estudos.
      </p>
      <div class="inicio-acoes" role="group" aria-label="Ações rápidas">
        <a class="btn btn-primary" href="<?= h(base_url('plano/index.php')) ?>">Ver plano semanal</a>
        <a class="btn btn-outline btn-primary" href="<?= h(base_url('materias/form.php')) ?>">Nova matéria</a>
        <a class="btn btn-soft btn-secondary" href="<?= h(base_url('compromissos/form.php')) ?>">Novo compromisso</a>
      </div>
    </div>
    <div class="card bg-base-100 shadow-sm inicio-card-resumo" aria-label="Resumo do dia">
      <div class="card-body gap-4">
        <div>
          <p class="text-sm text-base-content/70">Progresso da semana</p>
          <div class="flex items-center justify-between gap-3">
            <p class="text-2xl font-semibold"><?= h((string) $progresso_semana) ?>%</p>
            <span class="badge badge-primary badge-soft">Em andamento</span>
          </div>
        </div>
        <progress class="progress progress-primary w-full" value="<?= h((string) $progresso_semana) ?>" max="100" aria-label="Progresso semanal"></progress>
        <p class="text-sm text-base-content/70">Você concluiu 5 de 11 sessões nesta semana.</p>
        <div class="inicio-resumo-mini">
          <div>
            <span class="inicio-resumo-mini__valor"><?= h((string) $resumo['sessoes_hoje']) ?></span>
            <span class="inicio-resumo-mini__rotulo">sessões hoje</span>
          </div>
          <div>
            <span class="inicio-resumo-mini__valor"><?= h($resumo['horas_planejadas']) ?></span>
            <span class="inicio-resumo-mini__rotulo">planejadas</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="inicio-grid-stats" aria-label="Indicadores">
    <article class="card bg-base-100 shadow-sm">
      <div class="card-body">
        <p class="text-sm text-base-content/70">Sessões de hoje</p>
        <p class="text-3xl font-semibold"><?= h((string) $resumo['sessoes_hoje']) ?></p>
        <p class="text-sm">1 concluída, 2 pendentes</p>
      </div>
    </article>
    <article class="card bg-base-100 shadow-sm">
      <div class="card-body">
        <p class="text-sm text-base-content/70">Concluídas</p>
        <p class="text-3xl font-semibold text-success"><?= h((string) $resumo['concluidas']) ?></p>
        <p class="text-sm">Bom ritmo para o dia</p>
      </div>
    </article>
    <article class="card bg-base-100 shadow-sm">
      <div class="card-body">
        <p class="text-sm text-base-content/70">Pendentes</p>
        <p class="text-3xl font-semibold text-warning"><?= h((string) $resumo['pendentes']) ?></p>
        <p class="text-sm">Próxima: Banco de Dados</p>
      </div>
    </article>
    <article class="card bg-base-100 shadow-sm">
      <div class="card-body">
        <p class="text-sm text-base-content/70">Próxima prova</p>
        <p class="text-lg font-semibold"><?= h($resumo['proxima_prova']) ?></p>
        <p class="text-sm">Prioridade alta no plano</p>
      </div>
    </article>
  </section>

  <div class="inicio-grid-principal">
    <section class="card bg-base-100 shadow-sm" aria-labelledby="agenda-hoje-titulo">
      <div class="card-body">
        <div class="inicio-secao-topo">
          <div>
            <h2 id="agenda-hoje-titulo" class="card-title">Agenda de hoje</h2>
            <p class="text-sm text-base-content/70">Sessões e compromissos previstos para <?= h(mb_strtolower($nome_dia)) ?>.</p>
          </div>
          <a class="btn btn-sm btn-outline btn-primary" href="<?= h(base_url('plano/index.php')) ?>">Abrir plano</a>
        </div>

        <div class="overflow-x-auto">
          <table class="table" aria-label="Agenda de hoje">
            <thead>
              <tr>
                <th scope="col">Horário</th>
                <th scope="col">Atividade</th>
                <th scope="col">Tipo</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($agenda_hoje as $item): ?>
                <tr>
                  <td class="whitespace-nowrap font-medium"><?= h($item['horario']) ?></td>
                  <td>
                    <div class="font-medium"><?= h($item['titulo']) ?></div>
                    <div class="text-sm text-base-content/70"><?= h($item['detalhe']) ?></div>
                  </td>
                  <td>
                    <?php if ($item['tipo'] === 'compromisso'): ?>
                      <span class="badge badge-info badge-soft">Compromisso</span>
                    <?php else: ?>
                      <span class="badge badge-primary badge-soft">Sessão</span>
                    <?php endif; ?>
                  </td>
                  <td><span class="badge <?= h($item['status_classe']) ?> badge-soft"><?= h($item['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="card bg-base-100 shadow-sm" aria-labelledby="proximas-provas-titulo">
      <div class="card-body">
        <div class="inicio-secao-topo">
          <div>
            <h2 id="proximas-provas-titulo" class="card-title">Próximas provas</h2>
            <p class="text-sm text-base-content/70">Priorize as matérias com prazo mais próximo.</p>
          </div>
          <a class="btn btn-sm btn-outline btn-primary" href="<?= h(base_url('materias/index.php')) ?>">Ver matérias</a>
        </div>

        <ul class="inicio-lista-provas" aria-label="Lista de próximas provas">
          <?php foreach ($proximas_provas as $prova): ?>
            <li class="inicio-prova-item">
              <div>
                <p class="font-medium"><?= h($prova['materia']) ?></p>
                <p class="text-sm text-base-content/70">Prova em <?= h($prova['data']) ?> · <?= h((string) $prova['dias']) ?> dias</p>
              </div>
              <span class="badge <?= $prova['dificuldade'] === 'Alta' ? 'badge-error' : 'badge-warning' ?> badge-soft">
                <?= h($prova['dificuldade']) ?>
              </span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  </div>

  <section class="card bg-base-100 shadow-sm" aria-labelledby="busca-rapida-titulo">
    <div class="card-body">
      <div class="inicio-secao-topo">
        <div>
          <h2 id="busca-rapida-titulo" class="card-title">Busca rápida</h2>
          <p class="text-sm text-base-content/70">Encontre uma matéria ou compromisso no seu planejamento.</p>
        </div>
      </div>
      <form class="inicio-busca" action="<?= h(base_url('plano/index.php')) ?>" method="get" role="search">
        <div class="w-full">
          <label class="label-text mb-1 block" for="busca-inicio">Buscar por nome</label>
          <input class="input w-full" id="busca-inicio" name="q" type="search" placeholder="Ex.: Algoritmos, Inglês, revisão" autocomplete="off">
        </div>
        <div class="w-full sm:w-auto">
          <label class="label-text mb-1 block" for="tipo-busca-inicio">Tipo</label>
          <select class="select w-full sm:w-48" id="tipo-busca-inicio" name="tipo">
            <option value="todos">Todos</option>
            <option value="materias">Matérias</option>
            <option value="compromissos">Compromissos</option>
            <option value="sessoes">Sessões</option>
          </select>
        </div>
        <div class="inicio-busca__acao">
          <button class="btn btn-primary w-full sm:w-auto" type="submit">Buscar</button>
        </div>
      </form>
    </div>
  </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
