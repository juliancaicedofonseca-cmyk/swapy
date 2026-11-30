-- =====================================================================
--  SWAPY · Base de datos
--  Script ordenado: cada tabla con sus llaves, índices y relaciones,
--  seguida de sus datos. Las tablas van en orden de dependencia.
-- =====================================================================

DROP DATABASE IF EXISTS swapy;
CREATE DATABASE swapy CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE swapy;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

START TRANSACTION;


-- =====================================================================
--  1. CATÁLOGOS BÁSICOS
-- =====================================================================

-- ---------------------------------------------------------------------
--  Tipos de documento
-- ---------------------------------------------------------------------
CREATE TABLE t_doc (
  id_doc int(11) NOT NULL,
  tipo_doc varchar(10) NOT NULL,
  PRIMARY KEY (id_doc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO t_doc (id_doc, tipo_doc) VALUES
(1, 'CC'),
(2, 'TI'),
(3, 'CE');


-- ---------------------------------------------------------------------
--  Recuperación de cuenta
-- ---------------------------------------------------------------------
CREATE TABLE recuperar_cuenta (
  id_recuperar_cuenta int(11) NOT NULL,
  codigo_verif int(11) NOT NULL,
  PRIMARY KEY (id_recuperar_cuenta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO recuperar_cuenta (id_recuperar_cuenta, codigo_verif) VALUES
(1, 123456),
(2, 0);


-- ---------------------------------------------------------------------
--  Categorías de productos
-- ---------------------------------------------------------------------
CREATE TABLE categorias (
  id_categoria int(11) NOT NULL,
  n_categoria varchar(45) NOT NULL,
  PRIMARY KEY (id_categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO categorias (id_categoria, n_categoria) VALUES
(1, 'Tecnología'),
(2, 'Hogar'),
(3, 'Juegos'),
(4, 'Moda'),
(5, 'Deportes'),
(6, 'Mascotas'),
(7, 'Automóvil'),
(8, 'Otros');


-- =====================================================================
--  2. PERSONAS, EMPLEADOS Y USUARIOS
-- =====================================================================

-- ---------------------------------------------------------------------
--  Persona
-- ---------------------------------------------------------------------
CREATE TABLE persona (
  fkpk_id_doc int(11) NOT NULL,
  documento bigint(20) NOT NULL,
  primer_nombre varchar(15) NOT NULL,
  segundo_nombre varchar(15) DEFAULT NULL,
  primer_apellido varchar(12) NOT NULL,
  segundo_apellido varchar(12) DEFAULT NULL,
  fk_id_recuperar_cuenta int(11) NOT NULL,
  PRIMARY KEY (fkpk_id_doc, documento),
  KEY fk_persona_recuperar (fk_id_recuperar_cuenta),
  CONSTRAINT fk_persona_recuperar FOREIGN KEY (fk_id_recuperar_cuenta) REFERENCES recuperar_cuenta (id_recuperar_cuenta),
  CONSTRAINT fk_persona_tipoDoc FOREIGN KEY (fkpk_id_doc) REFERENCES t_doc (id_doc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO persona (fkpk_id_doc, documento, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, fk_id_recuperar_cuenta) VALUES
(1, 100200300, 'Carlos', NULL, 'Empledo', NULL, 1),
(1, 999999999, 'Empleado', NULL, 'Swapy', NULL, 2),
(1, 1022987653, 'Empleado', NULL, 'Swapy', NULL, 2);


-- ---------------------------------------------------------------------
--  Empleado
-- ---------------------------------------------------------------------
CREATE TABLE empleado (
  pkfk_id_doc int(11) NOT NULL,
  id_empleado bigint(20) NOT NULL,
  correo varchar(30) NOT NULL,
  contrasena varchar(255) NOT NULL,
  PRIMARY KEY (pkfk_id_doc, id_empleado),
  CONSTRAINT fk_empleado_persona FOREIGN KEY (pkfk_id_doc, id_empleado) REFERENCES persona (fkpk_id_doc, documento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO empleado (pkfk_id_doc, id_empleado, correo, contrasena) VALUES
(1, 100200300, 'empleado@swapy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(1, 999999999, 'empleado@gmail.com', '$2b$12$cdmKLj736zu52.PB3Y4fJeq06icpiJEOREGxIk5WNvosLf6riIEBa'),
(1, 1022987653, 'rodriguezjhondavid57@gmail.com', '$2y$10$H3Y1FP.46BcAwoljBdhvFO3IkGdTeMgE6C1cwx/X1uN3tR/uvQYUK');


-- ---------------------------------------------------------------------
--  Perfil del empleado
-- ---------------------------------------------------------------------
CREATE TABLE empleado_perfil (
  fk_id_empleado bigint(20) NOT NULL,
  telefono varchar(20) DEFAULT NULL,
  ciudad varchar(60) DEFAULT NULL,
  medio_transporte varchar(40) DEFAULT NULL,
  cuenta_pago varchar(40) DEFAULT NULL,
  PRIMARY KEY (fk_id_empleado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO empleado_perfil (fk_id_empleado, telefono, ciudad, medio_transporte, cuenta_pago) VALUES
(100200300, '3001234567', 'Bogotá', 'Motocicleta', 'Nequi - 3001234567');


-- ---------------------------------------------------------------------
--  Usuario (clientes, empleados y administradores)
-- ---------------------------------------------------------------------
CREATE TABLE usuario (
  pkfk_id_doc int(11) NOT NULL,
  id_usuario int(11) NOT NULL AUTO_INCREMENT,
  username varchar(50) DEFAULT NULL,
  telefono varchar(20) DEFAULT NULL,
  correo varchar(50) NOT NULL,
  numero_documento varchar(30) DEFAULT NULL,
  contrasena varchar(255) NOT NULL,
  rol varchar(50) DEFAULT NULL,
  estado varchar(20) DEFAULT 'Activo',
  codigo_verificacion varchar(10) DEFAULT NULL,
  otp_expira datetime DEFAULT NULL,
  verificado varchar(5) DEFAULT NULL,
  premium tinyint(1) DEFAULT 0,
  nombre varchar(60) DEFAULT NULL,
  descripcion text DEFAULT NULL,
  foto varchar(255) DEFAULT NULL,
  categorias varchar(255) DEFAULT NULL,
  PRIMARY KEY (id_usuario),
  KEY fk_usuario_tdoc (pkfk_id_doc),
  CONSTRAINT fk_usuario_tdoc FOREIGN KEY (pkfk_id_doc) REFERENCES t_doc (id_doc)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO usuario (pkfk_id_doc, id_usuario, username, telefono, correo, numero_documento, contrasena, rol, estado, codigo_verificacion, otp_expira, verificado, premium, nombre, descripcion, foto, categorias) VALUES
(1, 1, NULL, NULL, 'admin@gmail.com', NULL, '$2b$12$cdmKLj736zu52.PB3Y4fJeq06icpiJEOREGxIk5WNvosLf6riIEBa', 'Administrador', 'Activo', '971021', NULL, 'NO', 0, NULL, NULL, NULL, NULL),
(1, 9, NULL, NULL, 'cliente@gmail.com', NULL, '$2b$12$cdmKLj736zu52.PB3Y4fJeq06icpiJEOREGxIk5WNvosLf6riIEBa', 'Cliente', 'Activo', '975109', NULL, 'NO', 1, NULL, NULL, NULL, NULL),
(1, 14, NULL, NULL, 'maria@gmail.com', '1028785128', '$2y$10$zJv16I6pDB1JhQt4EZjYgu3eacTXYCQGOUKtg9FOBFDpw2rgAeZQa', 'Empleado', 'Activo', NULL, NULL, 'SI', 0, NULL, NULL, NULL, NULL),
(1, 16, 'jhon', '3212332343', 'rodriguezjhondavid57@gmail.com', '1022987653', '$2y$10$uFg6szFu3wensWEUO/5Uku0DXsh8To7Z7oWrPy3XIURDUSmPQhEQS', 'Empleado', 'Activo', NULL, NULL, 'SI', 0, NULL, NULL, NULL, NULL),
(1, 17, 'maribel', '3118551530', 'mari.rodrip75@gmail.com', '4567876545', '$2y$10$BTEUd30WkdF/XmyVxoIexOlBVNMZVjJ3YWFSt4ITHnpaNfeedii/e', 'Cliente', 'Activo', NULL, NULL, 'SI', 0, NULL, NULL, NULL, NULL),
(1, 18, NULL, NULL, 'empleado@gmail.com', NULL, '$2b$12$cdmKLj736zu52.PB3Y4fJeq06icpiJEOREGxIk5WNvosLf6riIEBa', 'Empleado', 'Activo', NULL, NULL, 'SI', 0, NULL, NULL, NULL, NULL),
(1, 19, 'usuario2', '23131321131', 'usuario2@gmail.com', '32525234', '$2y$10$i/XoydwlbbpWSTrsCc3Vje9HAi22kS35Fhls.YGM3s/x/RH/D/hom', 'Cliente', 'pendiente', '640126', '2026-11-25 20:20:01', 'NO', 0, NULL, NULL, NULL, NULL),
(1, 20, 'usuario2', '23131321131', 'sergio529h@gmail.com', '32525234', '$2y$10$xc/imrijgorK9quyy7Xx2ef1JmLIQUm.BLwLs3H3bid2nhk5VSvHK', 'Cliente', 'Activo', NULL, NULL, 'SI', 0, NULL, NULL, NULL, NULL);


-- =====================================================================
--  3. PRODUCTOS
-- =====================================================================

CREATE TABLE productos (
  id_producto int(11) NOT NULL AUTO_INCREMENT,
  nombre_producto varchar(50) NOT NULL,
  valor_estimado int(11) DEFAULT NULL,
  desc_producto text DEFAULT NULL,
  imagen varchar(255) DEFAULT NULL,
  fk_id_categoria int(11) NOT NULL,
  fk_id_doc int(11) NOT NULL,
  fk_id_usuario int(11) NOT NULL,
  estado varchar(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (id_producto),
  KEY fk_productos_categoria (fk_id_categoria),
  KEY fk_productos_usuario (fk_id_usuario),
  CONSTRAINT fk_productos_categoria FOREIGN KEY (fk_id_categoria) REFERENCES categorias (id_categoria),
  CONSTRAINT fk_productos_usuario FOREIGN KEY (fk_id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO productos (id_producto, nombre_producto, valor_estimado, desc_producto, imagen, fk_id_categoria, fk_id_doc, fk_id_usuario, estado) VALUES
(4, 'Teclado Mecánico 65%', 185000, 'Switches rojos, retroiluminación LED y cable USB-C.', 'productos/teclado_mecanico.png', 1, 1, 9, 'Activo'),
(5, 'Cafetera Italiana Acero', 75000, 'Para 6 tazas, buen estado, ideal para espresso casero.', 'productos/cafetera_italiana.png', 2, 1, 9, 'Activo'),
(6, 'Control Inalámbrico PS5', 220000, 'DualSense original sin drift, incluye cable de carga.', 'productos/control_ps5.png', 3, 1, 17, 'Activo'),
(7, 'Chaqueta Rompevientos', 95000, 'Talla M, ligera, resistente al agua y al viento.', 'productos/chaqueta_rompevientos.png', 4, 1, 20, 'Activo'),
(8, 'Balón Fútbol Profesional', 85000, 'Número 5, cosido a mano, muy poco uso en sintética.', 'productos/balon_futbol.png', 5, 1, 9, 'Activo'),
(9, 'Cama Ortopédica Mascota', 65000, 'Tamaño mediano, funda removible y fácil de lavar.', 'productos/cama_mascota.png', 6, 1, 17, 'Activo'),
(10, 'Aspiradora Portátil 12V', 110000, 'Conexión a encendedor de auto, incluye boquilla estrecha.', 'productos/aspiradora_auto.png', 7, 1, 20, 'Activo'),
(11, 'Mochila Urbana Impermeable', 120000, 'Compartimento acolchado para portátil de hasta 15.6".', 'productos/mochila_urbana.png', 8, 1, 9, 'Activo');


-- =====================================================================
--  4. CHAT Y CONVERSACIONES
-- =====================================================================

-- ---------------------------------------------------------------------
--  Chats (usados por el proyecto Java)
-- ---------------------------------------------------------------------
CREATE TABLE chats (
  id_chat int(11) NOT NULL,
  fk_id_doc int(11) NOT NULL,
  fk_id_usuario int(11) NOT NULL,
  estado_chat tinytext DEFAULT NULL,
  PRIMARY KEY (id_chat),
  KEY fk_chats_usuario (fk_id_usuario),
  CONSTRAINT fk_chats_usuario FOREIGN KEY (fk_id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO chats (id_chat, fk_id_doc, fk_id_usuario, estado_chat) VALUES
(1, 1, 9, 'Activo');


-- ---------------------------------------------------------------------
--  Conversaciones del chat de la app
-- ---------------------------------------------------------------------
CREATE TABLE conversaciones (
  id_conversacion int(11) NOT NULL AUTO_INCREMENT,
  id_producto int(11) NOT NULL,
  id_iniciador int(11) NOT NULL,
  id_destinatario int(11) NOT NULL,
  ultimo_mensaje varchar(255) DEFAULT NULL,
  actualizado_en datetime NOT NULL,
  PRIMARY KEY (id_conversacion),
  UNIQUE KEY uq_conversacion_producto_usuario (id_producto, id_iniciador, id_destinatario),
  KEY idx_conversaciones_iniciador (id_iniciador),
  KEY idx_conversaciones_destinatario (id_destinatario)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO conversaciones (id_conversacion, id_producto, id_iniciador, id_destinatario, ultimo_mensaje, actualizado_en) VALUES
(1, 4, 15, 9, NULL, '2026-09-04 23:08:14'),
(2, 5, 15, 9, NULL, '2026-09-04 23:15:39'),
(3, 5, 17, 9, '¡Hola! 😄 Soy el que tiene el mapa mental que buscas. Está en buen estado y el valor de referencia es $1.000 COP. ¿Te interesa saber más o tienes alguna propuesta de intercambio?', '2026-09-06 00:38:50'),
(4, 4, 17, 9, NULL, '2026-09-06 00:50:27');


-- ---------------------------------------------------------------------
--  Mensajes de cada conversación
-- ---------------------------------------------------------------------
CREATE TABLE mensajes_chat (
  id_mensaje_chat int(11) NOT NULL AUTO_INCREMENT,
  id_conversacion int(11) NOT NULL,
  id_usuario int(11) NOT NULL DEFAULT 0,
  tipo varchar(20) NOT NULL DEFAULT 'usuario',
  contenido text NOT NULL,
  creado_en datetime NOT NULL,
  PRIMARY KEY (id_mensaje_chat),
  KEY idx_mensajes_chat_conversacion (id_conversacion),
  CONSTRAINT fk_mensajes_chat_conversacion FOREIGN KEY (id_conversacion) REFERENCES conversaciones (id_conversacion) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO mensajes_chat (id_mensaje_chat, id_conversacion, id_usuario, tipo, contenido, creado_en) VALUES
(1, 3, 17, 'usuario', 'hola busco lo que vendes', '2026-09-06 00:38:50'),
(2, 3, 0, 'ia', '¡Hola! 😄 Soy el que tiene el mapa mental que buscas. Está en buen estado y el valor de referencia es $1.000 COP. ¿Te interesa saber más o tienes alguna propuesta de intercambio?', '2026-09-06 00:38:50');


-- =====================================================================
--  5. INTERCAMBIOS Y ENTREGAS
-- =====================================================================

-- ---------------------------------------------------------------------
--  Intercambio (usado por el proyecto Java)
-- ---------------------------------------------------------------------
CREATE TABLE intercambio (
  id_intercambio int(11) NOT NULL,
  fk_id_chat int(11) NOT NULL,
  n_producto_publicado varchar(35) DEFAULT NULL,
  n_producto_ofertado varchar(35) DEFAULT NULL,
  fecha_cierre date DEFAULT NULL,
  fecha_entrega date DEFAULT NULL,
  direccion varchar(255) DEFAULT NULL,
  estado varchar(20) NOT NULL DEFAULT 'En proceso',
  fk_id_empleado bigint(20) DEFAULT NULL,
  PRIMARY KEY (id_intercambio),
  KEY fk_intercambio_chats (fk_id_chat),
  KEY idx_intercambio_empleado (fk_id_empleado),
  CONSTRAINT fk_intercambio_chats FOREIGN KEY (fk_id_chat) REFERENCES chats (id_chat) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO intercambio (id_intercambio, fk_id_chat, n_producto_publicado, n_producto_ofertado, fecha_cierre, fecha_entrega, direccion, estado, fk_id_empleado) VALUES
(1, 1, 'Estructura', 'Mapa Mental', '2026-08-30', '2026-09-01', 'Calle 100 # 15-20, Bogotá', 'En proceso', NULL),
(2, 1, 'Consola PS4', 'Bicicleta MTB', '2026-08-28', '2026-08-29', 'Carrera 7 # 45-10, Bogotá', 'En proceso', 100200300);


-- ---------------------------------------------------------------------
--  Entrega (usada por el proyecto Java)
-- ---------------------------------------------------------------------
CREATE TABLE entrega (
  id_entrega int(11) NOT NULL AUTO_INCREMENT,
  fk_id_intercambio int(11) NOT NULL,
  fk_id_empleado bigint(20) DEFAULT NULL,
  solicitante varchar(100) DEFAULT NULL,
  direccion_recogida varchar(255) NOT NULL,
  direccion_entrega varchar(255) NOT NULL,
  hora_limite time DEFAULT NULL,
  estado enum('Pendiente','Aceptada','En_ruta','Entregada','Fallida','Cancelada') NOT NULL DEFAULT 'Pendiente',
  confirmacion_origen tinyint(1) NOT NULL DEFAULT 0,
  confirmacion_destino tinyint(1) NOT NULL DEFAULT 0,
  intentos_fallidos int(11) NOT NULL DEFAULT 0,
  fecha_creacion timestamp NOT NULL DEFAULT current_timestamp(),
  fecha_actualizacion timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id_entrega),
  KEY fk_entrega_intercambio (fk_id_intercambio),
  KEY idx_entrega_empleado (fk_id_empleado),
  CONSTRAINT fk_entrega_intercambio FOREIGN KEY (fk_id_intercambio) REFERENCES intercambio (id_intercambio) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO entrega (id_entrega, fk_id_intercambio, fk_id_empleado, solicitante, direccion_recogida, direccion_entrega, hora_limite, estado, confirmacion_origen, confirmacion_destino, intentos_fallidos, fecha_creacion, fecha_actualizacion) VALUES
(1, 1, NULL, 'Cliente Prueba', 'Calle 100 # 15-20', 'Carrera 68 # 80-10', '14:30:00', 'Pendiente', 0, 0, 0, '2026-09-04 11:44:04', '2026-09-04 11:44:04'),
(2, 2, 100200300, 'Cliente Prueba', 'Carrera 7 # 45-10', 'Calle 170 # 20-12', '18:00:00', 'Aceptada', 1, 0, 0, '2026-09-04 11:44:04', '2026-09-04 11:44:04');


-- ---------------------------------------------------------------------
--  Intercambios / solicitudes de entrega (app, panel admin y Java)
-- ---------------------------------------------------------------------
CREATE TABLE intercambios (
  id_intercambio int(11) NOT NULL AUTO_INCREMENT,
  id_producto int(11) NOT NULL,
  id_solicitante int(11) NOT NULL,
  id_propietario int(11) NOT NULL,
  confirmado_solicitante tinyint(1) NOT NULL DEFAULT 0,
  confirmado_propietario tinyint(1) NOT NULL DEFAULT 0,
  direccion_recogida varchar(255) NOT NULL DEFAULT '',
  direccion varchar(255) NOT NULL,
  descripcion_lugar text NOT NULL,
  descripcion_producto text NOT NULL,
  estado varchar(30) NOT NULL DEFAULT 'pendiente',
  fk_id_empleado bigint(20) DEFAULT NULL,
  estado_entrega enum('Pendiente','Aceptada','En_ruta','Entregada','Fallida','Cancelada') DEFAULT NULL,
  hora_limite time DEFAULT NULL,
  confirmacion_origen tinyint(1) NOT NULL DEFAULT 0,
  confirmacion_destino tinyint(1) NOT NULL DEFAULT 0,
  intentos_fallidos int(11) NOT NULL DEFAULT 0,
  fecha_entrega timestamp NULL DEFAULT NULL,
  creado_en timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id_intercambio),
  KEY idx_intercambio_producto (id_producto),
  KEY idx_intercambio_solicitante (id_solicitante),
  KEY idx_intercambio_propietario (id_propietario),
  KEY idx_intercambio_empleado (fk_id_empleado)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO intercambios (id_intercambio, id_producto, id_solicitante, id_propietario, confirmado_solicitante, confirmado_propietario, direccion_recogida, direccion, descripcion_lugar, descripcion_producto, estado, fk_id_empleado, estado_entrega, hora_limite, confirmacion_origen, confirmacion_destino, intentos_fallidos, fecha_entrega, creado_en) VALUES
(1, 5, 17, 9, 1, 0, '', 'carrera 5 23-12', 'estacion de transmileno el dorado', 'audifonos inalambricos de alta definicion', 'pendiente', NULL, 'Pendiente', NULL, 0, 0, 0, NULL, '2026-09-06 00:39:49'),
(2, 4, 17, 9, 1, 0, '', 'avenida 46 con caracas', 'cerca de la estacion del portal sur', 'estructura fisica de un mapa conceptual avanzado', 'aceptado', NULL, 'Pendiente', NULL, 0, 0, 0, NULL, '2026-09-06 00:51:53'),
(3, 6, 17, 17, 1, 0, 'calle 1', 'calle 2', 'apa', 'abc', 'pendiente', 1022987653, 'En_ruta', NULL, 1, 0, 1, NULL, '2026-09-15 19:18:37');


-- =====================================================================
--  6. PREMIUM
-- =====================================================================

-- ---------------------------------------------------------------------
--  Pagos de Premium
-- ---------------------------------------------------------------------
CREATE TABLE pago_premium (
  id_pago int(11) NOT NULL AUTO_INCREMENT,
  id_usuario int(11) NOT NULL,
  referencia varchar(100) NOT NULL,
  plan varchar(50) NOT NULL DEFAULT 'basico',
  monto decimal(12,2) NOT NULL,
  estado enum('pendiente','exitoso','fallido') NOT NULL DEFAULT 'pendiente',
  creado_en timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id_pago),
  UNIQUE KEY uq_pago_referencia (referencia),
  KEY idx_pago_usuario (id_usuario),
  CONSTRAINT fk_pago_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO pago_premium (id_pago, id_usuario, referencia, plan, monto, estado, creado_en) VALUES
(1, 9, 'SIM-53C9A8682376', '3 meses', 130000.00, 'exitoso', '2026-11-25 20:25:11');


-- ---------------------------------------------------------------------
--  Suscripción Premium de cada usuario
-- ---------------------------------------------------------------------
CREATE TABLE usuario_premium (
  id_premium int(11) NOT NULL AUTO_INCREMENT,
  id_usuario int(11) NOT NULL,
  fecha_inicio timestamp NOT NULL DEFAULT current_timestamp(),
  fecha_fin timestamp NULL DEFAULT NULL,
  plan varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'basico',
  estado enum('activo','cancelado','vencido') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'activo',
  PRIMARY KEY (id_premium),
  UNIQUE KEY id_usuario (id_usuario),
  CONSTRAINT fk_usuario_premium_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO usuario_premium (id_premium, id_usuario, fecha_inicio, fecha_fin, plan, estado) VALUES
(1, 9, '2026-11-26 01:01:26', '2027-03-26 01:01:26', '3 meses', 'activo');


-- =====================================================================
--  7. SOPORTE: PREGUNTAS Y DENUNCIAS
-- =====================================================================

-- ---------------------------------------------------------------------
--  Preguntas de usuarios
-- ---------------------------------------------------------------------
CREATE TABLE usuario_preguntas (
  id_pregunta int(11) NOT NULL AUTO_INCREMENT,
  id_usuario int(11) NOT NULL,
  pregunta longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  respuesta longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  estado enum('pendiente','respondida','cerrada') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  fecha_creacion timestamp NOT NULL DEFAULT current_timestamp(),
  fecha_respuesta timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id_pregunta),
  KEY idx_usuario_preguntas_usuario (id_usuario),
  CONSTRAINT fk_usuario_preguntas_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
--  Denuncias de usuarios
-- ---------------------------------------------------------------------
CREATE TABLE usuario_denuncias (
  id_denuncia int(11) NOT NULL AUTO_INCREMENT,
  id_usuario_denunciante int(11) NOT NULL,
  id_usuario_denunciado int(11) DEFAULT NULL,
  tipo_denuncia varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  descripcion longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  respuesta longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  estado enum('pendiente','en_revision','resuelta','rechazada') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  fecha_creacion timestamp NOT NULL DEFAULT current_timestamp(),
  fecha_respuesta timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id_denuncia),
  KEY idx_usuario_denuncias_denunciante (id_usuario_denunciante),
  KEY idx_usuario_denuncias_denunciado (id_usuario_denunciado),
  CONSTRAINT fk_usuario_denuncias_denunciado FOREIGN KEY (id_usuario_denunciado) REFERENCES usuario (id_usuario) ON DELETE SET NULL,
  CONSTRAINT fk_usuario_denuncias_denunciante FOREIGN KEY (id_usuario_denunciante) REFERENCES usuario (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


COMMIT;
