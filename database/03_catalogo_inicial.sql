INSERT INTO curso (nome) VALUES
 ('Análise e Desenvolvimento de Sistemas (ADS)'),
 ('Ciência da Computação'),
 ('Informática para Internet (CTII)'),
 ('Gestão da Tecnologia da Informação');

INSERT INTO disciplina (nome) VALUES
 ('Lógica de Programação'), ('Banco de Dados'), ('Estrutura de Dados'),
 ('Programação Orientada a Objetos'), ('Desenvolvimento Web'),
 ('Segurança da Informação'), ('Projetos de Sistema');

INSERT INTO curso_disciplina (curso_id, disciplina_id)
SELECT c.id, d.id FROM curso c
JOIN disciplina d ON
 (c.nome = 'Análise e Desenvolvimento de Sistemas (ADS)' AND d.nome IN ('Lógica de Programação', 'Banco de Dados', 'Estrutura de Dados'))
 OR (c.nome = 'Ciência da Computação' AND d.nome IN ('Lógica de Programação', 'Programação Orientada a Objetos'))
 OR (c.nome = 'Informática para Internet (CTII)' AND d.nome IN ('Desenvolvimento Web', 'Banco de Dados', 'Segurança da Informação'))
 OR (c.nome = 'Gestão da Tecnologia da Informação' AND d.nome IN ('Projetos de Sistema', 'Segurança da Informação'));

INSERT INTO turma (curso_id, nome)
SELECT id, 'Turma inicial' FROM curso
WHERE nome IN ('Análise e Desenvolvimento de Sistemas (ADS)', 'Ciência da Computação',
    'Informática para Internet (CTII)', 'Gestão da Tecnologia da Informação');
