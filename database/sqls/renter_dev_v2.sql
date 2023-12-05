-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               5.7.33 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             12.4.0.6659
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for renter_dev
DROP DATABASE IF EXISTS `renter_dev`;
CREATE DATABASE IF NOT EXISTS `renter_dev` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `renter_dev`;

-- Dumping structure for table renter_dev.addresses
DROP TABLE IF EXISTS `addresses`;
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` int(10) unsigned DEFAULT NULL,
  `care_of` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `latitude` decimal(10,10) DEFAULT NULL,
  `longitude` decimal(10,10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.addresses: ~2 rows (approximately)
INSERT INTO `addresses` (`id`, `model`, `model_id`, `care_of`, `address`, `district`, `city`, `postal_code`, `country_id`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
	(1, NULL, NULL, NULL, 'Dhaka Uttara', 'Dhaka', 'Dhaka City', '1216', NULL, NULL, NULL, '2023-11-23 06:33:53', '2023-11-23 06:33:53'),
	(2, NULL, NULL, NULL, 'Dhaka Mirpur', 'Dhaka', 'Dhaka City', '1216', NULL, NULL, NULL, '2023-11-24 04:27:59', '2023-11-24 04:27:59'),
	(3, NULL, NULL, NULL, '232, Tejgaon, Dhaka', 'Dhaka', 'Dhaka', '1215', NULL, NULL, NULL, '2023-11-27 01:22:27', '2023-11-27 01:22:27');

-- Dumping structure for table renter_dev.apartments
DROP TABLE IF EXISTS `apartments`;
CREATE TABLE IF NOT EXISTS `apartments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `app_id` int(10) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `owner_type_id` int(10) unsigned NOT NULL COMMENT 'Related with statuses table.',
  `address_id` int(10) unsigned DEFAULT NULL,
  `creator_id` int(10) unsigned NOT NULL,
  `editor_id` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.apartments: ~2 rows (approximately)
