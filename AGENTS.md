# AGENTS.md

Instruções para qualquer pessoa ou agente de IA que trabalhe neste
repositório. Ler PRODUCT.md e PLANO.md antes de agir.

## 1. Tecnologias permitidas
- HTML5, CSS3, JavaScript (vanilla, sem framework).
- PHP puro (sem frameworks, sem Composer, sem dependências externas).
- MySQL/MariaDB via PDO com prepared statements.
- Servidor: XAMPP (Apache + MySQL) no Windows; PHP embutido (`php -S`)
  pode ser usado para testes rápidos, sem `.htaccess`.
- NÃO introduzir: frameworks PHP, bibliotecas JS, Docker, Node, build
  tools, ORMs, ou qualquer dependência não listada aqui sem aprovação
  explícita do autor do projeto.

## 2. Convenções de código
- PHP: `declare(strict_types=1);` no topo de arquivos de lógica.
- Nomes de variáveis/funções em português (domínio do projeto:
  `materia`, `compromisso`, `sessao`, `bloco_minimo`, `hora_limite`).
- Arquivos de `config/` e `includes/` NÃO imprimem saída; só definem
  funções/constantes e incluem.
- Um arquivo por responsabilidade: formulário (`*.php`) × processamento
  (`*_post.php`, `*_salvar.php`, `*_excluir.php`).
- Toda query usa prepared statements com parâmetros nomeados ou `?`.
- Toda página interna chama `exigir_login()` no topo.
- HTML semântico; CSS mobile-first (base para ~375px, depois desktop).
- JS mínimo: apenas o necessário (ex.: confirmação de exclusão). Sem
  manipulação pesada de DOM no MVP.

## 3. Cuidados com segredos
- NUNCA commitar credenciais reais (usuário/senha do MySQL) no
  repositório.
- `config/db.php` lê credenciais de constantes locais; em produção/futuro,
  migrar para variável de ambiente ou arquivo fora do versionamento
  (ex.: `config/db.local.php` ignorado pelo Git).
- Senhas de usuários: armazenar SEMPRE como hash (`password_hash`),
  nunca em texto puro, nunca em log.
- Não imprimir `$_POST`, `$_SESSION`, credenciais ou stack traces em
  telas acessíveis ao usuário final.
- Em desenvolvimento, `display_errors=On` é aceitável; em qualquer
  ambiente compartilhado, `display_errors=Off` e erros em log.
- `sql/` e `config/` não devem ser servidos como conteúdo estático; com
  `php -S`, usar `router.php` para bloquear `/config/` e `/sql/`.

## 4. Procedimento de testes
- Distinguir SEMPRE:
  - **Teste executado:** com saída/comando real colado ou anexado.
  - **Verificação pendente:** o que depende do ambiente do autor
    (MySQL, navegador, responsividade).
- Nenhuma tarefa é declarada "concluída" sem verificação observável
  (tela, banco ou saída de comando) registrada.
- Testes mínimos por entrega:
  - Sintaxe: `php -l arquivo.php` em todos os arquivos PHP alterados.
  - Fluxo: cadastro, login, logout, acesso sem sessão.
  - Isolamento: duas contas; A não vê dados de B.
  - Regras do gerador: sem sobreposição, corte às 21h, bloco mínimo,
    prioridade por prova/dificuldade, regeneração sem duplicar.
  - Responsividade: ~375px sem overflow horizontal.
- Testes manuais no navegador são feitos pelo autor do projeto; o agente
  só declara teste executado quando recebe a saída/evidência.
- Bugs e pendências vão para o PLANO.md ou para um registro próprio;
  não se "corrige escondido" fora de tarefa.

## 5. Fluxo de trabalho
1. Ler PRODUCT.md e PLANO.md.
2. Trabalhar apenas na tarefa atual; não adiantar etapas.
3. Alterações pequenas, uma de cada vez, explicando como verificar.
4. Separar explicitamente "executado" de "pendente".
5. Não implementar funcionalidade fora do escopo do MVP sem aprovação.
6. Atualizar PRODUCT.md/PLANO.md quando uma decisão mudar.