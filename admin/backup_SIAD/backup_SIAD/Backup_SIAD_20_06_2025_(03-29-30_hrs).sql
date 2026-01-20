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
  `dia` varchar(15) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `asignaciones` VALUES('9','Sistemas ','25','13','6','1','4','Activo','6',NULL);
INSERT INTO `asignaciones` VALUES('56','Asignación ','68','188','18','1','4','Activo','22','Lunes');
INSERT INTO `asignaciones` VALUES('57','Asignación ','25','189','19','1','5','Activo','22','Lunes');
INSERT INTO `asignaciones` VALUES('58','Asignación ','25','317','20','1','6','Activo','22','Lunes');
INSERT INTO `asignaciones` VALUES('59','Asignación ','25','215','21','1','11','Activo','22','Lunes');
INSERT INTO `asignaciones` VALUES('60','Asignación ','25','327','24','2','8','Activo','22','Lunes');
INSERT INTO `asignaciones` VALUES('61','Asignación ','25','271','25','2','9','Activo','22','Lunes');
INSERT INTO `asignaciones` VALUES('62','Asignación ','25','285','26','2','10','Activo','22','Lunes');
INSERT INTO `asignaciones` VALUES('63','Asignación ','47','198','20','1','4','Activo','2','Lunes');
INSERT INTO `asignaciones` VALUES('64','Asignación ','47','169','18','1','5','Activo','2','Lunes');
INSERT INTO `asignaciones` VALUES('65','Asignación ','47','181','19','1','6','Activo','2','Lunes');
INSERT INTO `asignaciones` VALUES('66','Asignación ','47','251','24','1','11','Activo','2','Lunes');
INSERT INTO `asignaciones` VALUES('67','Asignación ','47','181','19','2','8','Activo','2','Lunes');
INSERT INTO `asignaciones` VALUES('68','Asignación ','47','322','26','2','9','Activo','2','Lunes');
INSERT INTO `asignaciones` VALUES('69','Asignación ','47','266','25','2','10','Activo','2','Lunes');
INSERT INTO `asignaciones` VALUES('70','Asignación ','53','261','25','1','4','Activo','9','Lunes');
INSERT INTO `asignaciones` VALUES('71','Asignación ','53','261','26','1','5','Activo','9','Lunes');
INSERT INTO `asignaciones` VALUES('72','Asignación ','53','261','19','1','6','Activo','9','Lunes');
INSERT INTO `asignaciones` VALUES('73','Asignación ','53','261','20','1','11','Activo','9','Lunes');
INSERT INTO `asignaciones` VALUES('74','Asignación ','53','261','18','2','8','Activo','9','Lunes');
INSERT INTO `asignaciones` VALUES('75','Asignación ','53','261','21','2','9','Activo','9','Lunes');
INSERT INTO `asignaciones` VALUES('76','Asignación ','53','261','24','2','10','Activo','9','Lunes');
INSERT INTO `asignaciones` VALUES('77','Asignación ','51','250','26','1','4','Activo','7','Lunes');
INSERT INTO `asignaciones` VALUES('78','Asignación ','51','250','24','1','5','Activo','7','Lunes');
INSERT INTO `asignaciones` VALUES('79','Asignación ','51','210','21','1','6','Activo','7','Lunes');
INSERT INTO `asignaciones` VALUES('80','Asignación ','51','180','19','1','11','Activo','7','Lunes');
INSERT INTO `asignaciones` VALUES('81','Asignación ','51','197','20','2','8','Activo','7','Lunes');
INSERT INTO `asignaciones` VALUES('82','Asignación ','51','168','18','2','9','Activo','7','Lunes');
INSERT INTO `asignaciones` VALUES('83','Asignación ','51','265','25','2','10','Activo','7','Lunes');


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
) ENGINE=InnoDB AUTO_INCREMENT=328 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `asignaturas` VALUES('13','Base de datos ','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('15','Lengua y Literatura / Comunicación','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('20','Ciencias Naturales','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('22','Ciencias Sociales','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('24','Educación Artística / Plástica','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('26','Educación Física','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('28','Inglés','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('30','Informática / Computación','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('32','Ética  / Valores','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('34','Religión ','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('36','Tecnología','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('38','Lengua y Literatura / Comunicación','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('40','Matemáticas','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('42','Ciencias Naturales','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('44','Ciencias Sociales','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('46','Educación Artística / Plástica','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('48','Educación Física','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('50','Inglés','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('52','Informática / Computación','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('54','Ética  / Valores','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('56','Religión ','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('58','Tecnología','7','9','7',NULL);
INSERT INTO `asignaturas` VALUES('60','Lengua y Literatura / Comunicación','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('66','Lengua y Literatura / Comunicación','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('67','Matemáticas','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('68','Ciencias Naturales','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('69','Ciencias Sociales','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('70','Educación Artística / Plástica','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('71','Educación Física','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('72','Inglés','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('73','Informática / Computación','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('74','Ética / Valores','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('75','Religión','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('76','Tecnología','6','8','7',NULL);
INSERT INTO `asignaturas` VALUES('77','Lengua y Literatura / Comunicación','6','10','7',NULL);
INSERT INTO `asignaturas` VALUES('78','Matemáticas','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('79','Ciencias Sociales','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('80','Educación Artística / Plástica','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('81','Educación Física','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('82','Informática / Computación','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('83','Ética / Valores','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('84','Religión','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('85','Tecnología ','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('86','Matemáticas','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('87','Ciencias Sociales','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('88','Educación Artística / Plástica','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('89','Educación Física','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('90','Informática / Computación','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('91','Ética/ Valores','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('92','Religión ','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('93','Tecnología ','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('94','Lengua y Literatura / Comunicación','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('95','Matemáticas','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('96','Ciencias Naturales','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('97','Ciencias Sociales','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('98','Educación Artística / Plástica','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('99','Educación Física','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('100','Inglés','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('101','Ética / Valores','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('102','Religión','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('103','Tecnología','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('104','Lengua y Literatura / Comunicación','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('105','Matemáticas','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('106','Ciencias Sociales','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('107','Educación Artística / Plástica','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('108','Educación Física','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('109','Inglés','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('110',' Informática / Computación','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('111','Ética / Valores','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('112','Religión','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('113','Tecnología','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('114','Lengua y Literatura / Comunicación','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('115','Matemáticas','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('116','Ciencias Naturales','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('117','Educación Artística / Plástica','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('118','Educación Física','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('119','Inglés','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('120','Informática / Computación','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('121','Ética / Valores','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('122','Religión','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('123','Tecnología ','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('124','Lengua y Literatura / Comunicación','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('125','Ciencias Naturales','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('126',' Ciencias Sociales','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('127','Educación Artística / Plástica','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('128','Educación Física','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('129','Inglés','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('130',' Informática / Computación','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('131','Ética / Valores','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('132','Religión ','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('133','Tecnología','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('134','Lengua y Literatura / Comunicación','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('135','Matemáticas','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('136','Ciencias Naturales','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('137','Ciencias Sociales','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('138','Educación Artística / Plástica','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('139','Educación Física','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('140','Inglés','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('141','Ética / Valores','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('142','Religión','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('143','Tecnología','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('144','Humanidades Lengua y Literatura','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('145','Historia','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('146','Geografía','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('147','Ética y Valores','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('148','Matemáticas','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('149','Educación Ambiental','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('150','Inglés','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('151','Tecnología','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('152','Música','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('153','Educación Física','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('154',' Humanidades Lengua y Literatura','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('155','Historia','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('156','Geografía','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('157','Ética y Valores','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('158','Matemáticas','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('160','Informática','4','6','5',NULL);
INSERT INTO `asignaturas` VALUES('161','Educación Ambiental','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('162','Informática','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('163','Inglés','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('164','Música','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('165','Humanidades Lengua y Literatura','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('166','Historia','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('167','Geografía','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('168','Ética y Valores','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('169','Matemáticas','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('170','Biología','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('171','Física','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('172',' Química','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('173','Educación Ambiental','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('174','Inglés','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('175','Música','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('176','Educación Física','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('177','Humanidades Lengua y Literatura','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('178','Historia','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('179','Geografía','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('180','Ética y Valores','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('181','Matemáticas','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('182','Biología','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('183','Física','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('184','Química','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('185','Tecnología','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('186','Tecnología','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('187','Tecnología','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('188',' Informática','5','18','5',NULL);
INSERT INTO `asignaturas` VALUES('189',' Informática','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('190','Inglés','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('191','Música','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('192','Educación Física','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('193','Educación Física','4','17','5',NULL);
INSERT INTO `asignaturas` VALUES('194','Humanidades Lengua y Literatura','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('195','Historia','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('196','Geografía','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('197','Ética y Valores','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('198','Matemáticas','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('199','Física','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('200','Química','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('201','Educación Ambiental','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('202','Tecnología','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('203','Inglés ','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('204','Música','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('205','Teatro / Expresión corporal','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('206',' Educación Física','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('207','Humanidades Lengua y Literatura','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('208','Historia','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('209','Geografía','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('210','Ética y Valores','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('211','Matemáticas','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('212','Física','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('213','Química','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('214','Educación Ambiental ','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('215','Informática','4','21','5',NULL);
INSERT INTO `asignaturas` VALUES('216','Inglés','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('217','Música','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('218','Teatro / Expresión corporal','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('219','Educación Física','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('220',' Humanidades Lengua y Literatura','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('221','Geografía','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('222','Matemáticas','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('223','Biología','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('224','Física','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('225','Química','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('226','Educación Ambiental','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('227',' Informática - Riesgos Digitales','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('228','Inglés','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('229','Música','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('230','Teatro / Expresión corporal','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('231','Educación Física','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('232','Humanidades Lengua y Literatura','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('233','Historia','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('234','Geografía','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('235','Ética y Valores','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('236','Matemáticas','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('237','Biología','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('238','Física','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('239','Química','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('240','Educación Ambiental','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('241',' Informática - Riesgos Digitales','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('242','Inglés','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('243','Música','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('244','Teatro / Expresión corporal','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('245','Educación Física','12','23','5',NULL);
INSERT INTO `asignaturas` VALUES('246',' Humanidades Lengua y Literatura','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('247','Historia','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('248','Geografía','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('249','Filosofía ','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('250','Ética y Valores','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('251','Matemáticas','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('252','Biología','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('253','Física','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('254','Química','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('255','Educación Ambiental','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('256','Educación para el Trabajo / Emprendimiento','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('257','Inglés','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('258','Música','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('259','Teatro / Expresión corporal','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('260',' Educación Física','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('261',' Humanidades Lengua y Literatura','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('262','Historia','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('263','Geografía','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('264','Filosofía','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('265','Ética y Valores','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('266','Matemáticas','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('267','Biología','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('268','Física','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('269','Química','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('270','Educación Ambiental','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('271',' Informática - Riesgos Digitales','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('272','Educación para el Trabajo / Emprendimiento','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('273','Inglés ','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('274','Música','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('275','Teatro / Expresión corporal','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('276','Educación Física','13','25','5',NULL);
INSERT INTO `asignaturas` VALUES('277','Humanidades Lengua y Literatura','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('278','Geografía','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('279','Filosofía','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('280','Ética y Valores','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('281','Biología','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('282',' Física','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('283','Química','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('284','Educación Ambiental','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('285',' Informática - Riesgos Digitales','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('286','Música','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('287','Educación Física','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('288','Humanidades Lengua y Literatura','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('289','Historia','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('290',' Geografía','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('291','Filosofía','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('292','Ética y Valores','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('293','Matemáticas','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('294','Biología','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('295','Química','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('296','Educación Ambiental ','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('297',' Informática - Riesgos Digitales','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('298','Educación para el Trabajo / Emprendimiento','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('299','Inglés','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('300','Música','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('301','Teatro / Expresión corporal','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('302','Educación Física','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('303','Ciencias Naturales','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('304','Ciencias Naturales','9','13','7',NULL);
INSERT INTO `asignaturas` VALUES('307','Matemáticas','6','7','7',NULL);
INSERT INTO `asignaturas` VALUES('308','Ciencias Naturales','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('309','Inglés','7','10','7',NULL);
INSERT INTO `asignaturas` VALUES('310','Inglés','8','11','7',NULL);
INSERT INTO `asignaturas` VALUES('311','Informática / Computación','8','12','7',NULL);
INSERT INTO `asignaturas` VALUES('312','Ciencias Sociales','9','14','7',NULL);
INSERT INTO `asignaturas` VALUES('313','Matemáticas','10','15','7',NULL);
INSERT INTO `asignaturas` VALUES('314','Informática / Computación','10','16','7',NULL);
INSERT INTO `asignaturas` VALUES('315','Educación Ambiental','5','19','5',NULL);
INSERT INTO `asignaturas` VALUES('316','Tecnología','11','21','5',NULL);
INSERT INTO `asignaturas` VALUES('317','Informática','11','20','5',NULL);
INSERT INTO `asignaturas` VALUES('318','Ética y Valores','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('319','Historia ','12','22','5',NULL);
INSERT INTO `asignaturas` VALUES('320','Educación Física','13','24','5',NULL);
INSERT INTO `asignaturas` VALUES('321','Física','14','27','5',NULL);
INSERT INTO `asignaturas` VALUES('322','Matemáticas','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('323','Teatro / Expresión corporal ','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('324','Historia ','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('325','Educación para el Trabajo / Emprendimiento','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('326','Inglés','14','26','5',NULL);
INSERT INTO `asignaturas` VALUES('327','Informática - Riesgos Digitales ','13','24','5',NULL);


DROP TABLE IF EXISTS `carreras`;
CREATE TABLE `carreras` (
  `idCarrera` int(11) NOT NULL AUTO_INCREMENT,
  `NombreCarrera` varchar(50) NOT NULL,
  PRIMARY KEY (`idCarrera`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `carreras` VALUES('4','Sexto');
INSERT INTO `carreras` VALUES('5','Septimo');
INSERT INTO `carreras` VALUES('6','Primero');
INSERT INTO `carreras` VALUES('7','Segundo');
INSERT INTO `carreras` VALUES('8','Tercero');
INSERT INTO `carreras` VALUES('9','Cuarto');
INSERT INTO `carreras` VALUES('10','Quinto');
INSERT INTO `carreras` VALUES('11','Octavo');
INSERT INTO `carreras` VALUES('12','Noveno');
INSERT INTO `carreras` VALUES('13','Decimo');
INSERT INTO `carreras` VALUES('14','Once');


DROP TABLE IF EXISTS `cuatrimestres`;
CREATE TABLE `cuatrimestres` (
  `idCuatrimestre` int(11) NOT NULL AUTO_INCREMENT,
  `NombreCuatrimestre` varchar(50) NOT NULL,
  PRIMARY KEY (`idCuatrimestre`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `cuatrimestres` VALUES('5','Segundaria');
INSERT INTO `cuatrimestres` VALUES('7','Primaria');


DROP TABLE IF EXISTS `directivos`;
CREATE TABLE `directivos` (
  `idDirectivo` int(11) NOT NULL AUTO_INCREMENT,
  `NombresDirectivo` varchar(100) NOT NULL,
  `ApellidosDirectivo` varchar(100) NOT NULL,
  `CedulaDirectivo` varchar(20) NOT NULL,
  `CorreoDirectivo` varchar(100) NOT NULL,
  `CelularDirectivo` varchar(20) DEFAULT NULL,
  `TelefonoDirectivo` varchar(20) DEFAULT NULL,
  `DireccionDirectivo` varchar(200) DEFAULT NULL,
  `Estado` varchar(20) DEFAULT 'Activo',
  `Foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idDirectivo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `directivos` VALUES('2','William Jose ','Villanova Diaz','1.102.564.654','willian.diaz@colegio.edu.co','3224567645','607663801','Calle 8 #6-18, Barrio La Raiz, Zapatoca','1','images/fotos_perfil/WhatsApp Image 2025-02-08 at 2.19.53 PM.jpeg');
INSERT INTO `directivos` VALUES('3','Juan Pablo','Duarte Peña','1.101.321.401','juan.duarte@colegio.edu.co','3125026205','60738310','Carrera 24 #5-16, Barrio La Merced, Zapatoca','1','images/fotos_perfil/perfil.jpg');


DROP TABLE IF EXISTS `docentes`;
CREATE TABLE `docentes` (
  `idDocente` int(11) NOT NULL AUTO_INCREMENT,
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
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `docentes` VALUES('25','Andrés Camilo','Duran','12222222','andres@gmail.com','12233333','32247027','Bucaramanga','1','images/fotos_perfil/WhatsApp Image 2025-02-08 at 2.19.53 PM.jpeg');
INSERT INTO `docentes` VALUES('47','Catalina','Fuentes Lizarazo','1.101.019.019','catalina.fuentes@colegio.edu.co','32891919','60768310','Carrera 3 #5-17, Barrio Centro, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('48','Carolina','Páez Romero','1.101.001.001','carolina.paez@colegio.edu.co','31010101','60768310','Calle 1 #3-10, Barrio Centro, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('49','David','Suárez Peña','1.101.002.002','david.suarez@colegio.edu.co','31120202','60768310','Carrera 2 #5-14, Barrio San Martín, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('50','Liliana','Beltrán Niño','1.101.003.003','liliana.beltran@colegio.edu.co','31230303','60768310','Calle 3 #4-08, Barrio El Jardín, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('51','Ricardo','Gutiérrez Vargas','1.101.004.004','ricardo.gutierrez@colegio.edu.co','31340404','60768310','Carrera 3 #6-22, Barrio Santa Clara, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('52','Laura','Quintero Velasco','1.101.005.005','laura.quintero@colegio.edu.co','31450505','60768310','Calle 5 #2-18, Barrio Bellavista, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('53','Sebastián','Martínez Flórez','1.101.006.006','sebastian.martinez@colegio.edu.co','31560606','60768310','Carrera 6 #1-15, Barrio El Mirador, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('54','Emily','Herrera González','1.101.007.007','emily.herrera@colegio.edu.co','31670707','60768310','Calle 4 #7-20, Barrio El Portal, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('55','Camilo Andrés','Carreño','1.101.008.008','candres.carreno@colegio.edu.co','31780808','60768310','Carrera 1 #6-11, Barrio La Esperanza, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('56','Julián','Ortega Bernal','1.101.010.010','julian.ortega@colegio.edu.co','31901010','60768310','Carrera 4 #3-13, Barrio San José, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('57','Mariana','Rueda Camargo','1.101.011.011','mariana.rueda@colegio.edu.co','32011111','60768310','Calle 2 #8-10, Barrio Santa Clara, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('58','Andrés','Peña Carreño','1.101.012.012','andres.pena@colegio.edu.co','32121212','60768310','Calle 3 #5-18, Barrio Bellavista, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('59','Silvia','León Navarro','1.101.013.013','silvia.leon@colegio.edu.co','32231313','60768310','Carrera 5 #6-07, Barrio El Jardín, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('60','Camilo','Gómez Rincón','1.101.014.014','camilo.gomez@colegio.edu.co','32341414','60768310','Calle 7 #4-19, Barrio San Martín, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('61','Ana','Castañeda Téllez','1.101.015.015','ana.castaneda@colegio.edu.co','32451515','60768310','Carrera 2 #1-20, Barrio El Bosque, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('62','Jorge','Parra Sandoval','1.101.016.016','jorge.parra@colegio.edu.co','32561616','60768310','Calle 6 #6-23, Barrio El Portal, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('63','Mauricio','Niño Pérez','1.101.018.018','mauricio.nino@colegio.edu.co','32781818','60768310','Calle 5 #2-21, Barrio San José, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('64','Vanessa','Díaz Beltrán','1.101.021.021','vanessa.diaz@colegio.edu.co','32012121','60768310','Carrera 6 #4-16, Barrio El Jardín, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('65','Fabián','Gamboa Rojas','1.101.022.022','fabian.gamboa@colegio.edu.co','32122222','60768310','Calle 4 #2-10, Barrio San José, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('66','Milena','Torres Castro','1.101.023.023','milena.torres@colegio.edu.co','32232323','60768310','Carrera 5 #7-12, Barrio Bellavista, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('67','Hugo','Peña Lizarazo','1.101.024.024','hugo.pena@colegio.edu.co','32342424','60768310','Calle 3 #8-22, Barrio El Bosque, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('68','Andrés','Carreño Duran ','1.101.025.025','andres.carreno@colegio.edu.co','32452525','60768310','Carrera 1 #2-19, Barrio Centro, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('69','Julieth','Carvajal Romero','1.101.026.026','julieth.carvajal@colegio.edu.co','32562626','60768310','Calle 7 #6-18, Barrio La Esperanza, Zapatoca','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `docentes` VALUES('70','Esteban','Méndez Ortiz','1.101.027.027','esteban.mendez@colegio.edu.co','32672727','60768310','Carrera 8 #5-11, Barrio El Portal, Zapatoca','1','images/fotos_perfil/perfil.jpg');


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
  `idDocente` int(11) DEFAULT NULL,
  PRIMARY KEY (`idEntregaTareas`),
  KEY `fk_entrega_estudiante` (`idEstudiante`),
  CONSTRAINT `fk_entrega_estudiante` FOREIGN KEY (`idEstudiante`) REFERENCES `estudiantes` (`idEstudiante`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `entrega_tareas` VALUES('21',NULL,NULL,'2025-06-13 20:30:28','126_1749864628_Pago proyecto grado.pdf','13','kjljlkjdddddd','712885','250','126','51');
INSERT INTO `entrega_tareas` VALUES('22',NULL,NULL,'2025-06-16 22:37:09','93_1750131429_Cuentadecobro_6850e1d0af6ac.docx','16','Valores','673563','197','93','51');
INSERT INTO `entrega_tareas` VALUES('23',NULL,NULL,'2025-06-16 23:18:06','93_1750133886_Cuentadecobro_6850e1d0af6ac.docx','16','Respeto','920739','197','93','51');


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
) ENGINE=InnoDB AUTO_INCREMENT=133 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `estudiantes` VALUES('24','12','Camilo Andés','Carreño','12345678','camiloandres@gmail.com','12233333','32247027','Real de minas','1','6','images/fotos_perfil/WhatsApp Image 2025-02-08 at 2.19.53 PM.jpeg');
INSERT INTO `estudiantes` VALUES('26','PRI2025-01','Juan Carlos','Rodríguez Gómez ','1.112.345.678','juan.rodriguez@mail.com','32012345','60768300','Calle 5 #4-32, Barrio Centro, Zapatoca','1','7','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('27','PRI2025-02','María Fernanda','Pérez Rincón','1.113.456.789','maria.perez@mail.com','32123456','60768300','Carrera 3 #6-10, Barrio La Loma, Zapatoca','1','7','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('28','PRI2025-03','Andrés Felipe','Gutiérrez Martínez','1.114.567.890','andres.gutierrez@mail.com','32234567','6076830','Calle 2 #3-45, Barrio San Javier, Zapatoca','1','7','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('29','PRI2025-04','Laura Sofía','Mendoza Torres','1.115.678.901','laura.mendoza@mail.com','32345678','60768300','Carrera 6 #7-24, Barrio El Llano, Zapatoca','1','7','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('30','PRI2025-05','Camilo Alejandro','Vargas Niño','1.116.789.012','camilo.vargas@mail.com','32456789','60768300','Calle 7 #5-12, Barrio El Rosario, Zapatoca','1','7','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('31','PRI2025-06','Daniela Alejandra','Silva Camacho','1.117.890.123','daniela.silva@mail.com','32567890','60768300','Carrera 2 #4-40, Barrio Buenos Aires, Zapatoca','1','8','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('32','PRI2025-07','Santiago Esteban','Rojas Pineda','1.118.901.234','santiago.rojas@mail.com','32678901','60768300','Calle 6 #2-50, Barrio El Progreso, Zapatoca','1','8','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('33','PRI2025-08','Valentina Marcela','Carrillo Prada','1.119.012.345','valentina.carrillo@mail.com','32789012','60768300','Carrera 1 #3-21, Barrio Santa Rita, Zapatoca','1','8','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('34','PRI2025-10','Isabella Catalina','Ortiz Cárdenas','1.121.234.567','isabella.ortiz@mail.com','32901234','60768300','Carrera 5 #1-18, Barrio El Carmen, Zapatoca','1','8','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('35','PRI2025-09','Julián David','Herrera Quintero','1.120.123.456','julian.herrera@mail.com','32890123','60768300','Calle 3 #6-16, Barrio Centro, Zapatoca','1','8','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('36','SEG2025-11','Samuel Nicolás','Castro Acevedo','1.122.345.678','samuel.castro@mail.com','32010111','60768300','Calle 1 #2-34, Barrio El Refugio, Zapatoca','1','9','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('37','SEG2025-12','Ana Valeria','Díaz Castellanos','1.123.456.789','ana.diaz@mail.com','32120222','60768300','Carrera 4 #5-22, Barrio El Centro, Zapatoca','1','9','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('38','SEG2025-15','Emiliano José','Peña Carvajal','1.126.789.012','emiliano.pena@mail.com','32450555','60768300','Calle 4 #1-22, Barrio Santa Bárbara, Zapatoca','1','9','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('39','SEG2025-13','Tomás Emanuel','Mejía Galvis','1.124.567.890','tomas.mejia@mail.com','32230333','60768300','Calle 8 #3-11, Barrio Bellavista, Zapatoca','1','9','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('40','SEG2025-14','Mariana Lucía','Torres Sandoval','1.125.678.901','mariana.torres@mail.com','32340444','60768300','Carrera 7 #6-40, Barrio Los Pinos, Zapatoca','1','9','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('41','SEG2025-16','Sara Isabella','Gómez Chaparro','1.127.890.123','sara.gomez@mail.com','32560666','60768300','Carrera 3 #2-20, Barrio El Carmen, Zapatoca','1','10','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('42','SEG2025-17','Luis Ángel','Parra Zambrano','1.128.901.234','luis.parra@mail.com','32670777','60768300','Calle 9 #7-13, Barrio San Miguel, Zapatoca','1','10','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('43','SEG2025-19','Diego Sebastián','Beltrán Rueda','1.130.123.456','diego.beltran@mail.com','32890999','60768300','Calle 2 #5-19, Barrio La Florida, Zapatoca','1','10','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('44','SEG2025-20','Sofía Gabriela','Navarro Suárez','1.131.234.567','sofia.navarro@mail.com','32901010','60768300','Carrera 6 #1-15, Barrio La Esperanza, Zapatoca','1','10','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('45','SEG2025-18','Paula Andrea','Rincón Valderrama','1.129.012.345','paula.rincon@mail.com','32780888','60768300','Carrera 8 #3-16, Barrio Altamira, Zapatoca','1','10','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('46','TER2025-21','Isabella Mariana','Sánchez Villamizar','1.132.345.678','isabella.sanchez@mail.com','32011122','60768300','Calle 10 #4-12, Barrio Los Pinos, Zapatoca','1','11','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('47','TER2025-22','Juan David','Rivera Estupiñán','1.133.456.789','juan.rivera@mail.com','32112233','60768300','Carrera 2 #6-15, Barrio El Centro, Zapatoca','1','11','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('48','TER2025-23','Laura Valentina','Rojas Martínez','1.134.567.890','laura.rojas@mail.com','32213344','60768300','Calle 5 #3-33, Barrio Santa Bárbara, Zapatoca','1','11','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('49','TER2025-24','Matías Alejandro','Álvarez Flórez','1.135.678.901','matias.alvarez@mail.com','32314455','60768300','Carrera 9 #7-29, Barrio La Cumbre, Zapatoca','1','11','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('50','TER2025-25','Camila Sofía','Moreno Tarazona','1.136.789.012','camila.moreno@mail.com','32415566','60768300','Calle 6 #2-18, Barrio El Carmen, Zapatoca','1','11','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('51','TER2025-26','Santiago Esteban','Gómez Castellanos','1.137.890.123','santiago.gomez@mail.com','32516677','60768300','Carrera 5 #3-30, Barrio Bellavista, Zapatoca','1','12','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('52','TER2025-27','María José','Vargas Fonseca','1.138.901.234','maria.vargas@mail.com','32617788','60768300','Calle 8 #1-25, Barrio El Refugio, Zapatoca','1','12','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('53','TER2025-28','Emmanuel Jesús','Duarte Chacón','1.139.012.345','emmanuel.duarte@mail.com','32718899','60768300','Carrera 6 #4-22, Barrio Altamira, Zapatoca','1','12','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('54','TER2025-29','Natalia Andrea','Pineda Morales','1.140.123.456','natalia.pineda@mail.com','32819900','60768300','Calle 1 #2-10, Barrio La Granja, Zapatoca','1','12','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('55','TER2025-30','Andrés Felipe','Suárez Villamizar','1.141.234.567','andres.suarez@mail.com','32920011','60768300','Carrera 7 #3-28, Barrio La Esperanza, Zapatoca\r\n','1','12','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('56','CUA2025-01','Sebastián Tomás','Acevedo Ramírez','1.221.334.556','sebastian.acevedo@mail.com','31021133','60768300','Calle 3 #5-18, Barrio Santa Bárbara, Zapatoca','1','13','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('57','CUA2025-02','Mariana Juliana','Castro Niño','1.222.345.667','mariana.castro@mail.com','31122244','60768300','Carrera 4 #6-20, Barrio La Cumbre, Zapatoca','1','13','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('58','CUA2025-03','Daniel Alejandro','Lozano Suárez','1.223.456.778','daniel.lozano@mail.com','31223355','60768300','Calle 7 #3-35, Barrio El Carmen, Zapatoca','1','13','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('59','CUA2025-04','Sara Isabella','Peña Carreño','1.224.567.889','sara.pena@mail.com','31324466','60768300','Carrera 2 #7-11, Barrio El Centro, Zapatoca','1','13','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('60','CUA2025-06','Ana Sofía','Romero Tarazona','1.226.789.101	','ana.romero@mail.com','31526688','60768300','Carrera 6 #2-16, Barrio Los Pinos, Zapatoca','1','14','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('61','CUA2025-07','Tomás Emmanuel','Duarte Espinosa','1.227.890.212','tomas.duarte@mail.com','31627790','60768300','Calle 4 #5-20, Barrio Altamira, Zapatoca','1','14','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('62','CUA2025-08','Valentina María','Figueroa Rueda','1.228.901.323','valentina.figueroa@mail.com','31728801','60768300','Carrera 8 #4-24, Barrio La Granja, Zapatoca','1','14','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('63','CUA2025-09','Samuel Iván','Serrano Medina','1.229.012.434','samuel.serrano@mail.com','31829912','60768300','Calle 2 #3-26, Barrio El Refugio, Zapatoca','1','14','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('64','CUA2025-10','Luciana Gabriela','Gómez Cárdenas','1.230.123.545','luciana.gomez@mail.com','31920023','60768300','Carrera 1 #6-10, Barrio La Esperanza, Zapatoca','1','14','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('65','QUI2025-01','Emmanuel David','Jaimes Gutiérrez','1.231.111.111','emmanuel.jaimes@mail.com','31030011','6076830','Calle 5 #4-12, Barrio Santa Bárbara, Zapatoca','1','15','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('66','QUI2025-02','Valery Camila','Reyes Mantilla','1.232.222.222','valery.reyes@mail.com','31131122','6076830','Carrera 3 #6-22, Barrio La Cumbre, Zapatoca','1','15','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('67','QUI2025-04','Isabela Nicole','Cárdenas León','1.234.444.444','isabela.cardenas@mail.com','31333344','60768300','Carrera 7 #5-28, Barrio El Centro, Zapatoca','1','15','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('68','QUI2025-05','Juan Esteban','Duarte Gualdrón','1.235.555.555','juan.duarte@mail.com','31434455','60768300','Calle 9 #3-30, Barrio Bellavista, Zapatoca','1','15','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('69','QUI2025-06','María Paula','Rodríguez Villabona','1.236.666.666','maria.rodriguezv@mail.com','31535566','60768300','Carrera 5 #2-18, Barrio Los Pinos, Zapatoca','1','16','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('70','QUI2025-07','Tomás Eduardo','Ruiz Ortega','1.237.777.777','tomas.ruiz@mail.com','31636677','60768300','Calle 3 #4-14, Barrio Altamira, Zapatoca','1','16','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('71','QUI2025-08','Julieta Renata','Mendoza Serrano','1.238.888.888','julieta.mendoza@mail.com','31737788','60768300','Carrera 9 #6-26, Barrio La Granja, Zapatoca','1','16','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('72','QUI2025-09','David Santiago','González Paredes','1.239.999.999','david.gonzalezp@mail.com','31838899','60768300','Calle 1 #3-22, Barrio El Refugio, Zapatoca','1','16','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('73','QUI2025-10','Zoe Mariana','Ayala Rico','1.240.000.000','zoe.ayala@mail.com','31939900','60768300','Carrera 6 #1-11, Barrio La Esperanza, Zapatoca','1','16','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('74','SEX2025-01','Nicolás Alejandro','Paredes Zambrano','1.241.111.111','nicolas.paredes@mail.com','31040011','60768300','Calle 4 #3-25, Barrio Santa Bárbara, Zapatoca','1','6','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('75','SEX2025-02','Mariana Sofía','Gómez Becerra','1.242.222.222','mariana.gomezb@mail.com','31141122','60768300','Carrera 8 #5-14, Barrio El Centro, Zapatoca','1','6','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('76','SEX2025-03','Samuel Esteban','Correa Rueda','1.243.333.333','samuel.correa@mail.com','31242233','60768300','Calle 2 #6-18, Barrio El Carmen, Zapatoca','1','6','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('77','SEX2025-05','Matías Emmanuel','Fuentes Romero','1.245.555.555','matias.fuentes@mail.com','31444455','60768300','Calle 7 #3-19, Barrio La Cumbre, Zapatoca','1','6','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('78','SEX2025-06','Emma Valentina','Páez Peña','1.246.666.666	','emma.paez@mail.com','31545566','60768300','Carrera 2 #1-15, Barrio Altamira, Zapatoca','1','17','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('79','SEX2025-07','Thiago José','Niño Carreño','1.247.777.777','thiago.nino@mail.com','31646677','60768300','Calle 5 #2-17, Barrio Los Pinos, Zapatoca','1','17','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('80','SEX2025-08','Laura Valeria','Rincón Parra','1.248.888.888','laura.rincon@mail.com','31747788','60768300','Carrera 9 #7-20, Barrio La Granja, Zapatoca','1','17','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('81','SEX2025-09','Juan Pablo','Suárez Méndez','1.249.999.999','juan.suarez@mail.com','31848899','60768300','Calle 3 #5-11, Barrio La Esperanza, Zapatoca','1','17','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('82','SEX2025-10','Michelle Natalia','Vega Beltrán','1.250.000.000','michelle.vega@mail.com','31949900','60768300','Carrera 1 #3-10, Barrio El Refugio, Zapatoca','1','17','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('83','SEP2025-01','Jerónimo Andrés','Gualdrón Herrera','1.251.111.111','jeronimo.gualdron@mail.com','31051111','60768300','Carrera 5 #2-13, Barrio Santa Bárbara, Zapatoca','1','18','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('84','SEP2025-02','Isabella María','Duarte Figueroa','1.252.222.222','isabella.duarte@mail.com','31152222','60768300','Calle 6 #4-22, Barrio El Centro, Zapatoca','1','18','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('85','SEP2025-03','Emmanuel Santiago','Álvarez Patiño','1.253.333.333','emmanuel.alvarez@mail.com','31253333','60768300','Carrera 8 #3-19, Barrio El Carmen, Zapatoca','1','18','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('86','SEP2025-04','Camila Antonella','Rojas Estupiñán','1.254.444.444','camila.rojas@mail.com','31354444','60768300','Calle 5 #6-16, Barrio Bellavista, Zapatoca','1','18','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('87','SEP2025-05','Dilan Mateo','Blanco Osorio','1.255.555.555','dilan.blanco@mail.com','31455555','60768300','Carrera 3 #5-24, Barrio La Cumbre, Zapatoca','1','18','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('88','SEP2025-06','Valery Isabela','Rincón Díaz','1.256.666.666','valery.rincon@mail.com','31556666','60768300','Calle 1 #2-08, Barrio Altamira, Zapatoca','1','19','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('89','SEP2025-07','Sebastián Nicolás','Niño Rico','1.257.777.777	','sebastian.nino@mail.com','31657777','60768300','Carrera 6 #3-12, Barrio Los Pinos, Zapatoca','1','19','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('90','SEP2025-08','Luna Gabriela','Pimiento Beltrán','1.258.888.888','luna.pimiento@mail.com','31758888','60768300','Calle 7 #1-15, Barrio La Granja, Zapatoca','1','19','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('91','SEP2025-09','Felipe Alejandro','Mendoza Carrillo','1.259.999.999','felipe.mendoza@mail.com','31859999','60768300','Carrera 2 #4-27, Barrio La Esperanza, Zapatoca','1','19','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('92','SEP2025-10','Ángela Sofía','Olarte Jaimes','1.260.000.000','angela.olarte@mail.com','31950000','60768300','Calle 3 #2-18, Barrio El Refugio, Zapatoca','1','19','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('93','OCT2025-01','Mariana Alejandra','Quintero Vargas','1.261.111.111','mariana.quintero@mail.com','31061111','60768300','Carrera 3 #6-14, Barrio El Centro, Zapatoca','1','20','images/fotos_perfil/stranger-things-background-f7grk7trq6f043ds.jpg');
INSERT INTO `estudiantes` VALUES('94','OCT2025-02','Samuel Esteban','Vera Cárdenas','1.262.222.222','samuel.vera@mail.com','31162222','60768300','Calle 4 #2-11, Barrio Santa Bárbara, Zapatoca','1','20','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('95','OCT2025-03','María José','Chaparro Gómez','1.263.333.333','maria.chaparro@mail.com','31263333','60768300','Carrera 1 #3-09, Barrio Altamira, Zapatoca','1','20','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('96','OCT2025-04','Juan Pablo','Jaimes Parra','1.264.444.444','juan.jaimes@mail.com','31364444','60768300','Calle 8 #5-22, Barrio El Carmen, Zapatoca','1','20','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('97','OCT2025-05','Emily Sofía','Pinto Sandoval','1.265.555.555','emily.pinto@mail.com','31465555','60768300','Carrera 7 #2-18, Barrio Bellavista, Zapatoca','1','20','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('98','OCT2025-06','Santiago David','Reyes Villamizar','1.266.666.666','santiago.reyes@mail.com','31566666','60768300','Calle 2 #1-07, Barrio La Granja, Zapatoca','1','21','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('99','OCT2025-07','Ana Valentina','Barbosa Becerra','1.267.777.777','ana.barbosa@mail.com','31667777','60768300','Carrera 4 #3-21, Barrio La Cumbre, Zapatoca','1','21','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('100','OCT2025-08','Tomás Felipe','León Durán','1.268.888.888','tomas.leon@mail.com','31768888','60768300','Calle 9 #6-10, Barrio Los Pinos, Zapatoca','1','21','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('101','OCT2025-09','Michelle Juliana','Gamboa Rico','1.269.999.999','michelle.gamboa@mail.com','31869999','60768300','Carrera 6 #1-14, Barrio El Refugio, Zapatoca','1','21','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('102','OCT2025-10','Andrés Felipe','Acuña Blanco','1.270.000.000','andres.acuna@mail.com','31960000','60768300','Calle 1 #5-03, Barrio La Esperanza, Zapatoca','1','21','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('103','NOV2025-01','Laura Camila','Pineda García','1.271.111.111','laura.pineda@mail.com','31071111','60768300','Calle 3 #7-19, Barrio Bellavista, Zapatoca','1','22','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('104','NOV2025-02','Juan Sebastián','Duarte Acosta','1.272.222.222','juan.duarte@mail.com','31172222','60768300','Carrera 2 #4-17, Barrio La Loma, Zapatoca','1','22','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('105','NOV2025-03','Sara Valentina','Peña Beltrán','1.273.333.333','sara.pena@mail.com','31273333','60768300','Calle 5 #2-08, Barrio Altamira, Zapatoca','1','22','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('106','NOV2025-04','Nicolás Alejandro','Carvajal Muñoz','1.274.444.444','nicolas.carvajal@mail.com','31374444','60768300','Carrera 6 #1-12, Barrio El Carmen, Zapatoca','1','22','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('107','NOV2025-05','Valeria Sofía','Ortiz Quintero','1.275.555.555','valeria.ortiz@mail.com','31475555','60768300','Calle 7 #3-09, Barrio Centro Histórico, Zapatoca','1','22','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('108','NOV2025-06','Diego Armando','Serrano López','1.276.666.666','diego.serrano@mail.com','31576666','60768300','Carrera 4 #6-10, Barrio La Cumbre, Zapatoca','1','23','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('109','NOV2025-07','Isabella Lucía','Serrano López','1.277.777.777','isabella.ramirez@mail.com','31677777','60768300','Calle 1 #8-11, Barrio Santa Bárbara, Zapatoca','1','23','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('110','NOV2025-08','Mateo Emmanuel','Navarro Rodríguez','1.278.888.888','mateo.navarro@mail.com','31778888','60768300','Carrera 8 #5-14, Barrio El Refugio, Zapatoca','1','23','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('111','NOV2025-09','Camila Fernanda','Barrera Martínez','1.279.999.999','camila.barrera@mail.com','31879999','60768300','Calle 6 #4-22, Barrio Los Pinos, Zapatoca','1','23','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('112','NOV2025-10','Emmanuel José','Rincón González','1.280.000.000','emmanuel.rincon@mail.com','31970000','60768301','Carrera 1 #2-16, Barrio La Esperanza, Zapatoca','1','23','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('113','DEC2025-01','Mariana Alejandra','Gómez Vargas','1.281.111.111','mariana.gomez@mail.com','31081111','60768301','Calle 2 #3-20, Barrio Altamira, Zapatoca','1','24','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('114','DEC2025-02','Samuel Esteban','Castaño León','1.282.222.222','samuel.castano@mail.com','31182222','60768301','Carrera 5 #1-09, Barrio El Bosque, Zapatoca','1','24','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('115','DEC2025-03','Laura Isabel','Mendoza Camargo','1.283.333.333','laura.mendoza@mail.com','31283333','60768301','Calle 6 #2-14, Barrio Santa Ana, Zapatoca','1','24','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('116','DEC2025-04','Tomás Felipe','Contreras Ayala','1.284.444.444','tomas.contreras@mail.com','31384444','60768301','Carrera 7 #4-10, Barrio La Loma, Zapatoca','1','24','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('117','DEC2025-05','Luciana María','Rojas Téllez','1.285.555.555','luciana.rojas@mail.com','31485555','60768301','Calle 4 #5-08, Barrio El Recreo, Zapatoca','1','24','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('118','DEC2025-06','Emmanuel David','Quiroz Mejía','1.286.666.666','emmanuel.quiroz@mail.com','31586666','60768301','Carrera 2 #6-11, Barrio Bellavista, Zapatoca','1','25','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('119','DEC2025-08','David Nicolás','Porras Nieto','1.288.888.888	','david.porras@mail.com','31788888','60768301','Carrera 3 #7-15, Barrio El Progreso, Zapatoca','1','25','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('120','DEC2025-09','Juliana Carolina','Forero Serrano','1.289.999.999','juliana.forero@mail.com','31889999','60768301','Calle 1 #2-19, Barrio La Esperanza, Zapatoca','1','25','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('121','DEC2025-10','Miguel Ángel','Méndez Castellanos','1.290.000.000','miguel.mendez@mail.com','31980000','60768301','Carrera 9 #8-12, Barrio Santa Bárbara, Zapatoca','1','25','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('122','DEC2025-07','Salomé Daniela','Beltrán Parra','1.287.777.777','salome.beltran@mail.com','31687777','60768301','Calle 8 #3-13, Barrio Centro, Zapatoca','1','25','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('123','ONC2025-01','Valentina Sofía','Cárdenas Ruiz','1.291.111.111','valentina.cardenas@mail.com','31091111','60768301','Calle 3 #5-21, Barrio El Jardín, Zapatoca','1','26','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('124','ONC2025-02','Juan Sebastián','Delgado Chaparro','1.292.222.222','juan.delgado@mail.com','31192222','60768301','Carrera 6 #4-18, Barrio San Martín, Zapatoca','1','26','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('125','ONC2025-03','Mariana Lucía','Herrera Galvis','1.293.333.333','mariana.herrera@mail.com','31293333','60768301','Calle 7 #2-15, Barrio El Portal, Zapatoca','1','26','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('126','ONC2025-04','Andrés Felipe','Díaz Villamizar','1.294.444.444','andres.diaz@mail.com','31394444','60768301','Carrera 5 #6-09, Barrio Santa Clara, Zapatoca','1','26','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('127','ONC2025-05','Gabriela Alejandra','Pineda Zambrano','1.295.555.555','gabriela.pineda@mail.com','31495555','60768301','Calle 2 #3-22, Barrio El Mirador, Zapatoca','1','26','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('128','ONC2025-06','Juan José','Torres Luna','1.296.666.666','juan.torres@mail.com','31596666','60768301','Carrera 4 #7-17, Barrio Bellavista, Zapatoca','1','27','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('129','ONC2025-07','Laura Camila','Barbosa Aguirre','1.297.777.777','laura.barbosa@mail.com','31697777','60768301','Calle 6 #1-16, Barrio Centro Histórico, Zapatoca','1','27','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('130','ONC2025-08','Tomás Alejandro','Villalba Orozco','1.298.888.888','tomas.villalba@mail.com','31798888','60768301','Carrera 2 #8-13, Barrio La Esperanza, Zapatoca','1','27','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('131','ONC2025-09','Manuela Fernanda','Jiménez Peña','1.299.999.999','manuela.jimenez@mail.com','31899999','60768301','Calle 5 #4-14, Barrio San José, Zapatoca','1','27','images/fotos_perfil/perfil.jpg');
INSERT INTO `estudiantes` VALUES('132','ONC2025-10','Nicolás Santiago','Rico Plata','1.300.000.000','nicolas.rico@mail.com','31990000','6076830','Carrera 8 #3-10, Barrio La Merced, Zapatoca','1','27','images/fotos_perfil/perfil.jpg');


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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `evaluaciones` VALUES('13','Muy bien!','24','13','Unidad I','1','4.00','25','2025-05-16');
INSERT INTO `evaluaciones` VALUES('15','Excelente !','24','13','Unidad I','2','5.00','25','2025-05-16');
INSERT INTO `evaluaciones` VALUES('16','Mejorar Ortografía ','93','197','Unidad I','1','3.00','51','2025-06-18');
INSERT INTO `evaluaciones` VALUES('18','Muy bien!','93','197','Unidad II','2','5.00','51','2025-06-18');
INSERT INTO `evaluaciones` VALUES('19','muy bien!','93','197','Unidad I','Tarea 3','3.90','51','2025-06-19');


DROP TABLE IF EXISTS `grupos`;
CREATE TABLE `grupos` (
  `idGrupo` int(11) NOT NULL AUTO_INCREMENT,
  `NumeroGrupo` varchar(50) NOT NULL,
  `NombreGrupo` varchar(50) NOT NULL,
  PRIMARY KEY (`idGrupo`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `grupos` VALUES('6','6-1','Sexto-Uno');
INSERT INTO `grupos` VALUES('7','1-1','Primero-Uno');
INSERT INTO `grupos` VALUES('8','1-2','Primero-Dos');
INSERT INTO `grupos` VALUES('9','2-1','Segundo-Uno');
INSERT INTO `grupos` VALUES('10','2-2','Segundo-Dos');
INSERT INTO `grupos` VALUES('11','3-1','Tercero-Uno');
INSERT INTO `grupos` VALUES('12','3-2','Tercero-Dos');
INSERT INTO `grupos` VALUES('13','4-1','Cuarto-Uno');
INSERT INTO `grupos` VALUES('14','4-2','Cuarto-Dos');
INSERT INTO `grupos` VALUES('15','5-1','Quinto-Uno');
INSERT INTO `grupos` VALUES('16','5-2','Quinto-Dos');
INSERT INTO `grupos` VALUES('17','6-2','Sexto-Dos');
INSERT INTO `grupos` VALUES('18','7-1','Séptimo-Uno');
INSERT INTO `grupos` VALUES('19','7-2','Séptimo-Dos');
INSERT INTO `grupos` VALUES('20','8-1','Octavo-Uno');
INSERT INTO `grupos` VALUES('21','8-2','Octavo-Dos');
INSERT INTO `grupos` VALUES('22','9-1','Noveno-Uno');
INSERT INTO `grupos` VALUES('23','9-2','Noveno-Dos');
INSERT INTO `grupos` VALUES('24','10-1','Decimo-Uno');
INSERT INTO `grupos` VALUES('25','10-2','Decimo-Dos');
INSERT INTO `grupos` VALUES('26','11-1','Once-Uno');
INSERT INTO `grupos` VALUES('27','11-2','Once-Dos');


DROP TABLE IF EXISTS `horarios`;
CREATE TABLE `horarios` (
  `idHorario` int(11) NOT NULL AUTO_INCREMENT,
  `NombreHorario` varchar(50) NOT NULL,
  PRIMARY KEY (`idHorario`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `horarios` VALUES('4','07:00 - 08:00 Am');
INSERT INTO `horarios` VALUES('5','08:00 - 09:00 Am');
INSERT INTO `horarios` VALUES('6','09:00 - 10:00 Am');
INSERT INTO `horarios` VALUES('7','10:00 - 11:00 Am');
INSERT INTO `horarios` VALUES('8','14:00 - 15:00 Pm');
INSERT INTO `horarios` VALUES('9','15:00 - 16:00 Pm');
INSERT INTO `horarios` VALUES('10','16:00 - 17:00 Pm');
INSERT INTO `horarios` VALUES('11','11:00 - 12:00 Pm');


DROP TABLE IF EXISTS `informe_evaluativo`;
CREATE TABLE `informe_evaluativo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `observaciones` text NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `puntaje` decimal(5,2) NOT NULL,
  `idDocente` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `asignatura_id` (`asignatura_id`),
  KEY `idDocente` (`idDocente`),
  CONSTRAINT `informe_evaluativo_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`idEstudiante`),
  CONSTRAINT `informe_evaluativo_ibfk_2` FOREIGN KEY (`asignatura_id`) REFERENCES `asignaturas` (`idAsignatura`),
  CONSTRAINT `informe_evaluativo_ibfk_3` FOREIGN KEY (`idDocente`) REFERENCES `docentes` (`idDocente`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `informe_evaluativo` VALUES('1','lkkkñk','24','13','Primer periodo ','4.50','25','2025-03-06','2025-05-14');
INSERT INTO `informe_evaluativo` VALUES('8','Muy bien!','93','250','2025-1','4.00','51','2025-06-05','2025-06-17');


DROP TABLE IF EXISTS `inscripciones_asignaturas`;
CREATE TABLE `inscripciones_asignaturas` (
  `idInscripcion` int(11) NOT NULL AUTO_INCREMENT,
  `idEstudiante` int(11) NOT NULL,
  `idAsignatura` int(11) NOT NULL,
  `idCarrera` int(11) NOT NULL,
  `idGrupo` int(11) DEFAULT NULL,
  `fechaInscripcion` date NOT NULL DEFAULT curdate(),
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`idInscripcion`),
  KEY `idEstudiante` (`idEstudiante`),
  KEY `idAsignatura` (`idAsignatura`),
  KEY `idCarrera` (`idCarrera`),
  CONSTRAINT `inscripciones_asignaturas_ibfk_1` FOREIGN KEY (`idEstudiante`) REFERENCES `estudiantes` (`idEstudiante`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inscripciones_asignaturas_ibfk_2` FOREIGN KEY (`idAsignatura`) REFERENCES `asignaturas` (`idAsignatura`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inscripciones_asignaturas_ibfk_3` FOREIGN KEY (`idCarrera`) REFERENCES `carreras` (`idCarrera`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1478 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `inscripciones_asignaturas` VALUES('26','24','15','6','7','2025-06-11','wwwwkkk');
INSERT INTO `inscripciones_asignaturas` VALUES('95','26','15','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('96','27','15','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('97','28','15','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('98','29','15','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('99','30','15','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('100','26','20','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('101','27','20','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('102','28','20','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('103','29','20','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('104','30','20','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('105','26','22','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('106','27','22','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('107','28','22','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('108','29','22','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('109','30','22','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('110','26','24','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('111','27','24','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('112','28','24','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('113','29','24','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('114','30','24','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('115','26','26','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('116','27','26','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('117','28','26','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('118','29','26','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('119','30','26','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('120','26','28','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('121','27','28','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('122','28','28','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('123','29','28','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('124','30','28','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('125','26','30','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('126','27','30','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('127','28','30','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('128','29','30','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('129','30','30','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('130','26','32','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('131','27','32','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('132','28','32','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('133','29','32','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('134','30','32','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('135','26','34','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('136','27','34','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('137','28','34','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('138','29','34','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('139','30','34','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('140','26','36','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('141','27','36','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('142','28','36','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('143','29','36','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('144','30','36','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('145','26','307','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('146','27','307','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('147','28','307','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('148','29','307','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('149','30','307','6','7','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('150','31','66','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('151','32','66','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('152','33','66','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('153','34','66','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('154','35','66','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('155','31','67','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('156','32','67','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('157','33','67','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('158','34','67','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('159','35','67','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('160','31','68','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('161','32','68','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('162','33','68','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('163','34','68','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('164','35','68','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('165','31','69','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('166','32','69','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('167','33','69','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('168','34','69','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('169','35','69','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('170','31','70','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('171','32','70','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('172','33','70','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('173','34','70','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('174','35','70','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('175','31','71','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('176','32','71','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('177','33','71','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('178','34','71','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('179','35','71','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('180','31','72','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('181','32','72','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('182','33','72','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('183','34','72','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('184','35','72','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('185','31','73','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('186','32','73','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('187','33','73','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('188','34','73','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('189','35','73','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('190','31','74','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('191','32','74','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('192','33','74','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('193','34','74','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('194','35','74','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('195','31','75','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('196','32','75','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('197','33','75','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('198','34','75','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('199','35','75','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('200','31','76','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('201','32','76','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('202','33','76','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('203','34','76','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('204','35','76','6','8','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('205','36','38','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('206','37','38','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('207','38','38','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('208','39','38','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('209','40','38','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('210','36','40','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('211','37','40','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('212','38','40','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('213','39','40','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('214','40','40','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('215','36','42','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('216','37','42','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('217','38','42','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('218','39','42','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('219','40','42','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('220','36','44','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('221','37','44','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('222','38','44','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('223','39','44','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('224','40','44','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('225','36','46','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('226','37','46','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('227','38','46','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('228','39','46','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('229','40','46','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('230','36','48','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('231','37','48','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('232','38','48','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('233','39','48','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('234','40','48','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('235','36','50','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('236','37','50','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('237','38','50','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('238','39','50','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('239','40','50','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('240','36','52','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('241','37','52','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('242','38','52','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('243','39','52','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('244','40','52','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('245','36','54','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('246','37','54','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('247','38','54','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('248','39','54','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('249','40','54','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('250','36','56','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('251','37','56','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('252','38','56','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('253','39','56','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('254','40','56','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('255','36','58','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('256','37','58','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('257','38','58','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('258','39','58','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('259','40','58','7','9','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('260','41','77','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('261','42','77','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('262','43','77','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('263','44','77','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('264','45','77','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('265','41','78','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('266','42','78','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('267','43','78','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('268','44','78','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('269','45','78','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('270','41','79','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('271','42','79','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('272','43','79','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('273','44','79','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('274','45','79','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('275','41','80','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('276','42','80','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('277','43','80','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('278','44','80','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('279','45','80','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('280','41','81','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('281','42','81','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('282','43','81','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('283','44','81','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('284','45','81','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('285','41','82','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('286','42','82','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('287','43','82','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('288','44','82','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('289','45','82','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('290','41','83','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('291','42','83','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('292','43','83','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('293','44','83','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('294','45','83','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('295','41','84','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('296','42','84','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('297','43','84','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('298','44','84','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('299','45','84','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('300','41','85','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('301','42','85','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('302','43','85','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('303','44','85','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('304','45','85','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('305','41','308','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('306','42','308','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('307','43','308','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('308','44','308','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('309','45','308','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('310','41','309','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('311','42','309','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('312','43','309','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('313','44','309','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('314','45','309','7','10','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('315','46','60','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('316','47','60','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('317','48','60','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('318','49','60','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('319','50','60','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('320','46','86','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('321','47','86','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('322','48','86','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('323','49','86','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('324','50','86','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('325','46','87','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('326','47','87','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('327','48','87','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('328','49','87','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('329','50','87','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('330','46','88','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('331','47','88','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('332','48','88','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('333','49','88','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('334','50','88','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('335','46','89','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('336','47','89','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('337','48','89','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('338','49','89','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('339','50','89','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('340','46','90','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('341','47','90','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('342','48','90','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('343','49','90','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('344','50','90','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('345','46','91','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('346','47','91','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('347','48','91','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('348','49','91','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('349','50','91','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('350','46','92','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('351','47','92','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('352','48','92','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('353','49','92','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('354','50','92','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('355','46','93','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('356','47','93','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('357','48','93','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('358','49','93','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('359','50','93','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('360','46','303','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('361','47','303','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('362','48','303','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('363','49','303','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('364','50','303','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('365','46','310','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('366','47','310','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('367','48','310','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('368','49','310','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('369','50','310','8','11','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('370','51','94','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('371','52','94','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('372','53','94','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('373','54','94','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('374','55','94','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('375','51','95','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('376','52','95','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('377','53','95','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('378','54','95','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('379','55','95','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('380','51','96','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('381','52','96','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('382','53','96','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('383','54','96','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('384','55','96','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('385','51','97','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('386','52','97','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('387','53','97','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('388','54','97','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('389','55','97','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('390','51','98','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('391','52','98','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('392','53','98','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('393','54','98','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('394','55','98','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('395','51','99','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('396','52','99','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('397','53','99','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('398','54','99','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('399','55','99','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('400','51','100','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('401','52','100','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('402','53','100','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('403','54','100','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('404','55','100','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('405','51','101','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('406','52','101','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('407','53','101','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('408','54','101','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('409','55','101','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('410','51','102','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('411','52','102','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('412','53','102','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('413','54','102','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('414','55','102','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('415','51','103','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('416','52','103','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('417','53','103','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('418','54','103','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('419','55','103','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('420','51','311','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('421','52','311','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('422','53','311','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('423','54','311','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('424','55','311','8','12','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('425','60','114','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('426','61','114','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('427','62','114','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('428','63','114','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('429','64','114','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('430','60','115','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('431','61','115','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('432','62','115','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('433','63','115','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('434','64','115','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('435','60','116','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('436','61','116','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('437','62','116','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('438','63','116','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('439','64','116','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('440','60','117','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('441','61','117','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('442','62','117','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('443','63','117','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('444','64','117','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('445','60','118','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('446','61','118','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('447','62','118','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('448','63','118','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('449','64','118','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('450','60','119','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('451','61','119','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('452','62','119','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('453','63','119','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('454','64','119','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('455','60','120','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('456','61','120','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('457','62','120','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('458','63','120','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('459','64','120','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('460','60','121','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('461','61','121','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('462','62','121','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('463','63','121','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('464','64','121','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('465','60','122','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('466','61','122','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('467','62','122','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('468','63','122','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('469','64','122','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('470','60','123','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('471','61','123','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('472','62','123','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('473','63','123','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('474','64','123','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('475','60','312','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('476','61','312','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('477','62','312','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('478','63','312','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('479','64','312','9','14','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('480','65','124','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('481','66','124','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('482','67','124','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('483','68','124','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('484','65','125','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('485','66','125','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('486','67','125','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('487','68','125','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('488','65','126','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('489','66','126','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('490','67','126','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('491','68','126','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('492','65','127','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('493','66','127','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('494','67','127','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('495','68','127','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('496','65','128','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('497','66','128','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('498','67','128','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('499','68','128','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('500','65','129','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('501','66','129','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('502','67','129','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('503','68','129','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('504','65','130','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('505','66','130','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('506','67','130','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('507','68','130','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('508','65','131','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('509','66','131','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('510','67','131','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('511','68','131','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('512','65','132','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('513','66','132','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('514','67','132','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('515','68','132','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('516','65','133','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('517','66','133','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('518','67','133','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('519','68','133','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('520','65','313','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('521','66','313','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('522','67','313','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('523','68','313','10','15','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('524','69','134','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('525','70','134','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('526','71','134','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('527','72','134','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('528','73','134','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('529','69','135','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('530','70','135','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('531','71','135','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('532','72','135','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('533','73','135','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('534','69','136','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('535','70','136','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('536','71','136','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('537','72','136','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('538','73','136','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('539','69','137','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('540','70','137','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('541','71','137','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('542','72','137','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('543','73','137','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('544','69','138','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('545','70','138','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('546','71','138','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('547','72','138','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('548','73','138','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('549','69','139','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('550','70','139','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('551','71','139','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('552','72','139','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('553','73','139','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('554','69','140','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('555','70','140','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('556','71','140','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('557','72','140','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('558','73','140','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('559','69','141','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('560','70','141','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('561','71','141','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('562','72','141','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('563','73','141','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('564','69','142','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('565','70','142','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('566','71','142','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('567','72','142','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('568','73','142','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('569','69','143','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('570','70','143','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('571','71','143','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('572','72','143','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('573','73','143','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('574','69','314','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('575','70','314','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('576','71','314','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('577','72','314','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('578','73','314','10','16','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('579','24','13','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('580','74','13','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('581','75','13','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('582','76','13','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('583','77','13','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('584','24','144','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('585','74','144','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('586','75','144','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('587','76','144','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('588','77','144','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('589','24','145','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('590','74','145','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('591','75','145','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('592','76','145','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('593','77','145','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('594','24','146','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('595','74','146','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('596','75','146','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('597','76','146','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('598','77','146','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('599','24','147','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('600','74','147','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('601','75','147','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('602','76','147','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('603','77','147','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('604','24','148','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('605','74','148','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('606','75','148','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('607','76','148','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('608','77','148','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('609','24','149','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('610','74','149','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('611','75','149','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('612','76','149','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('613','77','149','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('614','24','150','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('615','74','150','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('616','75','150','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('617','76','150','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('618','77','150','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('619','24','151','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('620','74','151','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('621','75','151','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('622','76','151','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('623','77','151','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('624','24','152','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('625','74','152','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('626','75','152','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('627','76','152','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('628','77','152','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('629','24','153','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('630','74','153','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('631','75','153','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('632','76','153','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('633','77','153','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('634','24','160','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('635','74','160','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('636','75','160','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('637','76','160','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('638','77','160','4','6','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('639','78','154','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('640','79','154','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('641','80','154','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('642','81','154','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('643','82','154','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('644','78','155','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('645','79','155','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('646','80','155','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('647','81','155','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('648','82','155','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('649','78','156','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('650','79','156','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('651','80','156','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('652','81','156','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('653','82','156','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('654','78','157','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('655','79','157','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('656','80','157','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('657','81','157','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('658','82','157','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('659','78','158','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('660','79','158','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('661','80','158','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('662','81','158','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('663','82','158','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('664','78','161','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('665','79','161','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('666','80','161','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('667','81','161','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('668','82','161','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('669','78','162','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('670','79','162','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('671','80','162','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('672','81','162','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('673','82','162','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('674','78','163','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('675','79','163','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('676','80','163','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('677','81','163','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('678','82','163','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('679','78','164','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('680','79','164','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('681','80','164','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('682','81','164','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('683','82','164','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('684','78','185','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('685','79','185','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('686','80','185','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('687','81','185','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('688','82','185','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('689','78','193','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('690','79','193','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('691','80','193','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('692','81','193','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('693','82','193','4','17','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('694','83','165','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('695','84','165','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('696','85','165','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('697','86','165','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('698','87','165','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('699','83','166','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('700','84','166','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('701','85','166','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('702','86','166','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('703','87','166','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('704','83','167','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('705','84','167','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('706','85','167','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('707','86','167','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('708','87','167','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('709','83','168','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('710','84','168','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('711','85','168','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('712','86','168','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('713','87','168','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('714','83','169','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('715','84','169','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('716','85','169','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('717','86','169','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('718','87','169','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('719','83','170','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('720','84','170','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('721','85','170','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('722','86','170','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('723','87','170','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('724','83','171','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('725','84','171','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('726','85','171','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('727','86','171','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('728','87','171','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('729','83','172','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('730','84','172','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('731','85','172','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('732','86','172','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('733','87','172','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('734','83','173','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('735','84','173','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('736','85','173','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('737','86','173','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('738','87','173','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('739','83','174','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('740','84','174','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('741','85','174','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('742','86','174','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('743','87','174','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('744','83','175','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('745','84','175','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('746','85','175','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('747','86','175','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('748','87','175','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('749','83','176','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('750','84','176','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('751','85','176','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('752','86','176','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('753','87','176','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('754','83','186','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('755','84','186','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('756','85','186','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('757','86','186','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('758','87','186','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('759','83','188','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('760','84','188','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('761','85','188','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('762','86','188','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('763','87','188','5','18','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('764','88','177','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('765','89','177','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('766','90','177','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('767','91','177','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('768','92','177','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('769','88','178','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('770','89','178','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('771','90','178','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('772','91','178','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('773','92','178','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('774','88','179','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('775','89','179','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('776','90','179','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('777','91','179','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('778','92','179','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('779','88','180','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('780','89','180','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('781','90','180','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('782','91','180','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('783','92','180','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('784','88','181','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('785','89','181','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('786','90','181','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('787','91','181','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('788','92','181','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('789','88','182','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('790','89','182','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('791','90','182','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('792','91','182','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('793','92','182','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('794','88','183','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('795','89','183','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('796','90','183','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('797','91','183','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('798','92','183','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('799','88','184','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('800','89','184','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('801','90','184','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('802','91','184','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('803','92','184','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('804','88','187','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('805','89','187','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('806','90','187','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('807','91','187','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('808','92','187','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('809','88','189','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('810','89','189','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('811','90','189','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('812','91','189','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('813','92','189','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('814','88','190','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('815','89','190','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('816','90','190','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('817','91','190','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('818','92','190','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('819','88','191','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('820','89','191','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('821','90','191','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('822','91','191','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('823','92','191','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('824','88','192','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('825','89','192','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('826','90','192','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('827','91','192','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('828','92','192','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('829','88','315','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('830','89','315','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('831','90','315','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('832','91','315','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('833','92','315','5','19','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('834','93','194','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('835','94','194','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('836','95','194','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('837','96','194','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('838','97','194','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('839','93','195','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('840','94','195','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('841','95','195','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('842','96','195','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('843','97','195','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('844','93','196','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('845','94','196','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('846','95','196','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('847','96','196','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('848','97','196','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('849','93','197','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('850','94','197','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('851','95','197','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('852','96','197','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('853','97','197','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('854','93','198','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('855','94','198','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('856','95','198','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('857','96','198','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('858','97','198','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('859','93','199','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('860','94','199','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('861','95','199','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('862','96','199','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('863','97','199','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('864','93','200','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('865','94','200','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('866','95','200','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('867','96','200','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('868','97','200','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('869','93','201','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('870','94','201','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('871','95','201','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('872','96','201','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('873','97','201','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('874','93','202','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('875','94','202','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('876','95','202','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('877','96','202','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('878','97','202','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('879','93','203','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('880','94','203','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('881','95','203','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('882','96','203','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('883','97','203','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('884','93','204','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('885','94','204','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('886','95','204','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('887','96','204','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('888','97','204','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('889','93','205','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('890','94','205','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('891','95','205','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('892','96','205','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('893','97','205','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('894','93','206','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('895','94','206','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('896','95','206','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('897','96','206','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('898','97','206','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('899','93','317','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('900','94','317','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('901','95','317','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('902','96','317','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('903','97','317','11','20','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('904','98','207','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('905','99','207','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('906','100','207','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('907','101','207','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('908','102','207','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('909','98','208','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('910','99','208','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('911','100','208','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('912','101','208','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('913','102','208','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('914','98','209','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('915','99','209','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('916','100','209','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('917','101','209','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('918','102','209','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('919','98','210','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('920','99','210','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('921','100','210','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('922','101','210','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('923','102','210','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('924','98','211','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('925','99','211','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('926','100','211','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('927','101','211','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('928','102','211','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('929','98','212','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('930','99','212','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('931','100','212','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('932','101','212','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('933','102','212','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('934','98','213','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('935','99','213','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('936','100','213','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('937','101','213','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('938','102','213','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('939','98','214','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('940','99','214','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('941','100','214','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('942','101','214','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('943','102','214','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('944','98','215','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('945','99','215','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('946','100','215','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('947','101','215','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('948','102','215','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('949','98','216','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('950','99','216','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('951','100','216','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('952','101','216','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('953','102','216','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('954','98','217','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('955','99','217','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('956','100','217','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('957','101','217','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('958','102','217','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('959','98','218','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('960','99','218','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('961','100','218','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('962','101','218','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('963','102','218','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('964','98','219','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('965','99','219','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('966','100','219','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('967','101','219','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('968','102','219','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('969','98','316','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('970','99','316','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('971','100','316','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('972','101','316','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('973','102','316','11','21','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('974','103','220','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('975','104','220','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('976','105','220','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('977','106','220','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('978','107','220','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('979','103','221','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('980','104','221','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('981','105','221','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('982','106','221','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('983','107','221','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('984','103','222','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('985','104','222','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('986','105','222','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('987','106','222','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('988','107','222','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('989','103','223','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('990','104','223','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('991','105','223','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('992','106','223','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('993','107','223','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('994','103','224','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('995','104','224','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('996','105','224','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('997','106','224','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('998','107','224','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('999','103','225','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1000','104','225','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1001','105','225','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1002','106','225','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1003','107','225','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1004','103','226','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1005','104','226','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1006','105','226','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1007','106','226','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1008','107','226','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1009','103','227','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1010','104','227','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1011','105','227','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1012','106','227','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1013','107','227','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1014','103','228','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1015','104','228','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1016','105','228','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1017','106','228','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1018','107','228','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1019','103','229','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1020','104','229','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1021','105','229','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1022','106','229','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1023','107','229','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1024','103','230','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1025','104','230','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1026','105','230','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1027','106','230','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1028','107','230','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1029','103','231','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1030','104','231','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1031','105','231','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1032','106','231','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1033','107','231','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1034','103','318','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1035','104','318','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1036','105','318','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1037','106','318','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1038','107','318','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1039','103','319','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1040','104','319','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1041','105','319','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1042','106','319','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1043','107','319','12','22','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1044','108','232','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1045','109','232','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1046','110','232','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1047','111','232','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1048','112','232','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1049','108','233','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1050','109','233','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1051','110','233','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1052','111','233','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1053','112','233','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1054','108','234','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1055','109','234','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1056','110','234','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1057','111','234','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1058','112','234','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1059','108','235','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1060','109','235','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1061','110','235','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1062','111','235','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1063','112','235','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1064','108','236','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1065','109','236','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1066','110','236','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1067','111','236','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1068','112','236','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1069','108','237','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1070','109','237','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1071','110','237','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1072','111','237','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1073','112','237','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1074','108','238','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1075','109','238','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1076','110','238','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1077','111','238','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1078','112','238','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1079','108','239','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1080','109','239','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1081','110','239','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1082','111','239','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1083','112','239','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1084','108','240','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1085','109','240','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1086','110','240','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1087','111','240','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1088','112','240','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1089','108','241','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1090','109','241','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1091','110','241','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1092','111','241','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1093','112','241','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1094','108','242','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1095','109','242','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1096','110','242','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1097','111','242','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1098','112','242','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1099','108','243','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1100','109','243','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1101','110','243','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1102','111','243','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1103','112','243','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1104','108','244','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1105','109','244','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1106','110','244','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1107','111','244','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1108','112','244','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1109','108','245','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1110','109','245','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1111','110','245','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1112','111','245','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1113','112','245','12','23','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1114','113','246','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1115','114','246','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1116','115','246','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1117','116','246','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1118','117','246','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1119','113','247','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1120','114','247','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1121','115','247','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1122','116','247','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1123','117','247','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1124','113','248','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1125','114','248','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1126','115','248','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1127','116','248','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1128','117','248','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1129','113','249','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1130','114','249','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1131','115','249','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1132','116','249','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1133','117','249','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1134','113','250','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1135','114','250','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1136','115','250','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1137','116','250','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1138','117','250','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1139','113','251','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1140','114','251','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1141','115','251','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1142','116','251','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1143','117','251','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1144','113','252','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1145','114','252','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1146','115','252','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1147','116','252','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1148','117','252','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1149','113','253','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1150','114','253','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1151','115','253','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1152','116','253','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1153','117','253','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1154','113','254','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1155','114','254','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1156','115','254','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1157','116','254','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1158','117','254','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1159','113','255','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1160','114','255','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1161','115','255','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1162','116','255','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1163','117','255','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1164','113','256','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1165','114','256','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1166','115','256','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1167','116','256','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1168','117','256','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1169','113','257','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1170','114','257','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1171','115','257','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1172','116','257','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1173','117','257','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1174','113','258','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1175','114','258','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1176','115','258','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1177','116','258','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1178','117','258','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1179','113','259','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1180','114','259','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1181','115','259','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1182','116','259','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1183','117','259','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1184','113','260','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1185','114','260','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1186','115','260','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1187','116','260','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1188','117','260','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1189','113','320','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1190','114','320','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1191','115','320','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1192','116','320','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1193','117','320','13','24','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1194','118','261','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1195','119','261','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1196','120','261','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1197','121','261','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1198','122','261','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1199','118','262','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1200','119','262','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1201','120','262','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1202','121','262','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1203','122','262','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1204','118','263','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1205','119','263','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1206','120','263','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1207','121','263','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1208','122','263','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1209','118','264','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1210','119','264','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1211','120','264','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1212','121','264','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1213','122','264','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1214','118','265','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1215','119','265','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1216','120','265','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1217','121','265','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1218','122','265','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1219','118','266','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1220','119','266','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1221','120','266','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1222','121','266','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1223','122','266','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1224','118','267','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1225','119','267','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1226','120','267','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1227','121','267','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1228','122','267','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1229','118','268','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1230','119','268','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1231','120','268','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1232','121','268','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1233','122','268','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1234','118','269','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1235','119','269','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1236','120','269','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1237','121','269','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1238','122','269','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1239','118','270','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1240','119','270','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1241','120','270','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1242','121','270','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1243','122','270','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1244','118','271','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1245','119','271','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1246','120','271','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1247','121','271','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1248','122','271','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1249','118','272','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1250','119','272','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1251','120','272','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1252','121','272','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1253','122','272','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1254','118','273','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1255','119','273','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1256','120','273','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1257','121','273','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1258','122','273','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1259','118','274','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1260','119','274','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1261','120','274','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1262','121','274','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1263','122','274','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1264','118','275','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1265','119','275','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1266','120','275','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1267','121','275','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1268','122','275','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1269','118','276','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1270','119','276','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1271','120','276','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1272','121','276','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1273','122','276','13','25','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1274','123','277','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1275','124','277','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1276','125','277','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1277','126','277','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1278','127','277','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1279','123','278','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1280','124','278','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1281','125','278','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1282','126','278','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1283','127','278','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1284','123','279','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1285','124','279','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1286','125','279','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1287','126','279','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1288','127','279','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1289','123','280','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1290','124','280','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1291','125','280','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1292','126','280','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1293','127','280','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1294','123','281','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1295','124','281','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1296','125','281','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1297','126','281','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1298','127','281','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1299','123','282','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1300','124','282','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1301','125','282','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1302','126','282','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1303','127','282','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1304','123','283','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1305','124','283','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1306','125','283','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1307','126','283','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1308','127','283','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1309','123','284','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1310','124','284','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1311','125','284','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1312','126','284','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1313','127','284','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1314','123','285','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1315','124','285','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1316','125','285','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1317','126','285','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1318','127','285','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1319','123','286','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1320','124','286','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1321','125','286','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1322','126','286','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1323','127','286','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1324','123','287','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1325','124','287','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1326','125','287','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1327','126','287','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1328','127','287','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1329','123','322','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1330','124','322','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1331','125','322','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1332','126','322','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1333','127','322','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1334','123','323','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1335','124','323','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1336','125','323','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1337','126','323','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1338','127','323','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1339','123','324','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1340','124','324','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1341','125','324','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1342','126','324','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1343','127','324','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1344','123','325','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1345','124','325','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1346','125','325','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1347','126','325','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1348','127','325','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1349','123','326','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1350','124','326','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1351','125','326','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1352','126','326','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1353','127','326','14','26','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1354','128','288','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1355','129','288','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1356','130','288','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1357','131','288','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1358','132','288','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1359','128','289','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1360','129','289','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1361','130','289','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1362','131','289','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1363','132','289','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1364','128','290','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1365','129','290','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1366','130','290','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1367','131','290','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1368','132','290','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1369','128','291','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1370','129','291','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1371','130','291','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1372','131','291','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1373','132','291','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1374','128','292','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1375','129','292','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1376','130','292','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1377','131','292','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1378','132','292','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1379','128','293','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1380','129','293','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1381','130','293','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1382','131','293','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1383','132','293','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1384','128','294','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1385','129','294','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1386','130','294','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1387','131','294','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1388','132','294','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1389','128','295','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1390','129','295','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1391','130','295','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1392','131','295','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1393','132','295','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1394','128','296','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1395','129','296','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1396','130','296','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1397','131','296','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1398','132','296','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1399','128','297','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1400','129','297','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1401','130','297','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1402','131','297','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1403','132','297','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1404','128','298','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1405','129','298','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1406','130','298','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1407','131','298','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1408','132','298','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1409','128','299','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1410','129','299','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1411','130','299','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1412','131','299','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1413','132','299','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1414','128','300','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1415','129','300','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1416','130','300','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1417','131','300','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1418','132','300','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1419','128','301','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1420','129','301','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1421','130','301','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1422','131','301','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1423','132','301','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1424','128','302','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1425','129','302','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1426','130','302','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1427','131','302','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1428','132','302','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1429','128','321','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1430','129','321','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1431','130','321','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1432','131','321','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1433','132','321','14','27','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1434','56','104','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1435','57','104','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1436','58','104','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1437','59','104','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1438','56','105','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1439','57','105','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1440','58','105','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1441','59','105','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1442','56','106','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1443','57','106','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1444','58','106','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1445','59','106','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1446','56','107','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1447','57','107','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1448','58','107','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1449','59','107','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1450','56','108','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1451','57','108','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1452','58','108','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1453','59','108','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1454','56','109','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1455','57','109','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1456','58','109','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1457','59','109','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1458','56','110','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1459','57','110','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1460','58','110','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1461','59','110','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1462','56','111','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1463','57','111','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1464','58','111','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1465','59','111','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1466','56','112','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1467','57','112','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1468','58','112','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1469','59','112','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1470','56','113','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1471','57','113','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1472','58','113','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1473','59','113','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1474','56','304','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1475','57','304','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1476','58','304','9','13','2025-06-11','Inscripción de asignaturas');
INSERT INTO `inscripciones_asignaturas` VALUES('1477','59','304','9','13','2025-06-11','Inscripción de asignaturas');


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
  CONSTRAINT `material_didactico_ibfk_1` FOREIGN KEY (`idDocente`) REFERENCES `docentes` (`idDocente`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `material_didactico` VALUES('Estudiar','CitacionPruebasPRO_6850cb5197821.pdf','12','2025-06-16 20:56:33','26','51');
INSERT INTO `material_didactico` VALUES('Estudiar','Cuentadecobro_6850e1d0af6ac.docx','15','2025-06-16 22:32:32','21','51');
INSERT INTO `material_didactico` VALUES('Leer','CamiloAndrsCarreoDurnCartaderenuncia_6850bc73d418e.docx','18','2025-06-16 19:53:07','20','51');


DROP TABLE IF EXISTS `mensajes`;
CREATE TABLE `mensajes` (
  `idMensaje` int(11) NOT NULL AUTO_INCREMENT,
  `Remitente` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `Mensaje` text NOT NULL,
  `FechaEnvio` datetime DEFAULT current_timestamp(),
  `Destinatario` varchar(255) NOT NULL,
  PRIMARY KEY (`idMensaje`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `mensajes` VALUES('43','Camilo Andés','alaizquierdaes@gmail.com','para matricularme?','2025-05-05 00:00:00','');
INSERT INTO `mensajes` VALUES('44','Andres','camiloandrescarreno059@gmail.com','Valor del diploma?','2025-05-30 00:00:00','');


DROP TABLE IF EXISTS `niveles`;
CREATE TABLE `niveles` (
  `idNivel` int(11) NOT NULL AUTO_INCREMENT,
  `NombreNivel` varchar(50) NOT NULL,
  PRIMARY KEY (`idNivel`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `niveles` VALUES('1','administrador');
INSERT INTO `niveles` VALUES('2','docentes');
INSERT INTO `niveles` VALUES('3','estudiantes');
INSERT INTO `niveles` VALUES('4','directivos');


DROP TABLE IF EXISTS `numero_asignacion`;
CREATE TABLE `numero_asignacion` (
  `idNumeroAsignacion` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_asignacion` varchar(255) NOT NULL,
  `idDocente` int(11) NOT NULL,
  `idAsignatura` int(11) NOT NULL,
  `idGrupo` int(11) NOT NULL,
  PRIMARY KEY (`idNumeroAsignacion`),
  KEY `fk_num_asig_docente` (`idDocente`),
  KEY `fk_num_asig_asignatura` (`idAsignatura`),
  KEY `fk_num_asig_grupo` (`idGrupo`),
  CONSTRAINT `fk_num_asig_asignatura` FOREIGN KEY (`idAsignatura`) REFERENCES `asignaturas` (`idAsignatura`),
  CONSTRAINT `fk_num_asig_docente` FOREIGN KEY (`idDocente`) REFERENCES `docentes` (`idDocente`),
  CONSTRAINT `fk_num_asig_grupo` FOREIGN KEY (`idGrupo`) REFERENCES `grupos` (`idGrupo`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `numeros_asignaciones`;
CREATE TABLE `numeros_asignaciones` (
  `idNumeroAsignacion` int(11) NOT NULL AUTO_INCREMENT,
  `numeroAsignado` int(11) NOT NULL,
  `IdDocente` int(11) NOT NULL,
  PRIMARY KEY (`idNumeroAsignacion`),
  KEY `IdDocente` (`IdDocente`),
  CONSTRAINT `numeros_asignaciones_ibfk_1` FOREIGN KEY (`IdDocente`) REFERENCES `docentes` (`idDocente`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `numeros_asignaciones` VALUES('5','6','25');
INSERT INTO `numeros_asignaciones` VALUES('7','1','51');
INSERT INTO `numeros_asignaciones` VALUES('8','2','47');
INSERT INTO `numeros_asignaciones` VALUES('9','3','48');
INSERT INTO `numeros_asignaciones` VALUES('10','4','49');
INSERT INTO `numeros_asignaciones` VALUES('11','5','50');
INSERT INTO `numeros_asignaciones` VALUES('12','7','51');
INSERT INTO `numeros_asignaciones` VALUES('13','8','52');
INSERT INTO `numeros_asignaciones` VALUES('14','9','53');
INSERT INTO `numeros_asignaciones` VALUES('15','10','54');
INSERT INTO `numeros_asignaciones` VALUES('16','11','55');
INSERT INTO `numeros_asignaciones` VALUES('17','12','56');
INSERT INTO `numeros_asignaciones` VALUES('18','13','57');
INSERT INTO `numeros_asignaciones` VALUES('19','14','58');
INSERT INTO `numeros_asignaciones` VALUES('20','13','59');
INSERT INTO `numeros_asignaciones` VALUES('21','14','60');
INSERT INTO `numeros_asignaciones` VALUES('22','15','61');
INSERT INTO `numeros_asignaciones` VALUES('23','16','62');
INSERT INTO `numeros_asignaciones` VALUES('24','17','63');
INSERT INTO `numeros_asignaciones` VALUES('25','18','64');
INSERT INTO `numeros_asignaciones` VALUES('26','19','65');
INSERT INTO `numeros_asignaciones` VALUES('27','20','66');
INSERT INTO `numeros_asignaciones` VALUES('28','21','67');
INSERT INTO `numeros_asignaciones` VALUES('29','22','68');
INSERT INTO `numeros_asignaciones` VALUES('30','23','69');
INSERT INTO `numeros_asignaciones` VALUES('31','24','70');


DROP TABLE IF EXISTS `plan_estudio`;
CREATE TABLE `plan_estudio` (
  `idPlan` int(11) NOT NULL AUTO_INCREMENT,
  `Descripcion` varchar(255) NOT NULL,
  `idCarrera` int(11) NOT NULL,
  `CantidadAsignaturas` int(11) NOT NULL,
  PRIMARY KEY (`idPlan`),
  KEY `idCarrera` (`idCarrera`),
  CONSTRAINT `plan_estudio_ibfk_1` FOREIGN KEY (`idCarrera`) REFERENCES `carreras` (`idCarrera`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `plan_estudio` VALUES('4','Plan de estudio grado primero','6','11');
INSERT INTO `plan_estudio` VALUES('5','Plan de estudio grado segundo','7','11');
INSERT INTO `plan_estudio` VALUES('6','Plan de estudio grado tercero','8','11');
INSERT INTO `plan_estudio` VALUES('7','Plan de estudio grado cuarto','9','11');
INSERT INTO `plan_estudio` VALUES('8','Plan de estudio grado quinto','10','11');
INSERT INTO `plan_estudio` VALUES('9','Plan de estudio grado sexto','4','11');
INSERT INTO `plan_estudio` VALUES('10','Plan de estudio grado septimo','5','14');
INSERT INTO `plan_estudio` VALUES('11','Plan de estudio grado octavo','11','14');
INSERT INTO `plan_estudio` VALUES('12','Plan de estudio grado noveno','12','14');
INSERT INTO `plan_estudio` VALUES('13','Plan de estudio grado decimo','13','16');
INSERT INTO `plan_estudio` VALUES('14','Plan de estudio grado once','14','16');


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
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `planificacion_tareas` VALUES('26','13','Unidad I','Relacionales','1','Relacionar datos ','2025-04-28','13','25','2025-04-28','1','5','docentes/entrega_tareas_estudiantes/pdf/archivos/1745820159_Guia-Normas-APA-7ma-edicion.pdf');
INSERT INTO `planificacion_tareas` VALUES('59','13','Unidad II','Datos NOSQL','Tarea 2 Corte 1','Datos no relacionales','2025-04-30','13','25','2025-04-28','13','5','docentes/entrega_tareas_estudiantes/pdf/archivos/1745874561_Citacion Pruebas PRO.pdf');
INSERT INTO `planificacion_tareas` VALUES('60','13','Unidad III','SQL','Tarea 3 Corte 1 ','Datos relacionales ','2025-04-30',NULL,'25','2025-04-28','12','5','docentes/entrega_tareas_estudiantes/pdf/archivos/1745874890_ActividadProyecto2.pdf');
INSERT INTO `planificacion_tareas` VALUES('71','197','Unidad I','Los valores','1','Que son los valores? ','2025-06-18',NULL,'51','2025-06-17','16','12','docentes/entrega_tareas_estudiantes/pdf/archivos/1750115459_Citacion Pruebas PRO.pdf');
INSERT INTO `planificacion_tareas` VALUES('72','197','Unidad II','Respeto','2','Que es el respeto','2025-06-18',NULL,'51','2025-06-17','12','7','docentes/entrega_tareas_estudiantes/pdf/archivos/1750131684_Cuentadecobro_6850e1d0af6ac.docx');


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
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `publicaciones` VALUES('38','Grados 2025','En esta sesion veremos','','pub_681854a7e32803.68676591.jpg','2025-05-05 01:03:19','2');
INSERT INTO `publicaciones` VALUES('39','cien años','Feliz dia del....','','pub_68196827975074.35348219.jpg','2025-05-05 20:38:47','2');
INSERT INTO `publicaciones` VALUES('41','Agenda Estudiantil','Aca veremos ...','','pub_681968b0a3e0f6.64043403.jpg','2025-05-05 20:41:04','2');
INSERT INTO `publicaciones` VALUES('42','Interclases','Las interclases serán','','pub_681968f5a58408.18934133.jpg','2025-05-05 20:42:13','2');
INSERT INTO `publicaciones` VALUES('43','Noche de faroles','La noche de faroles es el dia de maria auxiliadora','','pub_6819694f8c23b1.73154449.jpg','2025-05-05 20:43:43','2');
INSERT INTO `publicaciones` VALUES('54','Grados 2025','fssss','','pub_684890ee342638.78945873.jpg','2025-06-10 15:09:18','11');


DROP TABLE IF EXISTS `respuestas_mensajes`;
CREATE TABLE `respuestas_mensajes` (
  `idRespuesta` int(11) NOT NULL AUTO_INCREMENT,
  `idMensaje` int(11) DEFAULT NULL,
  `fecha_respuesta` datetime DEFAULT NULL,
  `respuesta` text DEFAULT NULL,
  `correo_institucional` varchar(100) NOT NULL,
  PRIMARY KEY (`idRespuesta`),
  KEY `idMensaje` (`idMensaje`),
  CONSTRAINT `respuestas_mensajes_ibfk_1` FOREIGN KEY (`idMensaje`) REFERENCES `mensajes` (`idMensaje`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `respuestas_mensajes` VALUES('3','43','2025-05-30 16:05:06','Buenos Días, Acercarse a la institución ','notificaciones@itst.edu.co');
INSERT INTO `respuestas_mensajes` VALUES('4','44','2025-05-30 16:17:38','Tiene un valor de $7.000','notificaciones@itst.edu.co');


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
) ENGINE=InnoDB AUTO_INCREMENT=145 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuarios` VALUES('2','Candres','Camilo','1','23','images/fotos_perfil/WhatsApp Image 2025-02-08 at 2.19.53 PM.jpeg');
INSERT INTO `usuarios` VALUES('3','Camilo','Camilo','2','25',NULL);
INSERT INTO `usuarios` VALUES('4','Andres','Camilo','3','24',NULL);
INSERT INTO `usuarios` VALUES('11','carolina.paez@colegio.edu.co','1.101.001.001','2','1','images/fotos_perfil/perfil.jpg');
INSERT INTO `usuarios` VALUES('12','juan.rodriguez@mail.com','1.112.345.678','3','26',NULL);
INSERT INTO `usuarios` VALUES('13','maria.perez@mail.com','1.113.456.789','3','27',NULL);
INSERT INTO `usuarios` VALUES('14','andres.gutierrez@mail.com','1.114.567.890','3','28',NULL);
INSERT INTO `usuarios` VALUES('15','laura.mendoza@mail.com','1.115.678.901','3','29',NULL);
INSERT INTO `usuarios` VALUES('16','camilo.vargas@mail.com','1.116.789.012','3','30',NULL);
INSERT INTO `usuarios` VALUES('17','daniela.silva@mail.com','1.117.890.123','3','31',NULL);
INSERT INTO `usuarios` VALUES('18','santiago.rojas@mail.com','1.118.901.234','3','32',NULL);
INSERT INTO `usuarios` VALUES('19','valentina.carrillo@mail.com','1.119.012.345','3','33',NULL);
INSERT INTO `usuarios` VALUES('20','isabella.ortiz@mail.com','1.121.234.567','3','34',NULL);
INSERT INTO `usuarios` VALUES('21','julian.herrera@mail.com','1.120.123.456','3','35',NULL);
INSERT INTO `usuarios` VALUES('22','samuel.castro@mail.com','1.122.345.678','3','36',NULL);
INSERT INTO `usuarios` VALUES('23','ana.diaz@mail.com','1.123.456.789','3','37',NULL);
INSERT INTO `usuarios` VALUES('24','emiliano.pena@mail.com','1.126.789.012','3','38',NULL);
INSERT INTO `usuarios` VALUES('25','tomas.mejia@mail.com','1.124.567.890','3','39',NULL);
INSERT INTO `usuarios` VALUES('26','mariana.torres@mail.com','1.125.678.901','3','40',NULL);
INSERT INTO `usuarios` VALUES('27','sara.gomez@mail.com','1.127.890.123','3','41',NULL);
INSERT INTO `usuarios` VALUES('28','luis.parra@mail.com','1.128.901.234','3','42',NULL);
INSERT INTO `usuarios` VALUES('29','diego.beltran@mail.com','1.130.123.456','3','43',NULL);
INSERT INTO `usuarios` VALUES('30','sofia.navarro@mail.com','1.131.234.567','3','44',NULL);
INSERT INTO `usuarios` VALUES('31','paula.rincon@mail.com','1.129.012.345','3','45',NULL);
INSERT INTO `usuarios` VALUES('32','isabella.sanchez@mail.com','1.132.345.678','3','46',NULL);
INSERT INTO `usuarios` VALUES('33','juan.rivera@mail.com','1.133.456.789','3','47',NULL);
INSERT INTO `usuarios` VALUES('34','laura.rojas@mail.com','1.134.567.890','3','48',NULL);
INSERT INTO `usuarios` VALUES('35','matias.alvarez@mail.com','1.135.678.901','3','49',NULL);
INSERT INTO `usuarios` VALUES('36','camila.moreno@mail.com','1.136.789.012','3','50',NULL);
INSERT INTO `usuarios` VALUES('37','santiago.gomez@mail.com','1.137.890.123','3','51',NULL);
INSERT INTO `usuarios` VALUES('38','maria.vargas@mail.com','1.138.901.234','3','52',NULL);
INSERT INTO `usuarios` VALUES('39','emmanuel.duarte@mail.com','1.139.012.345','3','53',NULL);
INSERT INTO `usuarios` VALUES('40','natalia.pineda@mail.com','1.140.123.456','3','54',NULL);
INSERT INTO `usuarios` VALUES('41','andres.suarez@mail.com','1.141.234.567','3','55',NULL);
INSERT INTO `usuarios` VALUES('42','sebastian.acevedo@mail.com','1.221.334.556','3','56',NULL);
INSERT INTO `usuarios` VALUES('43','mariana.castro@mail.com','1.222.345.667','3','57',NULL);
INSERT INTO `usuarios` VALUES('44','daniel.lozano@mail.com','1.223.456.778','3','58',NULL);
INSERT INTO `usuarios` VALUES('45','sara.pena@mail.com','1.224.567.889','3','59',NULL);
INSERT INTO `usuarios` VALUES('46','ana.romero@mail.com','1.226.789.101	','3','60',NULL);
INSERT INTO `usuarios` VALUES('47','tomas.duarte@mail.com','1.227.890.212','3','61',NULL);
INSERT INTO `usuarios` VALUES('48','valentina.figueroa@mail.com','1.228.901.323','3','62',NULL);
INSERT INTO `usuarios` VALUES('49','samuel.serrano@mail.com','1.229.012.434','3','63',NULL);
INSERT INTO `usuarios` VALUES('50','luciana.gomez@mail.com','1.230.123.545','3','64',NULL);
INSERT INTO `usuarios` VALUES('51','emmanuel.jaimes@mail.com','1.231.111.111','3','65',NULL);
INSERT INTO `usuarios` VALUES('52','milena.torres@colegio.edu.co','1.101.023.023','3','66',NULL);
INSERT INTO `usuarios` VALUES('53','isabela.cardenas@mail.com','1.234.444.444','3','67',NULL);
INSERT INTO `usuarios` VALUES('54','juan.duarte@mail.com','1.235.555.555','3','68',NULL);
INSERT INTO `usuarios` VALUES('55','maria.rodriguezv@mail.com','1.236.666.666','3','69',NULL);
INSERT INTO `usuarios` VALUES('56','tomas.ruiz@mail.com','1.237.777.777','3','70',NULL);
INSERT INTO `usuarios` VALUES('57','julieta.mendoza@mail.com','1.238.888.888','3','71',NULL);
INSERT INTO `usuarios` VALUES('58','david.gonzalezp@mail.com','1.239.999.999','3','72',NULL);
INSERT INTO `usuarios` VALUES('59','zoe.ayala@mail.com','1.240.000.000','3','73',NULL);
INSERT INTO `usuarios` VALUES('60','nicolas.paredes@mail.com','1.241.111.111','3','74',NULL);
INSERT INTO `usuarios` VALUES('61','mariana.gomezb@mail.com','1.242.222.222','3','75',NULL);
INSERT INTO `usuarios` VALUES('62','samuel.correa@mail.com','1.243.333.333','3','76',NULL);
INSERT INTO `usuarios` VALUES('63','matias.fuentes@mail.com','1.245.555.555','3','77',NULL);
INSERT INTO `usuarios` VALUES('64','emma.paez@mail.com','1.246.666.666	','3','78',NULL);
INSERT INTO `usuarios` VALUES('65','thiago.nino@mail.com','1.247.777.777','3','79',NULL);
INSERT INTO `usuarios` VALUES('66','laura.rincon@mail.com','1.248.888.888','3','80',NULL);
INSERT INTO `usuarios` VALUES('67','juan.suarez@mail.com','1.249.999.999','3','81',NULL);
INSERT INTO `usuarios` VALUES('68','michelle.vega@mail.com','1.250.000.000','3','82',NULL);
INSERT INTO `usuarios` VALUES('69','jeronimo.gualdron@mail.com','1.251.111.111','3','83',NULL);
INSERT INTO `usuarios` VALUES('70','isabella.duarte@mail.com','1.252.222.222','3','84',NULL);
INSERT INTO `usuarios` VALUES('71','emmanuel.alvarez@mail.com','1.253.333.333','3','85',NULL);
INSERT INTO `usuarios` VALUES('72','camila.rojas@mail.com','1.254.444.444','3','86',NULL);
INSERT INTO `usuarios` VALUES('73','dilan.blanco@mail.com','1.255.555.555','3','87',NULL);
INSERT INTO `usuarios` VALUES('74','valery.rincon@mail.com','1.256.666.666','3','88',NULL);
INSERT INTO `usuarios` VALUES('75','sebastian.nino@mail.com','1.257.777.777	','3','89',NULL);
INSERT INTO `usuarios` VALUES('76','luna.pimiento@mail.com','1.258.888.888','3','90',NULL);
INSERT INTO `usuarios` VALUES('77','felipe.mendoza@mail.com','1.259.999.999','3','91',NULL);
INSERT INTO `usuarios` VALUES('78','angela.olarte@mail.com','1.260.000.000','3','92',NULL);
INSERT INTO `usuarios` VALUES('79','mariana.quintero@mail.com','1.261.111.111','3','93',NULL);
INSERT INTO `usuarios` VALUES('80','samuel.vera@mail.com','1.262.222.222','3','94',NULL);
INSERT INTO `usuarios` VALUES('81','maria.chaparro@mail.com','1.263.333.333','3','95',NULL);
INSERT INTO `usuarios` VALUES('82','juan.jaimes@mail.com','1.264.444.444','3','96',NULL);
INSERT INTO `usuarios` VALUES('83','emily.pinto@mail.com','1.265.555.555','3','97',NULL);
INSERT INTO `usuarios` VALUES('84','santiago.reyes@mail.com','1.266.666.666','3','98',NULL);
INSERT INTO `usuarios` VALUES('85','ana.barbosa@mail.com','1.267.777.777','3','99',NULL);
INSERT INTO `usuarios` VALUES('86','tomas.leon@mail.com','1.268.888.888','3','100',NULL);
INSERT INTO `usuarios` VALUES('87','michelle.gamboa@mail.com','1.269.999.999','3','101',NULL);
INSERT INTO `usuarios` VALUES('88','andres.acuna@mail.com','1.270.000.000','3','102',NULL);
INSERT INTO `usuarios` VALUES('89','laura.pineda@mail.com','1.271.111.111','3','103',NULL);
INSERT INTO `usuarios` VALUES('90','juan.duarte@mail.com','1.272.222.222','3','104',NULL);
INSERT INTO `usuarios` VALUES('91','sara.pena@mail.com','1.273.333.333','3','105',NULL);
INSERT INTO `usuarios` VALUES('92','nicolas.carvajal@mail.com','1.274.444.444','3','106',NULL);
INSERT INTO `usuarios` VALUES('93','valeria.ortiz@mail.com','1.275.555.555','3','107',NULL);
INSERT INTO `usuarios` VALUES('94','diego.serrano@mail.com','1.276.666.666','3','108',NULL);
INSERT INTO `usuarios` VALUES('95','isabella.ramirez@mail.com','1.277.777.777','3','109',NULL);
INSERT INTO `usuarios` VALUES('96','mateo.navarro@mail.com','1.278.888.888','3','110',NULL);
INSERT INTO `usuarios` VALUES('97','camila.barrera@mail.com','1.279.999.999','3','111',NULL);
INSERT INTO `usuarios` VALUES('98','emmanuel.rincon@mail.com','1.280.000.000','3','112',NULL);
INSERT INTO `usuarios` VALUES('99','mariana.gomez@mail.com','1.281.111.111','3','113',NULL);
INSERT INTO `usuarios` VALUES('100','samuel.castano@mail.com','1.282.222.222','3','114',NULL);
INSERT INTO `usuarios` VALUES('101','laura.mendoza@mail.com','1.283.333.333','3','115',NULL);
INSERT INTO `usuarios` VALUES('102','tomas.contreras@mail.com','1.284.444.444','3','116',NULL);
INSERT INTO `usuarios` VALUES('103','luciana.rojas@mail.com','1.285.555.555','3','117',NULL);
INSERT INTO `usuarios` VALUES('104','emmanuel.quiroz@mail.com','1.286.666.666','3','118',NULL);
INSERT INTO `usuarios` VALUES('105','david.porras@mail.com','1.288.888.888	','3','119',NULL);
INSERT INTO `usuarios` VALUES('106','juliana.forero@mail.com','1.289.999.999','3','120',NULL);
INSERT INTO `usuarios` VALUES('107','miguel.mendez@mail.com','1.290.000.000','3','121',NULL);
INSERT INTO `usuarios` VALUES('108','salome.beltran@mail.com','1.287.777.777','3','122',NULL);
INSERT INTO `usuarios` VALUES('109','valentina.cardenas@mail.com','1.291.111.111','3','123',NULL);
INSERT INTO `usuarios` VALUES('110','juan.delgado@mail.com','1.292.222.222','3','124',NULL);
INSERT INTO `usuarios` VALUES('111','mariana.herrera@mail.com','1.293.333.333','3','125',NULL);
INSERT INTO `usuarios` VALUES('112','andres.diaz@mail.com','1.294.444.444','3','126',NULL);
INSERT INTO `usuarios` VALUES('113','gabriela.pineda@mail.com','1.295.555.555','3','127',NULL);
INSERT INTO `usuarios` VALUES('114','juan.torres@mail.com','1.296.666.666','3','128',NULL);
INSERT INTO `usuarios` VALUES('115','laura.barbosa@mail.com','1.297.777.777','3','129',NULL);
INSERT INTO `usuarios` VALUES('116','tomas.villalba@mail.com','1.298.888.888','3','130',NULL);
INSERT INTO `usuarios` VALUES('117','manuela.jimenez@mail.com','1.299.999.999','3','131',NULL);
INSERT INTO `usuarios` VALUES('118','nicolas.rico@mail.com','1.300.000.000','3','132',NULL);
INSERT INTO `usuarios` VALUES('119','catalina.fuentes@colegio.edu.co','1.101.019.019','2','47',NULL);
INSERT INTO `usuarios` VALUES('120','carolina.paez@colegio.edu.co','1.101.001.001','2','48',NULL);
INSERT INTO `usuarios` VALUES('121','david.suarez@colegio.edu.co','1.101.002.002','2','49',NULL);
INSERT INTO `usuarios` VALUES('122','liliana.beltran@colegio.edu.co','1.101.003.003','2','50',NULL);
INSERT INTO `usuarios` VALUES('123','ricardo.gutierrez@colegio.edu.co','1.101.004.004','2','51',NULL);
INSERT INTO `usuarios` VALUES('124','laura.quintero@colegio.edu.co','1.101.005.005','2','52',NULL);
INSERT INTO `usuarios` VALUES('125','sebastian.martinez@colegio.edu.co','1.101.006.006','2','53',NULL);
INSERT INTO `usuarios` VALUES('126','emily.herrera@colegio.edu.co','1.101.007.007','2','54',NULL);
INSERT INTO `usuarios` VALUES('127','candres.carreno@colegio.edu.co','1.101.008.008','2','55',NULL);
INSERT INTO `usuarios` VALUES('128','julian.ortega@colegio.edu.co','1.101.010.010','2','56',NULL);
INSERT INTO `usuarios` VALUES('129','mariana.rueda@colegio.edu.co','1.101.011.011','2','57',NULL);
INSERT INTO `usuarios` VALUES('130','andres.pena@colegio.edu.co','1.101.012.012','2','58',NULL);
INSERT INTO `usuarios` VALUES('131','silvia.leon@colegio.edu.co','1.101.013.013','2','59',NULL);
INSERT INTO `usuarios` VALUES('132','camilo.gomez@colegio.edu.co','1.101.014.014','2','60',NULL);
INSERT INTO `usuarios` VALUES('133','ana.castaneda@colegio.edu.co','1.101.015.015','2','61',NULL);
INSERT INTO `usuarios` VALUES('134','jorge.parra@colegio.edu.co','1.101.016.016','2','62',NULL);
INSERT INTO `usuarios` VALUES('135','mauricio.nino@colegio.edu.co','1.101.018.018','2','63',NULL);
INSERT INTO `usuarios` VALUES('136','vanessa.diaz@colegio.edu.co','1.101.021.021','2','64',NULL);
INSERT INTO `usuarios` VALUES('137','fabian.gamboa@colegio.edu.co','1.101.022.022','2','65',NULL);
INSERT INTO `usuarios` VALUES('138','milena.torres@colegio.edu.co','1.101.023.023','2','66',NULL);
INSERT INTO `usuarios` VALUES('139','hugo.pena@colegio.edu.co','1.101.024.024','2','67',NULL);
INSERT INTO `usuarios` VALUES('140','andres.carreno@colegio.edu.co','1.101.025.025','2','68',NULL);
INSERT INTO `usuarios` VALUES('141','julieth.carvajal@colegio.edu.co','1.101.026.026','2','69',NULL);
INSERT INTO `usuarios` VALUES('142','esteban.mendez@colegio.edu.co','1.101.027.027','2','70',NULL);
INSERT INTO `usuarios` VALUES('143','willian.diaz@colegio.edu.co','1.102.564.654','4','2',NULL);
INSERT INTO `usuarios` VALUES('144','juan.duarte@colegio.edu.co','1.101.321.401','4','3',NULL);


DROP TABLE IF EXISTS `years_academicos`;
CREATE TABLE `years_academicos` (
  `idYearAcademico` int(11) NOT NULL AUTO_INCREMENT,
  `NombreYear` varchar(50) NOT NULL,
  PRIMARY KEY (`idYearAcademico`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `years_academicos` VALUES('3','2025');
INSERT INTO `years_academicos` VALUES('4','2026');


SET FOREIGN_KEY_CHECKS=1;