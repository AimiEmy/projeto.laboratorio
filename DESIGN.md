# DESIGN.md — proposta de desenho simples (celular e computador)

> Complemento visual de `NAVEGACAO.md`. Proposta **mínima**, sem frameworks, sem novas
> dependências e compatível com o CSS/JS já existentes (`assets/style.css`, `assets/app.js`).
>
> **Legenda de status**
>
> - **Atual** = já está implementado no repositório.
> - **Proposto** = sugestão para uma tarefa futura; **não foi implementado** nesta entrega.
>
> Objetivo: uma interface de formulários + listas + uma grade semanal, legível em ~375 px e no
> desktop, sem overflow horizontal que corte conteúdo (R10).

---

## 1. Princípios

1. **Mobile-first:** base pensada para 375 px; desktop é refinamento em `min-width: 700px`.
2. **Uma coluna no celular:** nenhuma tabela lateral; a grade vira blocos por dia.
3. **Hierarquia curta:** título → ação principal → dados → ações por item.
4. **Estados sempre visíveis:** sucesso/erro/aviso no topo do `<main>`; vazio no lugar da lista.
5. **Sem mistério:** compromisso e sessão têm cores/etiquetas diferentes em todas as visões.
6. **Toque confortável:** alvos de no mínimo 44 px de altura no celular.
7. **JS mínimo:** só confirmação de exclusão e arraste; o resto é HTML + POST do navegador.

---

## 2. Tokens visuais (base do que já existe)

| Token | Valor atual | Uso |
|-------|-------------|-----|
| `--cor-fundo` | `#f5f6f8` | Fundo da página |
| `--cor-painel` | `#ffffff` | Cartões, painéis, campos |
| `--cor-texto` | `#1f2430` | Texto principal |
| `--cor-muted` | `#657085` | Metadados, ajuda, vazio |
| `--cor-borda` | `#d8dde6` | Bordas e divisórias |
| `--cor-primaria` | `#2f5bd7` | Botão principal, link, sessão |
| `--cor-primaria-escura` | `#2446a8` | Hover do botão principal |
| `--cor-sucesso` | `#1d7a46` | Aviso de sucesso |
| `--cor-erro` | `#b3261e` | Aviso de erro e botão de excluir |
| `--cor-compromisso` | `#8a5bd7` | Compromisso fixo (borda/esquerda e etiqueta) |
| `--raio` | `10px` | Painéis |
| `--espaco` | `1rem` | Espaçamento base (16 px) |
| Fonte | `system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif` | Sem fontes externas |
| Alvo de toque | `min-height: 44px` | Botões, links da barra, campos |

**Escala proposta (sem alterar a atual):** manter `1.4rem`/`1.7rem` para `h1` e `1.15rem` para
`h2`; usar apenas negrito, cor e tamanho para hierarquia — sem ícones ou imagens no MVP.

### Cores por estado

| Estado | Fundo | Texto | Onde |
|--------|-------|-------|------|
| Erro | `#fdecea` | `#b3261e` | `.aviso--erro` |
| Sucesso | `#e6f4ea` | `#1d7a46` | `.aviso--sucesso` |
| Aviso | `#fff4ce` | `#7a5b00` | `.aviso--aviso` (ex.: "gerado o que couber") |
| Vazio | transparente | `#657085` | `.vazio` |
| Sessão concluída | `#ffffff` | opacidade `.65` + nome riscado | `.item-grade--concluida` |

---

## 3. Estrutura comum

Todas as páginas usam o mesmo esqueleto (`includes/header.php` + `includes/footer.php`):

```text
<topo>   marca → Início | Matérias | Compromissos | Plano | <nome> | Sair
<main>   [aviso flash: erro | sucesso | aviso]   ← uma vez, no topo
         <section class="painel"> ... </section>
         <section class="painel"> ... </section>
<rodape> Planejador de Estudos — MVP
```

