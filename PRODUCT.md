# PRODUCT.md

> Documento vivo do MVP **Planejador de Estudos**. Consolida o que foi **confirmado** até aqui.

Itens marcados com 🔶 são **hipóteses ainda não refutadas** — se você discordar de algum, me
avise que eu ajusto antes de partirmos para o plano técnico da Etapa 1.

---

## 1. Problema

Estudantes do ensino médio que fazem cursos extracurriculares (técnico, idiomas) têm dificuldade
de **organizar horários de estudo** de forma realista: conciliar compromissos fixos, matérias com
provas próximas e diferentes níveis de dificuldade, e ainda **acompanhar o que foi concluído**.
Planilhas e agendas manuais não calculam horários livres nem priorizam matérias, e não
oferecem visão de progresso.

## 2. Público

- **Primário:** o próprio autor do projeto — estudante do ensino médio, faz **Técnico em
  Desenvolvimento de Sistemas** (seg e qui, 13h–18h) e **Inglês** (qua, 15h–17h), iniciante em
  programação.
- **Secundário (futuro):** outros estudantes com rotina semelhante, quando o sistema evoluir para
  multiusuário.
- **Contexto de uso:** consulta e edição tanto no **computador** quanto no **celular** (requisito
  de flexibilidade multimídia/responsividade).

## 3. Escopo

### 3.1 Dentro do escopo (MVP)

- **Autenticação básica:** cadastro, login, logout; dados isolados por usuário.
- **Cadastro de matérias:** nome, dificuldade (1–3), data da próxima prova (opcional).
- **Cadastro de compromissos fixos:** nome, dia da semana, hora início/fim (cursos, escola, etc.).
- **Geração automática de plano semanal** respeitando compromissos, com **corte às 21h**,
  priorizando provas próximas e matérias difíceis, com **bloco mínimo configurável** (padrão 30
  min).
- **Edição de sessões:** editar campos, excluir, criar manualmente e **arrastar na grade**.
- **Visualização:** grade semanal **e** lista diária, **responsivas** (desktop e celular).
- **Status de sessão:** concluído/pendente, com contagem de progresso.

### 3.2 Fora do escopo (futuro)

- Multiusuário avançado (papéis, permissões, compartilhamento de plano).
- Recuperação de senha, verificação de e-mail, 2FA.
- Horário de sono configurável e horário-limite editável (hoje: corte fixo às 21h).
- Notificações/lembretes (e-mail, push).
- Exportar/imprimir (PDF/ICS), sincronização com calendário.
- Histórico de semanas anteriores e estatísticas.
- Regras avançadas do gerador (pausas automáticas, tempo por matéria, dias preferidos).
- PWA / modo offline / app nativo.
- Edição colaborativa em tempo real.

### 3.3 Stack

HTML, CSS, JavaScript, **PHP puro**, **MySQL**. Projeto escolar, desenvolvimento incremental,
autor iniciante.

## 4. Regras

**R1 — Isolamento por usuário.** Toda matéria, compromisso, sessão e configuração pertence a
um usuário autenticado. Nenhum usuário vê ou altera dados de outro no MVP.

🔶 **R2 — Autenticação.** E-mail válido + senha (mínimo 8 caracteres). Senha armazenada como
**hash**, nunca em texto puro. Páginas internas exigem sessão ativa; sem sessão → redireciona ao
login.

🔶 **R3 — Corte às 21h.** O gerador **não cria** sessões que terminem depois das 21h. A criação/
arraste manual também é **bloqueado ou sinalizado** nesse caso (recomendação: bloquear).

🔶 **R4 — Bloco mínimo.** Toda sessão tem duração ≥ bloco mínimo configurável (padrão **30 min**),
editável em tela de configurações.

**R5 — Não sobreposição.** Sessões de estudo **não se sobrepõem** a compromissos fixos nem
a outras sessões.

**R6 — Priorização do gerador.** Ordenar por (1) prova mais próxima, (2) maior dificuldade.
Matérias com prova próxima aparecem antes na semana; entre as sem prova, as mais difíceis
recebem mais sessões.

**R7 — Regeneração.** "Gerar plano" **substitui** o plano anterior (não duplica sessões). Sem
horário livre suficiente → avisa e gera o que couber.

**R8 — Edição ampla.** Usuário pode editar campos da sessão, arrastar na grade, excluir, criar
novas e marcar status (concluído/pendente). Toda edição respeita R3, R4 e R5.

**R9 — Validação de entrada.** Nome obrigatório; dificuldade ∈ {1,2,3}; data de prova, se
informada, não pode estar no passado; hora fim > hora início em compromissos.

