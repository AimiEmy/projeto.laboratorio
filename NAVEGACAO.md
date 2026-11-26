# NAVEGACAO.md — telas e fluxo principal do MVP

> Documento descritivo do **Planejador de Estudos**. Base: `PRODUCT.md` (R1–R14, F1–F5),
> `PLANO.md` (Etapas 1–6) e arquivos atualmente presentes no repositório.
>
> **Convenções**
>
> - **Rota**: caminho relativo à raiz do projeto (ex.: `plano/index.php`).
> - **Mensagem**: aviso gravado em sessão por `definir_flash()` e exibido uma única vez no topo
>   de `<main>` por `includes/header.php`. Cores: erro (vermelho), sucesso (verde), aviso (amarelo).
> - **Carregamento**: o MVP é renderizado no servidor com o padrão POST → redirecionamento →
>   nova página. **Hoje não há spinner nem desabilitação de botão**; o navegador mostra apenas o
>   carregamento da própria página. Onde aparece "proposto", trata-se de sugestão do `DESIGN.md`,
>   ainda não implementada.
> - **Lista vazia**: estado exibido quando a consulta do usuário autenticado não retorna itens.
> - Telas de **processamento** (`*_post.php`, `*_salvar.php`, `*_excluir.php`, `gerar.php`,
>   `logout.php`) não são páginas navegáveis: recebem POST e redirecionam de volta.

---

## 1. Mapa de telas

| # | Tela | Rota | Acesso | Função no fluxo |
|---|------|------|--------|-----------------|
| T01 | Entrar | `auth/login.php` | público | Porta de entrada; guarda a URL desejada para após o login |
| T02 | Criar conta | `auth/cadastro.php` | público | Cria usuário + config padrão e já autentica |
| T03 | Início | `index.php` | logado | Saudação e ponto de partida para as demais áreas |
| T04 | Matérias | `materias/index.php` | logado | Lista matérias do usuário; entrada para T05 |
| T05 | Matéria (formulário) | `materias/form.php` | logado | Criar/editar matéria (nome, dificuldade, prova) |
| T06 | Compromissos | `compromissos/index.php` | logado | Lista horários fixos; entrada para T07 |
| T07 | Compromisso (formulário) | `compromissos/form.php` | logado | Criar/editar compromisso (dia, início, fim) |
| T08 | Preferências | `config_app/preferencias.php` | logado | Ajusta bloco mínimo; hora limite é somente leitura (21h) |
| T09 | Plano semanal | `plano/index.php` | logado | Tela central: gerar, grade, lista diária, status, arraste |
| T10 | Sessão (formulário) | `plano/sessao_form.php` | logado | Criar/editar sessão manual com validação R3/R4/R5 |

Navegação global (`includes/header.php`): marca → `index.php`; links **Matérias**, **Compromissos**,
**Plano**; nome do usuário e **Sair** (`auth/logout.php`). Nas telas públicas os links continuam
visíveis, mas o nome aparece vazio e os links internos voltam ao login; **Sair** também continua
exibido (proposta de esconder isso no `DESIGN.md`).

---

## 2. Fluxo principal

1. O usuário abre `/index.php`. Sem sessão, `exigir_login()` guarda `destino_apos_login` e
   redireciona (`302`) para **T01**.
2. Em **T01**, quem já tem conta envia e-mail + senha → volta ao destino guardado ou a **T03**.
   Quem não tem conta clica em **Criar conta** → **T02**.
3. Em **T02**, o cadastro válido cria o usuário, cria `config` com `bloco_minimo = 30` e
   `hora_limite = 21`, faz login automático e leva a **T03** com a mensagem de sucesso.
4. Em **T03**, o usuário usa a barra superior e vai a **T04** para cadastrar matérias
   (via **T05**). Sem matéria não é possível criar sessões e o gerador não cria nada.
5. Vai a **T06** e cadastra os compromissos fixos (via **T07**), por exemplo Técnico seg/qui
   13h–18h e Inglês qua 15h–17h. Isso evita que o gerador ocupe horários já tomados (R5).
6. Opcionalmente abre **T08** e altera o bloco mínimo (padrão 30 min). O corte às 21h é fixo.
7. Em **T09**, clica em **Gerar plano**: o plano anterior é substituído (R7) e a tela recarrega
   com a contagem de sessões criadas.
8. Ainda em **T09**, o usuário ajusta o plano: **Nova sessão**/**Editar** → **T10**; arrasta uma
   sessão para outro horário (desktop); marca **Concluir**/**Desmarcar**; exclui com confirmação.
   A lista diária complementa a grade com o filtro `?dia=` (R11).
