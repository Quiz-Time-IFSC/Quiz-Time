-- Execute o 02 antes deste arquivo. O catálogo já está incluído.
-- As contas importadas usam a senha de teste QuizTime!Demo2026.

SET NAMES utf8mb4;
SET @quiztime_chaves_estrangeiras = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;

-- Despejando dados para a tabela `categoria`

INSERT INTO `categoria` (`id`, `nome`, `descricao`, `ativo`, `data_criacao`) VALUES
(1,'Demonstração QuizTime','Quizzes fictícios para testar o projeto.',1,'2026-12-05 19:32:00');

-- Despejando dados para a tabela `clientes`

INSERT INTO `clientes` (`id`, `nome`, `email`, `senha_hash`, `tipo`, `ativo`, `criado_em`) VALUES
(1,'Joãozinho','joao@gmail.com','$2y$10$5B15Wl2zngiB/Vy9RtGWjeryJP.S4AAXrVFABZl8C6ostdnDtGpye','aluno',1,'2026-12-04 23:45:09'),
(2,'Professor QuizTime Demo','professor@quiztime.test','$2y$10$0rTcpRt62H3QxUY0DloyAuDTRQSX/xxDM4aTDF5oDXHYQetk2MFUC','professor',1,'2026-12-05 19:31:59'),
(3,'Ana Ribeiro Demo','ana@quiztime.test','$2y$10$vGvTcQIW7nm.MhPSCVSyoeLFDUvOkAc/xHJANWiHh5YhTLsrPa1Xu','aluno',1,'2026-12-05 19:31:59'),
(4,'Bruno Costa Demo','bruno@quiztime.test','$2y$10$b9AY3.qzLKaaNHyb0KtOyeFj0JlNYWXoGzO7d92TQTkc/.Pfka8QG','aluno',1,'2026-12-05 19:31:59'),
(5,'Clara Souza Demo','clara@quiztime.test','$2y$10$D0KR6EcAYlxRopi6wVD9L.H/ry8iCYalH4AvZ9YKuGwj36WBKJ7oq','aluno',1,'2026-12-05 19:31:59'),
(6,'Diego Alves Demo','diego@quiztime.test','$2y$10$LjQ9gv61rCmlq.1UJNgK7OWpoWyHK/IbATLqOOvJAtJV/3d0ViioG','aluno',1,'2026-12-05 19:31:59'),
(7,'aluno','aluno@gmail.com','$2y$10$JXR2oYA5oXbPuE5ozAm.3uOMOweSt/hoLr/Hm9sz9PjWUUi8lldt.','aluno',1,'2026-12-06 17:37:02'),
(8,'joãozinho','joaozinho@gmail.com','$2y$10$3VnNvzPQnW.Om/QMyQNSoOdtn04Pz9McnNbptECgE8Ka2DD4BUzUO','aluno',1,'2026-12-06 19:19:22'),
(9,'Helena Martins Demo','helena@quiztime.test','$2y$10$T43tCXoCBwgbYUNTZnkt6Oz64O6BiX/qqWncdZuFCvpda8oyDJcA6','aluno',1,'2026-12-07 22:18:11'),
(10,'Rafael Lima Demo','rafael@quiztime.test','$2y$10$p4DZ/GBlMGOlUHdNMgEkSu2Jl3Yew.WEwt6bHsjZjwZm2Ej9OhO..','aluno',1,'2026-12-07 22:18:11'),
(11,'Luiza Almeida Demo','luiza@quiztime.test','$2y$10$BGi4JDusl46nwR0.7rTcbuHMC79GiqD5XqRaFXwrGr3pXygSy.WDy','aluno',1,'2026-12-07 22:18:11'),
(12,'Mateus Nunes Demo','mateus@quiztime.test','$2y$10$WdokhrOao13wmk65ufaBzeq8wcVHgDSIu8TGuqSAXYnfu.xoZH/gC','aluno',1,'2026-12-07 22:18:11');

