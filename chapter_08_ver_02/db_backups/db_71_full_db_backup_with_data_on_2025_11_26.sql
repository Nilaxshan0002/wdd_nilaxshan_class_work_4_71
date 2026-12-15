-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.12.0.7122
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_hnd71_web
CREATE DATABASE IF NOT EXISTS `db_hnd71_web` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci */;
USE `db_hnd71_web`;

-- Dumping structure for table db_hnd71_web.customer
CREATE TABLE IF NOT EXISTS `customer` (
  `cid` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '',
  `address` varchar(255) NOT NULL DEFAULT '',
  `contact` varchar(15) NOT NULL DEFAULT '',
  `due` decimal(10,2) NOT NULL DEFAULT 0.00,
  `profile` varchar(255) NOT NULL DEFAULT 'default.jpg',
  PRIMARY KEY (`cid`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='The Master Class of Customer';

-- Dumping data for table db_hnd71_web.customer: ~8 rows (approximately)
INSERT INTO `customer` (`cid`, `name`, `address`, `contact`, `due`, `profile`) VALUES
	(1, 'kamal', 'no, 12, galle road, colombo', '0771234567', 1500.00, 'default.jpg'),
	(2, 'nimal', '\'45/3, kandy road, katunayake\'', '0719876543', 0.00, 'default.jpg'),
	(3, 'John Smith', 'Colombo, Sri Lanka', '0771234567', 0.00, 'default.jpg'),
	(4, 'John Smith', 'Colombo, Sri Lanka', '0771234567', 0.00, 'default.jpg'),
	(5, 'Kavindu Silva', 'Kandy, Sri Lanka', '0754455667', 78000.00, 'default.jpg'),
	(11, 'samith', 'kandy,srilanka', '0777386999', 20.00, 'default.jpg'),
	(13, 'finni', 'kandy,srilanka', '0766161589', 21.00, 'default.jpg'),
	(14, 'john', 'matale, srilanka', '0775154556', 11.00, 'default.jpg');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