9. **Sair** encerra a sessão e redireciona a **T01**; as respostas internas usam `no-store`,
   então o botão "voltar" do navegador não reabre a área logada.

```text
   [visitante]
        |
        v
   /index.php --sem sessao--> [T01 Entrar] --Criar conta--> [T02 Criar conta]
        |                          |                              |
        | login                    | login correto                | cadastro ok
        v                          v                              v
   [T03 Inicio] <------------------+------------------------------+
        |
        +--> [T04 Materias] --> [T05 Form materia]
        +--> [T06 Compromissos] --> [T07 Form compromisso]
        +--> [T08 Preferencias]
        +--> [T09 Plano] --> Gerar plano (POST) --> volta a T09
        |                 --> [T10 Form sessao] --> volta a T09
        |                 --> arrastar / concluir / excluir --> volta a T09
        |
        +--> Sair --> [T01 Entrar]
```

---

## 3. Detalhamento por tela

### T01 — Entrar (`auth/login.php`)

- **Acesso:** público.
- **Campos:** `email` (`type="email"`, obrigatório, até 255), `senha` (`type="password"`,
  obrigatório).
- **Botões/links:** **Entrar** (submit → `auth/login_post.php`); **Criar conta** → T02.
- **Mensagens:** "Informe e-mail e senha."; "E-mail ou senha incorretos.";
  "Não foi possível entrar. Tente novamente.".
- **Estados**
  - **Carregamento:** hoje, submit comum e recarregamento da página; proposto: botão com
    "Entrando…" e `aria-busy` (sem spinner).
  - **Lista vazia:** não se aplica.
  - **Sucesso:** sem aviso; `302` para `destino_apos_login` ou `index.php`, com sessão ativa e
    ID de sessão regenerado.
  - **Erro:** aviso vermelho no topo de `<main>`; senha nunca é exibida nem registrada.
- **Destinos:** login correto → T03 (ou URL guardada); link "Criar conta" → T02.

### T02 — Criar conta (`auth/cadastro.php`)

- **Acesso:** público.
- **Campos:** `nome` (texto, obrigatório, até 100), `email` (email, obrigatório, até 255),
  `senha` (senha, mínimo 8), `confirmar_senha` (senha, mínimo 8). Texto de apoio:
  "E-mail válido e senha com pelo menos 8 caracteres."
- **Botões/links:** **Cadastrar** (submit → `auth/cadastro_post.php`); **Já tenho conta** → T01.
- **Mensagens:** "Informe um nome e um e-mail válidos."; "A senha deve ter pelo menos 8
  caracteres."; "As senhas não coincidem."; "Esse e-mail já está cadastrado.";
  "Não foi possível cadastrar. Tente novamente."; sucesso: "Conta criada com sucesso.".
- **Estados**
  - **Carregamento:** hoje, submit comum; proposto: "Criando conta…".
  - **Lista vazia:** não se aplica.
  - **Sucesso:** aviso verde em T03; conta criada, senha em hash e config padrão (30/21) gravados.
  - **Erro:** aviso vermelho em T02; nada é gravado (operação em transação).
- **Destinos:** sucesso → T03; erro → permanece em T02.

### T03 — Início (`index.php`)

- **Acesso:** logado (`exigir_login()`).
- **Campos:** nenhum.
- **Botões/links:** barra superior — Matérias, Compromissos, Plano, Sair; marca → própria T03.
- **Mensagens:** título "Olá, `<nome>`!"; texto "Você está na área inicial do Planejador de
  Estudos."; texto provisório "As próximas etapas adicionarão matérias, compromissos e o plano
  semanal." (ver pendência no fim deste documento).
- **Estados**
  - **Carregamento:** página estática renderizada no servidor; sem indicador.
  - **Lista vazia:** não se aplica (a tela não lista dados).
  - **Sucesso:** exibição da saudação; flashes de outras telas aparecem aqui quando redirecionadas.
  - **Erro:** sem sessão → `302` para T01.
- **Destinos:** qualquer link da barra superior; Sair → `auth/logout.php` → T01.

### T04 — Matérias (`materias/index.php`)

- **Acesso:** logado.
- **Campos:** nenhum (somente leitura). Cada item mostra nome, "Dificuldade: 1|2|3" e
  "Próxima prova: `AAAA-MM-DD`" ou "—".
- **Botões/links:** **Nova matéria** → T05; por item: **Editar** → T05 com `?id=`; **Excluir**
  (submit com confirmação "Excluir esta matéria e suas sessões?"). Ordem: prova mais próxima,
  depois maior dificuldade, depois nome.
