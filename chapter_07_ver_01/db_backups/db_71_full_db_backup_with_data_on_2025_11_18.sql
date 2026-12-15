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
DROP DATABASE IF EXISTS `db_hnd71_web`;
CREATE DATABASE IF NOT EXISTS `db_hnd71_web` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci */;
USE `db_hnd71_web`;

-- Dumping structure for table db_hnd71_web.vehicle
DROP TABLE IF EXISTS `vehicle`;
CREATE TABLE IF NOT EXISTS `vehicle` (
  `vid` int(11) NOT NULL AUTO_INCREMENT,
  `make` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `price` float NOT NULL,
  `picture` varchar(30) NOT NULL DEFAULT 'default.jpg',
  PRIMARY KEY (`vid`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='The Master Class of Vehicle ';

-- Dumping data for table db_hnd71_web.vehicle: ~8 rows (approximately)
INSERT INTO `vehicle` (`vid`, `make`, `model`, `price`, `picture`) VALUES
	(1, 'Toyota', 'Vitz', 15, 'default.jpg'),
	(2, 'Nissan', 'X-Trail', 12, 'default.jpg'),
	(3, 'Honda', 'Civic', 4, 'default.jpg'),
	(4, 'Suzuki', 'Swift', 8, 'default.jpg'),
	(5, 'Toyota', 'Aqua', 4, 'default.jpg'),
	(6, 'Toyota', 'Premio', 7, 'default.jpg'),
	(7, 'Toyota', 'Axio', 6, 'default.jpg'),
	(8, 'Toyota', 'Vitz', 10, 'default.jpg');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
