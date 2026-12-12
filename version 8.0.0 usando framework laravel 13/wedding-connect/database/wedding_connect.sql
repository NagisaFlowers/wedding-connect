/*
SQLyog Ultimate v13.1.1 (64 bit)
MySQL - 10.11.19-MariaDB : Database - wedding_connect
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`wedding_connect` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `wedding_connect`;

/*Table structure for table `administradores` */

DROP TABLE IF EXISTS `administradores`;

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nombre_completo` varchar(100) DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `ultimo_acceso` timestamp NULL DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `administradores` */

insert  into `administradores`(`id`,`username`,`password_hash`,`email`,`nombre_completo`,`fecha_creacion`,`ultimo_acceso`,`activo`) values 
(1,'administradora','$2y$12$mb5lcZFu0cV0h1qoS4ESfO6V8KecgIMTWEv9JGoBjqCxTyW/q1mZi','weddingconnectags@gmail.com','Manager','2026-12-10 17:47:28','2026-12-12 00:19:07',1);

/*Table structure for table `clientes` */

DROP TABLE IF EXISTS `clientes`;

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `fecha_evento` date NOT NULL,
  `tipo_evento_id` int(11) NOT NULL,
  `mensaje` text DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tipo_evento_id` (`tipo_evento_id`),
  CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`tipo_evento_id`) REFERENCES `tipos_evento` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `clientes` */

/*Table structure for table `cotizaciones` */

DROP TABLE IF EXISTS `cotizaciones`;

CREATE TABLE `cotizaciones` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `folio` varchar(20) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `iva` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `anticipo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notas` text DEFAULT NULL,
  `servicios` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`servicios`)),
  `estado` enum('borrador','enviada','aceptada','rechazada') NOT NULL DEFAULT 'borrador',
  `fecha_validez` date DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `cotizaciones_folio_unique` (`folio`),
  KEY `cotizaciones_cliente_id_foreign` (`cliente_id`),
  CONSTRAINT `cotizaciones_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `cotizaciones` */

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'2026_12_11_220658_create_cotizaciones_table',1);

/*Table structure for table `recuperacion_password` */

DROP TABLE IF EXISTS `recuperacion_password`;

CREATE TABLE `recuperacion_password` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL,
  `codigo` varchar(6) NOT NULL,
  `expiracion` datetime NOT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_codigo` (`codigo`),
  KEY `idx_expiracion` (`expiracion`),
  CONSTRAINT `recuperacion_password_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `administradores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `recuperacion_password` */

/*Table structure for table `respaldos` */

DROP TABLE IF EXISTS `respaldos`;

CREATE TABLE `respaldos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `tamano` int(11) DEFAULT NULL,
  `fecha_respaldo` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `respaldos_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `administradores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `respaldos` */

/*Table structure for table `tipos_evento` */

DROP TABLE IF EXISTS `tipos_evento`;

CREATE TABLE `tipos_evento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` enum('bodas','xv_anos','baby_shower','empresariales','gubernamentales','anuales','otros') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tipos_evento` */

