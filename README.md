<div align="center">

# QuizTime IFSC

**Plataforma web de quizzes acadêmicos para professores e estudantes do IFSC.**

Professores criam avaliações por curso e disciplina. Estudantes respondem dentro do tempo, recebem o resultado com gabarito detalhado e acompanham o desempenho em um ranking.

![HTML5](https://img.shields.io/badge/HTML5-semântico-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-puro-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0.19+-4479A1?logo=mysql&logoColor=white)
![Projeto](https://img.shields.io/badge/Projeto-Integrador-0369a1)

</div>

---

## Sumário

1. [Sobre o projeto](#sobre-o-projeto)
2. [O projeto em números](#o-projeto-em-números)
3. [Funcionalidades](#funcionalidades)
4. [Telas](#telas)
5. [Tecnologias](#tecnologias)
6. [Arquitetura](#arquitetura)
7. [Estrutura do repositório](#estrutura-do-repositório)
8. [Modelo de dados](#modelo-de-dados)
9. [Regras de negócio](#regras-de-negócio)
10. [Segurança](#segurança)
11. [Acessibilidade e responsividade](#acessibilidade-e-responsividade)
12. [Como executar](#como-executar)
13. [Configuração](#configuração)
14. [Interface de programação (endpoints)](#interface-de-programação-endpoints)
15. [Verificações realizadas](#verificações-realizadas)
16. [Limitações conhecidas e próximos passos](#limitações-conhecidas-e-próximos-passos)
17. [Equipe](#equipe)
18. [Competências e habilidades desenvolvidas](#competências-e-habilidades-desenvolvidas)
19. [Documentação complementar](#documentação-complementar)

---

## Sobre o projeto

O **QuizTime IFSC** nasceu como Projeto Integrador do curso de Informática para Internet do Instituto Federal de Santa Catarina. O objetivo é apoiar a prática de conteúdos em sala de aula por meio de atividades avaliativas curtas, com correção automática e acompanhamento do desempenho.

O fluxo central é simples. O professor cadastra um quiz vinculado a um curso e a uma disciplina, define dificuldade, tempo limite e as questões, e o publica como público (para os alunos do curso) ou privado (para alunos autorizados por e-mail). O estudante matriculado em uma turma encontra os quizzes disponíveis, responde dentro do prazo e recebe o resultado, o gabarito e sua posição no ranking.

O sistema foi construído **sem frameworks de interface nem bibliotecas externas**: HTML semântico, CSS puro e JavaScript sem dependências no navegador, PHP 8 no servidor e MySQL 8 como banco de dados. A escolha foi deliberada, para que a equipe dominasse os fundamentos de cada camada.

### Princípios de projeto

- **O servidor é a autoridade sobre o tempo.** O cronômetro da tela é apenas apoio visual. O prazo é calculado no banco a partir do horário de início da tentativa.
- **O gabarito nunca chega ao navegador durante a prova.** A correção acontece no servidor, e as páginas de resolução não carregam a alternativa correta, nem em atributos `data-*`.
- **Uma tentativa por estudante em cada quiz**, garantida por uma restrição única no banco.
- **Conteúdo de usuário é tratado como texto.** O HTML é escapado no servidor e o JavaScript insere dados com `textContent`.

---

## O projeto em números

| Métrica | Valor |
| :-- | :-- |
| Telas (páginas) | 15 |
| Linguagens | 5 (HTML, CSS, JavaScript, PHP e SQL) |
| Tabelas no banco de dados | 16 |
| Arquivos PHP de back-end | 20, sendo 14 endpoints e 6 módulos de apoio |
| Código próprio | cerca de 6,2 mil linhas (PHP 1.798, JavaScript 1.272, CSS 2.262, HTML 521, SQL 327) |
| Dependências externas de interface | nenhuma |

---

## Funcionalidades

### Estudante

- Cadastro, login e recuperação de senha por e-mail.
- Escolha da turma no primeiro acesso, o que libera os quizzes do curso.
- Painel de quizzes com filtros por disciplina, dificuldade e busca por texto, e ordenação por mais recentes ou mais respondidos.
- Resolução do quiz com cronômetro, barra de progresso, navegação entre questões, salvamento automático das respostas e envio final.
- Questões de múltipla escolha e de resposta em texto.
- Encerramento automático ao fim do tempo, com mensagem "Tempo esgotado! Enviando suas respostas...".
- Resultado com percentual, acertos, pontos, posição no ranking e gabarito detalhado.
- Ranking por quiz e ranking geral.
- Histórico de tentativas com busca e ordenação.

### Professor

- Criação de quizzes em três etapas: curso e disciplina, informações gerais e perguntas.
- Cadastro de novas disciplinas dentro de um curso.
- Editor de perguntas com tipos, pontuação, alternativas, reordenação, edição e remoção.
- Pré-visualização antes de publicar.
- Publicação pública ou privada, com convite de alunos por e-mail.
- Rascunhos, edição de quizzes que ainda não têm tentativas, e desativação.
- Lista dos próprios quizzes agrupada por curso, com acesso aos resultados.

### Transversais

- Dois perfis de conta (`aluno` e `professor`) com controle de acesso por página e por endpoint.
- Verificação opcional em duas etapas por código de e-mail para professores.
- Termos de uso e política de privacidade (texto provisório, ver [limitações](#limitações-conhecidas-e-próximos-passos)).

---

## Telas

Capturas do sistema em execução, com usuários e quizzes fictícios criados para demonstração.

| Acesso | Painel do estudante |
| :-: | :-: |
| ![Tela de login](docs/img/login.png) | ![Painel do estudante](docs/img/painel-aluno.png) |
| **Resolução do quiz** | **Resultado** |
| ![Resolução do quiz](docs/img/responder-quiz.png) | ![Resultado](docs/img/resultado.png) |
| **Ranking** | **Histórico** |
| ![Ranking](docs/img/ranking.png) | ![Histórico](docs/img/historico.png) |
| **Criação de quiz (professor)** | **Visualização do quiz (professor)** |
| ![Criação de quiz](docs/img/criar-quiz.png) | ![Visualização do quiz](docs/img/visualizar-quiz.png) |

<p align="center">
  <img src="docs/img/mobile-responder-quiz.png" alt="Resolução do quiz em tela de celular" width="260"><br>
  <em>Resolução do quiz em tela de celular.</em>
</p>

### Mapa de páginas

| Página | Perfil | Função |
| :-- | :-- | :-- |
| `login.html` | Público | Entrada com e-mail e senha |
| `cadastro.html` | Público | Criação de conta (aluno ou professor) |
| `recuperar-senha.php` e `redefinir-senha.php` | Público | Recuperação de senha por link com validade |
| `verificar-codigo.php` | Professor | Segunda etapa do login, quando habilitada |
| `termos.php` | Público | Termos de uso e privacidade |
| `dashboard.php` | Aluno | Quizzes disponíveis, filtros e escolha de turma |
| `detalhes-quiz.php` | Aluno | Informações e início do quiz |
| `responder.php` | Aluno | Resolução com cronômetro |
| `resultado.php` | Aluno | Resultado e gabarito |
| `ranking.php` | Aluno e professor | Ranking de um quiz ou ranking geral |
| `historico.php` | Aluno | Histórico de tentativas |
| `home.html` | Professor | Lista dos quizzes criados |
| `quiz-creator.html` | Professor | Assistente de criação e edição |
| `quiz-view.html` | Professor | Visualização, edição e desativação |

---

## Tecnologias

| Camada | Tecnologia | Uso no projeto |
| :-- | :-- | :-- |
| Interface | HTML5 semântico | Estrutura das 15 páginas, formulários rotulados, regiões e diálogos nativos (`<dialog>`) |
| Interface | CSS3 puro | Sistema visual com variáveis, layout responsivo, componentes reutilizáveis |
| Interface | JavaScript (ES6+) | Motor do quiz, filtros, assistente de criação e chamadas `fetch`, sem bibliotecas |
| Servidor | PHP 8.1 ou superior | Autenticação, sessões, regras de negócio, correção e páginas renderizadas no servidor |
| Dados | MySQL 8.0.19 ou superior | Modelo relacional, transações, colunas JSON e funções de janela |
| Acesso a dados | PDO (`pdo_mysql`) | Consultas preparadas, sem emulação |

---

## Arquitetura

O navegador conversa com o PHP por requisições JSON (`fetch`) e por páginas renderizadas no servidor. O PHP concentra as regras de negócio e é o único componente que acessa o MySQL.

```mermaid
flowchart LR
    subgraph Navegador
        H[HTML + CSS]
        J[JavaScript]
    end
    subgraph Servidor["Servidor PHP 8"]
        P[Páginas .php<br/>renderização no servidor]
        E[Endpoints JSON<br/>backend/*.php]
        R[Regras de negócio<br/>sessão, CSRF, tempo, correção]
    end
    D[(MySQL 8<br/>16 tabelas)]

    H --> P
    J -- "fetch (JSON)" --> E
    P --> R
    E --> R
    R -- "PDO, consultas preparadas" --> D
```

Dois padrões de integração convivem:

1. **Páginas do estudante** (`dashboard.php`, `responder.php`, `resultado.php`, `ranking.php`, `historico.php`, `detalhes-quiz.php`) são renderizadas no servidor. Os dados iniciais seguem embutidos em blocos `<script type="application/json">`, e o JavaScript monta a interface a partir deles.
2. **Telas do professor e de autenticação** são HTML estático que consome endpoints JSON (`backend/*.php`) por `fetch`.

Todas as respostas JSON seguem o formato `{"sucesso": true, ...}` em caso de êxito e `{"sucesso": false, "mensagem": "..."}` com o código HTTP adequado em caso de erro. O arquivo `backend/app.php` concentra sessão, controle de acesso, CSRF, a função `api()` (que padroniza método, tipo de conteúdo e erros), consultas e transações.

### Fluxo de uma tentativa

```mermaid
sequenceDiagram
    actor A as Estudante
    participant N as Navegador
    participant S as Servidor PHP
    participant B as MySQL

    A->>N: Clica em "Iniciar quiz"
    N->>S: POST responder.php (CSRF, id do quiz)
    S->>B: Cria a tentativa (única por aluno e quiz)
    S-->>N: Redireciona para responder.php?id=tentativa
    S->>B: Lê o tempo restante (UTC do servidor)
    S-->>N: Página com questões, sem gabarito, e tempo restante
    loop A cada resposta
        N->>S: POST responder.php (respostas parciais)
        S->>B: Grava e corrige cada resposta
    end
    alt Aluno envia
        N->>S: POST responder.php (finalizar)
    else O relógio chega a 00:00
        N->>S: POST responder.php (finalizar, tempo esgotado)
    end
    S->>B: Fecha a tentativa e calcula pontuação
    S-->>N: Redireciona para resultado.php
```

---

## Estrutura do repositório

```text
.
├── index.php, login.php        Redirecionam para a tela de login
├── .htaccess                   Bloqueia .sql, .mwb, .docx e arquivos ocultos; desliga listagem de pastas
├── .env.example                Modelo de configuração
├── backend/
│   ├── app.php                 Sessão, acesso, CSRF, api(), consultas e transações
│   ├── conexao.php             Leitura do .env e conexão PDO
│   ├── autenticacao.php        Regra de senha, login, e-mail e código de verificação
│   ├── matriculas.php          Matrícula do aluno em turma
│   ├── quizzes.php             Catálogo, validação e gravação de quizzes
│   ├── tentativas.php          Acesso do aluno, tentativas, correção e ranking
│   └── *.php                   Endpoints JSON (cadastro, login, quizzes, respostas etc.)
├── frontend/
│   ├── webPages/               Páginas .html e .php, e partials/ com o cabeçalho e o menu
│   ├── css/                    Folhas de estilo (global, por tela e assistente)
│   └── js/                     Scripts por tela
└── database/
    ├── 02_criar_tabelas_quiz_time_ifsc.sql   Criação das 16 tabelas
    ├── 03_catalogo_inicial.sql               Cursos, disciplinas e turmas de exemplo
    ├── migrar_alternativas_json.sql          Migração de um esquema anterior
    ├── importar_quizzes_legados.php          Importador de um backend anterior (linha de comando)
    ├── Dicionario_de_Dados_Quiz-Time-IFSC.docx
    ├── Quiz_Time_IFSC.mwb                    Modelo do MySQL Workbench
    └── README.md                             Instruções do banco
```

---

## Modelo de dados

O banco tem 16 tabelas em MySQL 8 (`utf8mb4`, `InnoDB`). As perguntas guardam o conteúdo em uma coluna `JSON`: para múltipla escolha, a lista de alternativas com o campo `correta`; para texto, a resposta esperada. A resposta do aluno referencia a posição da alternativa (a partir de 1) ou o texto digitado.

```mermaid
erDiagram
    clientes ||--o{ quiz : "cria"
    clientes ||--o{ clientes_turma : "matricula"
    turma ||--o{ clientes_turma : "recebe"
    curso ||--o{ turma : "tem"
    curso ||--o{ curso_disciplina : ""
    disciplina ||--o{ curso_disciplina : ""
    curso |o--o{ quiz : "classifica"
    disciplina |o--o{ quiz : "classifica"
    quiz ||--o{ pergunta : "contém"
    quiz ||--o{ quiz_clientes : "autoriza (privado)"
    clientes ||--o{ quiz_clientes : "é autorizado"
    clientes ||--o{ tentativa_quiz : "realiza"
    quiz ||--o{ tentativa_quiz : "recebe"
    turma |o--o{ tentativa_quiz : "contexto"
    tentativa_quiz ||--o{ resposta_usuario : "registra"
    pergunta ||--o{ resposta_usuario : "é respondida"
    clientes ||--o| recuperacao_senha : "solicita"
```

| Grupo | Tabelas |
| :-- | :-- |
| Contas | `clientes`, `recuperacao_senha` |
| Estrutura acadêmica | `curso`, `disciplina`, `curso_disciplina`, `turma`, `clientes_turma` |
| Quizzes | `quiz`, `pergunta`, `quiz_clientes` |
| Execução | `tentativa_quiz`, `resposta_usuario` |
| Previstas no modelo, ainda sem uso na aplicação | `categoria`, `quiz_categoria`, `quiz_turma`, `professor_turma_disciplina` |

Restrições relevantes: e-mail único; `CHECK` nos valores de tipo, status, visibilidade e dificuldade; `UNIQUE (cliente_id, quiz_id)` em `tentativa_quiz`; `UNIQUE (tentativa_quiz_id, pergunta_id)` em `resposta_usuario`; matrícula ativa única por aluno, obtida com uma coluna gerada e índice único; chaves estrangeiras com `ON DELETE RESTRICT` para preservar o histórico.

---

## Regras de negócio

| Tema | Regra |
| :-- | :-- |
| Tentativas | Cada estudante faz uma única tentativa por quiz. Depois de finalizada, o quiz passa a mostrar "Ver resultado". |
| Tempo | O tempo restante é calculado no servidor a partir de `data_inicio`. Se expirar, a tentativa é encerrada como `tempo_esgotado` e entra no ranking. Respostas enviadas após o prazo não são gravadas. |
| Pontuação | Cada questão tem pontos de 0,01 a 9.999. A pontuação é a soma dos pontos das respostas corretas. |
| Resposta em texto | Compara com a resposta esperada ignorando maiúsculas e minúsculas e espaços repetidos. Os acentos precisam coincidir. |
| Ranking | Ordena por pontuação e, em empate, por acertos. Empates exatos dividem a posição. Participam as tentativas `concluida` e `tempo_esgotado`. |
| Ranking geral | Soma os pontos dos quizzes públicos disponíveis para o aluno. Para outros alunos, o nome aparece abreviado (nome e inicial do sobrenome). |
| Visibilidade pública | Disponível para alunos com matrícula ativa em turma do curso do quiz. Quizzes sem curso ficam disponíveis a todos os alunos. |
| Visibilidade privada | Disponível apenas para os alunos autorizados por e-mail pelo professor. Conhecer o link não basta. |
| Edição de quiz | Só é possível enquanto o quiz está ativo e sem tentativas. Depois disso, as atividades ficam bloqueadas. |
| Desativação | O quiz sai da lista de disponíveis. Os resultados já registrados continuam no histórico. |
| Publicação | Exige ao menos uma atividade. Questões de múltipla escolha exigem ao menos duas alternativas, com exatamente uma correta. |
| Matrícula | Um aluno tem uma turma ativa por vez. A escolha da turma libera os quizzes do curso. |

---

## Segurança

| Medida | Como é aplicada |
| :-- | :-- |
| Senhas | Armazenadas com `password_hash`. A regra exige 8 a 72 bytes, com maiúscula, minúscula, número e caractere especial, no navegador e no servidor. |
| Sessão | Cookie `HttpOnly` e `SameSite=Lax` (e `Secure` em HTTPS), modo estrito de sessão e `session_regenerate_id` no login. Respostas com `Cache-Control: no-store`. |
| CSRF | Token por sessão validado com `hash_equals` no envio de respostas, no início de tentativa e na escolha de turma. Os demais endpoints JSON exigem `Content-Type: application/json`. |
| Injeção de SQL | Todas as consultas usam PDO com consultas preparadas e sem emulação. |
| XSS | Saída HTML escapada com `htmlspecialchars`, JSON embutido com `JSON_HEX_TAG` e inserção no DOM com `textContent`. |
| Controle de acesso | Cada endpoint e cada página verifica o perfil. Um aluno não acessa tentativas de outro, e um professor só vê os próprios quizzes. |
| Gabarito | Não é enviado ao navegador durante a resolução. Corrigido apenas no servidor. |
| Concorrência | Transações com `SELECT ... FOR UPDATE` no início de tentativas, no salvamento de respostas, em matrículas e em edições de quiz. |
| Recuperação de senha | Token aleatório de 256 bits, guardado apenas como hash SHA-256, válido por 15 minutos, de uso único, com intervalo mínimo entre pedidos. A resposta não revela se o e-mail existe. |
| Verificação em duas etapas | Opcional para professores (`PROFESSOR_MFA=1`): código de 6 dígitos com validade de 10 minutos, limite de 5 tentativas e reenvio a cada 60 segundos. |
| Arquivos sensíveis | O `.htaccess` nega acesso a arquivos ocultos, `.sql`, `.mwb` e `.docx` e desliga a listagem de pastas. O `.env` não é versionado. |
| Horário | A conexão usa UTC, e todas as comparações de prazo são feitas no banco. |

---

## Acessibilidade e responsividade

- Layout adaptável de 360 px a telas de desktop.
- Navegação completa por teclado, com foco visível.
- Rótulos `<label>` associados a todos os campos e `aria-label`, `aria-live` e `role="alert"` nos avisos dinâmicos.
- Contraste de cores conforme WCAG 2.1 AA.
- Diálogos nativos (`<dialog>`) para pré-visualização, publicação e desativação.
- Aviso do navegador ao tentar sair de um quiz em andamento.
- O botão de envio é desabilitado imediatamente após o clique para evitar envio duplicado.

---

## Como executar

### Requisitos

| Item | Versão |
| :-- | :-- |
| PHP | 8.1 ou superior, com a extensão `pdo_mysql` |
| MySQL | **8.0.19 ou superior**. MariaDB não é compatível. |
| Navegador | Versão atual de Chrome, Edge ou Firefox |

O script de criação do banco usa recursos do MySQL 8, como colação `utf8mb4_0900_ai_ci`, colunas JSON e funções de janela, e o back-end usa a sintaxe `INSERT ... AS nova ON DUPLICATE KEY UPDATE`, disponível a partir da versão 8.0.19.

### 1. Obter o código

```bash
git clone https://github.com/Quiz-Time-IFSC/Quiz-Time.git
cd Quiz-Time
```

### 2. Configurar o ambiente

```bash
cp .env.example .env
```

Edite o `.env` (veja a [tabela de configuração](#configuração)). Para uma instalação local típica:

```ini
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=quiz_time_db
DB_USER=root
DB_PASS=
APP_URL=http://localhost/quiztime-ifsc
MAIL_FROM=
PROFESSOR_MFA=
```

### 3. Criar o banco de dados

Use a mesma porta e o mesmo usuário do `.env`. A opção `--default-character-set=utf8mb4` é obrigatória: sem ela, acentos são gravados com erro.

```bash
mysql -u root -p --default-character-set=utf8mb4 -e "CREATE DATABASE IF NOT EXISTS quiz_time_db CHARACTER SET utf8mb4;"
mysql -u root -p --default-character-set=utf8mb4 quiz_time_db < database/02_criar_tabelas_quiz_time_ifsc.sql
mysql -u root -p --default-character-set=utf8mb4 quiz_time_db < database/03_catalogo_inicial.sql
```

Confira o resultado:

```sql
USE quiz_time_db;
SHOW TABLES;                 -- 16 tabelas
SELECT COUNT(*) FROM curso;  -- 4 cursos
```

O catálogo inicial cria 4 cursos, 7 disciplinas e uma turma ("Turma inicial") por curso. Em uma instalação institucional, substitua-o pelo catálogo real.

### 4. Iniciar a aplicação

**Opção A. WAMP (Windows)**

1. Coloque a pasta do projeto em `C:\wamp64\www\quiztime-ifsc`.
2. Inicie o WAMP e aguarde o ícone ficar verde.
3. Acesse `http://localhost/quiztime-ifsc/`.

**Opção B. Servidor embutido do PHP**

```bash
php -S 127.0.0.1:8000
```

Acesse `http://127.0.0.1:8000/`. Neste modo o `.htaccess` não é aplicado, portanto use-o apenas para desenvolvimento.

A raiz do projeto redireciona para `frontend/webPages/login.html`.

### 5. Primeiro uso

1. Em **Criar conta**, cadastre um professor.
2. Entre e crie um quiz pelo assistente de três etapas.
3. Cadastre uma conta de estudante, entre e escolha a turma no painel.
4. Abra o quiz, responda e consulte o resultado e o ranking.

### Recuperação de senha e verificação por e-mail

Esses recursos usam a função `mail()` do PHP e só funcionam quando o transporte de e-mail está configurado (por exemplo, `sendmail_path`) e `MAIL_FROM` e `APP_URL` estão preenchidos no `.env`. Sem isso, o sistema responde que o envio ainda não foi configurado, e o restante da aplicação funciona normalmente. Com o e-mail operacional, defina `PROFESSOR_MFA=1` para exigir o código no login de professores.

---

## Configuração

As variáveis podem vir do arquivo `.env` ou do ambiente do processo (a variável de ambiente tem precedência).

| Variável | Padrão se ausente | Descrição |
| :-- | :-- | :-- |
| `DB_HOST` | `db` | Servidor do MySQL. Em instalação local, use `127.0.0.1`. |
| `DB_PORT` | `3306` | Porta do MySQL. |
| `DB_NAME` | `quiz_time_db` | Nome do banco. |
| `DB_USER` | `quiz_time_user` | Usuário do banco. |
| `DB_PASS` | vazio | Senha do usuário. |
| `DB_SOCKET` | vazio | Caminho de um socket Unix. Quando informado, substitui host e porta. |
| `APP_URL` | vazio | Endereço público da aplicação, usado nos links de recuperação de senha. |
| `MAIL_FROM` | vazio | Remetente dos e-mails. Necessário para recuperação de senha e verificação em duas etapas. |
| `PROFESSOR_MFA` | vazio | `1` exige código por e-mail no login de professores. |

---

## Interface de programação (endpoints)

Os endpoints ficam em `backend/` e respondem JSON. Os `POST` exigem `Content-Type: application/json`.

| Método | Endpoint | Perfil | Função |
| :-: | :-- | :-- | :-- |
| POST | `cadastro.php` | Público | Cria uma conta |
| POST | `login.php` | Público | Autentica e informa a página de destino |
| POST | `logout.php` | Qualquer | Encerra a sessão |
| POST | `recuperar-senha.php` | Público | Envia o link de redefinição |
| POST | `redefinir-senha.php` | Público (com token) | Define uma nova senha |
| POST | `verificar-codigo.php` | Professor (login pendente) | Confirma ou reenvia o código |
| GET | `quiz-creator.php` | Professor | Catálogo de cursos e disciplinas |
| POST | `disciplina.php` | Professor | Cria uma disciplina em um curso |
| POST | `cadastro-quiz.php` | Professor | Cria um quiz (rascunho ou publicado) |
| POST | `atualizar-quiz.php` | Professor | Atualiza um quiz sem tentativas |
| POST | `excluir-quiz.php` | Professor | Desativa um quiz |
| GET | `listar-quizzes.php` | Professor | Lista os quizzes do professor |
| GET | `visualizar-quiz.php?id=` | Professor | Detalhes e atividades de um quiz |
| POST | `responder.php` | Estudante | Salva respostas parciais ou finaliza a tentativa |

Exemplo de envio de respostas:

```json
{
  "tentativa_id": 12,
  "csrf_token": "…",
  "respostas": { "34": "2", "35": "DOM" },
  "finalizar": false
}
```

Em questões de múltipla escolha, o valor é a posição da alternativa (a partir de 1). Em questões de texto, é o texto digitado.

---

## Verificações realizadas

Antes da entrega, a versão final foi verificada em um ambiente limpo (MySQL 8.0, PHP 8.3 e navegador automatizado):

- **Fluxos de ponta a ponta do estudante e do professor:** 66 verificações automatizadas, sem falhas e sem erros de JavaScript. Cobrem tempo esgotado, bloqueio da tela, aviso de questões em branco, aviso ao sair, ausência de gabarito no HTML, criação, edição, publicação e desativação de quizzes.
- **Segurança e permissões:** texto malicioso inerte em nove telas, isolamento entre estudantes, recusa de envio sem token CSRF, acesso negado a perfis indevidos, senha fraca e falta de aceite dos termos recusados.
- **Layout:** 16 páginas em 4 larguras de tela, sem rolagem horizontal.
- **Acessibilidade:** verificação automática com axe-core (regras WCAG 2.0 A e AA e 2.1 AA) sem violações.
- **Servidor:** nenhum aviso ou erro 5xx no registro do PHP durante os testes.

Os scripts dessas verificações não fazem parte do repositório.

---

## Limitações conhecidas e próximos passos

**Limitações atuais**

- Os **termos de uso e a política de privacidade** são um rascunho (versão 0.1), com seções a completar (proteção de dados e contato do responsável).
- O **envio de e-mail** depende de configuração externa do PHP. Sem ele, a recuperação de senha e a verificação em duas etapas ficam indisponíveis.
- Não há **limite de tentativas de login** por conta ou por endereço.
- Quatro tabelas do modelo (`categoria`, `quiz_categoria`, `quiz_turma`, `professor_turma_disciplina`) e o status `abandonada` estão definidos no banco, mas ainda não são usados pela aplicação.
- Uma tentativa interrompida (aba fechada ou conexão perdida) permanece `em_andamento` até o aluno retomar; se o prazo expirar, ela é encerrada na próxima abertura.
- O repositório **não contém testes automatizados**.

**Próximos passos**

- Exportação de resultados em PDF para estudantes e professores.
- Painel analítico do professor, com acertos por questão e evolução das turmas.
- Limitação de tentativas de login e verificação em duas etapas habilitada por padrão.
- Uso das turmas e categorias já previstas no modelo, para organizar a disponibilização dos quizzes.
- Suíte de testes automatizados versionada no repositório.

---

## Equipe

| Integrante | Frente | Contribuições |
| :-- | :-- | :-- |
| **Rafael Agra** | Front-end | Páginas, estilos e comportamento no navegador; cronômetro, envio automático e acessibilidade; testes de integração com o back-end |
| **Vitor de Almeida Pereira** | Back-end em PHP | Autenticação, sessões e proteção CSRF; regras de tentativas, tempo e ranking; integração das telas com o servidor; script SQL e catálogo inicial |
| **Christian** | Banco de dados | Modelagem relacional das 16 tabelas; revisão e aprovação do script SQL; revisão do banco por pull request |

Projeto desenvolvido no âmbito do Instituto Federal de Santa Catarina (IFSC).

---

## Competências e habilidades desenvolvidas

**Técnicas**

| Competência | O que foi praticado |
| :-- | :-- |
| Desenvolvimento front-end | Interfaces responsivas com HTML, CSS e JavaScript sem frameworks; manipulação do DOM e consumo de API com `fetch`; tratamento de estados como carregando, vazio, erro e tempo esgotado |
| Desenvolvimento back-end | Arquitetura cliente-servidor em PHP 8; sessões, autenticação e CSRF; validação de dados e respostas padronizadas em JSON; regras de negócio com o servidor como fonte da verdade |
| Banco de dados | Modelagem relacional com 16 tabelas; consultas preparadas, transações e bloqueio de linhas; scripts versionados de criação e carga inicial |
| Segurança da informação | Hash de senhas, proteção contra injeção de SQL e XSS, cookies de sessão restritos, gabarito mantido fora do navegador |
| Acessibilidade e usabilidade | Navegação por teclado, rótulos, contraste mínimo e verificação automática conforme WCAG AA |
| Testes e qualidade | Testes de ponta a ponta dos fluxos de aluno e professor; verificação de layout em várias larguras; correção de divergências entre camadas |

**De trabalho em equipe**

| Competência | O que foi praticado |
| :-- | :-- |
| Versionamento e colaboração | Ramificações, pull requests e revisão de código com Git e GitHub |
| Integração entre equipes | Alinhamento de rotas, parâmetros e formatos de dados entre front-end e back-end |
| Organização e prazos | Divisão de papéis por frente, priorização de correções próximas à entrega e documentação do ambiente de execução |

---

## Documentação complementar

| Documento | Conteúdo |
| :-- | :-- |
| [`database/README.md`](database/README.md) | Instalação do banco, migrações e importação de dados de versões anteriores |
| [`database/Dicionario_de_Dados_Quiz-Time-IFSC.docx`](database/Dicionario_de_Dados_Quiz-Time-IFSC.docx) | Dicionário de dados do modelo conceitual e lógico (novembro de 2026) |
| [`database/Quiz_Time_IFSC.mwb`](database/Quiz_Time_IFSC.mwb) | Modelo do MySQL Workbench |

O dicionário de dados e o modelo do Workbench descrevem o desenho original do banco, com uma tabela separada de alternativas. A implementação final guarda as alternativas em JSON na tabela `pergunta`. Para instalar ou migrar o banco, use os scripts SQL da pasta `database/`.
