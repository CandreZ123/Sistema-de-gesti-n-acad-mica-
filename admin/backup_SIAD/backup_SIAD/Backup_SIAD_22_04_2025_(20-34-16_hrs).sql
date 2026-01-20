SET FOREIGN_KEY_CHECKS=0;

CREATE DATABASE IF NOT EXISTS `siad`;

USE `siad`;

DROP TABLE IF EXISTS `asignaciones`;
CREATE TABLE `asignaciones` (
  `idAsignacion` int(11) NOT NULL AUTO_INCREMENT,
  `Descripcion` varchar(255) NOT NULL,
  `idDocente` int(11) NOT NULL,
  `idAsignatura` int(11) NOT NULL,
  `idGrupo` int(11) NOT NULL,
  `idTurno` int(11) NOT NULL,
  `idHorario` int(11) NOT NULL,
  `Estado` enum('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  `NumeroAsignacion` int(11) NOT NULL,
  PRIMARY KEY (`idAsignacion`),
  KEY `idDocente` (`idDocente`),
  KEY `idAsignatura` (`idAsignatura`),
  KEY `idGrupo` (`idGrupo`),
  KEY `idTurno` (`idTurno`),
  KEY `idHorario` (`idHorario`),
  CONSTRAINT `asignaciones_ibfk_1` FOREIGN KEY (`idDocente`) REFERENCES `docentes` (`idDocente`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `asignaciones_ibfk_2` FOREIGN KEY (`idAsignatura`) REFERENCES `asignaturas` (`idAsignatura`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `asignaciones_ibfk_3` FOREIGN KEY (`idGrupo`) REFERENCES `grupos` (`idGrupo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `asignaciones_ibfk_4` FOREIGN KEY (`idTurno`) REFERENCES `turnos` (`idTurno`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `asignaciones_ibfk_5` FOREIGN KEY (`idHorario`) REFERENCES `horarios` (`idHorario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `asignaciones` VALUES('9','Sistemas ','25','13','6','1','4','Activo','6');


DROP TABLE IF EXISTS `asignaturas`;
CREATE TABLE `asignaturas` (
  `idAsignatura` int(11) NOT NULL AUTO_INCREMENT,
  `NombreAsignatura` varchar(255) NOT NULL,
  `IdCarrera` int(11) DEFAULT NULL,
  `IdGrupo` int(11) DEFAULT NULL,
  `IdCuatrimestre` int(11) DEFAULT NULL,
  `IdYear` int(11) DEFAULT NULL,
  PRIMARY KEY (`idAsignatura`),
  KEY `IdCarrera` (`IdCarrera`),
  KEY `IdGrupo` (`IdGrupo`),
  KEY `IdCuatrimestre` (`IdCuatrimestre`),
  CONSTRAINT `asignaturas_ibfk_1` FOREIGN KEY (`IdCarrera`) REFERENCES `carreras` (`idCarrera`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `asignaturas_ibfk_2` FOREIGN KEY (`IdGrupo`) REFERENCES `grupos` (`idGrupo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `asignaturas_ibfk_3` FOREIGN KEY (`IdCuatrimestre`) REFERENCES `cuatrimestres` (`idCuatrimestre`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `asignaturas` VALUES('13','Base de datos ','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('15','Español','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('16','Matemáticas','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('17','Religión ','4','6','5',NULL);


DROP TABLE IF EXISTS `carreras`;
CREATE TABLE `carreras` (
  `idCarrera` int(11) NOT NULL AUTO_INCREMENT,
  `NombreCarrera` varchar(50) NOT NULL,
  PRIMARY KEY (`idCarrera`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `carreras` VALUES('4','Sistemas ');
INSERT INTO `carreras` VALUES('5','Humanidades');


DROP TABLE IF EXISTS `cuatrimestres`;
CREATE TABLE `cuatrimestres` (
  `idCuatrimestre` int(11) NOT NULL AUTO_INCREMENT,
  `NombreCuatrimestre` varchar(50) NOT NULL,
  PRIMARY KEY (`idCuatrimestre`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `cuatrimestres` VALUES('5','Sexto');


DROP TABLE IF EXISTS `docentes`;
CREATE TABLE `docentes` (
  `idDocente` int(11) NOT NULL,
  `NombresDocente` varchar(50) NOT NULL,
  `ApellidosDocente` varchar(50) NOT NULL,
  `CedulaDocente` varchar(16) NOT NULL,
  `CorreoDocente` varchar(50) NOT NULL,
  `CelularDocente` varchar(8) NOT NULL,
  `TelefonoDocente` varchar(8) NOT NULL,
  `DireccionDocente` varchar(250) NOT NULL,
  `Estado` int(1) NOT NULL,
  `Foto` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idDocente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `docentes` VALUES('25','Andrés Camilo','Duran','12222222','andres@gmail.com','12233333','32247027','Bucaramanga','1','images/fotos_perfil/WhatsApp Image 2025-02-08 at 2.19.53 PM.jpeg');


DROP TABLE IF EXISTS `entrega_tareas`;
CREATE TABLE `entrega_tareas` (
  `idEntregaTareas` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) DEFAULT NULL,
  `tarea_id` int(11) DEFAULT NULL,
  `fecha_entrega` datetime DEFAULT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `CodigoTareaDocente` int(11) NOT NULL,
  `Descripcion` text NOT NULL,
  `CodigoEnvioTarea` int(11) NOT NULL,
  `idAsignatura` int(11) NOT NULL,
  `idEstudiante` int(11) DEFAULT NULL,
  PRIMARY KEY (`idEntregaTareas`),
  KEY `fk_entrega_estudiante` (`idEstudiante`),
  CONSTRAINT `fk_entrega_estudiante` FOREIGN KEY (`idEstudiante`) REFERENCES `estudiantes` (`idEstudiante`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `entrega_tareas` VALUES('4',NULL,NULL,'2025-03-25 00:00:00','Camilo Andres Carreno Duran Comandos LINUX.pdf','25','Entrega','419152','13','24');
INSERT INTO `entrega_tareas` VALUES('9',NULL,NULL,'2025-03-26 00:00:00','Camilo Andres Carreno Duran Servidor DNS.pdf','25','Entregado','644358','13','24');


DROP TABLE IF EXISTS `estudiantes`;
CREATE TABLE `estudiantes` (
  `idEstudiante` int(11) NOT NULL AUTO_INCREMENT,
  `CarnetEstudiante` varchar(10) NOT NULL,
  `NombresEstudiante` varchar(50) NOT NULL,
  `ApellidosEstudiante` varchar(50) NOT NULL,
  `CedulaEstudiante` varchar(16) NOT NULL,
  `CorreoEstudiante` varchar(50) NOT NULL,
  `CelularEstudiante` varchar(8) NOT NULL,
  `TelefonoEstudiante` varchar(8) NOT NULL,
  `DireccionEstudiante` varchar(250) NOT NULL,
  `Estado` int(1) NOT NULL,
  `IdGrupo` int(11) DEFAULT NULL,
  `Foto` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idEstudiante`),
  KEY `IdGrupo` (`IdGrupo`),
  CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`IdGrupo`) REFERENCES `grupos` (`idGrupo`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `estudiantes` VALUES('24','12','Camilo Andés','Carreño','12222222','camiloandres@gmail.com','12233333','32247027','Real de minas','1','6','images/fotos_perfil/WhatsApp Image 2025-02-08 at 2.19.53 PM.jpeg');


DROP TABLE IF EXISTS `evaluaciones`;
CREATE TABLE `evaluaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `observaciones` text NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `unidad` varchar(50) NOT NULL,
  `tarea` varchar(50) NOT NULL,
  `puntaje` decimal(5,2) NOT NULL,
  `idDocente` int(11) NOT NULL,
  `FechaEvaluacion` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `asignatura_id` (`asignatura_id`),
  CONSTRAINT `evaluaciones_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`idEstudiante`) ON DELETE CASCADE,
  CONSTRAINT `evaluaciones_ibfk_2` FOREIGN KEY (`asignatura_id`) REFERENCES `asignaturas` (`idAsignatura`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `evaluaciones` VALUES('6','Muy bien!','24','13','Unidad I','1','4.00','25','2025-03-18');


DROP TABLE IF EXISTS `grupos`;
CREATE TABLE `grupos` (
  `idGrupo` int(11) NOT NULL AUTO_INCREMENT,
  `NumeroGrupo` varchar(50) NOT NULL,
  `NombreGrupo` varchar(50) NOT NULL,
  PRIMARY KEY (`idGrupo`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `grupos` VALUES('6','6','Sexto-2');


DROP TABLE IF EXISTS `horarios`;
CREATE TABLE `horarios` (
  `idHorario` int(11) NOT NULL AUTO_INCREMENT,
  `NombreHorario` varchar(50) NOT NULL,
  PRIMARY KEY (`idHorario`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `horarios` VALUES('4','9');


DROP TABLE IF EXISTS `inscripciones_asignaturas`;
CREATE TABLE `inscripciones_asignaturas` (
  `idInscripcion` int(11) NOT NULL AUTO_INCREMENT,
  `idEstudiante` int(11) NOT NULL,
  `idAsignatura` int(11) NOT NULL,
  `idCarrera` int(11) NOT NULL,
  `fechaInscripcion` date NOT NULL DEFAULT curdate(),
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`idInscripcion`),
  KEY `idEstudiante` (`idEstudiante`),
  KEY `idAsignatura` (`idAsignatura`),
  KEY `idCarrera` (`idCarrera`),
  CONSTRAINT `inscripciones_asignaturas_ibfk_1` FOREIGN KEY (`idEstudiante`) REFERENCES `estudiantes` (`idEstudiante`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inscripciones_asignaturas_ibfk_2` FOREIGN KEY (`idAsignatura`) REFERENCES `asignaturas` (`idAsignatura`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inscripciones_asignaturas_ibfk_3` FOREIGN KEY (`idCarrera`) REFERENCES `carreras` (`idCarrera`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `inscripciones_asignaturas` VALUES('26','24','13','4','2025-03-08','wwww');


DROP TABLE IF EXISTS `material_didactico`;
CREATE TABLE `material_didactico` (
  `Descripcion` varchar(255) NOT NULL,
  `Archivo` varchar(255) NOT NULL,
  `CodigoMaterial` int(11) NOT NULL,
  `Fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `idNumeroAsignacion` int(11) NOT NULL,
  `idDocente` int(11) NOT NULL,
  PRIMARY KEY (`CodigoMaterial`),
  KEY `idDocente` (`idDocente`),
  KEY `idNumeroAsignacion` (`idNumeroAsignacion`),
  CONSTRAINT `material_didactico_ibfk_1` FOREIGN KEY (`idDocente`) REFERENCES `docentes` (`idDocente`) ON DELETE CASCADE,
  CONSTRAINT `material_didactico_ibfk_2` FOREIGN KEY (`idNumeroAsignacion`) REFERENCES `numero_asignacion` (`idNumeroAsignacion`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `material_didactico` VALUES('Estudiar','1742874301_Comprobante de pago proyecto grado.pdf','12','2025-03-25 00:00:00','6','25');
INSERT INTO `material_didactico` VALUES('Leer','1742590237_Pago proyecto grado.pdf','13','2025-03-21 00:00:00','6','25');


DROP TABLE IF EXISTS `niveles`;
CREATE TABLE `niveles` (
  `idNivel` int(11) NOT NULL AUTO_INCREMENT,
  `NombreNivel` varchar(50) NOT NULL,
  PRIMARY KEY (`idNivel`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `niveles` VALUES('1','administrador');
INSERT INTO `niveles` VALUES('2','docentes');
INSERT INTO `niveles` VALUES('3','estudiantes');


DROP TABLE IF EXISTS `numero_asignacion`;
CREATE TABLE `numero_asignacion` (
  `idNumeroAsignacion` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_asignacion` varchar(255) NOT NULL,
  PRIMARY KEY (`idNumeroAsignacion`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `numero_asignacion` VALUES('6','Material');


DROP TABLE IF EXISTS `numeros_asignaciones`;
CREATE TABLE `numeros_asignaciones` (
  `idNumeroAsignacion` int(11) NOT NULL AUTO_INCREMENT,
  `numeroAsignado` int(11) NOT NULL,
  `IdDocente` int(11) NOT NULL,
  PRIMARY KEY (`idNumeroAsignacion`),
  KEY `IdDocente` (`IdDocente`),
  CONSTRAINT `numeros_asignaciones_ibfk_1` FOREIGN KEY (`IdDocente`) REFERENCES `docentes` (`idDocente`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `numeros_asignaciones` VALUES('5','6','25');


DROP TABLE IF EXISTS `plan_estudio`;
CREATE TABLE `plan_estudio` (
  `idPlan` int(11) NOT NULL AUTO_INCREMENT,
  `Descripcion` varchar(255) NOT NULL,
  `idCarrera` int(11) NOT NULL,
  `CantidadAsignaturas` int(11) NOT NULL,
  PRIMARY KEY (`idPlan`),
  KEY `idCarrera` (`idCarrera`),
  CONSTRAINT `plan_estudio_ibfk_1` FOREIGN KEY (`idCarrera`) REFERENCES `carreras` (`idCarrera`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `plan_estudio` VALUES('3','Plan Sistemas','4','6');


DROP TABLE IF EXISTS `planificacion_tareas`;
CREATE TABLE `planificacion_tareas` (
  `idPlanificacion` int(11) NOT NULL AUTO_INCREMENT,
  `idAsignatura` int(11) NOT NULL,
  `unidad` varchar(50) DEFAULT NULL,
  `descripcionUnidad` text DEFAULT NULL,
  `tarea` varchar(100) DEFAULT NULL,
  `descripcionTarea` text DEFAULT NULL,
  `FechaPublicacion` date DEFAULT NULL,
  `codigo_tarea` varchar(50) DEFAULT NULL,
  `idDocente` int(11) NOT NULL,
  `FechaPresentacion` date DEFAULT NULL,
  `CodigoTarea` varchar(50) DEFAULT NULL,
  `idNumeroAsignacion` int(11) NOT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idPlanificacion`),
  KEY `idAsignatura` (`idAsignatura`),
  KEY `idDocente` (`idDocente`),
  KEY `fk_numero_asignacion` (`idNumeroAsignacion`),
  CONSTRAINT `fk_numero_asignacion` FOREIGN KEY (`idNumeroAsignacion`) REFERENCES `numeros_asignaciones` (`idNumeroAsignacion`),
  CONSTRAINT `planificacion_tareas_ibfk_1` FOREIGN KEY (`idAsignatura`) REFERENCES `asignaturas` (`idAsignatura`),
  CONSTRAINT `planificacion_tareas_ibfk_2` FOREIGN KEY (`idDocente`) REFERENCES `docentes` (`idDocente`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `planificacion_tareas` VALUES('8','13','Unidad I','SQL','1','Consultas','2025-03-28',NULL,'25','2025-03-26','13','5',NULL);
INSERT INTO `planificacion_tareas` VALUES('9','13','Unidad II','NOSQL','2','Relaciones','2025-03-27',NULL,'25','2025-03-26','12','5',NULL);
INSERT INTO `planificacion_tareas` VALUES('25','13','Unidad III','Técnicas','3','Como generar técnicas','2025-03-29',NULL,'25','2025-03-26','2','5','docentes/entrega_tareas_estudiantes/pdf/archivos/1743028221_Camilo Andres Carreno Duran Comandos LINUX.pdf');


DROP TABLE IF EXISTS `publicaciones`;
CREATE TABLE `publicaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `contenido` text DEFAULT NULL,
  `tipo` enum('imagen','video','documento') NOT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `usuario_id` smallint(6) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `publicaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `publicaciones` VALUES('26','cien años','hhgggg','','pub_67e8e8dc81b602.71864113.jpg','2025-03-30 01:46:52','2');
INSERT INTO `publicaciones` VALUES('27','Grados 2025','UTS','','pub_67e8ef8556a3b2.93573126.jpg','2025-03-30 02:15:17','2');
INSERT INTO `publicaciones` VALUES('28','Cursos','En esta sección','','pub_67e9ab3541be41.49907583.jpg','2025-03-30 15:36:05','2');


DROP TABLE IF EXISTS `turnos`;
CREATE TABLE `turnos` (
  `idTurno` int(11) NOT NULL AUTO_INCREMENT,
  `NombreTurno` varchar(50) NOT NULL,
  PRIMARY KEY (`idTurno`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `turnos` VALUES('1','Mañana');
INSERT INTO `turnos` VALUES('2','Tarde');


DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `idUsuario` smallint(6) NOT NULL AUTO_INCREMENT,
  `NombreUsuario` varchar(50) NOT NULL,
  `PassUsuario` varchar(150) NOT NULL,
  `NivelUsuario` int(11) NOT NULL,
  `Codigo` int(11) NOT NULL,
  `Foto` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idUsuario`),
  KEY `NivelUsuario` (`NivelUsuario`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`NivelUsuario`) REFERENCES `niveles` (`idNivel`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuarios` VALUES('2','Candres','camilo','1','23','images/fotos_perfil/WhatsApp Image 2025-02-08 at 2.19.53 PM.jpeg');
INSERT INTO `usuarios` VALUES('3','Andres','camilo','3','24',NULL);
INSERT INTO `usuarios` VALUES('4','Camilo','camilo','2','25',NULL);


DROP TABLE IF EXISTS `years_academicos`;
CREATE TABLE `years_academicos` (
  `idYearAcademico` int(11) NOT NULL AUTO_INCREMENT,
  `NombreYear` varchar(50) NOT NULL,
  PRIMARY KEY (`idYearAcademico`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `years_academicos` VALUES('3','2025');


SET FOREIGN_KEY_CHECKS=1;