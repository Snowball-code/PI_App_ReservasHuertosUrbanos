-- ============================================================
-- Huerta Común · modelo de datos (tarea T05)
-- Motor InnoDB y utf8mb4. Compatible con MySQL 5.7+ y MariaDB 10.2+.
-- Cómo usarlo: phpMyAdmin > Importar > elegir este archivo.
-- Solo contiene datos ficticios y ninguna contraseña real.
-- ============================================================

-- En el hosting la base de datos ya está creada y seleccionada desde el panel.

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS historico, solicitud_criterio, solicitud, criterio_baremo,
                     concesion, reserva_franja, reserva, recurso, usuario, huerto;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Huerto: cada huerto tiene su propia configuración (sistema genérico)
CREATE TABLE huerto (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre          VARCHAR(100) NOT NULL,
  ubicacion       VARCHAR(200) NULL,
  meses_concesion TINYINT UNSIGNED NOT NULL DEFAULT 24,   -- duración configurable de la concesión
  activo          TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- 2. Usuario: vecino, coordinador (administra su huerto) o técnico municipal
CREATE TABLE usuario (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  huerto_id     INT UNSIGNED NULL,                         -- huerto que gestiona (coordinador)
  nombre        VARCHAR(100) NOT NULL,
  apellidos     VARCHAR(150) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,                     -- nunca la contraseña en claro (RNF02)
  telefono      VARCHAR(20)  NULL,
  rol           ENUM('vecino','coordinador','tecnico') NOT NULL DEFAULT 'vecino',
  activo        TINYINT(1) NOT NULL DEFAULT 1,
  creado_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuario_email (email),
  CONSTRAINT fk_usuario_huerto FOREIGN KEY (huerto_id) REFERENCES huerto (id)
) ENGINE=InnoDB;

-- 3. Recurso reservable: parcela, maquinaria, punto de riego o zona común
CREATE TABLE recurso (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  huerto_id           INT UNSIGNED NOT NULL,
  tipo                ENUM('parcela','maquinaria','riego','zona') NOT NULL,
  nombre              VARCHAR(100) NOT NULL,
  descripcion         VARCHAR(255) NULL,
  limite_horas_semana TINYINT UNSIGNED NULL,               -- solo maquinaria (RF09)
  activo              TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_recurso_nombre (huerto_id, nombre),
  CONSTRAINT fk_recurso_huerto FOREIGN KEY (huerto_id) REFERENCES huerto (id)
) ENGINE=InnoDB;

-- 4. Reserva por franjas (maquinaria, riego y zonas comunes)
CREATE TABLE reserva (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  recurso_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NOT NULL,
  inicio     DATETIME NOT NULL,
  fin        DATETIME NOT NULL,
  estado     ENUM('pendiente','confirmada','cancelada') NOT NULL DEFAULT 'confirmada',
  creada_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_reserva_recurso_fechas (recurso_id, inicio, fin),
  CONSTRAINT ck_reserva_orden CHECK (fin > inicio),
  CONSTRAINT fk_reserva_recurso FOREIGN KEY (recurso_id) REFERENCES recurso (id),
  CONSTRAINT fk_reserva_usuario FOREIGN KEY (usuario_id) REFERENCES usuario (id)
) ENGINE=InnoDB;

-- 5. Segunda barrera contra solapamientos (cambio CH-003):
--    una fila por cada hora reservada; la restricción UNIQUE impide duplicados.
CREATE TABLE reserva_franja (
  reserva_id INT UNSIGNED NOT NULL,
  recurso_id INT UNSIGNED NOT NULL,
  fecha      DATE NOT NULL,
  hora       TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (reserva_id, fecha, hora),
  UNIQUE KEY uq_franja (recurso_id, fecha, hora),
  CONSTRAINT fk_franja_reserva FOREIGN KEY (reserva_id) REFERENCES reserva (id) ON DELETE CASCADE,
  CONSTRAINT fk_franja_recurso FOREIGN KEY (recurso_id) REFERENCES recurso (id)
) ENGINE=InnoDB;

-- 6. Criterios del baremo, guardados como datos y configurables por huerto (RF04)
CREATE TABLE criterio_baremo (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  huerto_id INT UNSIGNED NOT NULL,
  nombre    VARCHAR(150) NOT NULL,
  puntos    SMALLINT NOT NULL,
  sensible  TINYINT(1) NOT NULL DEFAULT 0,                 -- dato sensible: solo lo ve el coordinador (RNF08)
  PRIMARY KEY (id),
  CONSTRAINT fk_criterio_huerto FOREIGN KEY (huerto_id) REFERENCES huerto (id)
) ENGINE=InnoDB;

-- 7. Solicitud de parcela con su puntuación
CREATE TABLE solicitud (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  huerto_id  INT UNSIGNED NOT NULL,
  puntuacion SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  estado     ENUM('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
  creada_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_solicitud_orden (huerto_id, estado, puntuacion),
  CONSTRAINT fk_solicitud_usuario FOREIGN KEY (usuario_id) REFERENCES usuario (id),
  CONSTRAINT fk_solicitud_huerto  FOREIGN KEY (huerto_id)  REFERENCES huerto (id)
) ENGINE=InnoDB;

-- 8. Qué criterios cumple cada solicitud
CREATE TABLE solicitud_criterio (
  solicitud_id INT UNSIGNED NOT NULL,
  criterio_id  INT UNSIGNED NOT NULL,
  cumple       TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (solicitud_id, criterio_id),
  CONSTRAINT fk_sc_solicitud FOREIGN KEY (solicitud_id) REFERENCES solicitud (id) ON DELETE CASCADE,
  CONSTRAINT fk_sc_criterio  FOREIGN KEY (criterio_id)  REFERENCES criterio_baremo (id)
) ENGINE=InnoDB;

-- 9. Concesión de una parcela (reserva de larga duración).
--    La columna calculada vale el id de la parcela solo si la concesión está vigente;
--    el índice UNIQUE sobre ella impide dos concesiones vigentes de la misma parcela (RF08b).
--    MySQL permite varios NULL en un índice único.
CREATE TABLE concesion (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  recurso_id      INT UNSIGNED NOT NULL,                   -- debe ser un recurso de tipo parcela
  usuario_id      INT UNSIGNED NOT NULL,
  solicitud_id    INT UNSIGNED NULL,
  fecha_inicio    DATE NOT NULL,
  fecha_fin       DATE NOT NULL,
  estado          ENUM('vigente','renovacion','baja') NOT NULL DEFAULT 'vigente',
  vigente_recurso INT UNSIGNED
      GENERATED ALWAYS AS (IF(estado = 'vigente', recurso_id, NULL)) STORED,
  PRIMARY KEY (id),
  UNIQUE KEY uq_concesion_vigente (vigente_recurso),
  KEY ix_concesion_periodo (recurso_id, fecha_inicio, fecha_fin),
  CONSTRAINT ck_concesion_orden CHECK (fecha_fin > fecha_inicio),
  CONSTRAINT fk_concesion_recurso   FOREIGN KEY (recurso_id)   REFERENCES recurso (id),
  CONSTRAINT fk_concesion_usuario   FOREIGN KEY (usuario_id)   REFERENCES usuario (id),
  CONSTRAINT fk_concesion_solicitud FOREIGN KEY (solicitud_id) REFERENCES solicitud (id)
) ENGINE=InnoDB;

-- 10. Histórico de adjudicaciones, bajas y cambios (trazabilidad, RNF03)
CREATE TABLE historico (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NULL,
  entidad    ENUM('reserva','concesion','solicitud','recurso') NOT NULL,
  entidad_id INT UNSIGNED NOT NULL,
  accion     VARCHAR(40) NOT NULL,
  detalle    VARCHAR(255) NULL,
  fecha      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_historico_entidad (entidad, entidad_id),
  CONSTRAINT fk_historico_usuario FOREIGN KEY (usuario_id) REFERENCES usuario (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Datos de ejemplo (ficticios) para poder probar
-- ============================================================
INSERT INTO huerto (nombre, ubicacion, meses_concesion)
VALUES ('Huerto Urbano Travalón (demo)', 'Elche', 24);

INSERT INTO recurso (huerto_id, tipo, nombre, descripcion, limite_horas_semana) VALUES
 (1, 'parcela',    'Parcela P-001', 'Microparcela de cultivo ecológico', NULL),
 (1, 'parcela',    'Parcela P-002', 'Microparcela de cultivo ecológico', NULL),
 (1, 'maquinaria', 'Motocultor 1',  'Motocultor comunitario',            4),
 (1, 'maquinaria', 'Desbrozadora 1','Desbrozadora comunitaria',          4),
 (1, 'zona',       'Pabellón',      'Sala de reuniones y talleres',      NULL),
 (1, 'riego',      'Toma de riego A','Ramal de acequia compartido',      NULL);

INSERT INTO criterio_baremo (huerto_id, nombre, puntos, sensible) VALUES
 (1, 'Vive en el barrio',                         3, 0),
 (1, 'Ha hecho el curso de agricultura ecológica', 2, 0),
 (1, 'Antigüedad como socio o socia',             2, 0),
 (1, 'Situación de desempleo',                    2, 1),
 (1, 'Diversidad funcional',                      3, 1);

-- ============================================================
-- Usuarios de prueba (datos ficticios). La contraseña de los tres está en el README.
-- ============================================================
INSERT INTO usuario (huerto_id, nombre, apellidos, email, password_hash, rol) VALUES
 (NULL, 'Vecina',      'De Prueba', 'vecino@prueba.test',      '$2y$10$6t86tMym0AmN8WkU5PzQU.VeJNTyhKlh3ed0.30Q3mhq6H8MW9ykS', 'vecino'),
 (1,    'Coordinador', 'De Prueba', 'coordinador@prueba.test', '$2y$10$6t86tMym0AmN8WkU5PzQU.VeJNTyhKlh3ed0.30Q3mhq6H8MW9ykS', 'coordinador'),
 (NULL, 'Técnica',     'De Prueba', 'tecnico@prueba.test',     '$2y$10$6t86tMym0AmN8WkU5PzQU.VeJNTyhKlh3ed0.30Q3mhq6H8MW9ykS', 'tecnico');