-- Despejando dados para a tabela `clientes_turma`

INSERT INTO `clientes_turma` (`id`, `cliente_id`, `turma_id`, `data_matricula`, `ativo`) VALUES
(1,3,3,'2026-12-04 19:31:59',1),
(2,4,3,'2026-12-04 19:32:00',1),
(3,5,3,'2026-12-04 19:32:00',1),
(4,6,1,'2026-12-04 19:32:00',1),
(5,7,3,'2026-12-06 18:00:25',1),
(6,8,2,'2026-12-06 19:21:13',1),
(7,9,4,'2026-12-06 22:18:11',1),
(8,10,4,'2026-12-06 22:18:11',1),
(9,11,4,'2026-12-06 22:18:11',1),
(10,12,4,'2026-12-06 22:18:11',1);

-- Despejando dados para a tabela `curso`

INSERT INTO `curso` (`id`, `nome`, `descricao`, `ativo`, `data_criacao`) VALUES
(1,'Análise e Desenvolvimento de Sistemas (ADS)',NULL,1,'2026-12-04 23:23:02'),
(2,'Ciência da Computação',NULL,1,'2026-12-04 23:23:02'),
(3,'Informática para Internet (CTII)',NULL,1,'2026-12-04 23:23:02'),
(4,'Gestão da Tecnologia da Informação',NULL,1,'2026-12-04 23:23:02');

-- Despejando dados para a tabela `curso_disciplina`

INSERT INTO `curso_disciplina` (`curso_id`, `disciplina_id`) VALUES
(1,1),
(2,1),
(1,2),
(3,2),
(1,3),
(2,4),
(3,5),
(3,6),
(4,6),
(4,7);

-- Despejando dados para a tabela `disciplina`

INSERT INTO `disciplina` (`id`, `nome`, `ativo`, `data_criacao`) VALUES
(1,'Lógica de Programação',1,'2026-12-04 23:23:02'),
(2,'Banco de Dados',1,'2026-12-04 23:23:02'),
(3,'Estrutura de Dados',1,'2026-12-04 23:23:02'),
(4,'Programação Orientada a Objetos',1,'2026-12-04 23:23:02'),
(5,'Desenvolvimento Web',1,'2026-12-04 23:23:02'),
(6,'Segurança da Informação',1,'2026-12-04 23:23:02'),
(7,'Projetos de Sistema',1,'2026-12-04 23:23:02');

-- Despejando dados para a tabela `pergunta`

