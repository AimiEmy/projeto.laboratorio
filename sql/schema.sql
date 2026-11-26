-- Planejador de Estudos -- criacao inicial das tabelas (Etapa 1 / F1)
-- Compatível com MariaDB 10.4 / MySQL 5.7+ (sem dependência de CHECK).

CREATE DATABASE IF NOT EXISTS planejador_estudos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE planejador_estudos;

CREATE TABLE IF NOT EXISTS usuarios (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome       VARCHAR(100) NOT NULL,
  email      VARCHAR(255) NOT NULL,
  senha      VARCHAR(255) NOT NULL,
  criado_em  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS config (
  usuario_id    INT UNSIGNED NOT NULL,
  bloco_minimo  SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  hora_limite   SMALLINT UNSIGNED NOT NULL DEFAULT 21,
  PRIMARY KEY (usuario_id),
  CONSTRAINT fk_config_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS materias (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id  INT UNSIGNED NOT NULL,
  nome        VARCHAR(100) NOT NULL,
  dificuldade TINYINT UNSIGNED NOT NULL,
  data_prova  DATE NULL DEFAULT NULL,
  criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_materias_usuario (usuario_id),
  CONSTRAINT fk_materias_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS compromissos (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id   INT UNSIGNED NOT NULL,
  nome         VARCHAR(100) NOT NULL,
  dia_semana   TINYINT UNSIGNED NOT NULL COMMENT '0=domingo ... 6=sabado',
  hora_inicio  TIME NOT NULL,
  hora_fim     TIME NOT NULL,
  criado_em    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_compromissos_usuario (usuario_id),
  CONSTRAINT fk_compromissos_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sessoes (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id    INT UNSIGNED NOT NULL,
  materia_id    INT UNSIGNED NOT NULL,
  dia_semana    TINYINT UNSIGNED NOT NULL COMMENT '0=domingo ... 6=sabado',
  hora_inicio   TIME NOT NULL,
  hora_fim      TIME NOT NULL,
  concluida     TINYINT(1) NOT NULL DEFAULT 0,
  criado_em     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sessoes_usuario (usuario_id),
  KEY idx_sessoes_materia (materia_id),
  CONSTRAINT fk_sessoes_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_sessoes_materia FOREIGN KEY (materia_id)
    REFERENCES materias (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
