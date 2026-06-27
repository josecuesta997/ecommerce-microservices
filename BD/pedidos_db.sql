/*
SQLyog Ultimate v11.5 (64 bit)
MySQL - 5.6.22 : Database - pedidos_db
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`pedidos_db` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_spanish_ci */;

USE `pedidos_db`;

/*Table structure for table `detalle_pedido` */

DROP TABLE IF EXISTS `detalle_pedido`;

CREATE TABLE `detalle_pedido` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

/*Data for the table `detalle_pedido` */

/*Table structure for table `pedidos` */

DROP TABLE IF EXISTS `pedidos`;

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `estado` varchar(50) COLLATE latin1_spanish_ci DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `transaccion` varchar(100) COLLATE latin1_spanish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

/*Data for the table `pedidos` */

insert  into `pedidos`(`id`,`producto_id`,`cantidad`,`total`,`estado`,`fecha`,`transaccion`) values (3,1,2,'7000.00','ENTREGADO','2026-06-13 17:12:20','PAY_6a2dd5c476062'),(4,4,1,'580.00','PAGADO','2026-06-13 17:37:53','PAY_6a2ddbc182f02'),(5,4,1,'580.00','PAGADO','2026-06-13 17:52:20','PAY_PRUEBA'),(6,4,1,'580.00','PAGADO','2026-06-13 18:18:31','PAY_6a2de563e82b0'),(7,4,1,'580.00','PAGADO','2026-06-13 18:34:46','PAY_6a2de9509c96b'),(8,1,1,'3500.00','PAGADO','2026-06-13 18:44:38','PAY_6a2deb80b984f'),(9,1,1,'3500.00','PAGADO','2026-06-13 19:29:49','PAY_6a2df607167ed'),(10,1,1,'3500.00','PENDIENTE','2026-06-13 19:32:24',NULL),(11,1,1,'3500.00','PAGADO','2026-06-13 19:34:39','PAY_6a2df72b46866'),(12,3,1,'80.00','PAGADO','2026-06-13 19:40:53','PAY_6a2df8a64bfb3'),(13,1,1,'3500.00','PENDIENTE','2026-06-20 16:15:11',NULL),(14,1,1,'3500.00','PENDIENTE','2026-06-20 16:30:16',NULL),(15,1,1,'3500.00',NULL,'2026-06-20 16:44:30','PAY_6a3709be0e3cb'),(16,3,1,'80.00',NULL,'2026-06-20 16:49:38','PAY_6a370b03b5624'),(17,3,1,'80.00',NULL,'2026-06-20 16:51:54','PAY_6a370b8ef006d'),(18,3,1,'80.00','PAGADO','2026-06-20 17:02:32','PAY_6a370e0a9d25a');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
