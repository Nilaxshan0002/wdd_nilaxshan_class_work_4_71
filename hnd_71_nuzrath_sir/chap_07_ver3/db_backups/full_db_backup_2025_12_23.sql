-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             9.3.0.4984
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;

-- Dumping database structure for db_hnd71_web
CREATE DATABASE IF NOT EXISTS `db_hnd71_web` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci */;
USE `db_hnd71_web`;


-- Dumping structure for table db_hnd71_web.customer
CREATE TABLE IF NOT EXISTS `customer` (
  `c_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `address` varchar(150) NOT NULL,
  `due_amt` float NOT NULL,
  `picture` varchar(50) DEFAULT 'default.jpg',
  PRIMARY KEY (`c_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='stores customer master infomrations, permanently';

-- Dumping data for table db_hnd71_web.customer: ~12 rows (approximately)
/*!40000 ALTER TABLE `customer` DISABLE KEYS */;
INSERT INTO `customer` (`c_id`, `name`, `address`, `due_amt`, `picture`) VALUES
	(1, 'Anne', 'Kandy', 3000, 'default.jpg'),
	(2, 'John', 'Colombo', 2500, 'default.jpg'),
	(3, 'Alex', 'Kandy', 0, 'default.jpg'),
	(4, 'Peter', 'Kandy', 1750, 'default.jpg'),
	(7, 'Subash', 'Kandy', 5000, 'default.jpg'),
	(8, 'John TEST', 'Kandy', 5555, 'default.jpg'),
	(9, 'Maala', 'Colombo', 6666, 'default.jpg'),
	(10, 'Thomas', 'Matale', 5885, 'default.jpg'),
	(11, 'Jane', 'Kegalle', 2500, 'default.jpg'),
	(12, 'Sam', 'Jaffna', 7500, 'default.jpg'),
	(13, 'Kevin', 'Kandy', 6500, 'default.jpg'),
	(14, 'Paul', 'Kandy', 5800, 'default.jpg');
/*!40000 ALTER TABLE `customer` ENABLE KEYS */;


-- Dumping structure for table db_hnd71_web.customer_archive
CREATE TABLE IF NOT EXISTS `customer_archive` (
  `c_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `address` varchar(150) NOT NULL,
  `due_amt` float NOT NULL,
  `picture` varchar(50) DEFAULT 'default.jpg',
  PRIMARY KEY (`c_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC COMMENT='stores customer master infomrations, permanently';

-- Dumping data for table db_hnd71_web.customer_archive: ~0 rows (approximately)
/*!40000 ALTER TABLE `customer_archive` DISABLE KEYS */;
INSERT INTO `customer_archive` (`c_id`, `name`, `address`, `due_amt`, `picture`) VALUES
	(5, 'Hiran', 'Kandy', 5000, 'default.jpg');
/*!40000 ALTER TABLE `customer_archive` ENABLE KEYS */;


-- Dumping structure for table db_hnd71_web.logs
CREATE TABLE IF NOT EXISTS `logs` (
  `user_id` varchar(50) NOT NULL,
  `access_code` varchar(80) NOT NULL,
  `user_grp` varchar(10) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='this will hold the usernames and passwords of the authorized users.';

-- Dumping data for table db_hnd71_web.logs: ~2 rows (approximately)
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` (`user_id`, `access_code`, `user_grp`) VALUES
	('admin', 'hnsPLy/sHZAu6', 'admin'),
	('nuzrath', 'hnlOjRhb1/HTY', 'admin'),
	('staff', 'hnmE7TpzRgW9I', 'staff');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;


-- Dumping structure for table db_hnd71_web.vehicle
CREATE TABLE IF NOT EXISTS `vehicle` (
  `vid` int(11) NOT NULL AUTO_INCREMENT,
  `make` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `price` float NOT NULL,
  `picture` varchar(50) NOT NULL DEFAULT 'default.jpg',
  PRIMARY KEY (`vid`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='vehicle master table to store permanent information';

-- Dumping data for table db_hnd71_web.vehicle: ~5 rows (approximately)
/*!40000 ALTER TABLE `vehicle` DISABLE KEYS */;
INSERT INTO `vehicle` (`vid`, `make`, `model`, `price`, `picture`) VALUES
	(2, 'Honda', 'Civic', 12, 'default.jpg'),
	(3, 'Toyota', 'Corolla', 8, 'default.jpg'),
	(4, 'Daihatsu', 'Cherade', 2, 'default.jpg'),
	(6, 'BYD', 'Sealion S8', 2, 'default.jpg'),
	(10, 'Mark\'s Renault', 'New Model 2026', 66, 'default.jpg'),
	(17, 'BYD', 'Seal', 20, '17_595769092442478221123814020.jpg'),
	(18, 'Toyota', 'Vitz', 23, '18_15275433883854986711789950995.jpg');
/*!40000 ALTER TABLE `vehicle` ENABLE KEYS */;


-- Dumping structure for table db_hnd71_web.vehicle_archive
CREATE TABLE IF NOT EXISTS `vehicle_archive` (
  `vid` int(11) NOT NULL AUTO_INCREMENT,
  `make` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `price` float NOT NULL,
  `picture` varchar(30) NOT NULL DEFAULT 'default.jpg',
  PRIMARY KEY (`vid`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC COMMENT='vehicle master table to store permanent information';

-- Dumping data for table db_hnd71_web.vehicle_archive: ~0 rows (approximately)
/*!40000 ALTER TABLE `vehicle_archive` DISABLE KEYS */;
INSERT INTO `vehicle_archive` (`vid`, `make`, `model`, `price`, `picture`) VALUES
	(5, 'BMW', 'i8', 30, 'default.jpg');
/*!40000 ALTER TABLE `vehicle_archive` ENABLE KEYS */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