INSERT INTO `pergunta` (`id`, `quiz_id`, `enunciado`, `tipo`, `conteudo`, `pontos`, `ordem`) VALUES
(1,1,'Qual elemento indica o conteúdo principal da página?','multiple_choice','{\"alternativas\": [{\"texto\": \"<nav>\", \"correta\": false}, {\"texto\": \"<main>\", \"correta\": true}, {\"texto\": \"<footer>\", \"correta\": false}, {\"texto\": \"<aside>\", \"correta\": false}]}',2.00,1),
(2,1,'Qual propriedade CSS altera a cor do texto?','multiple_choice','{\"alternativas\": [{\"texto\": \"color\", \"correta\": true}, {\"texto\": \"background-color\", \"correta\": false}, {\"texto\": \"font-size\", \"correta\": false}, {\"texto\": \"opacity\", \"correta\": false}]}',1.00,2),
(3,1,'Qual atributo liga um label a um campo pelo id? Digite só o nome do atributo.','text','{\"resposta\": \"for\"}',2.00,3),
(4,2,'O que uma chave primária identifica?','multiple_choice','{\"alternativas\": [{\"texto\": \"A ordem de exibição\", \"correta\": false}, {\"texto\": \"Uma linha de forma única\", \"correta\": true}, {\"texto\": \"O tamanho do banco\", \"correta\": false}, {\"texto\": \"A data do último acesso\", \"correta\": false}]}',1.00,1),
(5,2,'Qual chave referencia um registro de outra tabela?','multiple_choice','{\"alternativas\": [{\"texto\": \"Chave estrangeira\", \"correta\": true}, {\"texto\": \"Chave de ordenação\", \"correta\": false}, {\"texto\": \"Chave de criptografia\", \"correta\": false}, {\"texto\": \"Chave temporária\", \"correta\": false}]}',2.00,2),
(6,2,'Qual palavra do SQL é usada para unir linhas de duas tabelas por uma condição?','text','{\"resposta\": \"JOIN\"}',2.00,3),
(7,3,'O que você deve usar para guardar senhas diferentes por conta?','multiple_choice','{\"alternativas\": [{\"texto\": \"Uma planilha pública\", \"correta\": false}, {\"texto\": \"Um gerenciador de senhas\", \"correta\": true}, {\"texto\": \"A mesma senha em todos os sites\", \"correta\": false}]}',1.00,1),
(8,3,'Qual protocolo indica que a conexão HTTP usa criptografia TLS?','multiple_choice','{\"alternativas\": [{\"texto\": \"FTP\", \"correta\": false}, {\"texto\": \"HTTP\", \"correta\": false}, {\"texto\": \"HTTPS\", \"correta\": true}]}',1.00,2),
(9,4,'Qual cláusula filtra registros antes do agrupamento?','multiple_choice','{\"alternativas\": [{\"texto\": \"HAVING\", \"correta\": false}, {\"texto\": \"ORDER BY\", \"correta\": false}, {\"texto\": \"WHERE\", \"correta\": true}, {\"texto\": \"LIMIT\", \"correta\": false}]}',2.00,1),
(10,4,'Qual função conta as linhas de um grupo?','multiple_choice','{\"alternativas\": [{\"texto\": \"SUM\", \"correta\": false}, {\"texto\": \"MAX\", \"correta\": false}, {\"texto\": \"MIN\", \"correta\": false}, {\"texto\": \"COUNT\", \"correta\": true}]}',2.00,2),
(11,4,'Qual palavra inicia uma consulta para ler registros?','text','{\"resposta\": \"SELECT\"}',1.00,3),
(12,5,'Qual método encontra o primeiro elemento que corresponde a um seletor CSS?','multiple_choice','{\"alternativas\": [{\"texto\": \"querySelector\", \"correta\": true}, {\"texto\": \"getElementsByTagName\", \"correta\": false}, {\"texto\": \"createElement\", \"correta\": false}]}',1.00,1),
(13,5,'Qual evento de clique um botão normalmente dispara? Digite só o nome do evento.','text','{\"resposta\": \"click\"}',1.00,2),
(14,6,'Qual é a A?','multiple_choice','{\"alternativas\": [{\"texto\": \"A\", \"correta\": true}, {\"texto\": \"B\", \"correta\": false}, {\"texto\": \"C\", \"correta\": false}, {\"texto\": \"D\", \"correta\": false}]}',1.00,1),
(15,6,'Capital do Brasil é a China','multiple_choice','{\"alternativas\": [{\"texto\": \"Verdadeiro\", \"correta\": false}, {\"texto\": \"Falso\", \"correta\": true}]}',1.00,2),
(18,7,'Qual a é a letra A?','multiple_choice','{\"alternativas\": [{\"texto\": \"A\", \"correta\": true}, {\"texto\": \"B\", \"correta\": false}, {\"texto\": \"C\", \"correta\": false}]}',5.00,1),
(19,7,'Qual é a B?','multiple_choice','{\"alternativas\": [{\"texto\": \"A\", \"correta\": false}, {\"texto\": \"B\", \"correta\": true}, {\"texto\": \"C\", \"correta\": false}]}',4.00,2),
(20,8,'Qual recurso pede um segundo fator além da senha?','multiple_choice','{\"alternativas\": [{\"texto\": \"MFA\", \"correta\": true}, {\"texto\": \"VPN\", \"correta\": false}, {\"texto\": \"DNS\", \"correta\": false}]}',4.00,1),
(21,8,'Qual princípio concede somente as permissões necessárias para a tarefa?','multiple_choice','{\"alternativas\": [{\"texto\": \"Acesso irrestrito\", \"correta\": false}, {\"texto\": \"Menor privilégio\", \"correta\": true}, {\"texto\": \"Senha compartilhada\", \"correta\": false}]}',2.00,2),
(22,8,'Qual informação pode ser usada como segundo fator?','multiple_choice','{\"alternativas\": [{\"texto\": \"O nome do usuário\", \"correta\": false}, {\"texto\": \"O endereço do site\", \"correta\": false}, {\"texto\": \"Um código temporário do autenticador\", \"correta\": true}]}',1.00,3),
(23,9,'Qual item define o trabalho que faz parte do projeto?','multiple_choice','{\"alternativas\": [{\"texto\": \"A marca do computador\", \"correta\": false}, {\"texto\": \"O escopo\", \"correta\": true}, {\"texto\": \"O número da sala\", \"correta\": false}]}',8.00,1),
(24,9,'Se B só pode começar depois que A terminar, qual atividade é predecessora?','multiple_choice','{\"alternativas\": [{\"texto\": \"A\", \"correta\": true}, {\"texto\": \"B\", \"correta\": false}, {\"texto\": \"Nenhuma\", \"correta\": false}]}',4.00,2),
(25,9,'O que um critério de aceitação deve permitir?','multiple_choice','{\"alternativas\": [{\"texto\": \"Trocar a equipe\", \"correta\": false}, {\"texto\": \"Eliminar o cronograma\", \"correta\": false}, {\"texto\": \"Verificar se uma entrega atende ao requisito\", \"correta\": true}]}',2.00,3);