- **Mensagens:** vazio: "Nenhuma matéria cadastrada."; exclusão: "Matéria excluída."
  ou "Matéria inválida."; demais mensagens vêm de T05.
- **Estados**
  - **Carregamento:** renderização no servidor; proposto: desabilitar **Excluir** após confirmação.
  - **Lista vazia:** parágrafo "Nenhuma matéria cadastrada." no lugar da `<ul>`.
  - **Sucesso:** aviso verde após criar/editar/excluir; lista atualizada no redirect.
  - **Erro:** aviso vermelho; item de outro usuário nunca aparece (R1) — acesso direto a
    `form.php?id=` de outra conta cai em "Matéria não encontrada." em T05.
- **Destinos:** T05; após excluir permanece em T04.

### T05 — Matéria: formulário (`materias/form.php`)

- **Acesso:** logado; dados buscados com `id` **e** `usuario_id`.
- **Campos:** `id` (hidden), `nome` (texto, obrigatório), `dificuldade` (`select` 1, 2 ou 3,
  padrão 2), `data_prova` (`date`, opcional; não pode estar no passado).
- **Botões/links:** **Salvar** → `materias/salvar.php`; **Cancelar** → T04.
- **Mensagens:** "Verifique nome, dificuldade (1 a 3) e data da prova (não pode estar no
  passado)."; "Não foi possível salvar a matéria."; "Matéria não encontrada."; sucesso:
  "Matéria criada." ou "Matéria atualizada.".
- **Estados**
  - **Carregamento:** submit comum; proposto: "Salvando…".
  - **Lista vazia:** não se aplica.
  - **Sucesso:** aviso verde em T04 e item presente na lista.
  - **Erro:** aviso vermelho em T05, formulário mantido com os valores enviados; nada gravado.
- **Destinos:** sucesso → T04; erro de validação → volta a T05 (com `?id=` quando edição).

### T06 — Compromissos (`compromissos/index.php`)

- **Acesso:** logado.
- **Campos:** nenhum. Cada item mostra nome, dia da semana por extenso e "`HH:MM` às `HH:MM`".
- **Botões/links:** **Novo compromisso** → T07; por item: **Editar** → T07 com `?id=`;
  **Excluir** (confirmação "Excluir este compromisso?"). Ordem: dia, hora de início, nome.
- **Mensagens:** vazio: "Nenhum compromisso cadastrado."; "Compromisso excluído.";
  "Compromisso inválido."; demais mensagens vêm de T07.
- **Estados**
  - **Carregamento:** renderização no servidor; proposto: desabilitar **Excluir** após confirmação.
  - **Lista vazia:** parágrafo "Nenhum compromisso cadastrado." no lugar da `<ul>`.
  - **Sucesso:** aviso verde em T06 após criar/editar/excluir.
  - **Erro:** aviso vermelho; isolamento R1 impede ver compromissos de outras contas.
- **Destinos:** T07; após excluir permanece em T06.

### T07 — Compromisso: formulário (`compromissos/form.php`)

- **Acesso:** logado; consulta filtrada por `usuario_id`.
- **Campos:** `id` (hidden), `nome` (texto, obrigatório), `dia_semana` (`select` Domingo a
  Sábado, 0–6), `hora_inicio` e `hora_fim` (`time`, obrigatórios; fim > início).
- **Botões/links:** **Salvar** → `compromissos/salvar.php`; **Cancelar** → T06.
- **Mensagens:** "Verifique nome, dia da semana e horários (fim deve ser maior que início).";
  "Não foi possível salvar o compromisso."; "Compromisso não encontrado."; sucesso:
  "Compromisso criado." ou "Compromisso atualizado.".
- **Estados**
  - **Carregamento:** submit comum; proposto: "Salvando…".
  - **Lista vazia:** não se aplica.
  - **Sucesso:** aviso verde em T06; horário passa a bloquear sessões naquele intervalo (R5).
  - **Erro:** aviso vermelho em T07, nada gravado.
- **Destinos:** sucesso → T06; erro de validação → T07 (com `?id=` quando edição).

### T08 — Preferências (`config_app/preferencias.php`)

- **Acesso:** logado; configuração própria do usuário.
- **Campos:** `bloco_minimo` (`number`, 5–480, passo 5, obrigatório, padrão 30);
  `hora_limite` (`text` **somente leitura**, exibido como `21:00` — decisão do PRODUCT.md 3.2).
- **Botões/links:** **Salvar preferências** → `config_app/preferencias_salvar.php`;
  demais areas pela barra superior.