- **Atual:** largura máxima `1100px`, padding `1rem`, painéis com borda e raio `10px`.
- **Proposto:** nas telas públicas (T01/T02), esconder `.topo__nav` e `.topo__usuario` quando
  não houver sessão; hoje a barra aparece inteira com o nome vazio e o link **Sair**.

---

## 4. Comportamento responsivo

| Faixa | Celular (~375 px) | Desktop (≥ 700 px) |
|-------|-------------------|--------------------|
| Barra superior | Marca ocupa a linha toda; links quebram em linhas; alvos 44 px | Marca à esquerda, nav e usuário à direita, tudo em uma linha |
| Conteúdo | Uma coluna, padding 16 px | Uma coluna centralizada até 1100 px |
| Formulários | Campos empilhados | `.form-grid` com 2 colunas; campo longo ocupa a largura toda |
| Grade semanal | `.grade` oculta; `.grade-mobile` com 7 blocos "Segunda…Domingo" | `.grade` com `64px + 7 colunas ≥ 96px`, `min-width: 760px`, linhas a cada `bloco_minimo` |
| Ações do item | Botões quebram linha, um ao lado do outro | Mesmos botões em linha, mais compactos |
| Arraste | Não disponível (usar formulário T10) | `draggable`, célula-alvo com contorno tracejado |
| Overflow | `overflow-x: hidden` no corpo | `overflow-x: auto` apenas se a grade exceder |

**Regra de ouro:** a lista diária funciona nas duas larguras e é a forma alternativa de ler e
editar qualquer sessão, inclusive no celular.

---

## 5. Componentes

- **Botão principal (`.botao`):** azul, texto branco, 44 px; uma ação principal por painel.
- **Botão secundário (`.botao--secundario`):** fundo branco, borda azul; usado em
  Cancelar/Nova sessão/Preferências/Editar/Concluir.
- **Botão de perigo (`.botao--perigo`):** branco com texto e borda vermelhos; sempre precedido de
  confirmação.
- **Aviso (`.aviso`):** faixa de mensagem no topo de `<main>`, com `role="status"`; some no próximo
  carregamento porque o flash é consumido.
- **Campo (`.campo`):** rótulo acima, input/select com 44 px e largura 100%.
- **Item de lista (`.item-lista`):** título em negrito, metadados em cinza, ações abaixo.
- **Item da grade (`.item-grade`):** nome, horário `HH:MM–HH:MM`, borda esquerda azul (sessão)
  ou roxa (compromisso); sessão concluída fica com nome riscado e opacidade reduzida.
- **Etiqueta (`.etiqueta`):** "Sessão" (azul) e "Compromisso"/"Fixo" (roxo).

### Estados visuais (aplicáveis a todas as telas)

| Estado | Atual | Proposto |
|--------|-------|----------|
| Carregamento | Navegador recarrega a página; sem spinner. No arraste, só o contorno tracejado da célula-alvo | Botão enviado fica com texto "Salvando…" e `aria-busy="true"`; no arraste, pequeno rótulo "Salvando…" sobre a grade e novos arrastes bloqueados até a resposta |
| Lista vazia | Texto em `.vazio` no lugar da lista | Manter texto; **proposto:** incluir link para a ação que cria o primeiro item (ex.: em T10, "Cadastre uma matéria antes de criar sessões." + link para T04) |
| Sucesso | Faixa verde no topo, depois redirect | Manter; **proposto:** `aria-live="polite"` no container do aviso |
| Erro | Faixa vermelha no topo (POST) ou `alert()` (arraste) | Manter a faixa; **proposto:** trocar o `alert()` do arraste por faixa vermelha persistente no topo, para ficar consistente com o resto |
| Aviso | Faixa amarela (ex.: plano gerado parcialmente) | Manter |

---

## 6. Wireframes propostos

Os esquemas abaixo mostram apenas estrutura e hierarquia — não são pixel-perfect.

### 6.1 Celular (~375 px) — Entrar (T01)