-- Despejando dados para a tabela `professor_turma_disciplina`

INSERT INTO `professor_turma_disciplina` (`professor_id`, `turma_id`, `disciplina_id`) VALUES
(2,1,2),
(2,3,2),
(2,3,5),
(2,3,6),
(2,4,6),
(2,4,7);

-- Despejando dados para a tabela `quiz`

INSERT INTO `quiz` (`id`, `titulo`, `descricao`, `cliente_id`, `disciplina_id`, `curso_id`, `status`, `ativo`, `data_criacao`, `data_publicacao`, `visibilidade`, `dificuldade`, `tempo_limite_segundos`) VALUES
(1,'[Demo] HTML e CSS','Semântica, estilos e formulários.',2,5,3,'publicado',1,'2026-12-04 19:32:00','2026-12-04 19:32:00','publico','facil',180),
(2,'[Demo] Modelagem relacional','Chaves, relacionamentos e integridade.',2,2,3,'publicado',1,'2026-12-04 19:32:00','2026-12-04 19:32:00','publico','medio',NULL),
(3,'[Demo] Boas práticas de segurança','Atividade privada para conferir os convites.',2,6,3,'publicado',1,'2026-12-04 19:32:00','2026-12-04 19:32:00','privado','medio',NULL),
(4,'[Demo] Consultas SQL','Seleção, filtros e agregação.',2,2,1,'publicado',1,'2026-12-04 19:32:00','2026-12-04 19:32:00','publico','medio',180),
(5,'[Demo] JavaScript no navegador','Rascunho para revisar e publicar pelo painel do professor.',2,5,3,'rascunho',1,'2026-12-04 19:32:00',NULL,'publico','facil',NULL),
(6,'Logica Teste Rapido','um teste sobre logica',2,1,1,'publicado',1,'2026-12-05 20:33:14','2026-12-05 20:33:14','publico','facil',NULL),
(7,'Orientada a objeto','teste',2,4,2,'publicado',1,'2026-12-06 19:10:30','2026-12-06 19:11:25','publico','medio',300),
(8,'[Demo] Segurança de acessos','MFA, controle de permissões e acesso seguro.',2,6,4,'publicado',1,'2026-12-06 22:18:11','2026-12-06 22:18:11','publico','medio',180),
(9,'[Demo] Planejamento de projetos de TI','Escopo, dependências e critérios de aceitação.',2,7,4,'publicado',1,'2026-12-06 22:18:11','2026-12-06 22:18:11','publico','medio',180);

