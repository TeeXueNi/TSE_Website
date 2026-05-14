-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主机： 127.0.0.1
-- 生成日期： 2025-06-22 18:08:38
-- 服务器版本： 10.4.32-MariaDB
-- PHP 版本： 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库： `clinic`
--

-- --------------------------------------------------------

--
-- 表的结构 `admin`
--

CREATE TABLE `admin` (
  `Admin_ID` varchar(10) NOT NULL,
  `name` varchar(200) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `admin`
--

INSERT INTO `admin` (`Admin_ID`, `name`, `phone`, `email`, `password`) VALUES
('AD-0007', 'Jessica', '0187734782', 'jessica@gmail.com', '$2y$10$sxhSfO.xjL4FfjLqQKYX5O/FHdKJXP0SOGoa6gRJvdv14u4FeQ6Ci'),
('AD-0008', 'Candyyyyy', '01165789089', 'candy@gmail.com', '$2y$10$tRrm2/SpqHYsy5C7HL2XBe945EihxTwHii9dcXLpuS7jfG96i9Sy6'),
('AD-0010', 'GOH SIEW WEN', '0187734782', 'gohsiewwen2004@gmail.com', '$2y$10$VVLw8nBH7odcIfFHMfv2EeIaBit0ENXvNzIe7px585biZm6A6dKii');

-- --------------------------------------------------------

--
-- 表的结构 `appointment`
--

CREATE TABLE `appointment` (
  `Appo_ID` int(11) NOT NULL,
  `Patient_ID` int(11) NOT NULL,
  `Doctor_ID` varchar(10) NOT NULL,
  `Schedule_ID` int(11) NOT NULL,
  `Appo_Date` date NOT NULL,
  `queue_number` varchar(10) NOT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `del` tinyint(1) DEFAULT 0,
  `reminded_status` enum('pending','reminded') NOT NULL DEFAULT 'pending',
  `Schedule_ID_unique` int(11) GENERATED ALWAYS AS (case when `status` <> 'cancelled' and `del` = 0 then `Schedule_ID` else NULL end) VIRTUAL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `appointment`
--

INSERT INTO `appointment` (`Appo_ID`, `Patient_ID`, `Doctor_ID`, `Schedule_ID`, `Appo_Date`, `queue_number`, `status`, `del`, `reminded_status`) VALUES
(22, 5, 'DR-2573', 2, '2025-06-22', 'Q0001', 'cancelled', 0, 'pending'),
(23, 5, 'DR-2573', 1, '2025-06-22', 'Q0001', 'completed', 0, 'pending'),
(24, 5, 'DR-2573', 7, '2025-06-25', 'Q0001', 'cancelled', 0, 'reminded'),
(25, 1, 'DR-2575', 20, '2025-06-22', 'Q0002', 'pending', 0, 'reminded'),
(26, 1, 'DR-2576', 55, '2025-06-26', 'Q0001', 'cancelled', 0, 'reminded'),
(27, 3, 'DR-2575', 18, '2025-06-22', 'Q0003', 'completed', 0, 'pending'),
(28, 4, 'DR-2573', 3, '2025-06-22', 'Q0004', 'pending', 0, 'reminded'),
(29, 4, 'DR-2575', 23, '2025-06-22', 'Q0005', 'completed', 0, 'pending'),
(33, 3, 'DR-2573', 16, '2025-06-23', 'Q0001', 'pending', 0, 'pending');

-- --------------------------------------------------------

--
-- 表的结构 `doctor`
--

CREATE TABLE `doctor` (
  `Doctor_ID` varchar(10) NOT NULL,
  `name` varchar(200) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `phonenumber` varchar(20) NOT NULL,
  `photo` varchar(225) NOT NULL,
  `password` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `doctor`
--

INSERT INTO `doctor` (`Doctor_ID`, `name`, `gender`, `phonenumber`, `photo`, `password`, `email`) VALUES
('DR-2573', 'Tok Pei Ying', 'Female', '011-10657111', 'doctor.jpeg', '$2y$10$yR50hlAHuSCS.QqbjA8zuOJr9SRfhT7172RpwPLu/1oNAFjIuwSGW', 'lionatok08@gmail.com'),
('DR-2575', 'Fiona', 'Male', '0187734782', '68581748c9919.jpeg', '$2y$10$I9G7h6LAErHgwWAWwe1A4OfE6bp9aJMv5jaJDIvRW2mvoQhcRp2O6', 'siewwen041008@gmail.com'),
('DR-2576', 'Kim', 'Female', '0187734783', 'doctor1.png', '$2y$10$ZhVU6qokaHJIulX6uesce.IfCsxAQly7WP9jsWHZZO8CD7ZsvvQJO', 'gohsiewwen2004@gmail.com');

-- --------------------------------------------------------

--
-- 表的结构 `invoice`
--

CREATE TABLE `invoice` (
  `Invoice_ID` int(11) NOT NULL,
  `Appo_ID` int(11) NOT NULL,
  `Invoice_Date` datetime DEFAULT NULL,
  `Total_Amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `invoice`
--

INSERT INTO `invoice` (`Invoice_ID`, `Appo_ID`, `Invoice_Date`, `Total_Amount`) VALUES
(4, 23, '2025-06-22 17:44:18', 120.00),
(5, 27, '2025-06-22 17:45:13', 135.00),
(6, 29, '2025-06-22 17:47:30', 125.00);

-- --------------------------------------------------------

--
-- 表的结构 `invoice_medicine`
--

CREATE TABLE `invoice_medicine` (
  `record_id` int(11) NOT NULL,
  `Invoice_ID` int(11) DEFAULT NULL,
  `Medicine_ID` int(11) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `frequency` varchar(50) NOT NULL,
  `Instruction` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `invoice_medicine`
--

INSERT INTO `invoice_medicine` (`record_id`, `Invoice_ID`, `Medicine_ID`, `quantity`, `frequency`, `Instruction`) VALUES
(8, 4, 3, 1, 'BD', '1 tablet every 6 hours for pain relief and fever'),
(9, 4, 4, 2, 'TDS', '2 sprays in each nostril'),
(10, 5, 5, 2, 'BD', ''),
(11, 5, 1, 2, 'BD', ''),
(12, 5, 4, 1, 'OD', ''),
(13, 6, 2, 2, 'OD', ''),
(14, 6, 3, 2, 'PRN', '');

-- --------------------------------------------------------

--
-- 表的结构 `medicine`
--

CREATE TABLE `medicine` (
  `Medicine_ID` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `medicine_detail` text NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `medicine`
--

INSERT INTO `medicine` (`Medicine_ID`, `name`, `medicine_detail`, `price`) VALUES
(1, 'Omeprazole', 'A proton pump inhibitor used to reduce stomach acid; treats ulcers, GERD, and acid reflux.', 15.00),
(2, 'Ibuprofen', 'headaches, menstrual cramps, muscle pain, arthritis, and fever', 20.00),
(3, 'Amoxicillin', 'Respiratory tract infections, Ear, nose, and throat infections, Urinary tract infections, Skin infections', 25.00),
(4, 'Loratadine', 'Sneezing, Runny or itchy nose, Itchy or watery eyes, Skin rashes or hives', 30.00),
(5, 'Paracetamol', 'A widely used painkiller and fever reducer. Often used for headaches, flu, and mild pain.', 20.00),
(7, 'Saline Nasal Sprayyyyy', 'Helps relieve nasal congestion and dryness', 13.00);

-- --------------------------------------------------------

--
-- 表的结构 `patient`
--

CREATE TABLE `patient` (
  `Patient_ID` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `phonenumber` varchar(12) NOT NULL,
  `email` varchar(225) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `IC` varchar(20) NOT NULL,
  `ethnicity` varchar(100) NOT NULL,
  `address1` varchar(255) NOT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `postcode` varchar(255) NOT NULL,
  `state` varchar(100) NOT NULL,
  `v_code` text NOT NULL,
  `verified_at` datetime DEFAULT NULL,
  `verification_status` tinyint(2) NOT NULL DEFAULT 0,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `otp_type` enum('email','whatsapp') DEFAULT NULL,
  `otp_verified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `patient`
--

INSERT INTO `patient` (`Patient_ID`, `firstname`, `lastname`, `age`, `phonenumber`, `email`, `gender`, `password`, `IC`, `ethnicity`, `address1`, `address2`, `postcode`, `state`, `v_code`, `verified_at`, `verification_status`, `otp_code`, `otp_expires_at`, `otp_type`, `otp_verified`) VALUES
(1, 'Jeremy', 'Daikin', 35, '012-3456789', 'jeremy@gmail.com', 'Male', '$2y$10$2V71dmUgwSt.23j6A0fYyOpHObffTjqljAkbpg8h8J6pDmA6m1OaK', '900811010001', 'Chinese', 'No.123, Taman Pangsaputir', NULL, '75450', 'Melaka', 'asfsafsdfsdfdsf', '2025-05-15 00:36:40', 1, NULL, NULL, NULL, 0),
(2, 'Johnny', 'Liew', 21, '011-10587644', 'johnnyliew@gmail.com', 'Male', '$2y$10$vwWSjl7EthUFgosxxpf3f.loo6QY3xfoqy06Kw88nQ9ATqIK6MLQ6', '040223010557', 'Chinese', 'No.123, Taman Pangsaputir', NULL, '75450', 'Melaka', 'asfsafsdfsdfdsf', '2025-05-15 00:36:40', 1, NULL, NULL, NULL, 0),
(3, 'Letita', 'Tey', 14, '018-7676184', 'letitiatey@gmail.com', 'Female', '$2y$10$6Vpo1lqUR0mkUAJG/RIsBOzTK0o5dCkfc9Nd8Fk.l9Pwvfkl4OVw2', '110510010820', 'Chinese', 'No.123, Taman Pangsaputir', NULL, '75450', 'Melaka', 'asfsafsdfsdfdsf', '2025-05-15 00:36:40', 1, NULL, NULL, NULL, 0),
(4, 'Tee', 'XN', 21, '01117603068', 'teexueni041206@gmail.com', 'Male', '$2y$10$d8xKhiKLwljcNaWQ/vtHhOGh9Ch0E9fQZ8P5BIaR/r.EqeYfiBQiW', '041234567890', 'Chinese', 'c322', NULL, '75450', 'Melaka', '3d55399f9e05fa2628a8c1139eec64adf822f7e46991710bad4c181b11d3236e', '2025-05-31 17:02:23', 1, NULL, NULL, NULL, 0),
(5, 'Goh', 'Siew Wen', 21, '0187734782', 'gohsiewwen2004@gmail.com', 'Female', '$2y$10$m/xnfIkNYdYMfVryOCFEhekgoycgL1nVYuNtAldN5Y1McJnUz/3Aq', '040415045670', 'Chinese', 'no.5,jalan s/p7,taman SRI panchor', NULL, '83000', 'Johor', 'df22ad64181828d58b89d7964c996e4ef3cf089ea474b32fa747dc8a27fd55bf', '2025-06-22 17:30:18', 1, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- 表的结构 `schedule`
--

CREATE TABLE `schedule` (
  `Schedule_ID` int(11) NOT NULL,
  `Doctor_ID` varchar(10) NOT NULL,
  `starttime` time NOT NULL,
  `endtime` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `schedule`
--

INSERT INTO `schedule` (`Schedule_ID`, `Doctor_ID`, `starttime`, `endtime`) VALUES
(1, 'DR-2573', '08:00:00', '08:30:00'),
(2, 'DR-2573', '08:30:00', '09:00:00'),
(3, 'DR-2573', '09:00:00', '09:30:00'),
(4, 'DR-2573', '09:30:00', '10:00:00'),
(5, 'DR-2573', '10:00:00', '10:30:00'),
(6, 'DR-2573', '10:30:00', '11:00:00'),
(7, 'DR-2573', '11:00:00', '11:30:00'),
(8, 'DR-2573', '11:30:00', '12:00:00'),
(9, 'DR-2573', '12:00:00', '12:30:00'),
(10, 'DR-2573', '12:30:00', '13:00:00'),
(11, 'DR-2573', '14:00:00', '14:30:00'),
(12, 'DR-2573', '14:30:00', '15:00:00'),
(13, 'DR-2573', '15:00:00', '15:30:00'),
(14, 'DR-2573', '15:30:00', '16:00:00'),
(15, 'DR-2573', '16:00:00', '16:30:00'),
(16, 'DR-2573', '16:30:00', '17:00:00'),
(17, 'DR-2575', '08:00:00', '08:30:00'),
(18, 'DR-2575', '08:30:00', '09:00:00'),
(19, 'DR-2575', '09:00:00', '09:30:00'),
(20, 'DR-2575', '09:30:00', '10:00:00'),
(21, 'DR-2575', '10:00:00', '10:30:00'),
(22, 'DR-2575', '10:30:00', '11:00:00'),
(23, 'DR-2575', '11:00:00', '11:30:00'),
(24, 'DR-2575', '11:30:00', '12:00:00'),
(25, 'DR-2575', '12:00:00', '12:30:00'),
(26, 'DR-2575', '12:30:00', '13:00:00'),
(27, 'DR-2575', '14:00:00', '14:30:00'),
(28, 'DR-2575', '14:30:00', '15:00:00'),
(29, 'DR-2575', '15:00:00', '15:30:00'),
(30, 'DR-2575', '15:30:00', '16:00:00'),
(31, 'DR-2575', '16:00:00', '16:30:00'),
(32, 'DR-2575', '16:30:00', '17:00:00'),
(49, 'DR-2576', '08:00:00', '08:30:00'),
(50, 'DR-2576', '08:30:00', '09:00:00'),
(51, 'DR-2576', '09:00:00', '09:30:00'),
(52, 'DR-2576', '09:30:00', '10:00:00'),
(53, 'DR-2576', '10:00:00', '10:30:00'),
(54, 'DR-2576', '10:30:00', '11:00:00'),
(55, 'DR-2576', '11:00:00', '11:30:00'),
(56, 'DR-2576', '11:30:00', '12:00:00'),
(57, 'DR-2576', '12:00:00', '12:30:00'),
(58, 'DR-2576', '12:30:00', '13:00:00'),
(59, 'DR-2576', '14:00:00', '14:30:00'),
(60, 'DR-2576', '14:30:00', '15:00:00'),
(61, 'DR-2576', '15:00:00', '15:30:00'),
(62, 'DR-2576', '15:30:00', '16:00:00'),
(63, 'DR-2576', '16:00:00', '16:30:00'),
(64, 'DR-2576', '16:30:00', '17:00:00');

-- --------------------------------------------------------

--
-- 表的结构 `treatment`
--

CREATE TABLE `treatment` (
  `Treatment_ID` int(11) NOT NULL,
  `Diagnosis` text NOT NULL,
  `treatmentdetail` text NOT NULL,
  `followup_date` date DEFAULT NULL,
  `followup_instruction` text NOT NULL,
  `Appo_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `treatment`
--

INSERT INTO `treatment` (`Treatment_ID`, `Diagnosis`, `treatmentdetail`, `followup_date`, `followup_instruction`, `Appo_ID`) VALUES
(7, 'Acute Sinusitis', 'Patient complains of nasal congestion, facial pressure, and mild headache persisting for 3 days. Symptoms consistent with acute sinus infection, likely viral in origin. No fever or severe pain reported.', '2025-06-26', 'Use all medications as prescribed', 23),
(8, 'Acute Gastritis', 'Patient reports upper abdominal pain, bloating, and nausea after meals. Symptoms have been ongoing for 2 days. No vomiting or fever noted. Most likely due to irregular meals and consumption of spicy food.', '2025-06-29', 'Avoid spicy, oily, and acidic foods', 27),
(9, 'Common Cold (Viral Upper Respiratory Infection)', 'Patient presents with symptoms of sore throat, sneezing, mild cough, and a blocked nose for the past two days. No fever or chest congestion reported. Diagnosis suggests a mild viral infection that should resolve within a few days with supportive care.', '2025-06-24', 'Drink warm fluids and stay hydrated', 29);

--
-- 转储表的索引
--

--
-- 表的索引 `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_ID`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- 表的索引 `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`Appo_ID`),
  ADD UNIQUE KEY `idx_unique_active_schedule` (`Schedule_ID`,`Appo_Date`),
  ADD KEY `Patient_ID` (`Patient_ID`),
  ADD KEY `Doctor_ID` (`Doctor_ID`);

--
-- 表的索引 `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`Doctor_ID`);

--
-- 表的索引 `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`Invoice_ID`),
  ADD UNIQUE KEY `Appo_ID_2` (`Appo_ID`),
  ADD KEY `Appo_ID` (`Appo_ID`);

--
-- 表的索引 `invoice_medicine`
--
ALTER TABLE `invoice_medicine`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `Medicine_ID` (`Medicine_ID`),
  ADD KEY `fk_invoice` (`Invoice_ID`);

--
-- 表的索引 `medicine`
--
ALTER TABLE `medicine`
  ADD PRIMARY KEY (`Medicine_ID`);

--
-- 表的索引 `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`Patient_ID`);

--
-- 表的索引 `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`Schedule_ID`),
  ADD KEY `Doctor_ID` (`Doctor_ID`);

--
-- 表的索引 `treatment`
--
ALTER TABLE `treatment`
  ADD PRIMARY KEY (`Treatment_ID`),
  ADD UNIQUE KEY `Appo_ID_2` (`Appo_ID`),
  ADD KEY `Appo_ID` (`Appo_ID`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `appointment`
--
ALTER TABLE `appointment`
  MODIFY `Appo_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- 使用表AUTO_INCREMENT `invoice`
--
ALTER TABLE `invoice`
  MODIFY `Invoice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- 使用表AUTO_INCREMENT `invoice_medicine`
--
ALTER TABLE `invoice_medicine`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- 使用表AUTO_INCREMENT `medicine`
--
ALTER TABLE `medicine`
  MODIFY `Medicine_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- 使用表AUTO_INCREMENT `patient`
--
ALTER TABLE `patient`
  MODIFY `Patient_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- 使用表AUTO_INCREMENT `schedule`
--
ALTER TABLE `schedule`
  MODIFY `Schedule_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- 使用表AUTO_INCREMENT `treatment`
--
ALTER TABLE `treatment`
  MODIFY `Treatment_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- 限制导出的表
--

--
-- 限制表 `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`Patient_ID`) REFERENCES `patient` (`Patient_ID`),
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`Doctor_ID`) REFERENCES `doctor` (`Doctor_ID`),
  ADD CONSTRAINT `fk_schedule_id` FOREIGN KEY (`Schedule_ID`) REFERENCES `schedule` (`Schedule_ID`);

--
-- 限制表 `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `invoice_ibfk_1` FOREIGN KEY (`Appo_ID`) REFERENCES `appointment` (`Appo_ID`);

--
-- 限制表 `invoice_medicine`
--
ALTER TABLE `invoice_medicine`
  ADD CONSTRAINT `fk_invoice` FOREIGN KEY (`Invoice_ID`) REFERENCES `invoice` (`Invoice_ID`);

--
-- 限制表 `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `schedule_ibfk_1` FOREIGN KEY (`Doctor_ID`) REFERENCES `doctor` (`Doctor_ID`);

--
-- 限制表 `treatment`
--
ALTER TABLE `treatment`
  ADD CONSTRAINT `treatment_ibfk_1` FOREIGN KEY (`Appo_ID`) REFERENCES `appointment` (`Appo_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
