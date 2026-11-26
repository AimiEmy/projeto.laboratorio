# PLANO.md

Tarefas pequenas e verificáveis. Cada tarefa deve poder ser concluída e
verificada isoladamente antes da próxima. Não implementar nada fora da
tarefa atual. Respeitar o PRODUCT.md (regras R1–R14 e critérios F1–F5).

## Convenções deste plano
- "Verificar" = ação observável (tela, banco ou saída de comando).
- Cada tarefa tem: objetivo, entrega, critérios de verificação.
- Nenhuma tarefa declara "testada" sem que a verificação tenha sido
  executada por quem tem o ambiente. O que não foi executado fica como
  "verificação pendente".
- Testes de ambiente (MySQL, navegador) são feitos pelo autor do projeto;
  revisão de sintaxe/código pode ser feita por agente.

---

## Etapa 0 — Preparação do ambiente
**Objetivo:** XAMPP com Apache e MySQL rodando; PHP acessível via navegador.
**Entrega:** nada no repositório; apenas ambiente funcional.
**Verificar:**
- [ ] Apache e MySQL "Running" no XAMPP Control Panel.
- [ ] `http://localhost` abre a página do XAMPP.
- [ ] `http://localhost/phpmyadmin` abre (root, senha em branco).
- [ ] Um `teste.php` com `<?php echo "ok";` mostra "ok" no navegador.

## Etapa 1 — Fundação (F1: autenticação)
Tarefas pequenas:
1.1 Criar `sql/schema.sql` com tabelas `usuarios`, `config`, `materias`,
    `compromissos`, `sessoes`.
    - Verificar: importar no phpMyAdmin sem erro; `SHOW TABLES;` lista 5.
1.2 Criar `config/db.php` (PDO, sem imprimir nada).
    - Verificar: acessar pela URL não vaza credenciais nem dá erro fatal.
1.3 Criar `config/sessao.php` (helpers `esta_logado`, `exigir_login`).
    - Verificar: sem sessão, `exigir_login` redireciona ao login.
1.4 Criar `includes/header.php` e `includes/footer.php` (layout base).
    - Verificar: página de teste inclui ambos sem erro.
1.5 Criar `assets/style.css` mobile-first.
    - Verificar: em ~375px não há overflow horizontal.
1.6 Cadastro: `auth/cadastro.php` + `auth/cadastro_post.php`.
    - Verificar: e-mail novo + senha ≥8 cria usuário; senha em hash na
      tabela; e-mail repetido dá erro; senha <8 dá erro.
1.7 Login: `auth/login.php` + `auth/login_post.php`.
    - Verificar: credenciais corretas entram; erradas não entram.
1.8 Logout: `auth/logout.php`.
    - Verificar: sessão encerra; "voltar" não reabre área logada.
1.9 `index.php`: redireciona conforme login.
    - Verificar: deslogado → login; logado → área inicial.

## Etapa 2 — Matérias e compromissos (F2)
2.1 CRUD de matérias (listar/criar/editar/excluir) com validação R9.
2.2 CRUD de compromissos fixos com validação R9.
2.3 Isolamento por usuário (R1): cada conta vê só os seus dados.
    - Verificar: duas contas; A não enxerga dados de B.

## Etapa 3 — Geração de plano (F3, parte 1)
3.1 Tela de preferências (`config_app/preferencias.php`): bloco mínimo
    (padrão 30) e hora limite (padrão 21).
3.2 Algoritmo de geração (R3, R4, R5, R6, R7) em `plano/gerar.php`.
    - Verificar: sem sobreposição; nada termina após 21h; duração ≥ bloco
      mínimo; prova próxima antes; regenerar não duplica.

## Etapa 4 — Edição de sessões (F3, parte 2)
4.1 Editar campos da sessão (matéria, dia, horário) com validação R3/R4/R5.
4.2 Excluir sessão e criar sessão manual com as mesmas validações.
4.3 (Refinamento) Arrastar na grade — pode ficar para o fim ou para
    Futuras se o prazo apertar.

## Etapa 5 — Visualização (F4)
5.1 Grade semanal (7 dias × horas) com sessões e compromissos.
5.2 Lista diária ordenada por horário.
5.3 Consistência entre as duas visões (R11).
5.4 Responsividade (R10): ~375px sem overflow; desktop legível.

## Etapa 6 — Status e progresso (F5)
6.1 Marcar/desmarcar concluída (R12).
6.2 Contagem concluídas vs. pendentes.
6.3 Persistência após recarregar e após logout/login.

## Registro de verificação — Etapa 1 (executado em 2026-11-25)