INSERT INTO `apartments` (`id`, `app_id`, `name`, `owner_type_id`, `address_id`, `creator_id`, `editor_id`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Monsoon Villa', 3, 1, 1, NULL, '2023-11-23 06:33:53', '2023-11-23 06:33:53'),
	(2, 1, 'First Apartment', 3, 2, 1, NULL, '2023-11-24 04:27:59', '2023-11-24 04:27:59'),
	(3, 4, 'Ruhul Apartment', 3, 3, 4, NULL, '2023-11-27 01:22:27', '2023-11-27 01:22:27');

-- Dumping structure for table renter_dev.apartment_units
DROP TABLE IF EXISTS `apartment_units`;
CREATE TABLE IF NOT EXISTS `apartment_units` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `app_id` int(10) unsigned NOT NULL,
  `apartment_id` int(10) unsigned NOT NULL,
  `floor_id` int(10) unsigned NOT NULL COMMENT 'id from Status table',
  `unit_type_id` int(10) unsigned NOT NULL,
  `unit_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `square_feet` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_rental` tinyint(1) NOT NULL DEFAULT '0',
  `creator_id` int(10) unsigned DEFAULT NULL,
  `editor_id` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.apartment_units: ~11 rows (approximately)
INSERT INTO `apartment_units` (`id`, `app_id`, `apartment_id`, `floor_id`, `unit_type_id`, `unit_name`, `square_feet`, `is_rental`, `creator_id`, `editor_id`, `created_at`, `updated_at`) VALUES
	(1, 4, 3, 1, 1, '2A', 11000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(2, 4, 3, 1, 1, '2B', 12000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(3, 4, 3, 1, 1, '2C', 13000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(4, 4, 3, 1, 1, '2D', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(5, 4, 3, 1, 1, '3A', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(6, 4, 3, 1, 1, '3B', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(7, 4, 3, 1, 1, '3C', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(8, 4, 3, 1, 1, '3D', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(9, 4, 3, 1, 1, '4A', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(10, 4, 3, 1, 1, '4B', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(11, 4, 3, 1, 1, '4C', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL),
	(12, 4, 3, 1, 1, '4D', 14000.00, 1, 3, NULL, '2023-11-28 18:13:10', NULL);

-- Dumping structure for table renter_dev.applications
DROP TABLE IF EXISTS `applications`;
CREATE TABLE IF NOT EXISTS `applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.applications: ~2 rows (approximately)
INSERT INTO `applications` (`id`, `name`, `creator_id`, `created_at`, `updated_at`) VALUES
	(1, NULL, 1, '2023-11-16 06:07:26', '2023-11-16 06:07:26'),
	(3, NULL, 3, '2023-11-24 04:17:05', '2023-11-24 04:17:05'),
	(4, NULL, 4, '2023-11-27 01:17:21', '2023-11-27 01:17:21');

-- Dumping structure for table renter_dev.countries
DROP TABLE IF EXISTS `countries`;
CREATE TABLE IF NOT EXISTS `countries` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `capital` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizenship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `currency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_sub_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_symbol` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_decimals` int(11) DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `iso_3166_2` char(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `iso_3166_3` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `region_code` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `sub_region_code` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `eea` tinyint(1) NOT NULL DEFAULT '0',
  `calling_code` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flag` varchar(6) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `status_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `countries_id_index` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=895 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.countries: ~249 rows (approximately)
INSERT INTO `countries` (`id`, `capital`, `citizenship`, `country_code`, `currency`, `currency_code`, `currency_sub_unit`, `currency_symbol`, `currency_decimals`, `full_name`, `iso_3166_2`, `iso_3166_3`, `name`, `region_code`, `sub_region_code`, `eea`, `calling_code`, `flag`, `status`, `status_by`, `created_at`, `updated_at`) VALUES
	(4, 'Kabul', 'Afghan', '004', 'afghani', 'AFN', 'pul', '؋', 2, 'Islamic Republic of Afghanistan', 'AF', 'AFG', 'Afghanistan', '142', '034', 0, '93', 'AF.png', 1, 1, NULL, '2020-02-06 12:46:10'),
	(8, 'Tirana', 'Albanian', '008', 'lek', 'ALL', '(qindar (pl. qindarka))', 'Lek', 2, 'Republic of Albania', 'AL', 'ALB', 'Albania', '150', '039', 0, '355', 'AL.png', 1, NULL, NULL, '2017-12-12 20:56:36'),
	(10, 'Antartica', 'of Antartica', '010', '', '', '', '', 2, 'Antarctica', 'AQ', 'ATA', 'Antarctica', '', '', 0, '672', 'AQ.png', 1, NULL, NULL, NULL),
	(12, 'Algiers', 'Algerian', '012', 'Algerian dinar', 'DZD', 'centime', 'DZD', 2, 'People’s Democratic Republic of Algeria', 'DZ', 'DZA', 'Algeria', '002', '015', 0, '213', 'DZ.png', 1, NULL, NULL, '2017-12-12 22:31:22'),
	(16, 'Pago Pago', 'American Samoan', '016', 'US dollar', 'USD', 'cent', '$', 2, 'Territory of American', 'AS', 'ASM', 'American Samoa', '009', '061', 0, '1', 'AS.png', 1, NULL, NULL, NULL),
	(20, 'Andorra la Vella', 'Andorran', '020', 'euro', 'EUR', 'cent', '€', 2, 'Principality of Andorra', 'AD', 'AND', 'Andorra', '150', '039', 0, '376', 'AD.png', 1, NULL, NULL, NULL),
	(24, 'Luanda', 'Angolan', '024', 'kwanza', 'AOA', 'cêntimo', 'Kz', 2, 'Republic of Angola', 'AO', 'AGO', 'Angola', '002', '017', 0, '244', 'AO.png', 1, NULL, NULL, NULL),
	(28, 'St John’s', 'of Antigua and Barbuda', '028', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Antigua and Barbuda', 'AG', 'ATG', 'Antigua and Barbuda', '019', '029', 0, '1', 'AG.png', 1, NULL, NULL, NULL),
	(31, 'Baku', 'Azerbaijani', '031', 'Azerbaijani manat', 'AZN', 'kepik (inv.)', 'ман', 2, 'Republic of Azerbaijan', 'AZ', 'AZE', 'Azerbaijan', '142', '145', 0, '994', 'AZ.png', 1, NULL, NULL, '2017-12-12 22:31:24'),
	(32, 'Buenos Aires', 'Argentinian', '032', 'Argentine peso', 'ARS', 'centavo', '$', 2, 'Argentine Republic', 'AR', 'ARG', 'Argentina', '019', '005', 0, '54', 'AR.png', 1, 1, NULL, '2018-01-01 06:06:44'),
	(36, 'Canberra', 'Australian', '036', 'Australian dollar', 'AUD', 'cent', '$', 2, 'Commonwealth of Australia', 'AU', 'AUS', 'Australia', '009', '053', 0, '61', 'AU.png', 1, NULL, NULL, '2017-12-12 20:56:53'),
	(40, 'Vienna', 'Austrian', '040', 'euro', 'EUR', 'cent', '€', 2, 'Republic of Austria', 'AT', 'AUT', 'Austria', '150', '155', 1, '43', 'AT.png', 1, NULL, NULL, NULL),
	(44, 'Nassau', 'Bahamian', '044', 'Bahamian dollar', 'BSD', 'cent', '$', 2, 'Commonwealth of the Bahamas', 'BS', 'BHS', 'Bahamas', '019', '029', 0, '1', 'BS.png', 1, NULL, NULL, NULL),
	(48, 'Manama', 'Bahraini', '048', 'Bahraini dinar', 'BHD', 'fils (inv.)', 'BHD', 3, 'Kingdom of Bahrain', 'BH', 'BHR', 'Bahrain', '142', '145', 0, '973', 'BH.png', 1, NULL, NULL, NULL),
	(50, 'Dhaka', 'Bangladeshi', '050', 'taka (inv.)', 'BDT', 'poisha (inv.)', 'BDT', 2, 'People’s Republic of Bangladesh', 'BD', 'BGD', 'Bangladesh', '142', '034', 0, '880', 'BD.png', 1, NULL, NULL, '2017-12-12 20:29:10'),
	(51, 'Yerevan', 'Armenian', '051', 'dram (inv.)', 'AMD', 'luma', 'AMD', 2, 'Republic of Armenia', 'AM', 'ARM', 'Armenia', '142', '145', 0, '374', 'AM.png', 1, NULL, NULL, NULL),
	(52, 'Bridgetown', 'Barbadian', '052', 'Barbados dollar', 'BBD', 'cent', '$', 2, 'Barbados', 'BB', 'BRB', 'Barbados', '019', '029', 0, '1', 'BB.png', 1, NULL, NULL, NULL),
	(56, 'Brussels', 'Belgian', '056', 'euro', 'EUR', 'cent', '€', 2, 'Kingdom of Belgium', 'BE', 'BEL', 'Belgium', '150', '155', 1, '32', 'BE.png', 1, NULL, NULL, NULL),
	(60, 'Hamilton', 'Bermudian', '060', 'Bermuda dollar', 'BMD', 'cent', '$', 2, 'Bermuda', 'BM', 'BMU', 'Bermuda', '019', '021', 0, '1', 'BM.png', 1, NULL, NULL, NULL),
	(64, 'Thimphu', 'Bhutanese', '064', 'ngultrum (inv.)', 'BTN', 'chhetrum (inv.)', 'BTN', 2, 'Kingdom of Bhutan', 'BT', 'BTN', 'Bhutan', '142', '034', 0, '975', 'BT.png', 1, NULL, NULL, NULL),
	(68, 'Sucre (BO1)', 'Bolivian', '068', 'boliviano', 'BOB', 'centavo', '$b', 2, 'Plurinational State of Bolivia', 'BO', 'BOL', 'Bolivia', '019', '005', 0, '591', 'BO.png', 1, NULL, NULL, NULL),
	(70, 'Sarajevo', 'of Bosnia and Herzegovina', '070', 'convertible mark', 'BAM', 'fening', 'KM', 2, 'Bosnia and Herzegovina', 'BA', 'BIH', 'Bosnia and Herzegovina', '150', '039', 0, '387', 'BA.png', 1, NULL, NULL, NULL),
	(72, 'Gaborone', 'Botswanan', '072', 'pula (inv.)', 'BWP', 'thebe (inv.)', 'P', 2, 'Republic of Botswana', 'BW', 'BWA', 'Botswana', '002', '018', 0, '267', 'BW.png', 1, NULL, NULL, NULL),
	(74, 'Bouvet island', 'of Bouvet island', '074', '', '', '', 'kr', 2, 'Bouvet Island', 'BV', 'BVT', 'Bouvet Island', '', '', 0, '47', 'BV.png', 1, NULL, NULL, NULL),
	(76, 'Brasilia', 'Brazilian', '076', 'real (pl. reais)', 'BRL', 'centavo', 'R$', 2, 'Federative Republic of Brazil', 'BR', 'BRA', 'Brazil', '019', '005', 0, '55', 'BR.png', 1, NULL, NULL, '2017-12-12 20:50:19'),
	(84, 'Belmopan', 'Belizean', '084', 'Belize dollar', 'BZD', 'cent', 'BZ$', 2, 'Belize', 'BZ', 'BLZ', 'Belize', '019', '013', 0, '501', 'BZ.png', 1, NULL, NULL, NULL),
	(86, 'Diego Garcia', 'Changosian', '086', 'US dollar', 'USD', 'cent', '$', 2, 'British Indian Ocean Territory', 'IO', 'IOT', 'British Indian Ocean Territory', '', '', 0, '246', 'IO.png', 1, NULL, NULL, NULL),
	(90, 'Honiara', 'Solomon Islander', '090', 'Solomon Islands dollar', 'SBD', 'cent', '$', 2, 'Solomon Islands', 'SB', 'SLB', 'Solomon Islands', '009', '054', 0, '677', 'SB.png', 1, NULL, NULL, NULL),
	(92, 'Road Town', 'British Virgin Islander;', '092', 'US dollar', 'USD', 'cent', '$', 2, 'British Virgin Islands', 'VG', 'VGB', 'Virgin Islands, British', '019', '029', 0, '1', 'VG.png', 1, NULL, NULL, NULL),
	(96, 'Bandar Seri Begawan', 'Bruneian', '096', 'Brunei dollar', 'BND', 'sen (inv.)', '$', 2, 'Brunei Darussalam', 'BN', 'BRN', 'Brunei Darussalam', '142', '035', 0, '673', 'BN.png', 1, NULL, NULL, NULL),
	(100, 'Sofia', 'Bulgarian', '100', 'lev (pl. leva)', 'BGN', 'stotinka', 'лв', 2, 'Republic of Bulgaria', 'BG', 'BGR', 'Bulgaria', '150', '151', 1, '359', 'BG.png', 1, NULL, NULL, NULL),
	(104, 'Yangon', 'Burmese', '104', 'kyat', 'MMK', 'pya', 'K', 2, 'Union of Myanmar/', 'MM', 'MMR', 'Myanmar', '142', '035', 0, '95', 'MM.png', 1, 1, NULL, '2018-01-03 21:35:47'),
	(108, 'Bujumbura', 'Burundian', '108', 'Burundi franc', 'BIF', 'centime', 'BIF', 0, 'Republic of Burundi', 'BI', 'BDI', 'Burundi', '002', '014', 0, '257', 'BI.png', 1, NULL, NULL, NULL),
	(112, 'Minsk', 'Belarusian', '112', 'Belarusian rouble', 'BYR', 'kopek', 'p.', 2, 'Republic of Belarus', 'BY', 'BLR', 'Belarus', '150', '151', 0, '375', 'BY.png', 1, NULL, NULL, NULL),
	(116, 'Phnom Penh', 'Cambodian', '116', 'riel', 'KHR', 'sen (inv.)', '៛', 2, 'Kingdom of Cambodia', 'KH', 'KHM', 'Cambodia', '142', '035', 0, '855', 'KH.png', 1, NULL, NULL, NULL),
	(120, 'Yaoundé', 'Cameroonian', '120', 'CFA franc (BEAC)', 'XAF', 'centime', 'FCF', 0, 'Republic of Cameroon', 'CM', 'CMR', 'Cameroon', '002', '017', 0, '237', 'CM.png', 1, NULL, NULL, NULL),
	(124, 'Ottawa', 'Canadian', '124', 'Canadian dollar', 'CAD', 'cent', '$', 2, 'Canada', 'CA', 'CAN', 'Canada', '019', '021', 0, '1', 'CA.png', 1, NULL, NULL, '2017-12-12 20:57:10'),
	(132, 'Praia', 'Cape Verdean', '132', 'Cape Verde escudo', 'CVE', 'centavo', 'CVE', 2, 'Republic of Cape Verde', 'CV', 'CPV', 'Cape Verde', '002', '011', 0, '238', 'CV.png', 1, NULL, NULL, NULL),
	(136, 'George Town', 'Caymanian', '136', 'Cayman Islands dollar', 'KYD', 'cent', '$', 2, 'Cayman Islands', 'KY', 'CYM', 'Cayman Islands', '019', '029', 0, '1', 'KY.png', 1, NULL, NULL, NULL),
	(140, 'Bangui', 'Central African', '140', 'CFA franc (BEAC)', 'XAF', 'centime', 'CFA', 0, 'Central African Republic', 'CF', 'CAF', 'Central African Republic', '002', '017', 0, '236', 'CF.png', 1, NULL, NULL, NULL),
	(144, 'Colombo', 'Sri Lankan', '144', 'Sri Lankan rupee', 'LKR', 'cent', '₨', 2, 'Democratic Socialist Republic of Sri Lanka', 'LK', 'LKA', 'Sri Lanka', '142', '034', 0, '94', 'LK.png', 1, NULL, NULL, '2017-12-12 20:51:04'),
	(148, 'N’Djamena', 'Chadian', '148', 'CFA franc (BEAC)', 'XAF', 'centime', 'XAF', 0, 'Republic of Chad', 'TD', 'TCD', 'Chad', '002', '017', 0, '235', 'TD.png', 1, NULL, NULL, NULL),
	(152, 'Santiago', 'Chilean', '152', 'Chilean peso', 'CLP', 'centavo', 'CLP', 0, 'Republic of Chile', 'CL', 'CHL', 'Chile', '019', '005', 0, '56', 'CL.png', 1, NULL, NULL, NULL),
	(156, 'Beijing', 'Chinese', '156', 'renminbi-yuan (inv.)', 'CNY', 'jiao (10)', '¥', 2, 'People’s Republic of China', 'CN', 'CHN', 'China', '142', '030', 0, '86', 'CN.png', 1, NULL, NULL, '2017-12-12 20:57:21'),
	(158, 'Taipei', 'Taiwanese', '158', 'new Taiwan dollar', 'TWD', 'fen (inv.)', 'NT$', 2, 'Republic of China, Taiwan (TW1)', 'TW', 'TWN', 'Taiwan, Province of China', '142', '030', 0, '886', 'TW.png', 1, NULL, NULL, NULL),
	(162, 'Flying Fish Cove', 'Christmas Islander', '162', 'Australian dollar', 'AUD', 'cent', '$', 2, 'Christmas Island Territory', 'CX', 'CXR', 'Christmas Island', '', '', 0, '61', 'CX.png', 1, NULL, NULL, NULL),
	(166, 'Bantam', 'Cocos Islander', '166', 'Australian dollar', 'AUD', 'cent', '$', 2, 'Territory of Cocos (Keeling) Islands', 'CC', 'CCK', 'Cocos (Keeling) Islands', '', '', 0, '61', 'CC.png', 1, NULL, NULL, NULL),
	(170, 'Santa Fe de Bogotá', 'Colombian', '170', 'Colombian peso', 'COP', 'centavo', '$', 2, 'Republic of Colombia', 'CO', 'COL', 'Colombia', '019', '005', 0, '57', 'CO.png', 1, NULL, NULL, NULL),
	(174, 'Moroni', 'Comorian', '174', 'Comorian franc', 'KMF', '', 'KMF', 0, 'Union of the Comoros', 'KM', 'COM', 'Comoros', '002', '014', 0, '269', 'KM.png', 1, NULL, NULL, NULL),
	(175, 'Mamoudzou', 'Mahorais', '175', 'euro', 'EUR', 'cent', '€', 2, 'Departmental Collectivity of Mayotte', 'YT', 'MYT', 'Mayotte', '002', '014', 0, '262', 'YT.png', 1, NULL, NULL, NULL),
	(178, 'Brazzaville', 'Congolese', '178', 'CFA franc (BEAC)', 'XAF', 'centime', 'FCF', 0, 'Republic of the Congo', 'CG', 'COG', 'Congo', '002', '017', 0, '242', 'CG.png', 1, NULL, NULL, NULL),
	(180, 'Kinshasa', 'Congolese', '180', 'Congolese franc', 'CDF', 'centime', 'CDF', 2, 'Democratic Republic of the Congo', 'CD', 'COD', 'Congo (Democratic Republic)', '002', '017', 0, '243', 'CD.png', 1, NULL, NULL, NULL),
	(184, 'Avarua', 'Cook Islander', '184', 'New Zealand dollar', 'NZD', 'cent', '$', 2, 'Cook Islands', 'CK', 'COK', 'Cook Islands', '009', '061', 0, '682', 'CK.png', 1, NULL, NULL, NULL),
	(188, 'San José', 'Costa Rican', '188', 'Costa Rican colón (pl. colones)', 'CRC', 'céntimo', '₡', 2, 'Republic of Costa Rica', 'CR', 'CRI', 'Costa Rica', '019', '013', 0, '506', 'CR.png', 1, NULL, NULL, NULL),
	(191, 'Zagreb', 'Croatian', '191', 'kuna (inv.)', 'HRK', 'lipa (inv.)', 'kn', 2, 'Republic of Croatia', 'HR', 'HRV', 'Croatia', '150', '039', 1, '385', 'HR.png', 1, NULL, NULL, NULL),
	(192, 'Havana', 'Cuban', '192', 'Cuban peso', 'CUP', 'centavo', '₱', 2, 'Republic of Cuba', 'CU', 'CUB', 'Cuba', '019', '029', 0, '53', 'CU.png', 1, NULL, NULL, NULL),
	(196, 'Nicosia', 'Cypriot', '196', 'euro', 'EUR', 'cent', 'CYP', 2, 'Republic of Cyprus', 'CY', 'CYP', 'Cyprus', '142', '145', 1, '357', 'CY.png', 1, NULL, NULL, NULL),
	(203, 'Prague', 'Czech', '203', 'Czech koruna (pl. koruny)', 'CZK', 'halér', 'Kč', 2, 'Czech Republic', 'CZ', 'CZE', 'Czech Republic', '150', '151', 1, '420', 'CZ.png', 1, NULL, NULL, NULL),
	(204, 'Porto Novo (BJ1)', 'Beninese', '204', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Republic of Benin', 'BJ', 'BEN', 'Benin', '002', '011', 0, '229', 'BJ.png', 1, NULL, NULL, NULL),
	(208, 'Copenhagen', 'Danish', '208', 'Danish krone', 'DKK', 'øre (inv.)', 'kr', 2, 'Kingdom of Denmark', 'DK', 'DNK', 'Denmark', '150', '154', 1, '45', 'DK.png', 1, NULL, NULL, NULL),
	(212, 'Roseau', 'Dominican', '212', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Commonwealth of Dominica', 'DM', 'DMA', 'Dominica', '019', '029', 0, '1', 'DM.png', 1, NULL, NULL, NULL),
	(214, 'Santo Domingo', 'Dominican', '214', 'Dominican peso', 'DOP', 'centavo', 'RD$', 2, 'Dominican Republic', 'DO', 'DOM', 'Dominican Republic', '019', '029', 0, '1', 'DO.png', 1, NULL, NULL, NULL),
	(218, 'Quito', 'Ecuadorian', '218', 'US dollar', 'USD', 'cent', '$', 2, 'Republic of Ecuador', 'EC', 'ECU', 'Ecuador', '019', '005', 0, '593', 'EC.png', 1, NULL, NULL, NULL),
	(222, 'San Salvador', 'Salvadoran', '222', 'Salvadorian colón (pl. colones)', 'SVC', 'centavo', '$', 2, 'Republic of El Salvador', 'SV', 'SLV', 'El Salvador', '019', '013', 0, '503', 'SV.png', 1, NULL, NULL, NULL),
	(226, 'Malabo', 'Equatorial Guinean', '226', 'CFA franc (BEAC)', 'XAF', 'centime', 'FCF', 2, 'Republic of Equatorial Guinea', 'GQ', 'GNQ', 'Equatorial Guinea', '002', '017', 0, '240', 'GQ.png', 1, NULL, NULL, NULL),
	(231, 'Addis Ababa', 'Ethiopian', '231', 'birr (inv.)', 'ETB', 'cent', 'ETB', 2, 'Federal Democratic Republic of Ethiopia', 'ET', 'ETH', 'Ethiopia', '002', '014', 0, '251', 'ET.png', 1, NULL, NULL, NULL),
	(232, 'Asmara', 'Eritrean', '232', 'nakfa', 'ERN', 'cent', 'Nfk', 2, 'State of Eritrea', 'ER', 'ERI', 'Eritrea', '002', '014', 0, '291', 'ER.png', 1, NULL, NULL, NULL),
	(233, 'Tallinn', 'Estonian', '233', 'euro', 'EUR', 'cent', 'kr', 2, 'Republic of Estonia', 'EE', 'EST', 'Estonia', '150', '154', 1, '372', 'EE.png', 1, NULL, NULL, NULL),
	(234, 'Tórshavn', 'Faeroese', '234', 'Danish krone', 'DKK', 'øre (inv.)', 'kr', 2, 'Faeroe Islands', 'FO', 'FRO', 'Faroe Islands', '150', '154', 0, '298', 'FO.png', 0, 6, NULL, '2020-05-12 11:56:13'),
	(238, 'Stanley', 'Falkland Islander', '238', 'Falkland Islands pound', 'FKP', 'new penny', '£', 2, 'Falkland Islands', 'FK', 'FLK', 'Falkland Islands (Malvinas)', '019', '005', 0, '500', 'FK.png', 0, 6, NULL, '2020-05-12 11:56:11'),
	(239, 'King Edward Point (Grytviken)', 'of South Georgia and the South Sandwich Islands', '239', '', '', '', '£', 2, 'South Georgia and the South Sandwich Islands', 'GS', 'SGS', 'South Georgia and the South Sandwich Islands', '', '', 0, '44', 'GS.png', 0, 6, NULL, '2020-05-12 11:56:09'),
	(242, 'Suva', 'Fijian', '242', 'Fiji dollar', 'FJD', 'cent', '$', 2, 'Republic of Fiji', 'FJ', 'FJI', 'Fiji', '009', '054', 0, '679', 'FJ.png', 1, NULL, NULL, NULL),
	(246, 'Helsinki', 'Finnish', '246', 'euro', 'EUR', 'cent', '€', 2, 'Republic of Finland', 'FI', 'FIN', 'Finland', '150', '154', 1, '358', 'FI.png', 1, NULL, NULL, '2017-12-12 20:57:54'),
	(248, 'Mariehamn', 'Åland Islander', '248', 'euro', 'EUR', 'cent', NULL, NULL, 'Åland Islands', 'AX', 'ALA', 'Åland Islands', '150', '154', 0, '358', NULL, 0, 6, NULL, '2020-05-12 11:56:06'),
	(250, 'Paris', 'French', '250', 'euro', 'EUR', 'cent', '€', 2, 'French Republic', 'FR', 'FRA', 'France', '150', '155', 1, '33', 'FR.png', 1, NULL, NULL, NULL),
	(254, 'Cayenne', 'Guianese', '254', 'euro', 'EUR', 'cent', '€', 2, 'French Guiana', 'GF', 'GUF', 'French Guiana', '019', '005', 0, '594', 'GF.png', 0, 6, NULL, '2020-05-12 11:56:05'),
	(258, 'Papeete', 'Polynesian', '258', 'CFP franc', 'XPF', 'centime', 'XPF', 0, 'French Polynesia', 'PF', 'PYF', 'French Polynesia', '009', '061', 0, '689', 'PF.png', 0, 6, NULL, '2020-05-12 11:56:00'),
	(260, 'Port-aux-Francais', 'of French Southern and Antarctic Lands', '260', 'euro', 'EUR', 'cent', '€', 2, 'French Southern and Antarctic Lands', 'TF', 'ATF', 'French Southern Territories', '', '', 0, '33', 'TF.png', 0, 6, NULL, '2020-05-12 11:55:59'),
	(262, 'Djibouti', 'Djiboutian', '262', 'Djibouti franc', 'DJF', '', 'DJF', 0, 'Republic of Djibouti', 'DJ', 'DJI', 'Djibouti', '002', '014', 0, '253', 'DJ.png', 1, NULL, NULL, NULL),
	(266, 'Libreville', 'Gabonese', '266', 'CFA franc (BEAC)', 'XAF', 'centime', 'FCF', 0, 'Gabonese Republic', 'GA', 'GAB', 'Gabon', '002', '017', 0, '241', 'GA.png', 1, NULL, NULL, NULL),
	(268, 'Tbilisi', 'Georgian', '268', 'lari', 'GEL', 'tetri (inv.)', 'GEL', 2, 'Georgia', 'GE', 'GEO', 'Georgia', '142', '145', 0, '995', 'GE.png', 1, NULL, NULL, NULL),
	(270, 'Banjul', 'Gambian', '270', 'dalasi (inv.)', 'GMD', 'butut', 'D', 2, 'Republic of the Gambia', 'GM', 'GMB', 'Gambia', '002', '011', 0, '220', 'GM.png', 1, NULL, NULL, NULL),
	(275, NULL, 'Palestinian', '275', NULL, NULL, NULL, '₪', 2, NULL, 'PS', 'PSE', 'Palestinian Territory, Occupied', '142', '145', 0, '970', 'PS.png', 0, 6, NULL, '2020-05-12 11:55:55'),
	(276, 'Berlin', 'German', '276', 'euro', 'EUR', 'cent', '€', 2, 'Federal Republic of Germany', 'DE', 'DEU', 'Germany', '150', '155', 1, '49', 'DE.png', 1, NULL, NULL, '2017-12-12 20:58:14'),
	(288, 'Accra', 'Ghanaian', '288', 'Ghana cedi', 'GHS', 'pesewa', '¢', 2, 'Republic of Ghana', 'GH', 'GHA', 'Ghana', '002', '011', 0, '233', 'GH.png', 1, NULL, NULL, NULL),
	(292, 'Gibraltar', 'Gibraltarian', '292', 'Gibraltar pound', 'GIP', 'penny', '£', 2, 'Gibraltar', 'GI', 'GIB', 'Gibraltar', '150', '039', 0, '350', 'GI.png', 1, NULL, NULL, NULL),
	(296, 'Tarawa', 'Kiribatian', '296', 'Australian dollar', 'AUD', 'cent', '$', 2, 'Republic of Kiribati', 'KI', 'KIR', 'Kiribati', '009', '057', 0, '686', 'KI.png', 1, NULL, NULL, NULL),
	(300, 'Athens', 'Greek', '300', 'euro', 'EUR', 'cent', '€', 2, 'Hellenic Republic', 'GR', 'GRC', 'Greece', '150', '039', 1, '30', 'GR.png', 1, NULL, NULL, NULL),
	(304, 'Nuuk', 'Greenlander', '304', 'Danish krone', 'DKK', 'øre (inv.)', 'kr', 2, 'Greenland', 'GL', 'GRL', 'Greenland', '019', '021', 0, '299', 'GL.png', 1, NULL, NULL, NULL),
	(308, 'St George’s', 'Grenadian', '308', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Grenada', 'GD', 'GRD', 'Grenada', '019', '029', 0, '1', 'GD.png', 1, NULL, NULL, NULL),
	(312, 'Basse Terre', 'Guadeloupean', '312', 'euro', 'EUR', 'cent', '€', 2, 'Guadeloupe', 'GP', 'GLP', 'Guadeloupe', '019', '029', 0, '590', 'GP.png', 1, NULL, NULL, NULL),
	(316, 'Agaña (Hagåtña)', 'Guamanian', '316', 'US dollar', 'USD', 'cent', '$', 2, 'Territory of Guam', 'GU', 'GUM', 'Guam', '009', '057', 0, '1', 'GU.png', 1, NULL, NULL, NULL),
	(320, 'Guatemala City', 'Guatemalan', '320', 'quetzal (pl. quetzales)', 'GTQ', 'centavo', 'Q', 2, 'Republic of Guatemala', 'GT', 'GTM', 'Guatemala', '019', '013', 0, '502', 'GT.png', 1, NULL, NULL, NULL),
	(324, 'Conakry', 'Guinean', '324', 'Guinean franc', 'GNF', '', 'GNF', 0, 'Republic of Guinea', 'GN', 'GIN', 'Guinea', '002', '011', 0, '224', 'GN.png', 1, NULL, NULL, NULL),
	(328, 'Georgetown', 'Guyanese', '328', 'Guyana dollar', 'GYD', 'cent', '$', 2, 'Cooperative Republic of Guyana', 'GY', 'GUY', 'Guyana', '019', '005', 0, '592', 'GY.png', 1, NULL, NULL, NULL),
	(332, 'Port-au-Prince', 'Haitian', '332', 'gourde', 'HTG', 'centime', 'G', 2, 'Republic of Haiti', 'HT', 'HTI', 'Haiti', '019', '029', 0, '509', 'HT.png', 1, NULL, NULL, NULL),
	(334, 'Territory of Heard Island and McDonald Islands', 'of Territory of Heard Island and McDonald Islands', '334', '', '', '', '$', 2, 'Territory of Heard Island and McDonald Islands', 'HM', 'HMD', 'Heard Island and McDonald Islands', '', '', 0, '61', 'HM.png', 0, 6, NULL, '2020-05-12 11:55:46'),
	(336, 'Vatican City', 'of the Holy See/of the Vatican', '336', 'euro', 'EUR', 'cent', '€', 2, 'the Holy See/ Vatican City State', 'VA', 'VAT', 'Holy See (Vatican City State)', '150', '039', 0, '39', 'VA.png', 0, 6, NULL, '2020-05-12 11:55:48'),
	(340, 'Tegucigalpa', 'Honduran', '340', 'lempira', 'HNL', 'centavo', 'L', 2, 'Republic of Honduras', 'HN', 'HND', 'Honduras', '019', '013', 0, '504', 'HN.png', 1, NULL, NULL, NULL),
	(344, '(HK3)', 'Hong Kong Chinese', '344', 'Hong Kong dollar', 'HKD', 'cent', '$', 2, 'Hong Kong Special Administrative Region of the People’s Republic of China (HK2)', 'HK', 'HKG', 'Hong Kong', '142', '030', 0, '852', 'HK.png', 1, NULL, NULL, NULL),
	(348, 'Budapest', 'Hungarian', '348', 'forint (inv.)', 'HUF', '(fillér (inv.))', 'Ft', 2, 'Republic of Hungary', 'HU', 'HUN', 'Hungary', '150', '151', 1, '36', 'HU.png', 1, NULL, NULL, NULL),
	(352, 'Reykjavik', 'Icelander', '352', 'króna (pl. krónur)', 'ISK', '', 'kr', 0, 'Republic of Iceland', 'IS', 'ISL', 'Iceland', '150', '154', 0, '354', 'IS.png', 1, NULL, NULL, NULL),
	(356, 'New Delhi', 'Indian', '356', 'Indian rupee', 'INR', 'paisa', '₹', 2, 'Republic of India', 'IN', 'IND', 'India', '142', '034', 0, '91', 'IN.png', 1, NULL, NULL, '2017-12-12 20:58:19'),
	(360, 'Jakarta', 'Indonesian', '360', 'Indonesian rupiah (inv.)', 'IDR', 'sen (inv.)', 'Rp', 2, 'Republic of Indonesia', 'ID', 'IDN', 'Indonesia', '142', '035', 0, '62', 'ID.png', 1, NULL, NULL, NULL),
	(364, 'Tehran', 'Iranian', '364', 'Iranian rial', 'IRR', '(dinar) (IR1)', '﷼', 2, 'Islamic Republic of Iran', 'IR', 'IRN', 'Iran', '142', '034', 0, '98', 'IR.png', 1, NULL, NULL, NULL),
	(368, 'Baghdad', 'Iraqi', '368', 'Iraqi dinar', 'IQD', 'fils (inv.)', 'IQD', 3, 'Republic of Iraq', 'IQ', 'IRQ', 'Iraq', '142', '145', 0, '964', 'IQ.png', 1, NULL, NULL, NULL),
	(372, 'Dublin', 'Irish', '372', 'euro', 'EUR', 'cent', '€', 2, 'Ireland (IE1)', 'IE', 'IRL', 'Ireland', '150', '154', 1, '353', 'IE.png', 1, NULL, NULL, NULL),
	(376, '(IL1)', 'Israeli', '376', 'shekel', 'ILS', 'agora', '₪', 2, 'State of Israel', 'IL', 'ISR', 'Israel', '142', '145', 0, '972', 'IL.png', 1, NULL, NULL, NULL),
	(380, 'Rome', 'Italian', '380', 'euro', 'EUR', 'cent', '€', 2, 'Italian Republic', 'IT', 'ITA', 'Italy', '150', '039', 1, '39', 'IT.png', 1, 1, NULL, '2018-01-01 06:08:47'),
	(384, 'Yamoussoukro (CI1)', 'Ivorian', '384', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Republic of Côte d’Ivoire', 'CI', 'CIV', 'Côte d\'Ivoire', '002', '011', 0, '225', 'CI.png', 1, NULL, NULL, NULL),
	(388, 'Kingston', 'Jamaican', '388', 'Jamaica dollar', 'JMD', 'cent', '$', 2, 'Jamaica', 'JM', 'JAM', 'Jamaica', '019', '029', 0, '1', 'JM.png', 1, NULL, NULL, NULL),
	(392, 'Tokyo', 'Japanese', '392', 'yen (inv.)', 'JPY', '(sen (inv.)) (JP1)', '¥', 0, 'Japan', 'JP', 'JPN', 'Japan', '142', '030', 0, '81', 'JP.png', 1, NULL, NULL, '2017-12-12 20:58:31'),
	(398, 'Astana', 'Kazakh', '398', 'tenge (inv.)', 'KZT', 'tiyn', 'лв', 2, 'Republic of Kazakhstan', 'KZ', 'KAZ', 'Kazakhstan', '142', '143', 0, '7', 'KZ.png', 1, NULL, NULL, NULL),
	(400, 'Amman', 'Jordanian', '400', 'Jordanian dinar', 'JOD', '100 qirsh', 'JOD', 2, 'Hashemite Kingdom of Jordan', 'JO', 'JOR', 'Jordan', '142', '145', 0, '962', 'JO.png', 1, NULL, NULL, NULL),
	(404, 'Nairobi', 'Kenyan', '404', 'Kenyan shilling', 'KES', 'cent', 'KES', 2, 'Republic of Kenya', 'KE', 'KEN', 'Kenya', '002', '014', 0, '254', 'KE.png', 1, NULL, NULL, NULL),
	(408, 'Pyongyang', 'North Korean', '408', 'North Korean won (inv.)', 'KPW', 'chun (inv.)', '₩', 2, 'Democratic People’s Republic of Korea', 'KP', 'PRK', 'Korea (North)', '142', '030', 0, '850', 'KP.png', 1, 1, NULL, '2018-01-01 06:08:40'),
	(410, 'Seoul', 'South Korean', '410', 'South Korean won (inv.)', 'KRW', '(chun (inv.))', '₩', 0, 'Republic of Korea', 'KR', 'KOR', 'Korea (South)', '142', '030', 0, '82', 'KR.png', 1, NULL, NULL, '2017-12-12 20:58:42'),
	(414, 'Kuwait City', 'Kuwaiti', '414', 'Kuwaiti dinar', 'KWD', 'fils (inv.)', 'KWD', 3, 'State of Kuwait', 'KW', 'KWT', 'Kuwait', '142', '145', 0, '965', 'KW.png', 1, NULL, NULL, NULL),
	(417, 'Bishkek', 'Kyrgyz', '417', 'som', 'KGS', 'tyiyn', 'лв', 2, 'Kyrgyz Republic', 'KG', 'KGZ', 'Kyrgyzstan', '142', '143', 0, '996', 'KG.png', 1, NULL, NULL, NULL),
	(418, 'Vientiane', 'Lao', '418', 'kip (inv.)', 'LAK', '(at (inv.))', '₭', 0, 'Lao People’s Democratic Republic', 'LA', 'LAO', 'Lao ', '142', '035', 0, '856', 'LA.png', 0, 6, NULL, '2020-05-12 11:56:53'),
	(422, 'Beirut', 'Lebanese', '422', 'Lebanese pound', 'LBP', '(piastre)', '£', 2, 'Lebanese Republic', 'LB', 'LBN', 'Lebanon', '142', '145', 0, '961', 'LB.png', 1, NULL, NULL, NULL),
	(426, 'Maseru', 'Basotho', '426', 'loti (pl. maloti)', 'LSL', 'sente', 'L', 2, 'Kingdom of Lesotho', 'LS', 'LSO', 'Lesotho', '002', '018', 0, '266', 'LS.png', 1, NULL, NULL, NULL),
	(428, 'Riga', 'Latvian', '428', 'euro', 'EUR', 'cent', 'Ls', 2, 'Republic of Latvia', 'LV', 'LVA', 'Latvia', '150', '154', 1, '371', 'LV.png', 1, NULL, NULL, NULL),
	(430, 'Monrovia', 'Liberian', '430', 'Liberian dollar', 'LRD', 'cent', '$', 2, 'Republic of Liberia', 'LR', 'LBR', 'Liberia', '002', '011', 0, '231', 'LR.png', 1, NULL, NULL, NULL),
	(434, 'Tripoli', 'Libyan', '434', 'Libyan dinar', 'LYD', 'dirham', 'LYD', 3, 'Socialist People’s Libyan Arab Jamahiriya', 'LY', 'LBY', 'Libya', '002', '015', 0, '218', 'LY.png', 1, NULL, NULL, NULL),
	(438, 'Vaduz', 'Liechtensteiner', '438', 'Swiss franc', 'CHF', 'centime', 'CHF', 2, 'Principality of Liechtenstein', 'LI', 'LIE', 'Liechtenstein', '150', '155', 0, '423', 'LI.png', 1, NULL, NULL, NULL),
	(440, 'Vilnius', 'Lithuanian', '440', 'euro', 'EUR', 'cent', 'Lt', 2, 'Republic of Lithuania', 'LT', 'LTU', 'Lithuania', '150', '154', 1, '370', 'LT.png', 1, NULL, NULL, NULL),
	(442, 'Luxembourg', 'Luxembourger', '442', 'euro', 'EUR', 'cent', '€', 2, 'Grand Duchy of Luxembourg', 'LU', 'LUX', 'Luxembourg', '150', '155', 1, '352', 'LU.png', 1, NULL, NULL, NULL),
	(446, 'Macao (MO3)', 'Macanese', '446', 'pataca', 'MOP', 'avo', 'MOP', 2, 'Macao Special Administrative Region of the People’s Republic of China (MO2)', 'MO', 'MAC', 'Macao', '142', '030', 0, '853', 'MO.png', 1, NULL, NULL, NULL),
	(450, 'Antananarivo', 'Malagasy', '450', 'ariary', 'MGA', 'iraimbilanja (inv.)', 'MGA', 2, 'Republic of Madagascar', 'MG', 'MDG', 'Madagascar', '002', '014', 0, '261', 'MG.png', 1, NULL, NULL, NULL),
	(454, 'Lilongwe', 'Malawian', '454', 'Malawian kwacha (inv.)', 'MWK', 'tambala (inv.)', 'MK', 2, 'Republic of Malawi', 'MW', 'MWI', 'Malawi', '002', '014', 0, '265', 'MW.png', 1, NULL, NULL, NULL),
	(458, 'Kuala Lumpur (MY1)', 'Malaysian', '458', 'ringgit (inv.)', 'MYR', 'sen (inv.)', 'RM', 2, 'Malaysia', 'MY', 'MYS', 'Malaysia', '142', '035', 0, '60', 'MY.png', 1, NULL, NULL, '2017-12-12 20:58:47'),
	(462, 'Malé', 'Maldivian', '462', 'rufiyaa', 'MVR', 'laari (inv.)', 'Rf', 2, 'Republic of Maldives', 'MV', 'MDV', 'Maldives', '142', '034', 0, '960', 'MV.png', 1, NULL, NULL, NULL),
	(466, 'Bamako', 'Malian', '466', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Republic of Mali', 'ML', 'MLI', 'Mali', '002', '011', 0, '223', 'ML.png', 1, NULL, NULL, NULL),
	(470, 'Valletta', 'Maltese', '470', 'euro', 'EUR', 'cent', 'MTL', 2, 'Republic of Malta', 'MT', 'MLT', 'Malta', '150', '039', 1, '356', 'MT.png', 1, NULL, NULL, NULL),
	(474, 'Fort-de-France', 'Martinican', '474', 'euro', 'EUR', 'cent', '€', 2, 'Martinique', 'MQ', 'MTQ', 'Martinique', '019', '029', 0, '596', 'MQ.png', 1, NULL, NULL, NULL),
	(478, 'Nouakchott', 'Mauritanian', '478', 'ouguiya', 'MRO', 'khoum', 'UM', 2, 'Islamic Republic of Mauritania', 'MR', 'MRT', 'Mauritania', '002', '011', 0, '222', 'MR.png', 1, NULL, NULL, NULL),
	(480, 'Port Louis', 'Mauritian', '480', 'Mauritian rupee', 'MUR', 'cent', '₨', 2, 'Republic of Mauritius', 'MU', 'MUS', 'Mauritius', '002', '014', 0, '230', 'MU.png', 1, NULL, NULL, NULL),
	(484, 'Mexico City', 'Mexican', '484', 'Mexican peso', 'MXN', 'centavo', '$', 2, 'United Mexican States', 'MX', 'MEX', 'Mexico', '019', '013', 0, '52', 'MX.png', 1, NULL, NULL, NULL),
	(492, 'Monaco', 'Monegasque', '492', 'euro', 'EUR', 'cent', '€', 2, 'Principality of Monaco', 'MC', 'MCO', 'Monaco', '150', '155', 0, '377', 'MC.png', 1, NULL, NULL, NULL),
	(496, 'Ulan Bator', 'Mongolian', '496', 'tugrik', 'MNT', 'möngö (inv.)', '₮', 2, 'Mongolia', 'MN', 'MNG', 'Mongolia', '142', '030', 0, '976', 'MN.png', 1, NULL, NULL, NULL),
	(498, 'Chisinau', 'Moldovan', '498', 'Moldovan leu (pl. lei)', 'MDL', 'ban', 'MDL', 2, 'Republic of Moldova', 'MD', 'MDA', 'Moldova', '150', '151', 0, '373', 'MD.png', 1, NULL, NULL, NULL),
	(499, 'Podgorica', 'Montenegrin', '499', 'euro', 'EUR', 'cent', '€', 2, 'Montenegro', 'ME', 'MNE', 'Montenegro', '150', '039', 0, '382', 'ME.png', 1, NULL, NULL, NULL),
	(500, 'Plymouth (MS2)', 'Montserratian', '500', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Montserrat', 'MS', 'MSR', 'Montserrat', '019', '029', 0, '1', 'MS.png', 1, NULL, NULL, NULL),
	(504, 'Rabat', 'Moroccan', '504', 'Moroccan dirham', 'MAD', 'centime', 'MAD', 2, 'Kingdom of Morocco', 'MA', 'MAR', 'Morocco', '002', '015', 0, '212', 'MA.png', 1, NULL, NULL, NULL),
	(508, 'Maputo', 'Mozambican', '508', 'metical', 'MZN', 'centavo', 'MT', 2, 'Republic of Mozambique', 'MZ', 'MOZ', 'Mozambique', '002', '014', 0, '258', 'MZ.png', 1, NULL, NULL, NULL),
	(512, 'Muscat', 'Omani', '512', 'Omani rial', 'OMR', 'baiza', '﷼', 3, 'Sultanate of Oman', 'OM', 'OMN', 'Oman', '142', '145', 0, '968', 'OM.png', 1, NULL, NULL, NULL),
	(516, 'Windhoek', 'Namibian', '516', 'Namibian dollar', 'NAD', 'cent', '$', 2, 'Republic of Namibia', 'NA', 'NAM', 'Namibia', '002', '018', 0, '264', 'NA.png', 1, NULL, NULL, NULL),
	(520, 'Yaren', 'Nauruan', '520', 'Australian dollar', 'AUD', 'cent', '$', 2, 'Republic of Nauru', 'NR', 'NRU', 'Nauru', '009', '057', 0, '674', 'NR.png', 1, NULL, NULL, NULL),
	(524, 'Kathmandu', 'Nepalese', '524', 'Nepalese rupee', 'NPR', 'paisa (inv.)', '₨', 2, 'Nepal', 'NP', 'NPL', 'Nepal', '142', '034', 0, '977', 'NP.png', 1, NULL, NULL, NULL),
	(528, 'Amsterdam (NL2)', 'Dutch', '528', 'euro', 'EUR', 'cent', '€', 2, 'Kingdom of the Netherlands', 'NL', 'NLD', 'Netherlands', '150', '155', 1, '31', 'NL.png', 1, NULL, NULL, NULL),
	(531, 'Willemstad', 'Curaçaoan', '531', 'Netherlands Antillean guilder (CW1)', 'ANG', 'cent', NULL, NULL, 'Curaçao', 'CW', 'CUW', 'Curaçao', '019', '029', 0, '599', NULL, 1, NULL, NULL, NULL),
	(533, 'Oranjestad', 'Aruban', '533', 'Aruban guilder', 'AWG', 'cent', 'ƒ', 2, 'Aruba', 'AW', 'ABW', 'Aruba', '019', '029', 0, '297', 'AW.png', 1, NULL, NULL, NULL),
	(534, 'Philipsburg', 'Sint Maartener', '534', 'Netherlands Antillean guilder (SX1)', 'ANG', 'cent', NULL, NULL, 'Sint Maarten', 'SX', 'SXM', 'Sint Maarten (Dutch part)', '019', '029', 0, '721', NULL, 0, 6, NULL, '2020-05-12 11:57:08'),
	(535, NULL, 'of Bonaire, Sint Eustatius and Saba', '535', 'US dollar', 'USD', 'cent', NULL, NULL, NULL, 'BQ', 'BES', 'Bonaire, Sint Eustatius and Saba', '019', '029', 0, '599', NULL, 0, 6, NULL, '2020-05-12 11:57:15'),
	(540, 'Nouméa', 'New Caledonian', '540', 'CFP franc', 'XPF', 'centime', 'XPF', 0, 'New Caledonia', 'NC', 'NCL', 'New Caledonia', '009', '054', 0, '687', 'NC.png', 1, NULL, NULL, NULL),
	(548, 'Port Vila', 'Vanuatuan', '548', 'vatu (inv.)', 'VUV', '', 'Vt', 0, 'Republic of Vanuatu', 'VU', 'VUT', 'Vanuatu', '009', '054', 0, '678', 'VU.png', 1, NULL, NULL, NULL),
	(554, 'Wellington', 'New Zealander', '554', 'New Zealand dollar', 'NZD', 'cent', '$', 2, 'New Zealand', 'NZ', 'NZL', 'New Zealand', '009', '053', 0, '64', 'NZ.png', 1, NULL, NULL, '2017-12-12 20:59:09'),
	(558, 'Managua', 'Nicaraguan', '558', 'córdoba oro', 'NIO', 'centavo', 'C$', 2, 'Republic of Nicaragua', 'NI', 'NIC', 'Nicaragua', '019', '013', 0, '505', 'NI.png', 1, NULL, NULL, NULL),
	(562, 'Niamey', 'Nigerien', '562', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Republic of Niger', 'NE', 'NER', 'Niger', '002', '011', 0, '227', 'NE.png', 1, NULL, NULL, NULL),
	(566, 'Abuja', 'Nigerian', '566', 'naira (inv.)', 'NGN', 'kobo (inv.)', '₦', 2, 'Federal Republic of Nigeria', 'NG', 'NGA', 'Nigeria', '002', '011', 0, '234', 'NG.png', 1, NULL, NULL, NULL),
	(570, 'Alofi', 'Niuean', '570', 'New Zealand dollar', 'NZD', 'cent', '$', 2, 'Niue', 'NU', 'NIU', 'Niue', '009', '061', 0, '683', 'NU.png', 1, NULL, NULL, NULL),
	(574, 'Kingston', 'Norfolk Islander', '574', 'Australian dollar', 'AUD', 'cent', '$', 2, 'Territory of Norfolk Island', 'NF', 'NFK', 'Norfolk Island', '009', '053', 0, '672', 'NF.png', 1, NULL, NULL, NULL),
	(578, 'Oslo', 'Norwegian', '578', 'Norwegian krone (pl. kroner)', 'NOK', 'øre (inv.)', 'kr', 2, 'Kingdom of Norway', 'NO', 'NOR', 'Norway', '150', '154', 0, '47', 'NO.png', 1, NULL, NULL, NULL),
	(580, 'Saipan', 'Northern Mariana Islander', '580', 'US dollar', 'USD', 'cent', '$', 2, 'Commonwealth of the Northern Mariana Islands', 'MP', 'MNP', 'Northern Mariana Islands', '009', '057', 0, '1', 'MP.png', 1, NULL, NULL, NULL),
	(581, 'United States Minor Outlying Islands', 'of United States Minor Outlying Islands', '581', 'US dollar', 'USD', 'cent', '$', 2, 'United States Minor Outlying Islands', 'UM', 'UMI', 'United States Minor Outlying Islands', '', '', 0, '1', 'UM.png', 0, 6, NULL, '2020-05-12 11:57:19'),
	(583, 'Palikir', 'Micronesian', '583', 'US dollar', 'USD', 'cent', '$', 2, 'Federated States of Micronesia', 'FM', 'FSM', 'Micronesia, Federated States of', '009', '057', 0, '691', 'FM.png', 0, 6, NULL, '2020-05-12 11:57:29'),
	(584, 'Majuro', 'Marshallese', '584', 'US dollar', 'USD', 'cent', '$', 2, 'Republic of the Marshall Islands', 'MH', 'MHL', 'Marshall Islands', '009', '057', 0, '692', 'MH.png', 1, NULL, NULL, NULL),
	(585, 'Melekeok', 'Palauan', '585', 'US dollar', 'USD', 'cent', '$', 2, 'Republic of Palau', 'PW', 'PLW', 'Palau', '009', '057', 0, '680', 'PW.png', 1, NULL, NULL, NULL),
	(586, 'Islamabad', 'Pakistani', '586', 'Pakistani rupee', 'PKR', 'paisa', '₨', 2, 'Islamic Republic of Pakistan', 'PK', 'PAK', 'Pakistan', '142', '034', 0, '92', 'PK.png', 1, NULL, NULL, NULL),
	(591, 'Panama City', 'Panamanian', '591', 'balboa', 'PAB', 'centésimo', 'B/.', 2, 'Republic of Panama', 'PA', 'PAN', 'Panama', '019', '013', 0, '507', 'PA.png', 1, NULL, NULL, NULL),
	(598, 'Port Moresby', 'Papua New Guinean', '598', 'kina (inv.)', 'PGK', 'toea (inv.)', 'PGK', 2, 'Independent State of Papua New Guinea', 'PG', 'PNG', 'Papua New Guinea', '009', '054', 0, '675', 'PG.png', 1, NULL, NULL, NULL),
	(600, 'Asunción', 'Paraguayan', '600', 'guaraní', 'PYG', 'céntimo', 'Gs', 0, 'Republic of Paraguay', 'PY', 'PRY', 'Paraguay', '019', '005', 0, '595', 'PY.png', 1, NULL, NULL, NULL),
	(604, 'Lima', 'Peruvian', '604', 'new sol', 'PEN', 'céntimo', 'S/.', 2, 'Republic of Peru', 'PE', 'PER', 'Peru', '019', '005', 0, '51', 'PE.png', 1, NULL, NULL, NULL),
	(608, 'Manila', 'Filipino', '608', 'Philippine peso', 'PHP', 'centavo', 'Php', 2, 'Republic of the Philippines', 'PH', 'PHL', 'Philippines', '142', '035', 0, '63', 'PH.png', 1, NULL, NULL, NULL),
	(612, 'Adamstown', 'Pitcairner', '612', 'New Zealand dollar', 'NZD', 'cent', '$', 2, 'Pitcairn Islands', 'PN', 'PCN', 'Pitcairn', '009', '061', 0, '649', 'PN.png', 1, NULL, NULL, NULL),
	(616, 'Warsaw', 'Polish', '616', 'zloty', 'PLN', 'grosz (pl. groszy)', 'zł', 2, 'Republic of Poland', 'PL', 'POL', 'Poland', '150', '151', 1, '48', 'PL.png', 1, NULL, NULL, NULL),
	(620, 'Lisbon', 'Portuguese', '620', 'euro', 'EUR', 'cent', '€', 2, 'Portuguese Republic', 'PT', 'PRT', 'Portugal', '150', '039', 1, '351', 'PT.png', 1, NULL, NULL, NULL),
	(624, 'Bissau', 'Guinea-Bissau national', '624', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Republic of Guinea-Bissau', 'GW', 'GNB', 'Guinea-Bissau', '002', '011', 0, '245', 'GW.png', 1, NULL, NULL, NULL),
	(626, 'Dili', 'East Timorese', '626', 'US dollar', 'USD', 'cent', '$', 2, 'Democratic Republic of East Timor', 'TL', 'TLS', 'Timor-Leste', '142', '035', 0, '670', 'TL.png', 1, NULL, NULL, NULL),
	(630, 'San Juan', 'Puerto Rican', '630', 'US dollar', 'USD', 'cent', '$', 2, 'Commonwealth of Puerto Rico', 'PR', 'PRI', 'Puerto Rico', '019', '029', 0, '1', 'PR.png', 1, NULL, NULL, NULL),
	(634, 'Doha', 'Qatari', '634', 'Qatari riyal', 'QAR', 'dirham', '﷼', 2, 'State of Qatar', 'QA', 'QAT', 'Qatar', '142', '145', 0, '974', 'QA.png', 1, NULL, NULL, NULL),
	(638, 'Saint-Denis', 'Reunionese', '638', 'euro', 'EUR', 'cent', '€', 2, 'Réunion', 'RE', 'REU', 'Réunion', '002', '014', 0, '262', 'RE.png', 1, NULL, NULL, NULL),
	(642, 'Bucharest', 'Romanian', '642', 'Romanian leu (pl. lei)', 'RON', 'ban (pl. bani)', 'lei', 2, 'Romania', 'RO', 'ROU', 'Romania', '150', '151', 1, '40', 'RO.png', 1, NULL, NULL, NULL),
	(643, 'Moscow', 'Russian', '643', 'Russian rouble', 'RUB', 'kopek', 'руб', 2, 'Russian Federation', 'RU', 'RUS', 'Russia', '150', '151', 0, '7', 'RU.png', 1, NULL, NULL, '2017-12-12 21:00:08'),
	(646, 'Kigali', 'Rwandan; Rwandese', '646', 'Rwandese franc', 'RWF', 'centime', 'RWF', 0, 'Republic of Rwanda', 'RW', 'RWA', 'Rwanda', '002', '014', 0, '250', 'RW.png', 1, NULL, NULL, NULL),
	(652, 'Gustavia', 'of Saint Barthélemy', '652', 'euro', 'EUR', 'cent', NULL, NULL, 'Collectivity of Saint Barthélemy', 'BL', 'BLM', 'Saint Barthélemy', '019', '029', 0, '590', NULL, 1, NULL, NULL, NULL),
	(654, 'Jamestown', 'Saint Helenian', '654', 'Saint Helena pound', 'SHP', 'penny', '£', 2, 'Saint Helena, Ascension and Tristan da Cunha', 'SH', 'SHN', 'Saint Helena, Ascension and Tristan da Cunha', '002', '011', 0, '290', 'SH.png', 0, 6, NULL, '2020-05-12 11:57:37'),
	(659, 'Basseterre', 'Kittsian; Nevisian', '659', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Federation of Saint Kitts and Nevis', 'KN', 'KNA', 'Saint Kitts and Nevis', '019', '029', 0, '1', 'KN.png', 0, 6, NULL, '2020-05-12 11:57:38'),
	(660, 'The Valley', 'Anguillan', '660', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Anguilla', 'AI', 'AIA', 'Anguilla', '019', '029', 0, '1', 'AI.png', 1, NULL, NULL, NULL),
	(662, 'Castries', 'Saint Lucian', '662', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Saint Lucia', 'LC', 'LCA', 'Saint Lucia', '019', '029', 0, '1', 'LC.png', 1, NULL, NULL, NULL),
	(663, 'Marigot', 'of Saint Martin', '663', 'euro', 'EUR', 'cent', NULL, NULL, 'Collectivity of Saint Martin', 'MF', 'MAF', 'Saint Martin (French part)', '019', '029', 0, '590', NULL, 1, NULL, NULL, NULL),
	(666, 'Saint-Pierre', 'St-Pierrais; Miquelonnais', '666', 'euro', 'EUR', 'cent', '€', 2, 'Territorial Collectivity of Saint Pierre and Miquelon', 'PM', 'SPM', 'Saint Pierre and Miquelon', '019', '021', 0, '508', 'PM.png', 1, NULL, NULL, NULL),
	(670, 'Kingstown', 'Vincentian', '670', 'East Caribbean dollar', 'XCD', 'cent', '$', 2, 'Saint Vincent and the Grenadines', 'VC', 'VCT', 'Saint Vincent and the Grenadines', '019', '029', 0, '1', 'VC.png', 0, 6, NULL, '2020-05-12 11:57:45'),
	(674, 'San Marino', 'San Marinese', '674', 'euro', 'EUR', 'cent', '€', 2, 'Republic of San Marino', 'SM', 'SMR', 'San Marino', '150', '039', 0, '378', 'SM.png', 1, NULL, NULL, NULL),
	(678, 'São Tomé', 'São Toméan', '678', 'dobra', 'STD', 'centavo', 'Db', 2, 'Democratic Republic of São Tomé and Príncipe', 'ST', 'STP', 'Sao Tome and Principe', '002', '017', 0, '239', 'ST.png', 1, NULL, NULL, NULL),
	(682, 'Riyadh', 'Saudi Arabian', '682', 'riyal', 'SAR', 'halala', '﷼', 2, 'Kingdom of Saudi Arabia', 'SA', 'SAU', 'Saudi Arabia', '142', '145', 0, '966', 'SA.png', 1, NULL, NULL, NULL),
	(686, 'Dakar', 'Senegalese', '686', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Republic of Senegal', 'SN', 'SEN', 'Senegal', '002', '011', 0, '221', 'SN.png', 1, NULL, NULL, NULL),
	(688, 'Belgrade', 'Serb', '688', 'Serbian dinar', 'RSD', 'para (inv.)', NULL, NULL, 'Republic of Serbia', 'RS', 'SRB', 'Serbia', '150', '039', 0, '381', NULL, 1, NULL, NULL, NULL),
	(690, 'Victoria', 'Seychellois', '690', 'Seychelles rupee', 'SCR', 'cent', '₨', 2, 'Republic of Seychelles', 'SC', 'SYC', 'Seychelles', '002', '014', 0, '248', 'SC.png', 1, NULL, NULL, NULL),
	(694, 'Freetown', 'Sierra Leonean', '694', 'leone', 'SLL', 'cent', 'Le', 2, 'Republic of Sierra Leone', 'SL', 'SLE', 'Sierra Leone', '002', '011', 0, '232', 'SL.png', 1, NULL, NULL, NULL),
	(702, 'Singapore', 'Singaporean', '702', 'Singapore dollar', 'SGD', 'cent', '$', 2, 'Republic of Singapore', 'SG', 'SGP', 'Singapore', '142', '035', 0, '65', 'SG.png', 1, NULL, NULL, NULL),
	(703, 'Bratislava', 'Slovak', '703', 'euro', 'EUR', 'cent', 'Sk', 2, 'Slovak Republic', 'SK', 'SVK', 'Slovakia', '150', '151', 1, '421', 'SK.png', 1, NULL, NULL, NULL),
	(704, 'Hanoi', 'Vietnamese', '704', 'dong', 'VND', '(10 hào', '₫', 2, 'Socialist Republic of Vietnam', 'VN', 'VNM', 'Viet Nam', '142', '035', 0, '84', 'VN.png', 1, NULL, NULL, NULL),
	(705, 'Ljubljana', 'Slovene', '705', 'euro', 'EUR', 'cent', '€', 2, 'Republic of Slovenia', 'SI', 'SVN', 'Slovenia', '150', '039', 1, '386', 'SI.png', 1, NULL, NULL, NULL),
	(706, 'Mogadishu', 'Somali', '706', 'Somali shilling', 'SOS', 'cent', 'S', 2, 'Somali Republic', 'SO', 'SOM', 'Somalia', '002', '014', 0, '252', 'SO.png', 1, NULL, NULL, NULL),
	(710, 'Pretoria (ZA1)', 'South African', '710', 'rand', 'ZAR', 'cent', 'R', 2, 'Republic of South Africa', 'ZA', 'ZAF', 'South Africa', '002', '018', 0, '27', 'ZA.png', 1, NULL, NULL, NULL),
	(716, 'Harare', 'Zimbabwean', '716', 'Zimbabwe dollar (ZW1)', 'ZWL', 'cent', 'Z$', 2, 'Republic of Zimbabwe', 'ZW', 'ZWE', 'Zimbabwe', '002', '014', 0, '263', 'ZW.png', 1, NULL, NULL, NULL),
	(724, 'Madrid', 'Spaniard', '724', 'euro', 'EUR', 'cent', '€', 2, 'Kingdom of Spain', 'ES', 'ESP', 'Spain', '150', '039', 1, '34', 'ES.png', 1, NULL, NULL, '2017-12-12 21:00:23'),
	(728, 'Juba', 'South Sudanese', '728', 'South Sudanese pound', 'SSP', 'piaster', NULL, NULL, 'Republic of South Sudan', 'SS', 'SSD', 'South Sudan', '002', '015', 0, '211', NULL, 1, NULL, NULL, NULL),
	(729, 'Khartoum', 'Sudanese', '729', 'Sudanese pound', 'SDG', 'piastre', NULL, NULL, 'Republic of the Sudan', 'SD', 'SDN', 'Sudan', '002', '015', 0, '249', NULL, 1, NULL, NULL, NULL),
	(732, 'Al aaiun', 'Sahrawi', '732', 'Moroccan dirham', 'MAD', 'centime', 'MAD', 2, 'Western Sahara', 'EH', 'ESH', 'Western Sahara', '002', '015', 0, '212', 'EH.png', 1, NULL, NULL, NULL),
	(740, 'Paramaribo', 'Surinamese', '740', 'Surinamese dollar', 'SRD', 'cent', '$', 2, 'Republic of Suriname', 'SR', 'SUR', 'Suriname', '019', '005', 0, '597', 'SR.png', 1, NULL, NULL, NULL),
	(744, 'Longyearbyen', 'of Svalbard', '744', 'Norwegian krone (pl. kroner)', 'NOK', 'øre (inv.)', 'kr', 2, 'Svalbard and Jan Mayen', 'SJ', 'SJM', 'Svalbard and Jan Mayen', '150', '154', 0, '47', 'SJ.png', 1, NULL, NULL, NULL),
	(748, 'Mbabane', 'Swazi', '748', 'lilangeni', 'SZL', 'cent', 'SZL', 2, 'Kingdom of Swaziland', 'SZ', 'SWZ', 'Swaziland', '002', '018', 0, '268', 'SZ.png', 1, NULL, NULL, NULL),
	(752, 'Stockholm', 'Swedish', '752', 'krona (pl. kronor)', 'SEK', 'öre (inv.)', 'kr', 2, 'Kingdom of Sweden', 'SE', 'SWE', 'Sweden', '150', '154', 1, '46', 'SE.png', 1, NULL, NULL, NULL),
	(756, 'Berne', 'Swiss', '756', 'Swiss franc', 'CHF', 'centime', 'CHF', 2, 'Swiss Confederation', 'CH', 'CHE', 'Switzerland', '150', '155', 0, '41', 'CH.png', 1, NULL, NULL, NULL),
	(760, 'Damascus', 'Syrian', '760', 'Syrian pound', 'SYP', 'piastre', '£', 2, 'Syrian Arab Republic', 'SY', 'SYR', 'Syria', '142', '145', 0, '963', 'SY.png', 1, NULL, NULL, NULL),
	(762, 'Dushanbe', 'Tajik', '762', 'somoni', 'TJS', 'diram', 'TJS', 2, 'Republic of Tajikistan', 'TJ', 'TJK', 'Tajikistan', '142', '143', 0, '992', 'TJ.png', 1, NULL, NULL, NULL),
	(764, 'Bangkok', 'Thai', '764', 'baht (inv.)', 'THB', 'satang (inv.)', '฿', 2, 'Kingdom of Thailand', 'TH', 'THA', 'Thailand', '142', '035', 0, '66', 'TH.png', 1, NULL, NULL, NULL),
	(768, 'Lomé', 'Togolese', '768', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Togolese Republic', 'TG', 'TGO', 'Togo', '002', '011', 0, '228', 'TG.png', 1, NULL, NULL, NULL),
	(772, '(TK2)', 'Tokelauan', '772', 'New Zealand dollar', 'NZD', 'cent', '$', 2, 'Tokelau', 'TK', 'TKL', 'Tokelau', '009', '061', 0, '690', 'TK.png', 1, NULL, NULL, NULL),
	(776, 'Nuku’alofa', 'Tongan', '776', 'pa’anga (inv.)', 'TOP', 'seniti (inv.)', 'T$', 2, 'Kingdom of Tonga', 'TO', 'TON', 'Tonga', '009', '061', 0, '676', 'TO.png', 1, NULL, NULL, NULL),
	(780, 'Port of Spain', 'Trinidadian; Tobagonian', '780', 'Trinidad and Tobago dollar', 'TTD', 'cent', 'TT$', 2, 'Republic of Trinidad and Tobago', 'TT', 'TTO', 'Trinidad and Tobago', '019', '029', 0, '1', 'TT.png', 1, NULL, NULL, NULL),
	(784, 'Abu Dhabi', 'Emirian', '784', 'UAE dirham', 'AED', 'fils (inv.)', 'AED', 2, 'United Arab Emirates', 'AE', 'ARE', 'United Arab Emirates', '142', '145', 0, '971', 'AE.png', 1, NULL, NULL, NULL),
	(788, 'Tunis', 'Tunisian', '788', 'Tunisian dinar', 'TND', 'millime', 'TND', 3, 'Republic of Tunisia', 'TN', 'TUN', 'Tunisia', '002', '015', 0, '216', 'TN.png', 1, NULL, NULL, NULL),
	(792, 'Ankara', 'Turk', '792', 'Turkish lira (inv.)', 'TRY', 'kurus (inv.)', '₺', 2, 'Republic of Turkey', 'TR', 'TUR', 'Turkey', '142', '145', 0, '90', 'TR.png', 1, 1, NULL, '2018-01-03 22:07:56'),
	(795, 'Ashgabat', 'Turkmen', '795', 'Turkmen manat (inv.)', 'TMT', 'tenge (inv.)', 'm', 2, 'Turkmenistan', 'TM', 'TKM', 'Turkmenistan', '142', '143', 0, '993', 'TM.png', 1, NULL, NULL, NULL),
	(796, 'Cockburn Town', 'Turks and Caicos Islander', '796', 'US dollar', 'USD', 'cent', '$', 2, 'Turks and Caicos Islands', 'TC', 'TCA', 'Turks and Caicos Islands', '019', '029', 0, '1', 'TC.png', 1, NULL, NULL, NULL),
	(798, 'Funafuti', 'Tuvaluan', '798', 'Australian dollar', 'AUD', 'cent', '$', 2, 'Tuvalu', 'TV', 'TUV', 'Tuvalu', '009', '061', 0, '688', 'TV.png', 1, NULL, NULL, NULL),
	(800, 'Kampala', 'Ugandan', '800', 'Uganda shilling', 'UGX', 'cent', 'UGX', 0, 'Republic of Uganda', 'UG', 'UGA', 'Uganda', '002', '014', 0, '256', 'UG.png', 1, NULL, NULL, NULL),
	(804, 'Kiev', 'Ukrainian', '804', 'hryvnia', 'UAH', 'kopiyka', '₴', 2, 'Ukraine', 'UA', 'UKR', 'Ukraine', '150', '151', 0, '380', 'UA.png', 1, NULL, NULL, NULL),
	(807, 'Skopje', 'of the former Yugoslav Republic of Macedonia', '807', 'denar (pl. denars)', 'MKD', 'deni (inv.)', 'ден', 2, 'the former Yugoslav Republic of Macedonia', 'MK', 'MKD', 'Macedonia, the former Yugoslav Republic of', '150', '039', 0, '389', 'MK.png', 1, NULL, NULL, NULL),
	(818, 'Cairo', 'Egyptian', '818', 'Egyptian pound', 'EGP', 'piastre', '£', 2, 'Arab Republic of Egypt', 'EG', 'EGY', 'Egypt', '002', '015', 0, '20', 'EG.png', 1, NULL, NULL, NULL),
	(826, 'London', 'British', '826', 'pound sterling', 'GBP', 'penny (pl. pence)', '£', 2, 'United Kingdom of Great Britain and Northern Ireland', 'GB', 'GBR', 'United Kingdom', '150', '154', 1, '44', 'GB.png', 1, NULL, NULL, NULL),
	(831, 'St Peter Port', 'of Guernsey', '831', 'Guernsey pound (GG2)', 'GGP (GG2)', 'penny (pl. pence)', NULL, NULL, 'Bailiwick of Guernsey', 'GG', 'GGY', 'Guernsey', '150', '154', 0, '44', NULL, 1, NULL, NULL, NULL),
	(832, 'St Helier', 'of Jersey', '832', 'Jersey pound (JE2)', 'JEP (JE2)', 'penny (pl. pence)', NULL, NULL, 'Bailiwick of Jersey', 'JE', 'JEY', 'Jersey', '150', '154', 0, '44', NULL, 1, NULL, NULL, NULL),
	(833, 'Douglas', 'Manxman; Manxwoman', '833', 'Manx pound (IM2)', 'IMP (IM2)', 'penny (pl. pence)', NULL, NULL, 'Isle of Man', 'IM', 'IMN', 'Isle of Man', '150', '154', 0, '44', NULL, 1, NULL, NULL, NULL),
	(834, 'Dodoma (TZ1)', 'Tanzanian', '834', 'Tanzanian shilling', 'TZS', 'cent', 'TZS', 2, 'United Republic of Tanzania', 'TZ', 'TZA', 'Tanzania', '002', '014', 0, '255', 'TZ.png', 1, NULL, NULL, NULL),
	(840, 'Washington DC', 'American', '840', 'US dollar', 'USD', 'cent', '$', 2, 'United States of America', 'US', 'USA', 'United States', '019', '021', 0, '1', 'US.png', 1, NULL, NULL, '2017-12-12 20:34:45'),
	(850, 'Charlotte Amalie', 'US Virgin Islander', '850', 'US dollar', 'USD', 'cent', '$', 2, 'United States Virgin Islands', 'VI', 'VIR', 'Virgin Islands, U.S.', '019', '029', 0, '1', 'VI.png', 1, NULL, NULL, NULL),
	(854, 'Ouagadougou', 'Burkinabe', '854', 'CFA franc (BCEAO)', 'XOF', 'centime', 'XOF', 0, 'Burkina Faso', 'BF', 'BFA', 'Burkina Faso', '002', '011', 0, '226', 'BF.png', 1, NULL, NULL, NULL),
	(858, 'Montevideo', 'Uruguayan', '858', 'Uruguayan peso', 'UYU', 'centésimo', '$U', 0, 'Eastern Republic of Uruguay', 'UY', 'URY', 'Uruguay', '019', '005', 0, '598', 'UY.png', 1, NULL, NULL, NULL),
	(860, 'Tashkent', 'Uzbek', '860', 'sum (inv.)', 'UZS', 'tiyin (inv.)', 'лв', 2, 'Republic of Uzbekistan', 'UZ', 'UZB', 'Uzbekistan', '142', '143', 0, '998', 'UZ.png', 1, NULL, NULL, NULL),
	(862, 'Caracas', 'Venezuelan', '862', 'bolívar fuerte (pl. bolívares fuertes)', 'VEF', 'céntimo', 'Bs', 2, 'Bolivarian Republic of Venezuela', 'VE', 'VEN', 'Venezuela', '019', '005', 0, '58', 'VE.png', 1, NULL, NULL, NULL),
	(876, 'Mata-Utu', 'Wallisian; Futunan; Wallis and Futuna Islander', '876', 'CFP franc', 'XPF', 'centime', 'XPF', 0, 'Wallis and Futuna', 'WF', 'WLF', 'Wallis and Futuna', '009', '061', 0, '681', 'WF.png', 1, NULL, NULL, NULL),
	(882, 'Apia', 'Samoan', '882', 'tala (inv.)', 'WST', 'sene (inv.)', 'WS$', 2, 'Independent State of Samoa', 'WS', 'WSM', 'Samoa', '009', '061', 0, '685', 'WS.png', 1, NULL, NULL, NULL),
	(887, 'San’a', 'Yemenite', '887', 'Yemeni rial', 'YER', 'fils (inv.)', '﷼', 2, 'Republic of Yemen', 'YE', 'YEM', 'Yemen', '142', '145', 0, '967', 'YE.png', 1, NULL, NULL, NULL),
	(894, 'Lusaka', 'Zambian', '894', 'Zambian kwacha (inv.)', 'ZMW', 'ngwee (inv.)', 'ZK', 2, 'Republic of Zambia', 'ZM', 'ZMB', 'Zambia', '002', '014', 0, '260', 'ZM.png', 1, NULL, NULL, NULL);

-- Dumping structure for table renter_dev.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table renter_dev.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.migrations: ~18 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2023_11_14_052113_create_applications_table', 2),
	(6, '2023_11_14_052455_add_app_id_to_users_table', 2),
	(7, '2023_11_14_053101_create_apartments_table', 3),
	(8, '2023_11_14_053911_create_status_groups_table', 4),
	(9, '2023_11_14_054149_create_statuses_table', 5),
	(12, '2023_11_14_055654_create_apartment_blocks_table', 6),
	(20, '2023_11_14_061038_create_stakeholders_table', 7),
	(21, '2023_11_14_063001_create_addresses_table', 7),
	(22, '2023_11_14_064652_create_tenancy_agreements_table', 7),
	(23, '2023_11_14_071046_create_rents_table', 7),
	(24, '2023_11_14_122135_add_user_type_column_to_users_table', 8),
	(25, '2023_11_16_114722_add_username_column_to_users_table', 9),
	(26, '2023_11_23_075942_add_name_column_to_apartments_table', 10),
	(29, '2023_11_28_055852_create_apartment_units_table', 11);

-- Dumping structure for table renter_dev.password_resets
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.password_resets: ~0 rows (approximately)

-- Dumping structure for table renter_dev.personal_access_tokens
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.personal_access_tokens: ~46 rows (approximately)
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `created_at`, `updated_at`) VALUES
	(1, 'App\\Models\\User', 1, 'user-login-token', 'ca56d7d63bda38b03138e84c84ad73d66ab04a380d1973eb8be016441ab930e4', '["*"]', NULL, '2023-11-16 06:02:29', '2023-11-16 06:02:29'),
	(2, 'App\\Models\\User', 1, 'user-login-token', '23318657c95fa8f32348fe06bbb3df544e91cd4f051be9d6552a356c997c9ef9', '["*"]', NULL, '2023-11-16 06:05:15', '2023-11-16 06:05:15'),
	(3, 'App\\Models\\User', 1, 'user-login-token', 'c8e3ea9e8e61402ad639e3a42abde5a4471ddbe6c3b1266d994579b2108b4214', '["*"]', NULL, '2023-11-16 06:07:26', '2023-11-16 06:07:26'),
	(4, 'App\\Models\\User', 1, 'user-login-token', 'dc6ef577178fe990f76fb2eed926865cb5c7522b75f26cc55289ded00bbb24dc', '["*"]', NULL, '2023-11-19 23:27:15', '2023-11-19 23:27:15'),
	(5, 'App\\Models\\User', 1, 'user-login-token', '0670be53bfd270c2f56c118edad74ff1e900ade4cf35ad9bfb202e6c9e0c3cb5', '["*"]', NULL, '2023-11-19 23:27:15', '2023-11-19 23:27:15'),
	(6, 'App\\Models\\User', 1, 'user-login-token', 'b79573ca11eb6082031bfa1782e402d662216c51ea3b356b2de0734b0ccbe6e4', '["*"]', NULL, '2023-11-20 23:31:09', '2023-11-20 23:31:09'),
	(7, 'App\\Models\\User', 1, 'user-login-token', '569d81d3771f938e77bd8b4a2cb7db65ee8add1dbecd58aa367b12ea6b524016', '["*"]', NULL, '2023-11-20 23:35:18', '2023-11-20 23:35:18'),
	(8, 'App\\Models\\User', 1, 'user-login-token', '183696a0f25c71087d10c793fa861bf13d37546e46f70be920334cd8feb06cfb', '["*"]', NULL, '2023-11-20 23:35:52', '2023-11-20 23:35:52'),
	(9, 'App\\Models\\User', 1, 'user-login-token', '8c190d0be43885a7c0a4c85ef590a58c34280d0883b8b6547323f26b4910144d', '["*"]', NULL, '2023-11-20 23:36:18', '2023-11-20 23:36:18'),
	(10, 'App\\Models\\User', 1, 'user-login-token', '42157d3adcca68c880669b8d21d4dfb4ddf0d333cdd7c990929c770422aa68cd', '["*"]', NULL, '2023-11-20 23:39:51', '2023-11-20 23:39:51'),
	(11, 'App\\Models\\User', 1, 'user-login-token', 'e0aa1b0c7615d67af66c85033dc07907b58e3c94fdec934a068b279a60f3fa2c', '["*"]', NULL, '2023-11-20 23:40:25', '2023-11-20 23:40:25'),
	(12, 'App\\Models\\User', 1, 'user-login-token', '37aeafc9d8a232f964b555c7fb3984a4b5c5d0ac7f4289a0440f14b9e2314524', '["*"]', NULL, '2023-11-20 23:45:31', '2023-11-20 23:45:31'),
	(13, 'App\\Models\\User', 1, 'user-login-token', 'dc05bdfc0cc36f274c60e2a049e56b0b5852902a9ad0d44916ff20f3c8cac7b1', '["*"]', NULL, '2023-11-20 23:59:05', '2023-11-20 23:59:05'),
	(14, 'App\\Models\\User', 1, 'user-login-token', '736b94689f01a64d266c9ab932ade4ded69a9867f45aba500180edf46c1ac1e1', '["*"]', NULL, '2023-11-20 23:59:48', '2023-11-20 23:59:48'),
	(15, 'App\\Models\\User', 1, 'user-login-token', 'c7999b5c5cc71e27301ba9ad0bf146473359ac95bd07fa7a5a270c8a36d03e7b', '["*"]', NULL, '2023-11-21 00:03:33', '2023-11-21 00:03:33'),
	(16, 'App\\Models\\User', 1, 'user-login-token', '757d34081356aed2012c366ce0e08ca71f47fc1e4d99790ca845518382b98830', '["*"]', NULL, '2023-11-21 00:43:06', '2023-11-21 00:43:06'),
	(17, 'App\\Models\\User', 1, 'user-login-token', '75e75484825fab4ad8e70b01b9d9c55f10ecb9841da2ef03577f74fd638859b8', '["*"]', NULL, '2023-11-21 00:43:26', '2023-11-21 00:43:26'),
	(18, 'App\\Models\\User', 1, 'user-login-token', '5539a1254406c505da57c1899b601f40a4849e54b97bab8f4dbdb6610b5db273', '["*"]', NULL, '2023-11-21 00:45:53', '2023-11-21 00:45:53'),
	(19, 'App\\Models\\User', 1, 'user-login-token', '53fb5372705a9e5b88b2ffd2507eaffcb858b4025b14435e00131921ab752ea2', '["*"]', NULL, '2023-11-21 00:46:08', '2023-11-21 00:46:08'),
	(20, 'App\\Models\\User', 1, 'user-login-token', '218095e2b9e905a3cbbd70bf75393aed19e24bb4a27a38f61714dcef410148e1', '["*"]', NULL, '2023-11-21 00:47:05', '2023-11-21 00:47:05'),
	(21, 'App\\Models\\User', 1, 'user-login-token', '303b65d3084ff83d41f59bb396d5a9a8b68a3f52333743bad778992f7c3c4e8e', '["*"]', NULL, '2023-11-21 00:49:56', '2023-11-21 00:49:56'),
	(22, 'App\\Models\\User', 1, 'user-login-token', 'bf351cd6c1e0788c0c3406b8d9961e4d043157e57059865e4a13c95546bace41', '["*"]', NULL, '2023-11-21 01:04:43', '2023-11-21 01:04:43'),
	(23, 'App\\Models\\User', 1, 'user-login-token', '80bc028b56bf8a88dc11d1978ed969963572d2a1c462c98dc0293c69b20eb1ef', '["*"]', '2023-11-21 01:30:00', '2023-11-21 01:19:35', '2023-11-21 01:30:00'),
	(24, 'App\\Models\\User', 1, 'user-login-token', '7499a6fd3c49af7590019b52307ec86fbeded1dfaed7057532116ddc22f23d0c', '["*"]', '2023-11-21 02:11:29', '2023-11-21 01:30:14', '2023-11-21 02:11:29'),
	(25, 'App\\Models\\User', 1, 'user-login-token', '430f0a2c6b562ac3b1fd26db04752251ded874d90d5d573f41f7ea5d92508db4', '["*"]', '2023-11-21 03:09:32', '2023-11-21 02:11:38', '2023-11-21 03:09:32'),
	(26, 'App\\Models\\User', 1, 'user-login-token', 'b89632e9968689ad8a266dc8b58bb9f4bcb597789710fc373eb1655e2c461ac2', '["*"]', '2023-11-21 07:25:14', '2023-11-21 03:14:44', '2023-11-21 07:25:14'),
	(27, 'App\\Models\\User', 1, 'user-login-token', 'fdbe6cfe02ddd558fd744c84d417eaac4d8579da876bd06fdf153bac57fc08a9', '["*"]', '2023-11-22 03:22:55', '2023-11-21 07:27:29', '2023-11-22 03:22:55'),
	(28, 'App\\Models\\User', 1, 'user-login-token', '7e10318824e42d456ad0ad007d8e3eeb73367eb9698a1a7a5d0a409d581403af', '["*"]', '2023-11-22 03:29:09', '2023-11-22 03:23:05', '2023-11-22 03:29:09'),
	(29, 'App\\Models\\User', 1, 'user-login-token', '20a2ee86586b26fdf93e97fe13c91a5756461b2064d2614faef28f586e96493f', '["*"]', '2023-11-22 04:00:11', '2023-11-22 03:30:23', '2023-11-22 04:00:11'),
	(30, 'App\\Models\\User', 1, 'user-login-token', 'e4cb61d4e48ffd96905ca3f71d0348d27a34ec7b248bae3e34edc06acb5a6ee4', '["*"]', '2023-11-22 05:55:59', '2023-11-22 04:00:23', '2023-11-22 05:55:59'),
	(31, 'App\\Models\\User', 1, 'user-login-token', '173810e138a56423a2726e3c5ef10fd3389690d740b30e81ff095ecfac3bf20d', '["*"]', '2023-11-22 22:45:08', '2023-11-22 05:56:05', '2023-11-22 22:45:08'),
	(32, 'App\\Models\\User', 1, 'user-login-token', 'ea2a4df47216b157814170fc71f4fd71834e153ec37f9396fb4ddc399f34015e', '["*"]', '2023-11-23 01:11:45', '2023-11-22 22:45:16', '2023-11-23 01:11:45'),
	(33, 'App\\Models\\User', 1, 'user-login-token', 'ba4bc41eb6c64ecc2a13164800aabd519ad0f6da78dcbb80e3ca37fcdd0100d3', '["*"]', '2023-11-23 03:59:35', '2023-11-23 01:12:10', '2023-11-23 03:59:35'),
	(34, 'App\\Models\\User', 1, 'user-login-token', '5f2823e6eb9f576982f1d6faa9ba2f7737ba90e76a998b5f0528e306c67073b8', '["*"]', '2023-11-23 04:58:38', '2023-11-23 03:59:38', '2023-11-23 04:58:38'),
	(35, 'App\\Models\\User', 1, 'user-login-token', '58b0cff97c7f2df3ab3e530a213a7e84b1a3448054abdad4409a089c29849b38', '["*"]', '2023-11-23 06:33:53', '2023-11-23 05:00:05', '2023-11-23 06:33:53'),
	(36, 'App\\Models\\User', 2, 'user-login-token', '250170924c0824a8dfcf665f9d7ca83fca5d7595f7d251c55922eeca1f266a7a', '["*"]', NULL, '2023-11-24 04:15:17', '2023-11-24 04:15:17'),
	(37, 'App\\Models\\User', 3, 'user-login-token', '70df744b24b824250f532aed6cddebaf4eb03f8852b2c53c95124952fe18a399', '["*"]', '2023-11-24 04:17:55', '2023-11-24 04:17:05', '2023-11-24 04:17:55'),
	(38, 'App\\Models\\User', 3, 'user-login-token', 'beb5e837478ae5ce41f3d6ba397f6a938dd02d7125a674a6007094384c85a6ef', '["*"]', '2023-11-24 04:20:10', '2023-11-24 04:19:06', '2023-11-24 04:20:10'),
	(39, 'App\\Models\\User', 1, 'user-login-token', '11e6e708f04116e74dffbe0cba05cdad4ab330b2157ed96d7f7193954fc0b088', '["*"]', '2023-11-24 07:29:16', '2023-11-24 04:26:58', '2023-11-24 07:29:16'),
	(40, 'App\\Models\\User', 4, 'user-login-token', '18d342ed99d27c2123b7b2ffc4eeb75c12fae6dbf30656bfa3201f83ad29fa31', '["*"]', '2023-11-27 01:18:05', '2023-11-27 01:17:21', '2023-11-27 01:18:05'),
	(41, 'App\\Models\\User', 4, 'user-login-token', '5905724d4799c5bb8c402d758c7d078dcb91373b9d822e875688a77b77769732', '["*"]', '2023-11-27 01:24:17', '2023-11-27 01:20:22', '2023-11-27 01:24:17'),
	(42, 'App\\Models\\User', 4, 'user-login-token', '500bcbedad3916c7dbafdfc5d47f4d7736f8d366265f55a98260b1b9d000f884', '["*"]', '2023-11-27 04:32:45', '2023-11-27 01:28:45', '2023-11-27 04:32:45'),
	(43, 'App\\Models\\User', 4, 'user-login-token', 'c3e91062fc939bb4ca62348bc7022321a8588df5c72651f68cd2f5bfe57f3503', '["*"]', '2023-11-27 06:14:32', '2023-11-27 04:33:09', '2023-11-27 06:14:32'),
	(44, 'App\\Models\\User', 4, 'user-login-token', '7510d6dfa9d826dc7a4a5631305882a916b4119a072218a5e18ca688e08a3137', '["*"]', '2023-11-27 06:17:59', '2023-11-27 06:17:58', '2023-11-27 06:17:59'),
	(45, 'App\\Models\\User', 4, 'user-login-token', 'c2e8021dc248bc87ba48c4c85ef1ca264551af5eb8ea96b1179520264df642de', '["*"]', '2023-11-28 22:55:47', '2023-11-27 06:45:50', '2023-11-28 22:55:47'),
	(46, 'App\\Models\\User', 4, 'user-login-token', 'c52d083ff8fc3db8cbf71d4c94231d99c82c02f5f3945983cf565522f41990f7', '["*"]', '2023-11-29 03:10:20', '2023-11-28 22:55:49', '2023-11-29 03:10:20'),
	(47, 'App\\Models\\User', 4, 'user-login-token', '2480600b9c2328983a17684ebe14312c2d9e7d3add35c04fb0a6c541fdd2a595', '["*"]', '2023-11-29 03:31:01', '2023-11-29 03:28:38', '2023-11-29 03:31:01'),
	(48, 'App\\Models\\User', 4, 'user-login-token', '35ebf01b82aa92aa5e918510fb5382b8795c8e5d6e0c6afd58ca6a4f5e33209e', '["*"]', '2023-11-29 23:06:44', '2023-11-29 03:31:13', '2023-11-29 23:06:44'),
	(49, 'App\\Models\\User', 4, 'user-login-token', 'cd7127ae696db19ac6b18b0fd63fe074ee7d2c4671183f0d2a8819376a44dca9', '["*"]', '2023-11-29 23:11:07', '2023-11-29 23:06:55', '2023-11-29 23:11:07'),
	(50, 'App\\Models\\User', 4, 'user-login-token', '45f4b4bfac2d156b6e04f8b462425bc39be6ee97770893273e607e5633ea7287', '["*"]', '2023-11-30 00:51:30', '2023-11-30 00:41:40', '2023-11-30 00:51:30'),
	(51, 'App\\Models\\User', 4, 'user-login-token', '843e36c2c5f0f94caa999f5ad46855e9bcf5f73f818a0018f6f923bee56917d4', '["*"]', '2023-11-30 08:52:36', '2023-11-30 01:23:19', '2023-11-30 08:52:36'),
	(52, 'App\\Models\\User', 4, 'user-login-token', '582872d69f8b1092bedb0e73ee67e71cf7a4c1a7b507f5f75a8ce5b960aaedd0', '["*"]', '2023-11-30 23:42:56', '2023-11-30 22:51:09', '2023-11-30 23:42:56'),
	(53, 'App\\Models\\User', 4, 'user-login-token', 'af0dea043d42ddaec7d71b1abd1dcde8255a0b408ad0edcd4bf4852846d52194', '["*"]', '2023-12-03 05:04:30', '2023-12-01 03:20:11', '2023-12-03 05:04:30'),
	(54, 'App\\Models\\User', 4, 'user-login-token', 'b99a54fe1016a4b03d27cdaf80c9f98c8b603e3364929ecd2460c67287a775ea', '["*"]', '2023-12-04 01:53:48', '2023-12-03 23:40:32', '2023-12-04 01:53:48');

-- Dumping structure for table renter_dev.rents
DROP TABLE IF EXISTS `rents`;
CREATE TABLE IF NOT EXISTS `rents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `app_id` int(11) NOT NULL,
  `apartment_id` int(11) NOT NULL,
  `apartment_block_id` int(11) NOT NULL,
  `tenancy_agreement_id` int(11) NOT NULL,
  `payment_status_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL,
  `rent_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `common_electricity_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `electricity_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `gas_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `water_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `community_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `service_charge` decimal(10,2) NOT NULL DEFAULT '0.00',
  `creator_id` int(10) unsigned DEFAULT NULL,
  `editor_id` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.rents: ~0 rows (approximately)

-- Dumping structure for table renter_dev.stakeholders
DROP TABLE IF EXISTS `stakeholders`;
CREATE TABLE IF NOT EXISTS `stakeholders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `app_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` int(10) unsigned NOT NULL COMMENT 'Belongs to statuses table.',
  `phone_country_id` int(10) unsigned DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emg_phone_country_id` int(10) unsigned DEFAULT NULL,
  `emg_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emg_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_id` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.stakeholders: ~0 rows (approximately)

-- Dumping structure for table renter_dev.statuses
DROP TABLE IF EXISTS `statuses`;
CREATE TABLE IF NOT EXISTS `statuses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `status_group_id` int(10) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data` json DEFAULT NULL,
  `serial` int(10) unsigned NOT NULL DEFAULT '0',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `editable` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `statuses_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.statuses: ~9 rows (approximately)
INSERT INTO `statuses` (`id`, `status_group_id`, `name`, `code`, `value`, `data`, `serial`, `active`, `editable`, `created_at`, `updated_at`) VALUES
	(1, 1, 'System Admin', 'user_type_system_admin', NULL, NULL, 1, 1, 1, NULL, NULL),
	(2, 1, 'Admin', 'user_type_admin', NULL, NULL, 2, 1, 1, NULL, NULL),
	(3, 2, 'Sole Ownership', 'apartment_owner_type_sole_ownership', NULL, NULL, 1, 1, 1, NULL, NULL),
	(4, 2, 'Joint Ownership', 'apartment_owner_type_join_ownership', NULL, NULL, 2, 1, 1, NULL, NULL),
	(5, 3, 'Flat', 'apartment_unit_type_flat', NULL, NULL, 1, 1, 1, NULL, NULL),
	(6, 3, 'Room', 'apartment_unit_type_room', NULL, NULL, 2, 0, 1, NULL, NULL),
	(7, 3, 'Garage', 'apartment_unit_type_garage', NULL, NULL, 2, 1, 1, NULL, NULL),
	(8, 4, 'House Onwer', 'stackholder_type_house_owner', NULL, NULL, 1, 1, 1, NULL, NULL),
	(9, 4, 'Renter', 'stackholder_type_renter', NULL, NULL, 1, 1, 1, NULL, NULL);

-- Dumping structure for table renter_dev.status_groups
DROP TABLE IF EXISTS `status_groups`;
CREATE TABLE IF NOT EXISTS `status_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `status_groups_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.status_groups: ~4 rows (approximately)
INSERT INTO `status_groups` (`id`, `name`, `code`, `active`, `created_at`, `updated_at`) VALUES
	(1, 'User Types', 'user_types', 1, NULL, NULL),
	(2, 'Apartment Owner Types', 'apartment_owner_types', 1, NULL, NULL),
	(3, 'Apartment Unit Types', 'apartment_unit_types', 1, NULL, NULL),
	(4, 'Stakeholder Types', 'stackeholder_types', 1, NULL, NULL);

-- Dumping structure for table renter_dev.tenancy_agreements
DROP TABLE IF EXISTS `tenancy_agreements`;
CREATE TABLE IF NOT EXISTS `tenancy_agreements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `app_id` int(11) NOT NULL,
  `apartment_id` int(11) NOT NULL,
  `apartment_block_id` int(11) NOT NULL,
  `stakeholder_id` int(11) NOT NULL,
  `agreement_status_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `adv_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `adv_description` text COLLATE utf8mb4_unicode_ci,
  `rent_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `billing_cycle_id` int(10) unsigned NOT NULL,
  `common_electricity_bill_type_id` int(10) unsigned NOT NULL,
  `common_electricity_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `electricity_bill_type_id` int(10) unsigned NOT NULL,
  `electricity_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `gas_bill_type_id` int(10) unsigned NOT NULL,
  `gas_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `water_bill_type_id` int(10) unsigned NOT NULL,
  `water_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `community_bill_type_id` int(10) unsigned NOT NULL,
  `community_bill` decimal(10,2) NOT NULL DEFAULT '0.00',
  `service_charge_type_id` int(10) unsigned NOT NULL,
  `service_charge` decimal(10,2) NOT NULL DEFAULT '0.00',
  `attachment_id` int(10) unsigned NOT NULL,
  `creator_id` int(10) unsigned DEFAULT NULL,
  `editor_id` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.tenancy_agreements: ~0 rows (approximately)

-- Dumping structure for table renter_dev.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_id` int(10) unsigned DEFAULT NULL,
  `type_id` int(10) unsigned DEFAULT NULL COMMENT 'belongs_to_statuses_table.',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table renter_dev.users: ~2 rows (approximately)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `app_id`, `type_id`, `created_at`, `updated_at`) VALUES
	(1, 'asraful3161', 'asraful3161', 'asraful3161@gmail.com', NULL, '$2y$10$1C6fHo04coe7Q0TKrn5Fc.2mmhHZW6.Ba5vC8B2je1pDx041GxUo6', NULL, 1, NULL, '2023-11-16 06:07:26', '2023-11-16 06:07:26'),
	(3, 'Asraful Islam', NULL, 'asraful@revinr.com', NULL, '$2y$10$1C6fHo04coe7Q0TKrn5Fc.2mmhHZW6.Ba5vC8B2je1pDx041GxUo6', NULL, 3, 2, '2023-11-24 04:17:05', '2023-11-24 04:17:05'),
	(4, 'Ruhul Amin', NULL, 'ruhul@gmail.com', NULL, '$2y$10$EM0SdY7SuOZTZECTdOFB1eE.stf2nvAlUNNMxCnHEP21HqoPb7sCm', NULL, 4, 2, '2023-11-27 01:17:21', '2023-11-27 01:17:21');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