```text
┌───────────────────────────────────┐
│ Planejador de Estudos             │
├───────────────────────────────────┤
│ Matérias  Compromissos  Plano     │  ← proposto: ocultar na tela pública
├───────────────────────────────────┤
│ ┌───────────────────────────────┐ │
│ │ Entrar                        │ │
│ │                               │ │
│ │ E-mail                        │ │
│ │ [___________________________] │ │
│ │                               │ │
│ │ Senha                         │ │
│ │ [___________________________] │ │
│ │                               │ │
│ │ [ Entrar ]  [ Criar conta ]   │ │
│ └───────────────────────────────┘ │
└───────────────────────────────────┘
```

### 6.2 Celular — listagem (T04/T06)

```text
┌───────────────────────────────────┐
│ Planejador de Estudos             │
│ Matérias  Compromissos  Plano     │
│ Ana            Sair               │
├───────────────────────────────────┤
│ [ ✓ Matéria criada. ]             │  ← só quando há flash
│ ┌───────────────────────────────┐ │
│ │ Matérias                      │ │
│ │ [ Nova matéria ]              │ │
│ │                               │ │
│ │ ┌───────────────────────────┐ │ │
│ │ │ Algoritmos                │ │ │
│ │ │ Dificuldade: 3            │ │ │
│ │ │ Próxima prova: 2026-12-02 │ │ │
│ │ │ [Editar] [Excluir]        │ │ │
│ │ └───────────────────────────┘ │ │
│ │                               │ │
│ │ Nenhuma matéria cadastrada.   │ │  ← estado vazio
│ └───────────────────────────────┘ │
└───────────────────────────────────┘
```

### 6.3 Celular — Plano semanal (T09)

```text
┌───────────────────────────────────┐
│ Planejador de Estudos             │
│ Matérias  Compromissos  Plano     │
├───────────────────────────────────┤
│ Plano semanal                     │
│ [ Gerar plano ] [ Nova sessão ]   │
│ [ Preferências ]                  │
│ Progresso: 1 concluída,           │
│ 10 pendentes de 11 sessões.       │
├───────────────────────────────────┤
│ Grade semanal                     │
│ Arraste uma sessão (desktop).     │
│ ┌ Segunda — 11 sessões ─────────┐ │
│ │ 08:00–10:00  Algoritmos       │ │
│ │ [Editar] [Concluir] [Excluir] │ │
│ │ 10:00–11:30  Banco            │ │
│ │ Sem itens neste dia.          │ │
│ └───────────────────────────────┘ │
│ ┌ Terça ────────────────────────┐ │
│ │ ...                           │ │
│ └───────────────────────────────┘ │
├───────────────────────────────────┤
│ Lista diária                      │
│ Dia [ Segunda ▾ ]                 │
│ 08:00–10:00 Algoritmos [Sessão]   │
│ 13:00–18:00 Técnico [Compromisso] │
│ [Editar] [Concluir] [Excluir]     │
│ Nenhum item neste dia.            │
└───────────────────────────────────┘
```