Executado (PHP 8.2.12 CLI, MariaDB 10.4.32, `php -S 127.0.0.1:8765` com `router.php`):
- `php -l` em todos os 12 arquivos PHP: sem erros de sintaxe.
- `SHOW TABLES;`: 5 tabelas (`usuarios`, `config`, `materias`, `compromissos`, `sessoes`).
- Sem sessão, `GET /index.php` → `302 Location: /auth/login.php`.
- `GET /config/db.php` e `/sql/schema.sql` → `404` (router.php).
- Cadastro com senha de 7 caracteres → erro "pelo menos 8 caracteres", nada gravado.
- Cadastro válido → `302 /index.php`, sessão ativa, página mostra "Olá, <nome>!".
- E-mail duplicado → erro, `COUNT(*)` de usuários inalterado.
- Login incorreto → erro; login correto → `302 /index.php`.
- Logout → `302 /auth/login.php`; `GET /index.php` com sessão encerrada → `302`.
- Banco: `senha` com prefixo `$2y$10$` e 60 caracteres; `config` (30, 21) por usuário.

Executado — Etapa 2 (2026-11-25):
- `php -l` nos 8 arquivos novos: sem erros de sintaxe.
- Matéria válida (dif. 3, prova futura) gravada e listada; dificuldade 9 e data passada
  redirecionaram ao formulário com erro, nada gravado.
- Compromissos "Técnico" seg/qui 13–18h e "Inglês" qua 15–17h gravados e listados
  exatamente assim; horário fim ≤ início rejeitado.
- Isolamento R1: conta Ana vê listas vazias; `form.php?id=1` de outra conta redireciona;
  POST `excluir.php`/`salvar.php` com id=1 não alterou nem removeu os dados da Bia.

Decisão registrada: `hora_limite` permanece fixo em 21 (PRODUCT.md 3.2); a tela de
preferências só edita `bloco_minimo`.

Executado — Etapa 3 (2026-11-25):
- `php -l` nos 4 arquivos novos e em `includes/funcoes.php`: sem erros de sintaxe.
- Com bloco 30 min: 4 sessões de "Algoritmos" (prova 02/12) às 08:00–10:00 de segunda;
  ao incluir "Banco" (prova 15/12), este ficou depois (10:00–11:30) — R6.
- Com bloco 60 min: "Banco" ocupou 12:00–13:00 e 18:00–20:00, respeitando o
  compromisso 13:00–18:00 (R5) e o corte às 21:00 (R3).
- Regenerar manteve a contagem (7 sessões) — R7. Com bloco 480 min, o sistema
  exibiu "Sem horário livre suficiente: foi gerado o que couber" e criou 4 sessões.
- Sem prova: dificuldade 3 recebeu 3 sessões; dificuldade 1 recebeu 1 sessão — R6.

Executado — Etapa 4 (2026-11-25):
- `php -l` em todos os arquivos de `plano/`: sem erros de sintaxe.
- Sessão manual criada em terça 08:00–08:30 e editada para 09:00–09:30.
- Rejeitadas: sobreposição com outra sessão, conflito com compromisso (seg 13–18h),
  término após 21h e duração de 20 min com bloco de 30 min — cada uma com aviso próprio.
- Conta Ana não alterou nem excluiu sessão da Bia (id 48/37 permaneceram com a Bia).

Item 4.3 (arrastar na grade) será entregue junto da Etapa 5, onde a grade existe.

Executado — Etapa 5 (2026-11-25):
- `php -l` em `plano/index.php`: sem erros de sintaxe; navegador abriu `/plano/index.php`
  com 200 e exibiu grade de 7 dias, faixa 08:00–21:00, sessões e compromissos
  com rótulo "Fixo".
- R11: contagem por dia na grade (Seg=11, Ter=1, demais 0) igual à lista diária
  filtrada por `?dia=`.
- Arrastar (item 4.3): POST via `sessao_salvar.php` com `X-Requested-With` moveu a
  sessão 37 para terça 10:00 (`200 {"ok":true}`); soltar sobre compromisso retornou
  `422 {"erro":"Horário conflita com um compromisso fixo."}` sem alterar o banco.

Executado — Etapa 6 (2026-11-25):
- `php -l` em `sessao_status.php` e `plano/index.php`: sem erros de sintaxe.
- Sessão 37 marcada como concluída (`concluida=1` no banco); a tela passou a mostrar
  "1 concluída, 10 pendentes de 11". Ao desmarcar, voltou para 0/11.
- Após logout e novo login, a contagem permaneceu "1 concluída, 10 pendentes" (R12).
- Conta Ana enviou `concluida=0` para a sessão 37 da Bia: valor continuou 1 (R1).

Verificação final: `php -l` executado nos 28 arquivos PHP do projeto, sem erros.

## Pendências operacionais (resolvidas)
- MariaDB confirmado: 10.4.32 (não foi necessário usar `CHECK`).
- Credenciais confirmadas: `root` sem senha; `config/db.php` aceita override em
  `config/db.local.php`.
- `router.php` criado na Etapa 1 e verificado: `/config/` e `/sql/` retornam 404.

Pendente (autor do projeto): conferência visual final no navegador e responsividade
em ~375px (largura de tela não é controlável pelo agente).