/*
SQLyog Ultimate v10.42 
MySQL - 5.5.5-10.4.6-MariaDB : Database - ujikom_faktur
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`ujikom_faktur` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `ujikom_faktur`;

/*Table structure for table `customer` */

DROP TABLE IF EXISTS `customer`;

CREATE TABLE `customer` (
  `id_customer` int(11) NOT NULL AUTO_INCREMENT,
  `nama_customer` varchar(100) DEFAULT NULL,
  `perusahaan_cust` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  PRIMARY KEY (`id_customer`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `customer` */

LOCK TABLES `customer` WRITE;

insert  into `customer`(`id_customer`,`nama_customer`,`perusahaan_cust`,`alamat`) values (5,'Suryana saputra','PT JIWALU','oke'),(6,'suryana','PT JIWALU','TEST');

UNLOCK TABLES;

/*Table structure for table `detail_faktur` */

DROP TABLE IF EXISTS `detail_faktur`;

CREATE TABLE `detail_faktur` (
  `id_detail_faktur` int(11) NOT NULL AUTO_INCREMENT,
  `no_faktur` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  PRIMARY KEY (`id_detail_faktur`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

/*Data for the table `detail_faktur` */

LOCK TABLES `detail_faktur` WRITE;

insert  into `detail_faktur`(`id_detail_faktur`,`no_faktur`,`id_produk`,`qty`,`price`) values (1,12234342,3,123,120000.00),(2,12234342,3,123,120.00),(3,12234342,4,123,120.00),(4,12234342,3,12,120000.00),(5,12234342,3,12,120000.00),(6,12234342,3,123,120000.00),(7,0,3,123,120000.00),(8,0,3,123,120000.00),(9,122343424,3,132,120000.00),(10,12234342,3,123,120000.00);

UNLOCK TABLES;

/*Table structure for table `faktur` */

DROP TABLE IF EXISTS `faktur`;

CREATE TABLE `faktur` (
  `no_faktur` varchar(20) DEFAULT NULL,
  `tgl_faktur` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `metode_bayar` varchar(50) DEFAULT NULL,
  `ppn` decimal(10,2) DEFAULT NULL,
  `dp` decimal(15,2) DEFAULT NULL,
  `grand_total` decimal(15,2) DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `id_customer` int(11) DEFAULT NULL,
  `id_perusahaan` int(11) DEFAULT NULL,
  KEY `id_customer` (`id_customer`),
  KEY `id_perusahaan` (`id_perusahaan`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `faktur` */

LOCK TABLES `faktur` WRITE;

insert  into `faktur`(`no_faktur`,`tgl_faktur`,`due_date`,`metode_bayar`,`ppn`,`dp`,`grand_total`,`user`,`id_customer`,`id_perusahaan`) values ('','0000-00-00','0000-00-00','',1476000.00,1476000.00,14760000.00,NULL,0,0),('','0000-00-00','0000-00-00','',1476000.00,1476000.00,14760000.00,NULL,0,0),('','0000-00-00','0000-00-00','',1476000.00,1476000.00,14760000.00,NULL,0,0),('122343424','2025-11-06','2025-11-20','TUNAI',1584000.00,1584000.00,15840000.00,NULL,5,2),('12234342','2025-11-06','2025-11-30','TUNAI',1476000.00,1476000.00,14760000.00,NULL,5,2);

UNLOCK TABLES;

/*Table structure for table `perusahaan` */

DROP TABLE IF EXISTS `perusahaan`;

CREATE TABLE `perusahaan` (
  `id_perusahaan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_perusahaan`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `perusahaan` */

LOCK TABLES `perusahaan` WRITE;

insert  into `perusahaan`(`id_perusahaan`,`nama_perusahaan`,`alamat`,`no_telp`) values (2,'PT JIWALU','test','123321'),(3,'PT SURYANA','test','123'),(4,'pt unpam','TEST','123');

UNLOCK TABLES;

/*Table structure for table `produk` */

DROP TABLE IF EXISTS `produk`;

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `jenis` varchar(50) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `produk` */

LOCK TABLES `produk` WRITE;

insert  into `produk`(`id_produk`,`nama_produk`,`price`,`jenis`,`stock`) values (3,'AQUA',120000.00,'MINUMAN',12),(4,'AQUA SATU',120.00,'MINUMAN',10);

UNLOCK TABLES;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