### 6.4 Desktop — Plano semanal (T09)

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ Planejador de Estudos   Matérias  Compromissos  Plano      Ana | Sair    │
├──────────────────────────────────────────────────────────────────────────┤
│ Plano semanal   [Gerar plano] [Nova sessão] [Preferências]               │
│ Progresso: 1 concluída, 10 pendentes de 11 sessão(ões).                  │
├──────────────────────────────────────────────────────────────────────────┤
│ Grade semanal — arraste para horário livre                               │
│ Horário │  Seg    │  Ter    │  Qua    │  Qui    │  Sex │ Sáb │ Dom        │
│ 08:00   │ Algorit.│         │         │         │      │     │           │
│ 08:30   │ Algorit.│         │         │         │      │     │           │
│ 10:00   │ Banco   │         │         │         │      │     │           │
│ 13:00   │ Técnico │         │ Inglês  │ Técnico │      │     │           │
│   ...   │  (Fixo) │         │  (Fixo) │  (Fixo) │      │     │           │
├──────────────────────────────────────────────────────────────────────────┤
│ Lista diária        Dia [ Segunda ▾ ]                                    │
│ 08:00–10:00 Algoritmos  [Sessão]   [Editar] [Concluir] [Excluir]          │
│ 13:00–18:00 Técnico     [Compromisso]                                    │
└──────────────────────────────────────────────────────────────────────────┘
```

### 6.5 Formulário (T05/T07/T08/T10)

```text
Celular                          Desktop (≥ 700px)
┌───────────────────┐            ┌───────────────────────────────┐
│ Nova sessão       │            │ Nova sessão                   │
│ Matéria           │            │ Matéria                       │
│ [ Algoritmos ▾  ] │            │ [ Algoritmos ▾              ] │
│ Dia               │            │ Dia            Hora início   │
│ [ Segunda ▾     ] │            │ [ Segunda ▾ ] [ 08:00 ]       │
│ Hora início       │            │ Hora fim                      │
│ [ 08:00         ] │            │ [ 08:30 ]                     │
│ Hora fim          │            │ [ Salvar ] [ Cancelar ]       │
│ [ 08:30         ] │            └───────────────────────────────┘
│ [ Salvar sessão ] │
│ [ Cancelar      ] │
└───────────────────┘
```

> Regra: em T10, se não houver matérias, o formulário é substituído por
> "Cadastre uma matéria antes de criar sessões." + link para Matérias (proposto).

---

## 7. Acessibilidade e usabilidade

- Manter `lang="pt-BR"` e `<meta name="viewport" content="width=device-width, initial-scale=1">`.
- Todo campo já tem `<label for>`; não usar `placeholder` como rótulo.
- Avisos com `role="status"` (atual); proposta: `aria-live="polite"` no container.
- Botões com texto explícito ("Concluir", "Desmarcar", "Excluir"), nunca só cor ou ícone.
- Ordem de foco: barra → título → ação principal → campos/itens.
- Arraste é exclusivo do desktop; no celular a edição por formulário é equivalente e obrigatória.
- Confirmar exclusão antes de enviar (`data-confirmar` + `assets/app.js`), com texto que diga
  o que será removido (ex.: "Excluir esta matéria e suas sessões?").
- Contraste: combinações atuais de texto/fundo atendem ao uso em tela clara; revisar ao trocar
  cores (manter texto escuro sobre fundos claros).

---

## 8. O que já existe × o que é proposto

| Item | Status |
|------|--------|
| Tokens de cor, raio e espaçamento em `:root` | Atual |
| Cabeçalho/rodapé compartilhados e avisos flash | Atual |
| Campos e botões com 44 px, `form-grid` no desktop | Atual |
| Listas empilhadas, estados vazios e mensagens | Atual |
| Grade desktop (7 dias × 08:00–21:00) e blocos por dia no celular | Atual |
| Arraste com realce de célula-alvo e validação via JSON | Atual |
| Confirmação de exclusão via `window.confirm()` | Atual |
| Indicador "Salvando…" / `aria-busy` nos envios | Proposto |
| Aviso de erro no topo no lugar do `alert()` do arraste | Proposto |
| Link para criar matéria no estado vazio de T10 | Proposto |
| Texto dos atalhos substituindo o aviso provisório em T03 | Proposto |
| Ocultar nav/Sair em telas públicas | Proposto |

---

## 9. Verificação

- **Executado nesta entrega:** leitura de `PRODUCT.md`, `PLANO.md`, `AGENTS.md`,
  `assets/style.css`, `assets/app.js`, `includes/header.php` e das telas listadas em
  `NAVEGACAO.md`; redação dos dois documentos. Nenhum arquivo de código foi modificado —
  `php -l` não se aplica.
- **Pendente (autor do projeto):** conferir os wireframes no navegador em ~375 px e no desktop,
  validar contraste/toque e decidir quais itens "propostos" viram tarefa em `PLANO.md`.
