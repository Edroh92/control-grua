-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-07-2026 a las 04:01:32
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `control_grua`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id_area` int(11) NOT NULL,
  `nombre_area` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `areas`
--

INSERT INTO `areas` (`id_area`, `nombre_area`) VALUES
(4, 'Abastecimiento'),
(3, 'Bodega de Papeles'),
(1, 'Bodega Productos en Proceso'),
(2, 'Bodega Productos Terminados'),
(5, 'Standby');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `checklists`
--

CREATE TABLE `checklists` (
  `id_checklist` int(11) NOT NULL,
  `id_grua` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_turno` int(11) NOT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `horometro_inicial` decimal(10,1) NOT NULL,
  `estado_final` enum('Operativa','Con observación','Fuera de servicio') DEFAULT 'Operativa',
  `observacion_general` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `checklists`
--

INSERT INTO `checklists` (`id_checklist`, `id_grua`, `id_usuario`, `id_turno`, `fecha_hora`, `horometro_inicial`, `estado_final`, `observacion_general`) VALUES
(1, 1, 1, 1, '2026-07-11 22:44:16', 130.5, 'Operativa', 'Prueba de registro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_checklist`
--

CREATE TABLE `detalle_checklist` (
  `id_detalle` int(11) NOT NULL,
  `id_checklist` int(11) NOT NULL,
  `id_item` int(11) NOT NULL,
  `respuesta` enum('Conforme','No conforme','No aplica') NOT NULL,
  `observacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_checklist`
--

INSERT INTO `detalle_checklist` (`id_detalle`, `id_checklist`, `id_item`, `respuesta`, `observacion`) VALUES
(1, 1, 1, 'Conforme', ''),
(2, 1, 2, 'Conforme', ''),
(3, 1, 3, 'Conforme', ''),
(4, 1, 4, 'Conforme', ''),
(5, 1, 5, 'Conforme', ''),
(6, 1, 6, 'Conforme', ''),
(7, 1, 7, 'Conforme', ''),
(8, 1, 8, 'Conforme', ''),
(9, 1, 9, 'Conforme', ''),
(10, 1, 10, 'Conforme', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_grua`
--

CREATE TABLE `estados_grua` (
  `id_estado` int(11) NOT NULL,
  `nombre_estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estados_grua`
--

INSERT INTO `estados_grua` (`id_estado`, `nombre_estado`) VALUES
(2, 'Con observación'),
(4, 'En mantención'),
(3, 'Fuera de servicio'),
(1, 'Operativa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fallas`
--

CREATE TABLE `fallas` (
  `id_falla` int(11) NOT NULL,
  `id_grua` int(11) NOT NULL,
  `id_usuario_reporta` int(11) NOT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `tipo_evento` enum('Falla mecánica','Daño','Evento de seguridad','Otro') NOT NULL,
  `prioridad` enum('Baja','Media','Alta','Crítica') NOT NULL,
  `descripcion` text NOT NULL,
  `estado_falla` enum('Abierta','En revisión','Cerrada') DEFAULT 'Abierta'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `fallas`
--

INSERT INTO `fallas` (`id_falla`, `id_grua`, `id_usuario_reporta`, `fecha_hora`, `tipo_evento`, `prioridad`, `descripcion`, `estado_falla`) VALUES
(1, 4, 1, '2026-07-11 22:56:23', 'Falla mecánica', 'Alta', 'La grúa presenta fuga de aceite en el lateral de la horquilla.', 'Abierta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gruas`
--

CREATE TABLE `gruas` (
  `id_grua` int(11) NOT NULL,
  `numero_interno` varchar(20) NOT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `id_tipo` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `id_estado` int(11) NOT NULL,
  `horometro_actual` decimal(10,1) DEFAULT 0.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `gruas`
--

INSERT INTO `gruas` (`id_grua`, `numero_interno`, `modelo`, `id_tipo`, `id_area`, `id_estado`, `horometro_actual`) VALUES
(1, '19295', 'H20T Doble paletera', 2, 1, 1, 130.5),
(2, '19296', 'H20T Doble paletera', 2, 1, 1, 98.0),
(3, '19300', 'H20T Horquilla simple', 1, 2, 1, 140.2),
(4, '19302', 'H20T Horquilla simple', 1, 2, 2, 156.7),
(5, '19339', 'H50/600T Mordaza', 3, 3, 1, 220.1),
(6, '11175', 'H20T Horquilla simple', 1, 4, 1, 80.5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_accesos`
--

CREATE TABLE `historial_accesos` (
  `id_acceso` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `resultado` enum('Exitoso','Fallido') NOT NULL,
  `ip_origen` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial_accesos`
--

INSERT INTO `historial_accesos` (`id_acceso`, `id_usuario`, `fecha_hora`, `resultado`, `ip_origen`) VALUES
(1, 1, '2026-07-11 22:37:26', 'Exitoso', '::1'),
(2, 2, '2026-07-11 22:38:01', 'Exitoso', '::1'),
(3, 1, '2026-07-11 22:42:53', 'Exitoso', '::1'),
(4, 2, '2026-07-11 22:59:45', 'Exitoso', '::1'),
(5, 1, '2026-07-11 23:29:21', 'Exitoso', '::1'),
(6, 1, '2026-07-11 23:35:03', 'Exitoso', '::1'),
(7, 2, '2026-07-11 23:37:12', 'Exitoso', '::1'),
(8, 1, '2026-07-11 23:41:58', 'Exitoso', '::1'),
(9, 2, '2026-07-11 23:44:17', 'Exitoso', '::1'),
(10, 1, '2026-07-12 21:51:36', 'Exitoso', '::1'),
(11, 2, '2026-07-12 21:52:04', 'Exitoso', '::1'),
(12, 2, '2026-07-12 21:57:34', 'Exitoso', '::1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `items_checklist`
--

CREATE TABLE `items_checklist` (
  `id_item` int(11) NOT NULL,
  `seccion` varchar(100) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `items_checklist`
--

INSERT INTO `items_checklist` (`id_item`, `seccion`, `descripcion`, `activo`) VALUES
(1, 'Inspección visual', 'Nivel de aceite correcto', 1),
(2, 'Inspección visual', 'Nivel de refrigerante correcto', 1),
(3, 'Inspección visual', 'Sin fugas visibles', 1),
(4, 'Inspección visual', 'Neumáticos en buen estado', 1),
(5, 'Revisión operacional', 'Luces operativas', 1),
(6, 'Revisión operacional', 'Bocina operativa', 1),
(7, 'Revisión operacional', 'Alarma de retroceso operativa', 1),
(8, 'Revisión operacional', 'Frenos operativos', 1),
(9, 'Seguridad', 'Cinturón de seguridad operativo', 1),
(10, 'Seguridad', 'Extintor disponible', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenciones`
--

CREATE TABLE `mantenciones` (
  `id_mantencion` int(11) NOT NULL,
  `id_grua` int(11) NOT NULL,
  `id_falla` int(11) DEFAULT NULL,
  `fecha_ingreso` datetime DEFAULT current_timestamp(),
  `tipo_mantencion` enum('Preventiva','Correctiva') NOT NULL,
  `trabajo_realizado` text DEFAULT NULL,
  `responsable` varchar(100) DEFAULT NULL,
  `fecha_cierre` datetime DEFAULT NULL,
  `estado` enum('Abierta','Cerrada') DEFAULT 'Abierta'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mantenciones`
--

INSERT INTO `mantenciones` (`id_mantencion`, `id_grua`, `id_falla`, `fecha_ingreso`, `tipo_mantencion`, `trabajo_realizado`, `responsable`, `fecha_cierre`, `estado`) VALUES
(1, 4, 1, '2026-07-11 23:01:52', 'Correctiva', 'Se revisa fuga de aceite en lateral de horquilla y se informa seguimiento técnico.', 'Técnico Linde', NULL, 'Abierta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`, `descripcion`) VALUES
(1, 'Operador', 'Usuario que registra checklist y reporta fallas'),
(2, 'Supervisor', 'Usuario que revisa registros, mantenciones y reportes');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_grua`
--

CREATE TABLE `tipos_grua` (
  `id_tipo` int(11) NOT NULL,
  `nombre_tipo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_grua`
--

INSERT INTO `tipos_grua` (`id_tipo`, `nombre_tipo`) VALUES
(2, 'Doble paletera'),
(1, 'Horquilla simple'),
(3, 'Mordaza'),
(4, 'Mordaza contenedores'),
(5, 'Tenaza');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id_turno` int(11) NOT NULL,
  `nombre_turno` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `turnos`
--

INSERT INTO `turnos` (`id_turno`, `nombre_turno`) VALUES
(1, 'A'),
(2, 'B'),
(3, 'C');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `usuario`, `correo`, `password_hash`, `estado`) VALUES
(1, 1, 'Operador Prueba', 'operador', 'operador@controlgrua.cl', '$2y$10$9qVyMgRTYAOFNk63p.J.We.nKVMZpbha19j6OIGTh1c3nT/oJhETe', 'Activo'),
(2, 2, 'Supervisor Prueba', 'supervisor', 'supervisor@controlgrua.cl', '$2y$10$ZBygVb8NSShQUEHycksfFumWgMqvMRA1nlqXX6s/xLOUdz1MM9uC2', 'Activo'),
(3, 1, 'Operador Turno A', 'operador_a', 'operador_a@controlgrua.cl', '$2y$10$mvrGuYFsPfmCeVroU9lhvevxW3zZEsq8mVtpsw3CLHEb63XwT52q.', 'Activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id_area`),
  ADD UNIQUE KEY `nombre_area` (`nombre_area`);

--
-- Indices de la tabla `checklists`
--
ALTER TABLE `checklists`
  ADD PRIMARY KEY (`id_checklist`),
  ADD KEY `id_grua` (`id_grua`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_turno` (`id_turno`);

--
-- Indices de la tabla `detalle_checklist`
--
ALTER TABLE `detalle_checklist`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_checklist` (`id_checklist`),
  ADD KEY `id_item` (`id_item`);

--
-- Indices de la tabla `estados_grua`
--
ALTER TABLE `estados_grua`
  ADD PRIMARY KEY (`id_estado`),
  ADD UNIQUE KEY `nombre_estado` (`nombre_estado`);

--
-- Indices de la tabla `fallas`
--
ALTER TABLE `fallas`
  ADD PRIMARY KEY (`id_falla`),
  ADD KEY `id_grua` (`id_grua`),
  ADD KEY `id_usuario_reporta` (`id_usuario_reporta`);

--
-- Indices de la tabla `gruas`
--
ALTER TABLE `gruas`
  ADD PRIMARY KEY (`id_grua`),
  ADD UNIQUE KEY `numero_interno` (`numero_interno`),
  ADD KEY `id_tipo` (`id_tipo`),
  ADD KEY `id_area` (`id_area`),
  ADD KEY `id_estado` (`id_estado`);

--
-- Indices de la tabla `historial_accesos`
--
ALTER TABLE `historial_accesos`
  ADD PRIMARY KEY (`id_acceso`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `items_checklist`
--
ALTER TABLE `items_checklist`
  ADD PRIMARY KEY (`id_item`);

--
-- Indices de la tabla `mantenciones`
--
ALTER TABLE `mantenciones`
  ADD PRIMARY KEY (`id_mantencion`),
  ADD KEY `id_grua` (`id_grua`),
  ADD KEY `id_falla` (`id_falla`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `tipos_grua`
--
ALTER TABLE `tipos_grua`
  ADD PRIMARY KEY (`id_tipo`),
  ADD UNIQUE KEY `nombre_tipo` (`nombre_tipo`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id_turno`),
  ADD UNIQUE KEY `nombre_turno` (`nombre_turno`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `areas`
--
ALTER TABLE `areas`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `checklists`
--
ALTER TABLE `checklists`
  MODIFY `id_checklist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle_checklist`
--
ALTER TABLE `detalle_checklist`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `estados_grua`
--
ALTER TABLE `estados_grua`
  MODIFY `id_estado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `fallas`
--
ALTER TABLE `fallas`
  MODIFY `id_falla` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `gruas`
--
ALTER TABLE `gruas`
  MODIFY `id_grua` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `historial_accesos`
--
ALTER TABLE `historial_accesos`
  MODIFY `id_acceso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `items_checklist`
--
ALTER TABLE `items_checklist`
  MODIFY `id_item` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `mantenciones`
--
ALTER TABLE `mantenciones`
  MODIFY `id_mantencion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipos_grua`
--
ALTER TABLE `tipos_grua`
  MODIFY `id_tipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id_turno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `checklists`
--
ALTER TABLE `checklists`
  ADD CONSTRAINT `checklists_ibfk_1` FOREIGN KEY (`id_grua`) REFERENCES `gruas` (`id_grua`),
  ADD CONSTRAINT `checklists_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `checklists_ibfk_3` FOREIGN KEY (`id_turno`) REFERENCES `turnos` (`id_turno`);

--
-- Filtros para la tabla `detalle_checklist`
--
ALTER TABLE `detalle_checklist`
  ADD CONSTRAINT `detalle_checklist_ibfk_1` FOREIGN KEY (`id_checklist`) REFERENCES `checklists` (`id_checklist`),
  ADD CONSTRAINT `detalle_checklist_ibfk_2` FOREIGN KEY (`id_item`) REFERENCES `items_checklist` (`id_item`);

--
-- Filtros para la tabla `fallas`
--
ALTER TABLE `fallas`
  ADD CONSTRAINT `fallas_ibfk_1` FOREIGN KEY (`id_grua`) REFERENCES `gruas` (`id_grua`),
  ADD CONSTRAINT `fallas_ibfk_2` FOREIGN KEY (`id_usuario_reporta`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `gruas`
--
ALTER TABLE `gruas`
  ADD CONSTRAINT `gruas_ibfk_1` FOREIGN KEY (`id_tipo`) REFERENCES `tipos_grua` (`id_tipo`),
  ADD CONSTRAINT `gruas_ibfk_2` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `gruas_ibfk_3` FOREIGN KEY (`id_estado`) REFERENCES `estados_grua` (`id_estado`);

--
-- Filtros para la tabla `historial_accesos`
--
ALTER TABLE `historial_accesos`
  ADD CONSTRAINT `historial_accesos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `mantenciones`
--
ALTER TABLE `mantenciones`
  ADD CONSTRAINT `mantenciones_ibfk_1` FOREIGN KEY (`id_grua`) REFERENCES `gruas` (`id_grua`),
  ADD CONSTRAINT `mantenciones_ibfk_2` FOREIGN KEY (`id_falla`) REFERENCES `fallas` (`id_falla`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
