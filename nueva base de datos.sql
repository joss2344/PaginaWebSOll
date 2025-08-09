/*
SQLyog Ultimate v8.61 
MySQL - 5.5.5-10.1.34-MariaDB : Database - turbotech_db
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`turbotech_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;

USE `turbotech_db`;

/*Table structure for table `categorias_tech` */

DROP TABLE IF EXISTS `categorias_tech`;

CREATE TABLE `categorias_tech` (
  `categoria_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(100) NOT NULL,
  `descripcion_categoria` text,
  PRIMARY KEY (`categoria_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

/*Data for the table `categorias_tech` */

insert  into `categorias_tech`(`categoria_id`,`nombre_categoria`,`descripcion_categoria`) values (1,'Laptops y Portátiles','Equipos de cómputo móviles para estudiantes y profesionales.'),(2,'Componentes de PC','Tarjetas madre, procesadores, RAM, GPUs y almacenamiento.'),(3,'Periféricos','Teclados, mouses, monitores y webcams.'),(4,'Redes y Conectividad','Routers, switches, adaptadores de red y cables ethernet.'),(5,'Desarrollo y Prototipado','Placas como Arduino, Raspberry Pi y sensores para proyectos de electrónica.');

/*Table structure for table `clientes` */

DROP TABLE IF EXISTS `clientes`;

CREATE TABLE `clientes` (
  `cliente_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(255) NOT NULL,
  `telefono1` varchar(25) DEFAULT NULL,
  `telefono2` varchar(25) DEFAULT NULL,
  `telefono3` varchar(25) DEFAULT NULL,
  `correo` varchar(255) DEFAULT NULL,
  `DNI` varchar(20) DEFAULT NULL,
  `RTN` varchar(20) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `membresia` varchar(50) DEFAULT NULL,
  `ubicacion` varchar(255) DEFAULT NULL,
  `id_usuario_registro` int(11) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cliente_id`),
  KEY `id_usuario_registro` (`id_usuario_registro`),
  CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`id_usuario_registro`) REFERENCES `t_usuarios` (`id_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `clientes` */

/*Table structure for table `productos_tech` */

DROP TABLE IF EXISTS `productos_tech`;

CREATE TABLE `productos_tech` (
  `producto_id` int(11) NOT NULL AUTO_INCREMENT,
  `categoria_id` int(11) DEFAULT NULL,
  `sku` varchar(50) NOT NULL,
  `nombre_producto` varchar(200) NOT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `especificaciones` text,
  `precio` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stock` int(11) NOT NULL DEFAULT '0',
  `fecha_agregado` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`producto_id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `productos_tech_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_tech` (`categoria_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4;

/*Data for the table `productos_tech` */

insert  into `productos_tech`(`producto_id`,`categoria_id`,`sku`,`nombre_producto`,`marca`,`modelo`,`especificaciones`,`precio`,`stock`,`fecha_agregado`) values (1,5,'ARD-UNO-R3','Placa Arduino UNO R3','Arduino','UNO R3','Microcontrolador ATmega328P, 14 pines digitales I/O, 6 pines analógicos. Ideal para iniciar en la electrónica y robótica.','650.00',50,'2025-08-02 19:30:15'),(2,5,'RAS-PI-4B8G','Raspberry Pi 4 Modelo B 8GB','Raspberry Pi','4 Modelo B','Procesador Broadcom BCM2711 quad-core, 8GB RAM, Wi-Fi dual-band, Bluetooth 5.0, 2 puertos micro-HDMI.','2800.00',25,'2025-08-02 19:30:15'),(3,1,'LAP-DEL-XPS15','Laptop Dell XPS 15','Dell','XPS 15 9530','Intel Core i7-13700H, 16GB RAM DDR5, 1TB SSD NVMe, NVIDIA GeForce RTX 4060, Pantalla 15.6\" FHD+.','45000.00',10,'2025-08-02 19:30:15'),(4,1,'LAP-LEN-THKP1','Laptop Lenovo ThinkPad P1','Lenovo','ThinkPad P1 Gen 6','Intel Core i9-13900H, 32GB RAM DDR5, 2TB SSD, NVIDIA RTX 2000 Ada, Pantalla 16\" QHD+. Estación de trabajo móvil.','72000.00',5,'2025-08-02 19:30:15'),(5,3,'MON-LG-27UL','Monitor 27\" LG UltraFine 4K','LG','27UL500-W','Panel IPS de 27 pulgadas con resolución 4K UHD (3840x2160), compatible con HDR10, 98% sRGB.','8500.00',30,'2025-08-02 19:30:15'),(6,3,'KEY-LOG-MXM','Teclado Inalámbrico Logitech MX Mechanical','Logitech','MX Mechanical','Teclado mecánico de bajo perfil con switches táctiles silenciosos, retroiluminación inteligente y conexión multidispositivo.','3800.00',40,'2025-08-02 19:30:15'),(7,2,'CPU-INT-I513K','Procesador Intel Core i5-13600K','Intel','Core i5-13600K','14 núcleos (6 P-cores + 8 E-cores) y 20 hilos. Frecuencia turbo de hasta 5.1 GHz. Socket LGA1700.','8200.00',15,'2025-08-02 19:30:15'),(8,2,'GPU-NVD-4070','Tarjeta de Video NVIDIA GeForce RTX 4070','NVIDIA','RTX 4070 Founders Edition','12GB GDDR6X, arquitectura Ada Lovelace, DLSS 3. Ideal para gaming en 1440p y software de renderizado.','21000.00',12,'2025-08-02 19:30:15'),(9,4,'ROU-TPL-AX55','Router Wi-Fi 6 TP-Link Archer AX55','TP-Link','Archer AX55','Wi-Fi 6 de doble banda AX3000, tecnología OFDMA y MU-MIMO para menor latencia, 4 antenas de alta ganancia.','2500.00',35,'2025-08-02 19:30:15');

/*Table structure for table `t_rol` */

DROP TABLE IF EXISTS `t_rol`;

CREATE TABLE `t_rol` (
  `id_rol` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(50) NOT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `t_rol` */

insert  into `t_rol`(`id_rol`,`nombre_rol`) values (1,'Administrador'),(2,'Ventas'),(3,'Soporte Técnico');

/*Table structure for table `t_us_departamento` */

DROP TABLE IF EXISTS `t_us_departamento`;

CREATE TABLE `t_us_departamento` (
  `id_departamento` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_departamento` varchar(100) NOT NULL,
  PRIMARY KEY (`id_departamento`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `t_us_departamento` */

insert  into `t_us_departamento`(`id_departamento`,`nombre_departamento`) values (1,'Gerencia'),(2,'Ventas y Marketing'),(3,'Taller de Soporte');

/*Table structure for table `t_usuarios` */

DROP TABLE IF EXISTS `t_usuarios`;

CREATE TABLE `t_usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(150) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefono1` varchar(25) DEFAULT NULL,
  `telefono2` varchar(25) DEFAULT NULL,
  `rol_id` int(11) NOT NULL,
  `id_departamento` int(11) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  KEY `rol_id` (`rol_id`),
  KEY `id_departamento` (`id_departamento`),
  CONSTRAINT `t_usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `t_rol` (`id_rol`),
  CONSTRAINT `t_usuarios_ibfk_2` FOREIGN KEY (`id_departamento`) REFERENCES `t_us_departamento` (`id_departamento`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `t_usuarios` */

insert  into `t_usuarios`(`id_usuario`,`nombre_completo`,`nombre_usuario`,`password`,`email`,`telefono1`,`telefono2`,`rol_id`,`id_departamento`,`fecha_nacimiento`,`foto`,`fecha_creacion`) values (1,'Jose Antonio Rodriguez','josea33','$2y$10$7a1SQrQJOPSbKEz7YtwvceZomDzZ71eAyhxsSq6TvEeAuDezDDyYG','antoniojte17@gmail.com','+504 9960-5804','',1,2,'0000-00-00','','2025-08-02 19:35:39');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
