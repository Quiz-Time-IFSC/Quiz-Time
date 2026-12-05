# Banco de dados do QuizTime IFSC

O backend usa MySQL 8.0. A pergunta guarda `tipo`, `enunciado`, `pontos`, `ordem` e `conteudo` em JSON. Para múltipla escolha, o JSON guarda `alternativas`, uma lista de objetos com `texto` e `correta`. Para texto, guarda `resposta`. A resposta do aluno referencia a pergunta e guarda a posição da alternativa, a partir de 1, ou o texto digitado.

## Banco novo

Selecione um banco vazio no MySQL e execute, nesta ordem:

1. [02_criar_tabelas_quiz_time_ifsc.sql](02_criar_tabelas_quiz_time_ifsc.sql)
2. [03_catalogo_inicial.sql](03_catalogo_inicial.sql), caso queira começar com os cursos, disciplinas e turmas de exemplo do protótipo. Em um banco institucional, use o catálogo da instituição.

No Compose da pasta acima de `Quiz-Time`, o banco padrão se chama `quiz_time_db` e o app abre em `http://localhost:8083`. Se ainda não tiver um `.env`, use `.env.example` como molde para criá-lo dentro de `Quiz-Time`. Confira os dados de conexão no `.env` regular. O SQL também pode ser importado pela aba SQL do phpMyAdmin do Compose, na porta 8082.

## Banco existente

- **Esquema anterior desta pasta com `pergunta` e `alternativa`**. Gere um backup e rode [migrar_alternativas_json.sql](migrar_alternativas_json.sql) uma vez em uma cópia do banco. A migração preserva a ordem das opções, os IDs das perguntas e as tentativas. A tabela `alternativa` é removida da cópia depois da conversão. Bancos com catálogo próprio podem manter os cursos já cadastrados.
- **Backend anterior com `Clientes`, `Quizzes` e `Atividades`**. Mantenha o banco original e inicialize um banco de destino separado conforme as instruções acima. Aponte `.env` para o destino e execute `php database/importar_quizzes_legados.php NOME_DO_BANCO_ORIGINAL` com uma conta que possa ler a origem e gravar no destino. O importador exige um destino sem contas ou quizzes e preserva os IDs e os hashes das senhas. Os quizzes importados ficam como rascunhos privados até o professor revisá-los e publicar.
- Os arquivos de modelagem do Workbench e o dicionário registram o esquema anterior. Use os scripts SQL desta pasta para instalar ou migrar.

## Visibilidade e e-mail

Quizzes públicos publicados ficam disponíveis aos alunos do curso selecionado. Quem ainda não tem uma matrícula ativa pode escolher uma turma no dashboard. Quizzes legados sem curso ficam disponíveis para todos os alunos quando publicados como públicos. Para quizzes privados, o professor informa os e-mails de alunos já cadastrados na etapa de publicação. A autorização é gravada em `quiz_clientes`.

A recuperação de senha usa `APP_URL` e `MAIL_FROM` do `.env`. Para enviar mensagens, configure o transporte utilizado por `mail()` no PHP (por exemplo, o `sendmail_path` apontando para um agente de envio). O Compose básico não inclui esse transporte. Com o e-mail operacional, defina `PROFESSOR_MFA=1` para pedir um código por e-mail no login do professor.
