-- =========================================================
--  Base de datos: Clínica Veterinaria San Roque
--  Tabla de pacientes + 20 registros de ejemplo
-- =========================================================

CREATE DATABASE IF NOT EXISTS veterinaria_san_roque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE veterinaria_san_roque;

DROP TABLE IF EXISTS pacientes;

CREATE TABLE pacientes (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    nombre_mascota      VARCHAR(100) NOT NULL,
    especie             VARCHAR(50)  NOT NULL,
    raza                VARCHAR(100) NOT NULL,
    peso                DECIMAL(5,2) NOT NULL,
    nombre_propietario  VARCHAR(150) NOT NULL,
    dni_propietario     VARCHAR(20)  NOT NULL,
    observaciones       TEXT NULL,
    fecha_registro      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
--  20 pacientes de ejemplo
-- ---------------------------------------------------------
INSERT INTO pacientes
    (nombre_mascota, especie, raza, peso, nombre_propietario, dni_propietario, observaciones, fecha_registro)
VALUES
    ('Firulais',  'Canino', 'Labrador Retriever',   28.50, 'María Fernanda López',     '0801-1990-01234', 'Alergia leve a pollo.',                 '2026-01-12 09:15:00'),
    ('Michi',     'Felino', 'Siamés',                4.20, 'Carlos Alberto Reyes',     '0801-1988-05421', 'Ninguna observación relevante.',        '2026-01-15 11:40:00'),
    ('Rocky',     'Canino', 'Pastor Alemán',        32.00, 'Ana Lucía Martínez',       '0801-1995-03456', 'Displasia de cadera en control.',       '2026-01-20 14:05:00'),
    ('Luna',      'Felino', 'Común Europeo',         3.80, 'Jorge Iván Cáceres',       '0801-1992-08871', 'Esterilizada, sin novedades.',          '2026-01-25 10:30:00'),
    ('Toby',      'Canino', 'Beagle',               11.30, 'Daniela Sofía Rodríguez',  '0801-1999-04412', 'Vacunas al día.',                       '2026-02-02 08:50:00'),
    ('Kiwi',      'Ave',    'Perico Australiano',    0.09, 'Ricardo Andrés Flores',    '0801-1985-09934', 'Pico ligeramente desgastado.',          '2026-02-05 15:20:00'),
    ('Nala',      'Felino', 'Persa',                 4.60, 'Gabriela Patricia Suazo',  '0801-1993-02214', 'Predisposición a bolas de pelo.',       '2026-02-08 09:00:00'),
    ('Max',       'Canino', 'Golden Retriever',     30.10, 'Fernando José Mejía',      '0801-1987-06678', 'Alergia a proteína de res.',            '2026-02-11 13:45:00'),
    ('Coco',      'Ave',    'Loro Amazona',          0.42, 'Silvia Alejandra Paz',     '0801-1996-07789', 'Requiere corte de plumas.',              '2026-02-14 10:10:00'),
    ('Simba',     'Felino', 'Maine Coon',            6.90, 'Óscar Mauricio Zelaya',    '0801-1991-01123', 'En seguimiento por sobrepeso.',         '2026-02-18 16:00:00'),
    ('Manchas',   'Canino', 'Dálmata',              22.40, 'Karla Vanessa Ordóñez',    '0801-1994-05589', 'Sordera parcial de nacimiento.',        '2026-02-22 09:35:00'),
    ('Pelusa',    'Conejo', 'Angora',                1.80, 'Iván Eduardo Cruz',        '0801-1998-08890', 'Corte de uñas mensual requerido.',      '2026-02-25 11:15:00'),
    ('Zeus',      'Canino', 'Rottweiler',           40.00, 'Melissa Andrea Bonilla',   '0801-1989-02245', 'Sin alergias conocidas.',                '2026-03-01 08:20:00'),
    ('Milo',      'Felino', 'Bengalí',               5.10, 'Diego Armando Turcios',    '0801-1997-09901', 'Muy activo, revisar articulaciones.',    '2026-03-04 14:50:00'),
    ('Princesa',  'Canino', 'Poodle Toy',            3.20, 'Rosa Isela Aguilar',       '0801-1986-03367', 'Limpieza dental programada.',            '2026-03-07 10:05:00'),
    ('Tommy',     'Conejo', 'Holland Lop',           1.50, 'Wilfredo Antonio Núñez',   '0801-1990-06712', 'Dieta baja en calcio.',                  '2026-03-10 09:40:00'),
    ('Perla',     'Felino', 'Angora',                3.90, 'Cindy Marisol Padilla',    '0801-1992-04478', 'Revisión oftalmológica reciente.',       '2026-03-13 13:10:00'),
    ('Thor',      'Canino', 'Bóxer',                26.70, 'Alexander Josué Vásquez',  '0801-1984-01156', 'Cardiopatía leve en monitoreo.',         '2026-03-16 15:30:00'),
    ('Chiquita',  'Ave',    'Canario',               0.03, 'Yesenia Marlene López',    '0801-1995-07723', 'Cambio de plumaje estacional.',          '2026-03-19 08:55:00'),
    ('Bruno',     'Canino', 'Bulldog Francés',      12.80, 'Héctor Manuel Sosa',       '0801-1993-05534', 'Problemas respiratorios leves.',         '2026-03-22 12:25:00');