-- Despejando dados para a tabela `quiz_categoria`

INSERT INTO `quiz_categoria` (`quiz_id`, `categoria_id`) VALUES
(1,1),
(2,1),
(3,1),
(4,1),
(5,1),
(8,1),
(9,1);

-- Despejando dados para a tabela `quiz_clientes`

INSERT INTO `quiz_clientes` (`quiz_id`, `cliente_id`, `data_autorizacao`, `ativo`) VALUES
(3,3,'2026-12-05 19:32:00',1);

-- Despejando dados para a tabela `quiz_turma`

INSERT INTO `quiz_turma` (`quiz_id`, `turma_id`, `data_disponibilizacao`, `ativo`) VALUES
(1,3,'2026-12-05 19:32:00',1),
(2,3,'2026-12-05 19:32:00',1),
(4,1,'2026-12-05 19:32:00',1),
(8,4,'2026-12-07 22:18:11',1),
(9,4,'2026-12-07 22:18:11',1);

-- Despejando dados para a tabela `resposta_usuario`

INSERT INTO `resposta_usuario` (`id`, `tentativa_quiz_id`, `pergunta_id`, `alternativa_ordem`, `resposta_texto`, `data_resposta`, `correta`) VALUES
(1,1,1,2,NULL,'2026-12-05 17:32:30',1),
(2,1,2,1,NULL,'2026-12-05 17:32:30',1),
(3,1,3,NULL,'for','2026-12-05 17:32:30',1),
(4,2,1,2,NULL,'2026-12-05 17:32:30',1),
(5,2,2,1,NULL,'2026-12-05 17:32:30',1),
(6,2,3,NULL,'id','2026-12-05 17:32:30',0),
(7,3,9,3,NULL,'2026-12-05 17:32:30',1),
(8,3,10,4,NULL,'2026-12-05 17:32:30',1),
(9,3,11,NULL,'SELECT','2026-12-05 17:32:30',1),
(10,4,1,4,NULL,'2026-12-05 23:14:53',0),
(14,4,2,1,NULL,'2026-12-05 23:14:53',1),
(16,4,3,NULL,'num sei','2026-12-05 23:14:53',0),
(20,5,4,2,NULL,'2026-12-05 23:17:04',1),
(22,5,5,1,NULL,'2026-12-05 23:17:04',1),
(23,5,6,NULL,'join','2026-12-05 23:17:04',1),
(29,6,14,1,NULL,'2026-12-06 18:48:35',1),
(30,6,15,1,NULL,'2026-12-06 18:48:35',0),
(34,7,18,1,NULL,'2026-12-06 19:21:43',1),
(35,7,19,3,NULL,'2026-12-06 19:21:43',0),
(38,8,4,2,NULL,'2026-12-06 19:23:40',1),
(39,8,5,3,NULL,'2026-12-06 19:23:40',0),
(40,8,6,NULL,'join','2026-12-06 19:23:40',1),
(44,9,20,1,NULL,'2026-12-07 20:48:41',1),
(45,9,21,2,NULL,'2026-12-07 20:48:41',1),
(46,9,22,3,NULL,'2026-12-07 20:48:41',1),
(47,10,20,1,NULL,'2026-12-07 20:48:41',1),
(48,10,21,2,NULL,'2026-12-07 20:48:41',1),
(49,10,22,2,NULL,'2026-12-07 20:48:41',0),
(50,11,20,1,NULL,'2026-12-07 20:48:41',1),
(51,11,21,1,NULL,'2026-12-07 20:48:41',0),
(52,11,22,1,NULL,'2026-12-07 20:48:41',0),
(53,12,20,2,NULL,'2026-12-07 20:48:41',0),
(54,12,21,2,NULL,'2026-12-07 20:48:41',1),
(55,12,22,1,NULL,'2026-12-07 20:48:41',0),
(56,13,23,2,NULL,'2026-12-07 20:48:41',1),
(57,13,24,1,NULL,'2026-12-07 20:48:41',1),
(58,13,25,3,NULL,'2026-12-07 20:48:41',1),
(59,14,23,2,NULL,'2026-12-07 20:48:41',1),
(60,14,24,2,NULL,'2026-12-07 20:48:41',0),
(61,14,25,3,NULL,'2026-12-07 20:48:41',1),
(62,15,23,2,NULL,'2026-12-07 20:48:41',1),
(63,15,24,2,NULL,'2026-12-07 20:48:41',0),
(64,15,25,2,NULL,'2026-12-07 20:48:41',0);

