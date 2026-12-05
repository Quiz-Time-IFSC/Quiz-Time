-- Rode somente em uma cópia de um banco criado com a versão anterior de 02_criar_tabelas.
-- As alternativas e as referências das respostas são convertidas antes de remover as colunas antigas.

ALTER TABLE quiz
 MODIFY disciplina_id INT NULL,
 ADD COLUMN curso_id INT NULL AFTER disciplina_id,
 ADD CONSTRAINT fk_quiz_curso FOREIGN KEY (curso_id) REFERENCES curso(id)
  ON DELETE RESTRICT ON UPDATE CASCADE;

UPDATE quiz q
JOIN (
 SELECT disciplina_id, MIN(curso_id) AS curso_id
 FROM curso_disciplina GROUP BY disciplina_id HAVING COUNT(*) = 1
) cd ON cd.disciplina_id = q.disciplina_id
SET q.curso_id = cd.curso_id;

ALTER TABLE pergunta
 ADD COLUMN tipo VARCHAR(20) NOT NULL DEFAULT 'multiple_choice' AFTER enunciado,
 ADD COLUMN conteudo JSON NULL AFTER tipo,
 ADD CONSTRAINT chk_pergunta_tipo CHECK (tipo IN ('multiple_choice','text'));

ALTER TABLE resposta_usuario
 ADD COLUMN alternativa_ordem INT NULL AFTER alternativa_id,
 ADD COLUMN resposta_texto TEXT NULL AFTER alternativa_ordem;

CREATE TEMPORARY TABLE alternativas_em_ordem AS
SELECT id, pergunta_id, texto, correta,
 ROW_NUMBER() OVER (PARTITION BY pergunta_id ORDER BY ordem, id) AS posicao
FROM alternativa;

START TRANSACTION;

UPDATE pergunta p
LEFT JOIN (
 SELECT pergunta_id, alternativas FROM (
  SELECT pergunta_id, posicao,
   JSON_ARRAYAGG(JSON_OBJECT('texto', texto, 'correta',
       IF(correta = 1, CAST('true' AS JSON), CAST('false' AS JSON))))
   OVER (PARTITION BY pergunta_id ORDER BY posicao
         ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING) AS alternativas
  FROM alternativas_em_ordem
 ) opcoes WHERE posicao = 1
) dados ON dados.pergunta_id = p.id
SET p.conteudo = JSON_OBJECT('alternativas', COALESCE(dados.alternativas, JSON_ARRAY()));

UPDATE resposta_usuario r
JOIN alternativas_em_ordem a ON a.id = r.alternativa_id AND a.pergunta_id = r.pergunta_id
SET r.alternativa_ordem = a.posicao;

COMMIT;

DROP TEMPORARY TABLE alternativas_em_ordem;

ALTER TABLE pergunta MODIFY conteudo JSON NOT NULL;
ALTER TABLE resposta_usuario
 DROP FOREIGN KEY fk_resposta_usuario_alternativa,
 DROP INDEX idx_resposta_usuario_alternativa_id,
 DROP COLUMN alternativa_id;
DROP TABLE alternativa;

CREATE TABLE recuperacao_senha (
 cliente_id INT NOT NULL PRIMARY KEY,
 token_hash CHAR(64) NOT NULL UNIQUE,
 expira_em DATETIME NOT NULL,
 CONSTRAINT fk_recuperacao_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
  ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