- **Mensagens:** "Bloco mínimo deve estar entre 5 e 480 minutos.";
  "Preferências salvas.".
- **Estados**
  - **Carregamento:** submit comum; proposto: "Salvando…".
  - **Lista vazia:** não se aplica.
  - **Sucesso:** aviso verde na própria T08; valor alterado passa a valer para o próximo
    `Gerar plano` e para validações de sessão (R4).
  - **Erro:** aviso vermelho na própria T08; valor anterior preservado.
- **Destinos:** permanece em T08; link "Plano" leva a T09.

### T09 — Plano semanal (`plano/index.php`)

Tela central. Reúne três blocos: ações/progresso, grade semanal e lista diária.

- **Acesso:** logado.
- **Campos:** `dia` (`select` na lista diária, 0–6, enviado por GET `?dia=`; padrão = dia atual);
  não há outros campos de formulário — as demais ações são botões.
- **Botões/links:** **Gerar plano** (POST → `plano/gerar.php`), **Nova sessão** → T10,
  **Preferências** → T08; em cada sessão da grade/lista: **Editar** → T10 com `?id=`,
  **Concluir**/**Desmarcar** (POST → `plano/sessao_status.php`), **Excluir** (confirmação
  "Excluir esta sessão?" → `plano/sessao_excluir.php`). Compromissos exibem etiqueta "Fixo"
  (grade) ou "Compromisso" (lista) e não têm ações.
- **Mensagens exibidas nesta tela**
  - Progresso: "Progresso: `X` concluída(s), `Y` pendente(s) de `Z` sessão(ões)."
  - Dica da grade: "Arraste uma sessão para outro horário livre (desktop)."
  - Geração: "`N` sessão(ões) gerada(s)." (sucesso); "`N` sessão(ões) gerada(s). Sem horário
    livre suficiente: foi gerado o que couber." (aviso, R7); "Não foi possível gerar o plano."
    (erro).
  - Status: "Status atualizado." (sucesso); "Status inválido." (erro).
  - Exclusão: "Sessão excluída." (sucesso); "Sessão inválida." (erro).
  - Arraste (resposta JSON `422` + `alert`): "Dia da semana inválido.",
    "Horários inválidos: a hora de fim deve ser maior que a de início.",
    "A sessão deve durar pelo menos `B` minutos.",
    "A sessão não pode terminar após as 21h.",
    "Matéria inválida.", "Horário conflita com um compromisso fixo.",
    "Horário conflita com outra sessão."; falha de rede: "Não foi possível mover a sessão.";
    resposta inesperada: "Movimento inválido.".
  - Vazio: "Sem itens neste dia." (bloco de dia da grade no celular) e
    "Nenhum item neste dia." (lista diária).
- **Estados**
  - **Carregamento:** ações por POST recarregam a página inteira (sem spinner). No arraste há
    `fetch` assíncrono: o único feedback hoje é o contorno tracejado da célula-alvo
    (`.grade__celula--alvo`); proposto: indicador "Salvando…" e bloqueio de novos arrastes.
  - **Lista vazia:** sem sessões, o progresso mostra `0/0` e os dias exibem "Sem itens neste
    dia."; se não houver matérias, "Gerar plano" não cria sessões e "Nova sessão" abre T10 com o
    aviso de que é preciso cadastrar uma matéria antes.
  - **Sucesso:** aviso verde no topo; grade e lista diária refletem os mesmos dados (R11);
    contagens por dia no cabeçalho da grade e o progresso são recalculados.
  - **Erro:** aviso vermelho (ações POST) ou `alert` (arraste); em conflito, nada é alterado
    no banco; a sessão permanece no horário original.
- **Visões:** desktop (≥700px) mostra a matriz 7 dias × faixa 08:00–21:00; celular mostra sete
  blocos de dia empilhados. A lista diária existe nas duas larguras e ordena por horário.
- **Destinos:** T10 (criar/editar), T08 (preferências), T01 (via Sair).

### T10 — Sessão: formulário (`plano/sessao_form.php`)

- **Acesso:** logado; consulta da sessão filtrada por `usuario_id`.
- **Campos:** `id` (hidden); `materia_id` (`select` das matérias do próprio usuário);
  `dia_semana` (`select` 0–6); `hora_inicio` e `hora_fim` (`time`). Valores iniciais:
  segunda-feira, 08:00 até 08:00 + bloco mínimo configurado.
- **Botões/links:** **Salvar sessão** → `plano/sessao_salvar.php`; **Cancelar** → T09.
- **Mensagens:** "Cadastre uma matéria antes de criar sessões." (formulário oculto);
  "Sessão não encontrada."; "Dia da semana inválido.";
  "Horários inválidos: a hora de fim deve ser maior que a de início.";
  "A sessão deve durar pelo menos `B` minutos.";
  "A sessão não pode terminar após as 21h."; "Matéria inválida.";
  "Horário conflita com um compromisso fixo."; "Horário conflita com outra sessão.";
  "Não foi possível salvar a sessão."; sucesso: "Sessão salva.".
- **Estados**
  - **Carregamento:** submit comum; proposto: "Salvando…".
  - **Lista vazia:** quando o usuário não tem matérias, o formulário é substituído pelo texto
    "Cadastre uma matéria antes de criar sessões." (com link sugerido para T04 no `DESIGN.md`).
  - **Sucesso:** aviso verde em T09; sessão aparece na grade e na lista diária do dia escolhido.
  - **Erro:** aviso vermelho em T10 (validação) ou em T09 (falha de banco); nada gravado.
- **Destinos:** sucesso → T09; erro de validação → T10 (com `?id=` quando edição).

---

## 4. Ações sem tela própria (processamento)

| Arquivo | Gatilho | Resultado |
|---------|---------|-----------|
| `auth/login_post.php` | T01 | Login ou aviso de erro; redireciona |
| `auth/cadastro_post.php` | T02 | Cria conta/config ou aviso; redireciona |
| `auth/logout.php` | link **Sair** | Encerra sessão, `no-store`, volta a T01 |
| `materias/salvar.php`, `materias/excluir.php` | T05, T04 | Grava/exclui e volta a T04 |
| `compromissos/salvar.php`, `compromissos/excluir.php` | T07, T06 | Grava/exclui e volta a T06 |
| `config_app/preferencias_salvar.php` | T08 | Atualiza bloco e volta a T08 |
| `plano/gerar.php` | T09 | Substitui o plano e volta a T09 com aviso |
| `plano/sessao_salvar.php` | T10 e arraste | Salva ou devolve `422` JSON no arraste |
| `plano/sessao_status.php` | T09 | Alterna `concluida` e volta a T09 |
| `plano/sessao_excluir.php` | T09 | Exclui e volta a T09 |

---

## 5. Regras de navegação transversais

- **R1 — Isolamento:** toda consulta inclui `usuario_id`; ids de outras contas redirecionam com
  "não encontrado" ou não afetam registros.
- **R2 — Sessão:** páginas internas chamam `exigir_login()`; sem sessão, guardam a URL pedida em
  `destino_apos_login` e redirecionam ao login.
- **R7 — Regeneração:** "Gerar plano" apaga as sessões anteriores do usuário antes de criar as
  novas — avisar o usuário é responsabilidade da mensagem de sucesso/aviso.
- **R11 — Consistência:** grade e lista diária leem as mesmas consultas; um mesmo horário nunca
  aparece duplicado entre visões.
- **Mensagens:** `consumir_flash()` apaga o aviso depois de exibi-lo; recarregar a página não
  repete a mensagem.
- **Cache:** páginas internas enviam `no-store`, `no-cache` e `must-revalidate`.

---

## 6. Observações e pendências documentadas

- O texto da T03 ("As próximas etapas adicionarão…") é **provisório** e já não descreve o MVP
  entregue; sugestão: substituir por atalhos para Matérias, Compromissos e Plano.
- `includes/header.php` renderiza a mesma barra em telas públicas e internas; em T01/T02 isso
  significa nav e link **Sair** visíveis sem usuário logado. Proposta: ocultá-los quando
  `esta_logado()` for falso.
- Não há **indicador visual de carregamento** em nenhuma tela; as sugestões estão no `DESIGN.md`.
- O **arraste** só funciona no desktop (a grade é ocultada no celular); no celular, a edição de
  horário é feita pelo formulário T10.
- A confirmação de exclusão usa `window.confirm()` (`assets/app.js`); o `DESIGN.md` propõe manter
  esse padrão simples no MVP.
- **Executado para este documento:** leitura de `PRODUCT.md`, `PLANO.md`, `AGENTS.md` e dos
  arquivos PHP/CSS/JS das telas para levantar rotas, campos, botões e mensagens exatas. Nenhum
  arquivo de código foi alterado, portanto `php -l` não se aplica a esta entrega.
- **Verificação pendente (autor):** conferir as mensagens e os estados no navegador, inclusive
  em ~375px, e decidir quais refinamentos propostos entram como tarefa seguinte em `PLANO.md`.