-- Despejando dados para a tabela `tentativa_quiz`

INSERT INTO `tentativa_quiz` (`id`, `cliente_id`, `quiz_id`, `turma_id`, `data_inicio`, `data_fim`, `status`, `pontuacao`, `total_questoes`, `total_acertos`) VALUES
(1,3,1,3,'2026-12-05 17:32:00','2026-12-05 17:32:45','concluida',5.00,3,3),
(2,4,1,3,'2026-12-05 17:32:00','2026-12-05 17:32:45','concluida',3.00,3,2),
(3,6,4,1,'2026-12-05 17:32:00','2026-12-05 17:32:45','concluida',5.00,3,3),
(4,5,1,3,'2026-12-05 23:13:32','2026-12-05 23:14:53','concluida',1.00,3,1),
(5,5,2,3,'2026-12-05 23:15:44','2026-12-05 23:17:04','concluida',5.00,3,3),
(6,6,6,1,'2026-12-06 18:48:22','2026-12-06 18:48:35','concluida',1.00,2,1),
(7,8,7,2,'2026-12-06 19:21:28','2026-12-06 19:21:43','concluida',5.00,2,1),
(8,4,2,3,'2026-12-06 19:22:53','2026-12-06 19:23:40','concluida',3.00,3,2),
(9,9,8,4,'2026-12-07 20:48:11','2026-12-07 20:49:11','concluida',7.00,3,3),
(10,10,8,4,'2026-12-07 20:48:11','2026-12-07 20:49:11','concluida',6.00,3,2),
(11,11,8,4,'2026-12-07 20:48:11','2026-12-07 20:49:11','concluida',4.00,3,1),
(12,12,8,4,'2026-12-07 20:48:11','2026-12-07 20:49:11','concluida',2.00,3,1),
(13,9,9,4,'2026-12-07 20:48:11','2026-12-07 20:49:11','concluida',14.00,3,3),
(14,10,9,4,'2026-12-07 20:48:11','2026-12-07 20:49:11','concluida',10.00,3,2),
(15,11,9,4,'2026-12-07 20:48:11','2026-12-07 20:49:11','concluida',8.00,3,1);

-- Despejando dados para a tabela `turma`

INSERT INTO `turma` (`id`, `curso_id`, `nome`, `descricao`, `ativo`, `data_criacao`) VALUES
(1,1,'Turma inicial',NULL,1,'2026-12-04 23:23:03'),
(2,2,'Turma inicial',NULL,1,'2026-12-04 23:23:03'),
(3,3,'Turma inicial',NULL,1,'2026-12-04 23:23:03'),
(4,4,'Turma inicial',NULL,1,'2026-12-04 23:23:03');

COMMIT;
SET FOREIGN_KEY_CHECKS = @quiztime_chaves_estrangeiras;