**R10 — Responsividade.** Interface utilizável em desktop e celular (largura ~375px), sem
overflow horizontal cortando conteúdo e com controles tocáveis.

**R11 — Consistência de dados.** Grade semanal e lista diária exibem os **mesmos dados**;
cada sessão aparece em exatamente um dia/horário.

**R12 — Persistência de status.** Status concluído/pendente persiste após recarregar e após
logout/login.

**R13 — Sem horário de sono** no MVP (decisão do usuário).

**R14 — Sem login multiusuário completo** no MVP; apenas isolamento por usuário (R1) e
autenticação básica (R2).

## 5. Critérios de aceitação (por funcionalidade)

> Observáveis: conferíveis na tela ou no banco. Itens com 🔶 dependem de confirmação pendente.

### F1 — Autenticação básica

- [ ] Cadastro com e-mail válido + senha (mín. 8) cria usuário e permite acesso.
- [ ] E-mail duplicado → erro, nada gravado.
- [ ] Login correto acessa área logada; incorreto mostra erro e não acessa.
- [ ] URL interna sem sessão redireciona ao login.
- [ ] Logout encerra sessão; "voltar" do navegador não reabre área logada.
- [ ] Senha armazenada como hash, nunca em texto puro.

### F2 — Matérias e compromissos fixos

- [ ] Matéria válida aparece na listagem com nome, dificuldade e prova (ou "—").
- [ ] Nome vazio / dificuldade fora de 1–3 / data de prova no passado → erro, nada gravado.
- [ ] Compromisso com hora fim ≤ início → erro, nada gravado.
- [ ] Cursos (seg/qui 13–18h) e inglês (qua 15–17h) podem ser cadastrados exatamente assim.
- [ ] Editar/excluir reflete imediatamente na listagem.
- [ ] Usuário A não vê matérias/compromissos de usuário B.

### F3 — Gerar plano e editar sessões

- [ ] "Gerar plano" cria sessões sem sobreposição a compromissos (R5).
- [ ] Nenhuma sessão termina após as 21h (R3).
- [ ] Sessões têm duração ≥ bloco mínimo configurável (R4).
- [ ] Matérias com prova mais próxima aparecem antes na semana (R6).
- [ ] Entre sem prova, maior dificuldade recebe mais sessões (R6).
- [ ] Editar campos da sessão salva e reflete nas duas visões.
- [ ] Arrastar sessão para dia/horário válido persiste; soltar em inválido é rejeitado com aviso (R8).
- [ ] Excluir remove das duas visões; criar manualmente respeita R3/R4/R5.
- [ ] Regenerar substitui o plano (contagem antes = depois, sem duplicar) (R7).
- [ ] Sem horário suficiente → aviso e gera o que couber (R7).
- [ ] Usuário só vê/edita suas próprias sessões (R1).

### F4 — Grade semanal e lista diária (responsivo)

- [ ] Grade mostra 7 dias × faixa de horas com sessões e compromissos posicionados corretamente.
- [ ] Lista diária mostra sessões do dia, ordenadas por horário.
- [ ] Grade e lista exibem os mesmos dados (mesma contagem por dia) (R11).
- [ ] Compromissos fixos distinguíveis das sessões (cor/rótulo).
- [ ] Em desktop: legível, sem scroll horizontal desnecessário.
- [ ] Em ~375px: legível, sem overflow horizontal cortando conteúdo, controles tocáveis (R10).
- [ ] Nenhuma sessão duplicada entre as visões (R11).

### F5 — Status e progresso

- [ ] Marcar concluída muda status na grade e na lista.
- [ ] Contagem concluídas vs. pendentes exibida e atualiza ao marcar/desmarcar.
- [ ] Desmarcar volta a pendente e atualiza contagens.
- [ ] Status persiste após recarregar e após logout/login (R12).
- [ ] Sessões de dias passados continuam visíveis com status.
- [ ] Usuário só altera status das suas sessões (R1).

## 6. Dependências

- **F1** é base de F2–F5 (isolamento por usuário).
- **F2** depende de F1; fornece dados para F3.
- **F3** depende de F1 + F2 e da configuração de bloco mínimo (pode nascer junto de F3). Corte
  às 21h é regra do gerador.
- **F4** depende de F1 + F3 (e de F2 para distinguir compromisso × sessão). Concentra o critério
  responsivo.
- **F5** depende de F1 + F3 + F4.
- **Ordem sugerida de implementação:** F1 → F2 → F3 → F4 → F5.