insert  into `tipos_evento`(`id`,`codigo`,`nombre`,`categoria`,`descripcion`,`activo`,`fecha_creacion`) values 
(1,'boda_civil','Boda Civil','bodas',NULL,1,'2026-12-10 17:47:28'),
(2,'boda_religiosa','Boda Religiosa','bodas',NULL,1,'2026-12-10 17:47:28'),
(3,'boda_destino','Boda Destino','bodas',NULL,1,'2026-12-10 17:47:28'),
(4,'boda_intima','Boda Íntima','bodas',NULL,1,'2026-12-10 17:47:28'),
(5,'boda_lujo','Boda de Lujo','bodas',NULL,1,'2026-12-10 17:47:28'),
(6,'boda_tematica','Boda Temática','bodas',NULL,1,'2026-12-10 17:47:28'),
(7,'boda_playa','Boda en Playa','bodas',NULL,1,'2026-12-10 17:47:28'),
(8,'boda_campo','Boda en Campo','bodas',NULL,1,'2026-12-10 17:47:28'),
(9,'boda_urbana','Boda Urbana','bodas',NULL,1,'2026-12-10 17:47:28'),
(10,'boda_vintage','Boda Vintage','bodas',NULL,1,'2026-12-10 17:47:28'),
(11,'xv_anos','XV Años Tradicional','xv_anos',NULL,1,'2026-12-10 17:47:28'),
(12,'xv_anos_tematica','XV Años Temático','xv_anos',NULL,1,'2026-12-10 17:47:28'),
(13,'xv_anos_lujo','XV Años de Lujo','xv_anos',NULL,1,'2026-12-10 17:47:28'),
(14,'xv_anos_intima','XV Años Íntimo','xv_anos',NULL,1,'2026-12-10 17:47:28'),
(15,'baby_shower','Baby Shower','baby_shower',NULL,1,'2026-12-10 17:47:28'),
(16,'baby_shower_gender_reveal','Baby Shower (Gender Reveal)','baby_shower',NULL,1,'2026-12-10 17:47:28'),
(17,'baby_shower_tematica','Baby Shower Temático','baby_shower',NULL,1,'2026-12-10 17:47:28'),
(18,'evento_empresarial','Evento Empresarial','empresariales',NULL,1,'2026-12-10 17:47:28'),
(19,'convencion','Convención','empresariales',NULL,1,'2026-12-10 17:47:28'),
(20,'lanzamiento_producto','Lanzamiento de Producto','empresariales',NULL,1,'2026-12-10 17:47:28'),
(21,'conferencia','Conferencia','empresariales',NULL,1,'2026-12-10 17:47:28'),
(22,'seminario','Seminario','empresariales',NULL,1,'2026-12-10 17:47:28'),
(23,'team_building','Team Building','empresariales',NULL,1,'2026-12-10 17:47:28'),
(24,'fiesta_navidad_empresa','Fiesta de Navidad Empresarial','empresariales',NULL,1,'2026-12-10 17:47:28'),
(25,'evento_gubernamental','Evento Gubernamental','gubernamentales',NULL,1,'2026-12-10 17:47:28'),
(26,'feria_local','Feria Local','gubernamentales',NULL,1,'2026-12-10 17:47:28'),
(27,'festival_cultural','Festival Cultural','gubernamentales',NULL,1,'2026-12-10 17:47:28'),
(28,'concierto_publico','Concierto Público','gubernamentales',NULL,1,'2026-12-10 17:47:28'),
(29,'celebracion_aniversario_ciudad','Celebración Aniversario Ciudad','gubernamentales',NULL,1,'2026-12-10 17:47:28'),
(30,'evento_deportivo_gubernamental','Evento Deportivo Gubernamental','gubernamentales',NULL,1,'2026-12-10 17:47:28'),
(31,'cumpleanos','Cumpleaños','anuales',NULL,1,'2026-12-10 17:47:28'),
(32,'aniversario','Aniversario','anuales',NULL,1,'2026-12-10 17:47:28'),
(33,'graduacion','Graduación','anuales',NULL,1,'2026-12-10 17:47:28'),
(34,'bautizo','Bautizo','anuales',NULL,1,'2026-12-10 17:47:28'),
(35,'primera_comunion','Primera Comunión','anuales',NULL,1,'2026-12-10 17:47:28'),
(36,'despedida_soltero','Despedida de Soltero/a','anuales',NULL,1,'2026-12-10 17:47:28'),
(37,'fiesta_compromiso','Fiesta de Compromiso','anuales',NULL,1,'2026-12-10 17:47:28'),
(38,'renovacion_votos','Renovación de Votos','anuales',NULL,1,'2026-12-10 17:47:28'),
(39,'fiesta_halloween','Fiesta de Halloween','anuales',NULL,1,'2026-12-10 17:47:28'),
(40,'fiesta_navidad','Fiesta de Navidad','anuales',NULL,1,'2026-12-10 17:47:28'),
(41,'fiesta_ano_nuevo','Fiesta de Año Nuevo','anuales',NULL,1,'2026-12-10 17:47:28'),
(42,'fiesta_pascua','Fiesta de Pascua','anuales',NULL,1,'2026-12-10 17:47:28'),
(43,'evento_religioso','Evento Religioso','otros',NULL,1,'2026-12-10 17:47:28'),
(44,'evento_benefico','Evento Benéfico','otros',NULL,1,'2026-12-10 17:47:28'),
(45,'evento_gala','Evento de Gala','otros',NULL,1,'2026-12-10 17:47:28'),
(46,'evento_privado','Evento Privado','otros',NULL,1,'2026-12-10 17:47:28');

/*!50106 set global event_scheduler = 1*/;

/* Event structure for event `limpiar_codigos_expirados` */

/*!50106 DROP EVENT IF EXISTS `limpiar_codigos_expirados`*/;

DELIMITER $$

/*!50106 CREATE DEFINER=`root`@`localhost` EVENT `limpiar_codigos_expirados` ON SCHEDULE EVERY 1 HOUR STARTS '2026-12-10 17:47:27' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    DELETE FROM recuperacion_password WHERE expiracion < NOW();
END */$$
DELIMITER ;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
