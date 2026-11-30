USE quiz_time_ifsc;

CREATE TABLE clientes (
 id INT NOT NULL AUTO_INCREMENT,
 nome VARCHAR(150) NOT NULL,
 email VARCHAR(150) NOT NULL,
 senha_hash VARCHAR(255) NOT NULL,
 tipo VARCHAR(20) NOT NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT pk_clientes PRIMARY KEY (id),
 CONSTRAINT uq_clientes_email UNIQUE (email),
 CONSTRAINT chk_clientes_tipo CHECK (tipo IN ('aluno','professor'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE curso (
 id INT NOT NULL AUTO_INCREMENT,
 nome VARCHAR(150) NOT NULL,
 descricao TEXT NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT pk_curso PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE disciplina (
 id INT NOT NULL AUTO_INCREMENT,
 nome VARCHAR(150) NOT NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT pk_disciplina PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE categoria (
 id INT NOT NULL AUTO_INCREMENT,
 nome VARCHAR(100) NOT NULL,
 descricao VARCHAR(255) NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT pk_categoria PRIMARY KEY (id),
 CONSTRAINT uq_categoria_nome UNIQUE (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE turma (
 id INT NOT NULL AUTO_INCREMENT,
 curso_id INT NOT NULL,
 nome VARCHAR(100) NOT NULL,
 descricao VARCHAR(255) NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT pk_turma PRIMARY KEY (id),
 INDEX idx_turma_curso_id (curso_id),
 CONSTRAINT fk_turma_curso FOREIGN KEY (curso_id) REFERENCES curso(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE curso_disciplina (
 curso_id INT NOT NULL,
 disciplina_id INT NOT NULL,
 CONSTRAINT pk_curso_disciplina PRIMARY KEY (curso_id, disciplina_id),
 INDEX idx_curso_disciplina_disciplina_id (disciplina_id),
 CONSTRAINT fk_curso_disciplina_curso FOREIGN KEY (curso_id) REFERENCES curso(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_curso_disciplina_disciplina FOREIGN KEY (disciplina_id) REFERENCES disciplina(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE clientes_turma (
    id INT NOT NULL AUTO_INCREMENT,
    cliente_id INT NOT NULL,
    turma_id INT NOT NULL,
    data_matricula DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ativo TINYINT(1) NOT NULL DEFAULT 1,

    cliente_id_matricula_ativa INT
        GENERATED ALWAYS AS (
            CASE WHEN ativo = 1 THEN cliente_id ELSE NULL END
        ) STORED,

    CONSTRAINT pk_clientes_turma PRIMARY KEY (id),

    UNIQUE KEY uq_clientes_turma_ativa (cliente_id_matricula_ativa),

    INDEX idx_clientes_turma_cliente_id (cliente_id),
    INDEX idx_clientes_turma_turma_id (turma_id),

    CONSTRAINT fk_clientes_turma_cliente
        FOREIGN KEY (cliente_id) REFERENCES clientes(id)
        ON DELETE RESTRICT ON UPDATE RESTRICT,

    CONSTRAINT fk_clientes_turma_turma
        FOREIGN KEY (turma_id) REFERENCES turma(id)
        ON DELETE RESTRICT ON UPDATE RESTRICT

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE professor_turma_disciplina (
 professor_id INT NOT NULL,
 turma_id INT NOT NULL,
 disciplina_id INT NOT NULL,
 CONSTRAINT pk_professor_turma_disciplina PRIMARY KEY (professor_id, turma_id, disciplina_id),
 INDEX idx_ptd_turma_disciplina (turma_id, disciplina_id),
 INDEX idx_ptd_disciplina_id (disciplina_id),
 CONSTRAINT fk_professor_turma_disciplina_professor FOREIGN KEY (professor_id) REFERENCES clientes(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_professor_turma_disciplina_turma FOREIGN KEY (turma_id) REFERENCES turma(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_professor_turma_disciplina_disciplina FOREIGN KEY (disciplina_id) REFERENCES disciplina(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE quiz (
 id INT NOT NULL AUTO_INCREMENT,
 titulo VARCHAR(150) NOT NULL,
 descricao TEXT NULL,
 cliente_id INT NOT NULL,
 disciplina_id INT NOT NULL,
 status VARCHAR(20) NOT NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 data_publicacao DATETIME NULL,
 visibilidade VARCHAR(20) NOT NULL,
 dificuldade VARCHAR(20) NULL,
 tempo_limite_segundos INT NULL,
 CONSTRAINT pk_quiz PRIMARY KEY (id),
 INDEX idx_quiz_cliente_id (cliente_id),
 INDEX idx_quiz_disciplina_id (disciplina_id),
 CONSTRAINT chk_quiz_status CHECK (status IN ('rascunho','publicado')),
 CONSTRAINT chk_quiz_visibilidade CHECK (visibilidade IN ('publico','privado')),
 CONSTRAINT chk_quiz_dificuldade CHECK (dificuldade IS NULL OR dificuldade IN ('facil','medio','dificil')),
 CONSTRAINT fk_quiz_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_quiz_disciplina FOREIGN KEY (disciplina_id) REFERENCES disciplina(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE quiz_categoria (
 quiz_id INT NOT NULL,
 categoria_id INT NOT NULL,
 CONSTRAINT pk_quiz_categoria PRIMARY KEY (quiz_id, categoria_id),
 INDEX idx_quiz_categoria_categoria_id (categoria_id),
 CONSTRAINT fk_quiz_categoria_quiz FOREIGN KEY (quiz_id) REFERENCES quiz(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_quiz_categoria_categoria FOREIGN KEY (categoria_id) REFERENCES categoria(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE quiz_turma (
 quiz_id INT NOT NULL,
 turma_id INT NOT NULL,
 data_disponibilizacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 CONSTRAINT pk_quiz_turma PRIMARY KEY (quiz_id, turma_id),
 INDEX idx_quiz_turma_turma_id (turma_id),
 CONSTRAINT fk_quiz_turma_quiz FOREIGN KEY (quiz_id) REFERENCES quiz(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_quiz_turma_turma FOREIGN KEY (turma_id) REFERENCES turma(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE quiz_clientes (
 quiz_id INT NOT NULL,
 cliente_id INT NOT NULL,
 data_autorizacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 CONSTRAINT pk_quiz_clientes PRIMARY KEY (quiz_id, cliente_id),
 INDEX idx_quiz_clientes_cliente_id (cliente_id),
 CONSTRAINT fk_quiz_clientes_quiz FOREIGN KEY (quiz_id) REFERENCES quiz(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_quiz_clientes_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE pergunta (
 id INT NOT NULL AUTO_INCREMENT,
 quiz_id INT NOT NULL,
 enunciado TEXT NOT NULL,
 pontos DECIMAL(8,2) NOT NULL DEFAULT 1.00,
 ordem INT NOT NULL,
 CONSTRAINT pk_pergunta PRIMARY KEY (id),
 UNIQUE KEY uq_pergunta_quiz_ordem (quiz_id, ordem),
 CONSTRAINT fk_pergunta_quiz FOREIGN KEY (quiz_id) REFERENCES quiz(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE alternativa (
 id INT NOT NULL AUTO_INCREMENT,
 pergunta_id INT NOT NULL,
 texto VARCHAR(200) NOT NULL,
 correta TINYINT(1) NOT NULL DEFAULT 0,
 ordem INT NOT NULL,
 CONSTRAINT pk_alternativa PRIMARY KEY (id),
 UNIQUE KEY uq_alternativa_pergunta_ordem (pergunta_id, ordem),
 CONSTRAINT fk_alternativa_pergunta FOREIGN KEY (pergunta_id) REFERENCES pergunta(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE tentativa_quiz (
 id INT NOT NULL AUTO_INCREMENT,
 cliente_id INT NOT NULL,
 quiz_id INT NOT NULL,
 turma_id INT NULL,
 data_inicio DATETIME NOT NULL,
 data_fim DATETIME NULL,
 status VARCHAR(20) NOT NULL,
 pontuacao DECIMAL(8,2) NULL,
 total_questoes INT NOT NULL,
 total_acertos INT NULL,
 CONSTRAINT pk_tentativa_quiz PRIMARY KEY (id),
 UNIQUE KEY uq_tentativa_cliente_quiz (cliente_id, quiz_id),
 INDEX idx_tentativa_quiz_quiz_id (quiz_id),
 INDEX idx_tentativa_quiz_turma_id (turma_id),
 CONSTRAINT chk_tentativa_quiz_status CHECK
  (status IN ('em_andamento','concluida','tempo_esgotado','abandonada')),
 CONSTRAINT fk_tentativa_quiz_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_tentativa_quiz_quiz FOREIGN KEY (quiz_id) REFERENCES quiz(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_tentativa_quiz_turma FOREIGN KEY (turma_id) REFERENCES turma(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE resposta_usuario (
 id INT NOT NULL AUTO_INCREMENT,
 tentativa_quiz_id INT NOT NULL,
 pergunta_id INT NOT NULL,
 alternativa_id INT NULL,
 data_resposta DATETIME NULL,
 correta TINYINT(1) NULL,
 CONSTRAINT pk_resposta_usuario PRIMARY KEY (id),
 UNIQUE KEY uq_resposta_tentativa_pergunta (tentativa_quiz_id, pergunta_id),
 INDEX idx_resposta_usuario_pergunta_id (pergunta_id),
 INDEX idx_resposta_usuario_alternativa_id (alternativa_id),
 CONSTRAINT fk_resposta_usuario_tentativa FOREIGN KEY (tentativa_quiz_id) REFERENCES tentativa_quiz(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_resposta_usuario_pergunta FOREIGN KEY (pergunta_id) REFERENCES pergunta(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_resposta_usuario_alternativa FOREIGN KEY (alternativa_id) REFERENCES alternativa(id)
  ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

SHOW TABLES;
