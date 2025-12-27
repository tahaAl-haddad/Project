-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: 07 فبراير 2025 الساعة 05:31
-- إصدار الخادم: 5.7.19
-- PHP Version: 5.6.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ariline_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `about_us`
--

DROP TABLE IF EXISTS `about_us`;
CREATE TABLE IF NOT EXISTS `about_us` (
  `about_id` int(255) NOT NULL AUTO_INCREMENT,
  `about_text` text NOT NULL,
  PRIMARY KEY (`about_id`),
  KEY `about_id` (`about_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

--
-- إرجاع أو استيراد بيانات الجدول `about_us`
--

INSERT INTO `about_us` (`about_id`, `about_text`) VALUES
(1, 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Minus nulla ad eos similique, laboriosam impedit provident earum commodi neque perferendis magni animi perspiciatis eligendi atque. Consequuntur molestias ea itaque inventore? Lorem, ipsum dolor sit amet consectetur adipisicing elit. Illo ullam et voluptatum labore, iste corrupti, porro enim deleniti tempora recusandae error obcaecati in quam facere necessitatibus amet officia praesentium animi?'),
(2, 'part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1'),
(3, 'part 2 part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1part 1');

-- --------------------------------------------------------

--
-- بنية الجدول `contact_us`
--

DROP TABLE IF EXISTS `contact_us`;
CREATE TABLE IF NOT EXISTS `contact_us` (
  `cont_id` int(255) NOT NULL AUTO_INCREMENT,
  `cont_user_name` varchar(255) NOT NULL,
  `cont_user_email` varchar(255) NOT NULL,
  `cont_user_text` text NOT NULL,
  PRIMARY KEY (`cont_id`),
  KEY `cont_id` (`cont_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;

--
-- إرجاع أو استيراد بيانات الجدول `contact_us`
--

INSERT INTO `contact_us` (`cont_id`, `cont_user_name`, `cont_user_email`, `cont_user_text`) VALUES
(1, 'Mohammed', 'a@hotmail.comw', 'asfdgfhg'),
(2, 'dd', 'd@d', 'ertrytfgh'),
(3, 'dd', 'd@d', 'ertyghu'),
(4, 'Mohammed', 'a@hotmail.com', 'wdfho erggg ertgrtbrb rtbhrt etgetgg\r\n\r\n\r\n\r\netgertgre\r\n\r\n\r\n\r\nert\r\nerter\r\nt\r\nert\r\ne'),
(5, 'sdf', 'sdf', 'i\'m'),
(6, 'sdf', 'sdf', 'i\'m'),
(7, 'dd', 'a@hotmail.com', ''),
(8, 'dd', 'a@hotmail.com', 'i\'m hhhhhh'),
(9, 'Mohammed', 'a@hotmail.com', 'q\'m uhijkl; sdfghg'),
(10, 'Taha Al_Haddad', 'th9088262@gmail.com', 'yjffhfhdfd'),
(12, 'Taha Al_Haddad', 'th9088262@gmail.com', 'cbdchjsdc\r\n');

-- --------------------------------------------------------

--
-- بنية الجدول `country`
--

DROP TABLE IF EXISTS `country`;
CREATE TABLE IF NOT EXISTS `country` (
  `C_id` int(225) NOT NULL AUTO_INCREMENT,
  `C_name` varchar(225) NOT NULL,
  `C_price` int(11) NOT NULL,
  `C_imag` varchar(225) NOT NULL,
  PRIMARY KEY (`C_id`),
  KEY `C_id` (`C_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `country`
--

INSERT INTO `country` (`C_id`, `C_name`, `C_price`, `C_imag`) VALUES
(1, 'Saudi Arabia', 4000, ''),
(2, 'Syria', 2500, ''),
(3, 'Palestine', 2801, ''),
(4, 'Egypt', 3551, '');

-- --------------------------------------------------------

--
-- بنية الجدول `passenger`
--

DROP TABLE IF EXISTS `passenger`;
CREATE TABLE IF NOT EXISTS `passenger` (
  `p_name` varchar(225) NOT NULL,
  `p_passport` int(225) NOT NULL AUTO_INCREMENT,
  `p_email` varchar(225) NOT NULL,
  `p_passworld` varchar(225) NOT NULL,
  `p_phone` int(225) NOT NULL,
  `p_gender` varchar(225) NOT NULL,
  `p_country` varchar(225) NOT NULL,
  `p_type` varchar(6) NOT NULL,
  `p_image` varchar(225) NOT NULL,
  PRIMARY KEY (`p_passport`),
  KEY `p_passport` (`p_passport`),
  KEY `p_email` (`p_email`)
) ENGINE=InnoDB AUTO_INCREMENT=987655 DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `passenger`
--

INSERT INTO `passenger` (`p_name`, `p_passport`, `p_email`, `p_passworld`, `p_phone`, `p_gender`, `p_country`, `p_type`, `p_image`) VALUES
('ApdulMalik altyey', 55, 'aliu@gmail.com', '4e25c9bd3d3c7d1f9a83a2c9034223ee', 46732790, 'Male', 'Yemen', 'User', '67a55c285d08d_1738890280.jpg'),
('mohomed sfr', 877, 'm@gmail.com', '4e25c9bd3d3c7d1f9a83a2c9034223ee', 123, 'Male', 'Yemen', ' User', ''),
('  Taha ', 900, 'TH@gmail.com', '202cb962ac59075b964b07152d234b70', 774646130, 'Male', 'Chooes your country', 'Admin', 'WIN_14460802_16_01_08_Pro.jpg'),
('    Ayman Al-haddad ', 1223, 'ay88908@gmail.com', '$2y$10$eo/zep1lxglBXwpqgVZok.g9ENzJF/DH3m2v.B69AH09GJlY7OGiO', 774646320, 'male', 'Yemen', 'User', ''),
('    Ali Al-Barbre', 1234, 'ali3920832@gmail.com', '$2y$10$.6.2V9iaYxTCM.QtyflXLeRElb/TDweDlC21wTi/SUBTKgZi6XkVu', 773544533, 'male', 'Yemen', 'User', ''),
('nasher al bashery', 3455, 'TH@gmail.com', '202cb962ac59075b964b07152d234b70', 773543134, 'Male', 'Yemen', 'User', '67a5670226d47_1738893058.jpg'),
('  hg gdse', 5432, 'th9088262@gmail.com', '$2y$10$gFiJ20YlLjnkv8Eb1OAgW.2DYfp2zZCHZzmdI.xXqdhTyPnzCu6eS', 876, 'Male', 'China', 'User', ''),
('    emain al-skjgks', 5446, 'th9088262@gmail.com', '$2y$10$s0FYxATsxroqEPtgVRuLteep93Sxjpd88It2Ic80FOHHg6/Y40R3e', 442654276, '', 'KSA', 'User', ''),
('mohamed ali', 5765, 'TH@gmail.com', '$2y$10$sl.YbIRo7sPhEjS.ABTpOuqObvbtDd.TYkL8a8OY6zQguoE8w91/e', 77564457, '', 'China', 'User', ''),
('  mohamed ali', 9887, 'th9088262@gmail.com', '$2y$10$m9LkbuiV3HKDi5k5/Zzaoe6VV3RL3oYGwy1IOhpBby2zzFOhiak/e', 774646130, '', 'Chooes your country', 'User', ''),
('vjvn wd', 9898, 'as@gmail.com', '4e25c9bd3d3c7d1f9a83a2c9034223ee', 77564457, 'Male', 'China', 'User', '67a55bdba88e2_1738890203.jpg'),
('naser dafs', 87655, 'n@gmail.com', 'e3e84538a1b02b1cc11bf71fe3169958', 773543134, 'Male', 'Yemen', 'User', '67a567529d12d_1738893138.jpg'),
('ala mo', 87878, 'aliu@gmail.com', 'e88e6128e26eeff4daf1f5db07372784', 46732790, 'Male', 'KSA', ' User', ''),
('mohomed sfr', 88978, 'm@gmail.com', '4e25c9bd3d3c7d1f9a83a2c9034223ee', 123, 'Male', 'Yemen', ' User', ''),
('  ALIII AKKL', 987654, 'th9088262@gmail.com', '$2y$10$V0HkWJg7p7Kfl9fRUVtxt.d9LTDikfpHS.Okbs3.6qeLZDEJ7svVq', 77565, 'Male', 'Yemen', 'User', '');

-- --------------------------------------------------------

--
-- بنية الجدول `trip`
--

DROP TABLE IF EXISTS `trip`;
CREATE TABLE IF NOT EXISTS `trip` (
  `T_id` int(225) NOT NULL AUTO_INCREMENT,
  `p_passport` int(225) NOT NULL,
  `C_id` int(225) NOT NULL,
  `T_time` datetime NOT NULL,
  PRIMARY KEY (`T_id`),
  KEY `T_id` (`T_id`),
  KEY `p_passport` (`p_passport`),
  KEY `C_id` (`C_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `trip`
--

INSERT INTO `trip` (`T_id`, `p_passport`, `C_id`, `T_time`) VALUES
(1, 1234, 3, '2025-01-14 19:56:00'),
(5, 1234, 2, '2025-01-08 15:02:00'),
(7, 1234, 1, '2025-02-11 09:39:00'),
(8, 1234, 1, '2025-02-19 09:41:00'),
(9, 1234, 2, '2025-02-11 16:05:00'),
(10, 1234, 2, '2025-02-03 16:45:00'),
(11, 1234, 2, '2025-02-03 22:36:00'),
(13, 1234, 2, '2025-01-27 23:02:00');

--
-- قيود الجداول المحفوظة
--

--
-- القيود للجدول `trip`
--
ALTER TABLE `trip`
  ADD CONSTRAINT `trip_ibfk_1` FOREIGN KEY (`p_passport`) REFERENCES `passenger` (`p_passport`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `trip_ibfk_2` FOREIGN KEY (`C_id`) REFERENCES `country` (`C_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
