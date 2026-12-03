-- Esquema de MariaDB para el bingo musical.
-- El catálogo de canciones NO está aquí: vive en Supabase.

CREATE TABLE IF NOT EXISTS usuarios (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email         VARCHAR(190) NOT NULL,
  nombre        VARCHAR(60)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  creado_en     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS partidas (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id     INT UNSIGNED NOT NULL,
  request_id     VARCHAR(64)  NOT NULL,
  modo           ENUM('simple','mix') NOT NULL,
  emocion_1      VARCHAR(40)  NOT NULL,
  emocion_2      VARCHAR(40)  NULL,
  estado         ENUM('active','finished') NOT NULL DEFAULT 'active',
  ronda          TINYINT UNSIGNED NOT NULL DEFAULT 0,
  version        INT UNSIGNED NOT NULL DEFAULT 1,
  linea          TINYINT(1)   NOT NULL DEFAULT 0,
  creado_en      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_partidas_usuario_request (usuario_id, request_id),
  CONSTRAINT fk_partidas_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS partida_canciones (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  partida_id      INT UNSIGNED NOT NULL,
  cancion_id      BIGINT UNSIGNED NOT NULL,   -- id en Supabase, solo de referencia
  title           VARCHAR(120) NOT NULL,      -- copia de los metadatos usados
  artist          VARCHAR(120) NOT NULL,
  audio_path      VARCHAR(255) NOT NULL,
  theme_slug      VARCHAR(40)  NOT NULL,
  emotion_slug    VARCHAR(40)  NOT NULL,
  orden_sorteo    TINYINT UNSIGNED NOT NULL,  -- 1..15, orden en que sale
  posicion_carton TINYINT UNSIGNED NULL,      -- 0..8 si está en el cartón, NULL si no
  marcada         TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pc_orden    (partida_id, orden_sorteo),
  UNIQUE KEY uq_pc_posicion (partida_id, posicion_carton),
  UNIQUE KEY uq_pc_cancion  (partida_id, cancion_id),
  CONSTRAINT fk_pc_partida FOREIGN KEY (partida_id)
    REFERENCES partidas (id) ON DELETE CASCADE,
  CONSTRAINT ck_pc_posicion CHECK (posicion_carton IS NULL OR posicion_carton <= 8)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;