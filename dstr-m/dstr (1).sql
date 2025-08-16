-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 25, 2024 at 02:00 PM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dstr`
--

-- --------------------------------------------------------

--
-- Table structure for table `ac`
--

DROP TABLE IF EXISTS `ac`;
CREATE TABLE IF NOT EXISTS `ac` (
  `ac_no` decimal(30,0) NOT NULL,
  `ac_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `ifsc` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `ph` varchar(12) COLLATE utf8mb4_general_ci NOT NULL,
  `upi` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `qr` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ac`
--

INSERT INTO `ac` (`ac_no`, `ac_name`, `ifsc`, `ph`, `upi`, `qr`) VALUES
('10180100214749', 'Sonet Shaji', 'FDRL001018', '9778206866', '9778206866@fi', 'Screenshot 2024-08-06 190027.png');

-- --------------------------------------------------------

--
-- Table structure for table `campdetails`
--

DROP TABLE IF EXISTS `campdetails`;
CREATE TABLE IF NOT EXISTS `campdetails` (
  `camp_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `capacity` int NOT NULL,
  `current_occupancy` int DEFAULT '0',
  `status` enum('Active','Inactive','Closed') COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`camp_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1109 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campdetails`
--

INSERT INTO `campdetails` (`camp_id`, `name`, `location`, `capacity`, `current_occupancy`, `status`, `created_at`) VALUES
(1101, 'Camp A', 'Nedumkandam', 250, 20, 'Active', '2024-07-29 14:12:50'),
(1102, 'Camp B', 'Pachady', 103, 78, 'Active', '2024-07-31 04:36:16'),
(1103, 'Camp C', 'Kochi', 340, 221, 'Active', '2024-07-31 04:41:35'),
(1106, 'Camp 4', 'Manjappara', 50, 0, 'Inactive', '2024-08-02 01:38:06'),
(1107, 'Camp 24', 'Mundakai', 100, 0, 'Closed', '2024-08-08 05:35:52'),
(1108, 'Camp Z', 'Nedumkandam', 100, 0, 'Closed', '2024-08-09 09:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `coworkers`
--

DROP TABLE IF EXISTS `coworkers`;
CREATE TABLE IF NOT EXISTS `coworkers` (
  `coworker_id` int NOT NULL AUTO_INCREMENT,
  `camp_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('Camp Officer','Medical Officer') COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`coworker_id`),
  KEY `camp_id` (`camp_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coworkers`
--

INSERT INTO `coworkers` (`coworker_id`, `camp_id`, `name`, `role`, `email`, `registered_at`, `password`) VALUES
(2, 1101, 'Tony', 'Medical Officer', 'tony@mail.com.in', '2024-09-28 03:34:21', '$2y$10$MDnChmELLMybEnr99UhefOpNInDXiaEb7XjoAWr7KvSAA8AQ46fG6'),
(3, 1101, 'Anu ', 'Camp Officer', 'anu@gmail.com', '2024-09-29 07:55:22', '$2y$10$Wbf1ezfcimEpISK97MkXU.eCqo2W1SGvp8lvNA/O8qHpg/3hDu8lm'),
(4, 1101, 'Somu', 'Camp Officer', 'somu123@gmail.com', '2024-10-19 03:11:11', '$2y$10$JvUgu18ORPZWF1GRQFCCV.apbPv0PgW3vkPMN7Y6Q5O2Qz6urKKMC'),
(5, 1101, 'Bibin', 'Camp Officer', 'bibin123@gmail.com', '2024-10-19 03:11:53', '$2y$10$kVVuzcL1l.nEUoi5StTa6.yjjIxx42SBF4tBgjlSFG2ZxaorSLuSy'),
(6, 1101, 'Nygil', 'Camp Officer', 'nygil123@mail.com', '2024-10-19 04:13:15', '$2y$10$5meaM58jRxC/trf4kxBj5uiMqPE14.8GfzTgB7TXRkCqZs1dPVLD.');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

DROP TABLE IF EXISTS `donations`;
CREATE TABLE IF NOT EXISTS `donations` (
  `donation_id` int NOT NULL,
  `donor_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `item_description` text COLLATE utf8mb4_general_ci,
  `received_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`donation_id`, `donor_name`, `amount`, `item_description`, `received_at`) VALUES
(2, 'Jane Smith', '200.00', 'Clothing', '2024-07-01 18:30:00'),
(3, 'Alice Johnson', '150.00', 'Medical Supplies', '2024-07-02 18:30:00'),
(4, 'Bob Brown', '250.00', 'Blankets', '2024-07-03 18:30:00'),
(5, 'Charlie Davis', '300.00', 'Water Bottles', '2024-07-04 18:30:00'),
(6, 'Diane Evans', '350.00', 'Toys', '2024-07-05 18:30:00'),
(8, 'Grace Harris', '450.00', 'Cleaning Supplies', '2024-07-23 18:30:00'),
(13, 'Amal', '200.00', 'Bags 10L', '2024-08-06 18:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
CREATE TABLE IF NOT EXISTS `faq` (
  `faq_id` int NOT NULL AUTO_INCREMENT,
  `question` text COLLATE utf8mb4_general_ci NOT NULL,
  `answer` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`faq_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`faq_id`, `question`, `answer`, `created_at`) VALUES
(3, 'What items are needed for the disaster response?', 'No ,Thanks our camps are cloced?', '2024-08-08 01:58:10'),
(4, 'Where are the disaster response camps located?', 'Our camps are located in various regions. You can find the locations on our website.', '2024-08-08 01:58:10'),
(5, 'How can I receive updates about the disaster response efforts?', 'You can subscribe to our newsletter or follow us on social media.', '2024-08-08 01:58:10'),
(6, 'What are the qualifications to become a camp officer?', 'OK Sir any other doubts', '2024-08-08 01:58:10'),
(7, 'How do I contact the camp officers?', 'You can contact camp officers through the contact details provided on our website.', '2024-08-08 01:58:10'),
(8, 'What medical facilities are available at the camps?', 'We have basic medical facilities including first aid and emergency care.', '2024-08-08 01:58:10'),
(9, 'How can I track my donation?', 'You will receive a confirmation email with tracking information after your donation.', '2024-08-08 01:58:10'),
(21, 'do anything', 'do Nothing', '2024-10-14 13:32:06'),
(22, 'What is Goals of system', 'Nothing', '2024-10-18 04:42:46');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
CREATE TABLE IF NOT EXISTS `inventory` (
  `camp_id` int DEFAULT NULL,
  `item_id` int DEFAULT NULL,
  `item_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `used` int NOT NULL,
  `unused` int NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `quantity` int GENERATED ALWAYS AS ((`used` + `unused`)) STORED,
  KEY `camp_id` (`camp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`camp_id`, `item_id`, `item_name`, `used`, `unused`, `updated_at`) VALUES
(1101, 1, 'Tent', 2, 11, '2024-08-01 11:31:47'),
(1101, 2, 'Sleeping Bag', 2, 18, '2024-08-01 11:31:47'),
(1101, 3, 'First Aid Kit', 2, 13, '2024-08-01 11:31:47'),
(1101, 4, 'Water Bottle', 10, 40, '2024-08-01 11:31:47'),
(1101, 5, 'Flashlight', 0, 30, '2024-08-01 11:31:47'),
(1102, 1, 'Tent', 3, 10, '2024-08-01 11:31:47'),
(1102, 2, 'Sleeping Bag', 0, 25, '2024-08-01 11:31:47'),
(1102, 3, 'First Aid Kit', 0, 10, '2024-08-01 11:31:47'),
(1102, 4, 'Water Bottle', 0, 60, '2024-08-01 11:31:47'),
(1102, 5, 'Flashlight', 0, 35, '2024-08-01 11:31:47'),
(1103, 1, 'Tent', 3, 10, '2024-08-01 11:31:47'),
(1103, 2, 'Sleeping Bag', 0, 18, '2024-08-01 11:31:47'),
(1103, 3, 'First Aid Kit', 0, 20, '2024-08-01 11:31:47'),
(1103, 4, 'Water Bottle', 0, 55, '2024-08-01 11:31:47'),
(1103, 5, 'Flashlight', 0, 25, '2024-08-01 11:31:47'),
(1101, 6, 'Portable Stove', 0, 5, '2024-08-01 11:31:47'),
(1102, 6, 'Portable Stove', 0, 6, '2024-08-01 11:31:47'),
(1103, 6, 'Portable Stove', 0, 7, '2024-08-01 11:31:47'),
(1101, 7, 'Map', 0, 10, '2024-08-01 11:31:47'),
(1102, 7, 'Map', 0, 12, '2024-08-01 11:31:47'),
(1101, 134, 'Rose Blanket', 0, 12, '2024-10-19 07:37:57');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

DROP TABLE IF EXISTS `medicines`;
CREATE TABLE IF NOT EXISTS `medicines` (
  `medicine_id` int DEFAULT NULL,
  `camp_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `used` int NOT NULL,
  `unused` int NOT NULL,
  `expiry_date` date NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `quantity` int GENERATED ALWAYS AS ((`used` + `unused`)) STORED,
  KEY `camp_id` (`camp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`medicine_id`, `camp_id`, `name`, `used`, `unused`, `expiry_date`, `updated_at`) VALUES
(1, 1101, 'Paracetamol', 13, 98, '2024-12-31', '2024-08-01 11:39:11'),
(2, 1101, 'Ibuprofen', 20, 130, '2024-11-30', '2024-08-01 11:39:11'),
(3, 1101, 'Amoxicillin', 0, 200, '2025-01-15', '2024-08-01 11:39:11'),
(4, 1101, 'Cough Syrup', 0, 75, '2024-10-20', '2024-08-01 11:39:11'),
(5, 1101, 'Antiseptic Cream', 0, 50, '2025-02-28', '2024-08-01 11:39:11'),
(1, 1102, 'Paracetamol', 0, 111, '2024-12-31', '2024-08-01 11:39:11'),
(2, 1102, 'Ibuprofen', 0, 180, '2024-11-30', '2024-08-01 11:39:11'),
(3, 1102, 'Amoxicillin', 0, 220, '2025-01-15', '2024-08-01 11:39:11'),
(4, 1102, 'Cough Syrup', 0, 85, '2024-10-20', '2024-08-01 11:39:11'),
(5, 1102, 'Antiseptic Cream', 0, 55, '2025-02-28', '2024-08-01 11:39:11'),
(1, 1103, 'Paracetamol', 0, 111, '2024-12-31', '2024-08-01 11:39:11'),
(2, 1103, 'Ibuprofen', 0, 170, '2024-11-30', '2024-08-01 11:39:11'),
(3, 1103, 'Amoxicillin', 0, 210, '2025-01-15', '2024-08-01 11:39:11'),
(4, 1103, 'Cough Syrup', 0, 65, '2024-10-20', '2024-08-01 11:39:11'),
(5, 1103, 'Antiseptic Cream', 0, 45, '2025-02-28', '2024-08-01 11:39:11'),
(6, 1101, 'Aspirin', 0, 60, '2024-09-15', '2024-08-01 11:39:11'),
(7, 1102, 'Aspirin', 0, 70, '2024-09-15', '2024-08-01 11:39:11'),
(8, 1103, 'Aspirin', 0, 80, '2024-09-15', '2024-08-01 11:39:11'),
(9, 1101, 'Antihistamine', 0, 40, '2024-08-20', '2024-08-01 11:39:11'),
(10, 1102, 'Antihistamine', 0, 50, '2024-08-20', '2024-08-01 11:39:11');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `message_id` int NOT NULL AUTO_INCREMENT,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `message_content` text NOT NULL,
  `sent_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('sent','read') DEFAULT 'sent',
  PRIMARY KEY (`message_id`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `sender_id`, `receiver_id`, `message_content`, `sent_at`, `status`) VALUES
(1, 111, 201, 'Hello ', '2024-10-17 09:24:12', 'sent'),
(2, 201, 111, 'Hi there, how are you doing? ', '2024-10-17 09:24:12', 'sent'),
(3, 202, 111, 'Message from sender 202 to receiver 111', '2024-10-17 09:24:12', 'sent'),
(4, 111, 202, 'Reply from sender 111 to receiver 202', '2024-10-17 09:24:12', 'sent'),
(5, 201, 202, 'Conversation between sender 201 and receiver 202', '2024-10-17 09:24:12', 'sent'),
(6, 202, 201, 'Another message from sender 202 to receiver 201', '2024-10-17 09:24:12', 'sent'),
(7, 111, 201, 'Message from sender 111 to receiver 201', '2024-10-17 09:24:12', 'sent'),
(8, 201, 111, 'Reply from sender 201 to receiver 111', '2024-10-17 09:24:12', 'sent'),
(9, 202, 111, 'Message from sender 202 to receiver 111', '2024-10-17 09:24:12', 'sent'),
(10, 111, 202, 'Reply from sender 111 to receiver 202', '2024-10-17 09:24:12', 'sent'),
(11, 201, 202, 'Conversation between sender 201 and receiver 202', '2024-10-17 09:24:12', 'sent'),
(12, 202, 201, 'Another message from sender 202 to receiver 201', '2024-10-17 09:24:12', 'sent'),
(13, 111, 201, 'Message from sender 111 to receiver 201', '2024-10-17 09:24:12', 'sent'),
(14, 201, 111, 'Reply from sender 201 to receiver 111', '2024-10-17 09:24:12', 'sent'),
(15, 202, 111, 'Message from sender 202 to receiver 111', '2024-10-17 09:24:12', 'sent'),
(16, 111, 202, 'Reply from sender 111 to receiver 202', '2024-10-17 09:24:12', 'sent'),
(17, 201, 202, 'Conversation between sender 201 and receiver 202', '2024-10-17 09:24:12', 'sent'),
(18, 202, 201, 'Another message from sender 202 to receiver 201', '2024-10-17 09:24:12', 'sent'),
(19, 111, 201, 'Message from sender 111 to receiver 201', '2024-10-17 09:24:12', 'sent'),
(20, 201, 111, 'Reply from sender 201 to receiver 111', '2024-10-17 09:24:12', 'sent'),
(21, 111, 201, 'Hello Sunil Welcome to Camp GHKHAKJ', '2024-10-17 10:49:14', 'sent'),
(22, 111, 201, 'Hello Sunil Welcome to Camp B', '2024-10-17 10:52:03', 'sent'),
(23, 111, 201, 'Hello Sunil Welcome to Camp B', '2024-10-17 10:54:37', 'sent'),
(24, 111, 201, 'Hello Sunil Welcome to Camp B', '2024-10-17 10:54:40', 'sent'),
(25, 111, 201, 'Hello Sunil Welcome to Camp B', '2024-10-17 10:54:42', 'sent'),
(26, 111, 201, 'Hello Sunil Welcome to Camp B', '2024-10-17 10:56:09', 'sent'),
(27, 111, 201, 'Hell sabu', '2024-10-17 10:56:22', 'sent'),
(28, 111, 201, 'Hello sabu', '2024-10-17 10:57:18', 'sent'),
(29, 111, 201, 'Hello Sir', '2024-10-17 11:15:38', 'sent'),
(30, 201, 111, 'Hello Admin', '2024-10-17 11:44:35', 'sent'),
(31, 201, 111, 'Hello admin again and -----', '2024-10-17 11:46:57', 'sent'),
(32, 111, 202, 'Hello sunil how are you', '2024-10-18 04:49:26', 'sent'),
(33, 111, 201, 'Hlello sabu', '2024-10-18 04:49:53', 'sent');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `patient_id` int NOT NULL,
  `victim_id` int NOT NULL,
  `camp_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `age` int NOT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_general_ci NOT NULL,
  `medical_condition` text COLLATE utf8mb4_general_ci NOT NULL,
  `treatment` text COLLATE utf8mb4_general_ci,
  `admitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`patient_id`),
  KEY `camp_id` (`camp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `victim_id`, `camp_id`, `name`, `age`, `gender`, `medical_condition`, `treatment`, `admitted_at`) VALUES
(1, 2, 1101, 'Jane Smith', 29, 'Male', 'Flu', 'Paracetamol', '2023-01-15 18:30:00'),
(2, 3, 1101, 'Alice Johnson', 45, 'Female', 'Broken Leg', 'Cast', '2023-01-16 18:30:00'),
(3, 4, 1101, 'Michael Brown', 52, 'Male', 'Heart Attack', 'Surgery', '2023-01-17 18:30:00'),
(4, 5, 1101, 'Emily Davis', 40, 'Female', 'Fever', 'Ibuprofen', '2023-01-18 18:30:00'),
(5, 6, 1101, 'William Wilson', 28, 'Male', 'Cuts and Bruises', 'Bandages', '2023-01-19 18:30:00'),
(6, 7, 1101, 'Olivia Martinez', 33, 'Female', 'Food Poisoning', 'IV fluids', '2023-01-20 18:30:00'),
(7, 8, 1101, 'James Anderson', 37, 'Male', 'Asthma Attack', 'Inhaler', '2023-01-21 18:30:00'),
(8, 9, 1101, 'Sophia Thompson', 50, 'Female', 'Diabetes', 'Insulin', '2023-01-22 18:30:00'),
(9, 10, 1101, 'Benjamin Harris', 47, 'Male', 'Head Injury', 'CT Scan', '2023-01-23 18:30:00'),
(10, 11, 1102, 'Emma Clark', 41, 'Female', 'Broken Arm', 'Cast', '2023-01-24 18:30:00'),
(11, 12, 1102, 'Liam Lewis', 35, 'Male', 'Sprained Ankle', 'Rest and Ice', '2023-01-25 18:30:00'),
(12, 13, 1102, 'Mason Robinson', 30, 'Male', 'Fractured Rib', 'Pain Management', '2023-01-26 18:30:00'),
(13, 14, 1102, 'Mia Walker', 44, 'Female', 'Migraine', 'Pain Medication', '2023-01-27 18:30:00'),
(14, 15, 1102, 'Lucas Hall', 38, 'Male', 'Concussion', 'Observation', '2023-01-28 18:30:00'),
(15, 16, 1102, 'Harper Allen', 46, 'Female', 'Allergic Reaction', 'EpiPen', '2023-01-29 18:30:00'),
(16, 17, 1102, 'Henry Young', 53, 'Male', 'Stroke', 'Emergency Treatment', '2023-01-30 18:30:00'),
(17, 18, 1102, 'Avery King', 42, 'Female', 'Heartburn', 'Antacids', '2023-01-31 18:30:00'),
(18, 19, 1102, 'Ella Wright', 36, 'Female', 'Pneumonia', 'Antibiotics', '2023-02-01 18:30:00'),
(19, 20, 1102, 'Sebastian Scott', 32, 'Male', 'Ear Infection', 'Ear Drops', '2023-02-02 18:30:00'),
(20, 21, 1103, 'Amelia Green', 39, 'Female', 'Sore Throat', 'Gargle', '2023-02-03 18:30:00'),
(21, 22, 1103, 'Alexander Baker', 43, 'Male', 'Kidney Stones', 'Pain Medication', '2023-02-04 18:30:00'),
(22, 23, 1103, 'Charlotte Adams', 48, 'Female', 'Urinary Tract Infection', 'Antibiotics', '2023-02-05 18:30:00'),
(23, 24, 1103, 'Jack Hill', 31, 'Male', 'Broken Finger', 'Splint', '2023-02-06 18:30:00'),
(24, 25, 1103, 'Scarlett Edwards', 27, 'Female', 'Sprained Wrist', 'Rest and Ice', '2023-02-07 18:30:00'),
(25, 26, 1103, 'Oliver Collins', 29, 'Male', 'Sinus Infection', 'Decongestant', '2023-02-08 18:30:00'),
(26, 27, 1103, 'Aiden Stewart', 50, 'Male', 'High Blood Pressure', 'Medication', '2023-02-09 18:30:00'),
(27, 28, 1103, 'Grace Morris', 45, 'Female', 'Anxiety', 'Therapy', '2023-02-10 18:30:00'),
(28, 29, 1103, 'Isabella Rogers', 34, 'Female', 'Depression', 'Counseling', '2023-02-11 18:30:00'),
(29, 30, 1103, 'Carter Cook', 37, 'Male', 'Muscle Strain', 'Rest and Ice', '2023-02-12 18:30:00'),
(30, 31, 1101, 'Victoria Cooper', 40, 'Female', 'Broken Toe', 'Splint', '2023-02-13 18:30:00'),
(31, 32, 1101, 'Daniel Carter', 33, 'Male', 'Sunburn', 'Aloe Vera', '2023-02-14 18:30:00'),
(32, 33, 1101, 'Zoey Ramirez', 38, 'Female', 'Insect Bite', 'Antihistamine', '2023-02-15 18:30:00'),
(33, 34, 1101, 'Wyatt Reed', 41, 'Male', 'Common Cold', 'Over-the-counter medication', '2023-02-16 18:30:00'),
(34, 35, 1101, 'Nora Sanders', 35, 'Female', 'Asthma Flare-up', 'Inhaler', '2023-02-17 18:30:00'),
(35, 36, 1101, 'David Price', 29, 'Male', 'Food Allergy', 'EpiPen', '2023-02-18 18:30:00'),
(36, 37, 1101, 'Penelope Rivera', 30, 'Female', 'Earwax Buildup', 'Ear Irrigation', '2023-02-19 18:30:00'),
(37, 38, 1101, 'Joseph Perez', 36, 'Male', 'Sore Back', 'Heat Therapy', '2023-02-20 18:30:00'),
(38, 39, 1101, 'Levi Myers', 42, 'Male', 'Pinkeye', 'Eye Drops', '2023-02-21 18:30:00'),
(39, 40, 1101, 'Stella Long', 47, 'Female', 'Broken Finger', 'Splint', '2023-02-22 18:30:00'),
(40, 41, 1102, 'Matthew Ross', 52, 'Male', 'Heart Attack', 'Surgery', '2023-02-23 18:30:00'),
(41, 42, 1102, 'Hannah Foster', 31, 'Female', 'Sprained Ankle', 'Rest and Ice', '2023-02-24 18:30:00'),
(42, 43, 1102, 'Nathan Gray', 28, 'Male', 'Fractured Rib', 'Pain Management', '2023-02-25 18:30:00'),
(43, 44, 1102, 'Addison Hughes', 40, 'Female', 'Migraine', 'Pain Medication', '2023-02-26 18:30:00'),
(44, 45, 1102, 'Joshua Ward', 33, 'Male', 'Concussion', 'Observation', '2023-02-27 18:30:00'),
(45, 46, 1102, 'Layla Fisher', 45, 'Female', 'Allergic Reaction', 'EpiPen', '2023-02-28 18:30:00'),
(46, 47, 1102, 'Andrew Bryant', 50, 'Male', 'Stroke', 'Emergency Treatment', '2023-03-01 18:30:00'),
(47, 48, 1102, 'Evelyn Alexander', 38, 'Female', 'Heartburn', 'Antacids', '2023-03-02 18:30:00'),
(48, 49, 1102, 'Elijah Harris', 39, 'Male', 'Pneumonia', 'Antibiotics', '2023-03-03 18:30:00'),
(49, 50, 1102, 'Zoey Adams', 42, 'Female', 'Sore Throat', 'Gargle', '2023-03-04 18:30:00'),
(50, 52, 1101, 'Albin K Sunny', 45, 'Male', 'Broken Leg', 'Cast', '2024-09-20 10:20:18');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

DROP TABLE IF EXISTS `requests`;
CREATE TABLE IF NOT EXISTS `requests` (
  `request_id` int NOT NULL,
  `camp_id` int DEFAULT NULL,
  `request_type` enum('Medical Assistance','Supplies','Other') COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('Pending','In Progress','Resolved') COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`request_id`),
  KEY `user_id` (`camp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`request_id`, `camp_id`, `request_type`, `description`, `status`, `created_at`) VALUES
(157, 1101, 'Medical Assistance', 'Request for basic first aid supplies.', 'Resolved', '2024-08-22 13:26:40'),
(158, 1102, 'Supplies', 'Need blankets and warm clothes for the camp.', 'In Progress', '2024-08-22 13:26:40'),
(159, 1103, 'Medical Assistance', 'Urgent requirement for painkillers.', 'In Progress', '2024-08-22 13:26:40'),
(160, 1106, 'Other', 'Request for construction materials.', 'Pending', '2024-08-22 13:26:40'),
(161, 1101, 'Supplies', 'Need bottled water and canned food.', 'In Progress', '2024-08-22 13:26:40'),
(162, 1102, 'Medical Assistance', 'Request for bandages and antiseptics.', 'Resolved', '2024-08-22 13:26:40'),
(163, 1103, 'Supplies', 'Require tents and sleeping bags.', 'Pending', '2024-08-22 13:26:40'),
(164, 1106, 'Other', 'Request for hygiene kits.', 'Pending', '2024-08-22 13:26:40'),
(165, 1101, 'Medical Assistance', 'Request for insulin and syringes.', 'Resolved', '2024-08-22 13:26:40'),
(166, 1102, 'Supplies', 'Need sanitary products and toiletries.', 'Pending', '2024-08-22 13:26:40'),
(167, 1103, 'Other', 'Request for electrical generators.', 'In Progress', '2024-08-22 13:26:40'),
(168, 1106, 'Medical Assistance', 'Request for antibiotics and antiviral drugs.', 'Pending', '2024-08-22 13:26:40'),
(169, 1101, 'Supplies', 'Need diapers and baby formula.', 'Pending', '2024-08-22 13:26:40'),
(170, 1102, 'Medical Assistance', 'Request for wound care supplies.', 'In Progress', '2024-08-22 13:26:40'),
(171, 1103, 'Supplies', 'Require portable heaters.', 'Resolved', '2024-08-22 13:26:40'),
(172, 1106, 'Other', 'Request for fuel and cooking gas.', 'Pending', '2024-08-22 13:26:40'),
(173, 1101, 'Medical Assistance', 'Request for pain relief medication.', 'Pending', '2024-08-22 13:26:40'),
(174, 1102, 'Supplies', 'Need school supplies for children.', 'Resolved', '2024-08-22 13:26:40'),
(175, 1103, 'Other', 'Request for construction tools.', 'Pending', '2024-08-22 13:26:40'),
(176, 1106, 'Medical Assistance', 'Request for vaccines and immunizations.', 'Pending', '2024-08-22 13:26:40'),
(177, 1101, 'Supplies', 'Need water purification tablets.', 'In Progress', '2024-08-22 13:26:40'),
(178, 1102, 'Other', 'Request for solar-powered lights.', 'Resolved', '2024-08-22 13:26:40'),
(179, 1103, 'Medical Assistance', 'Request for surgical masks and gloves.', 'Pending', '2024-08-22 13:26:40'),
(180, 1106, 'Supplies', 'Require bedding and mattresses.', 'Pending', '2024-08-22 13:26:40'),
(181, 1101, 'Other', 'Request for communication devices.', 'Pending', '2024-08-22 13:26:40'),
(182, 1102, 'Medical Assistance', 'Request for emergency contraceptives.', 'Resolved', '2024-08-22 13:26:40'),
(183, 1103, 'Supplies', 'Need tarpaulins and ropes.', 'In Progress', '2024-08-22 13:26:40'),
(184, 1106, 'Other', 'Request for fuel for generators.', 'Pending', '2024-08-22 13:26:40'),
(185, 1101, 'Medical Assistance', 'Request for IV fluids and drips.', 'Pending', '2024-08-22 13:26:40'),
(186, 1102, 'Supplies', 'Need baby food and milk powder.', 'Resolved', '2024-08-22 13:26:40'),
(187, 1103, 'Other', 'Request for satellite phones.', 'Pending', '2024-08-22 13:26:40'),
(188, 1106, 'Medical Assistance', 'Request for asthma inhalers.', 'In Progress', '2024-08-22 13:26:40'),
(189, 1101, 'Supplies', 'Need pillows and blankets.', 'Pending', '2024-08-22 13:26:40'),
(190, 1102, 'Medical Assistance', 'Request for antiseptic wipes and sprays.', 'Resolved', '2024-08-22 13:26:40'),
(191, 1103, 'Supplies', 'Require cooking utensils.', 'Pending', '2024-08-22 13:26:40'),
(192, 1106, 'Other', 'Request for transport vehicles.', 'Pending', '2024-08-22 13:26:40'),
(193, 1101, 'Medical Assistance', 'Request for decongestants and cough syrups.', 'In Progress', '2024-08-22 13:26:40'),
(194, 1102, 'Supplies', 'Need disposable cups and plates.', 'Resolved', '2024-08-22 13:26:40'),
(195, 1103, 'Other', 'Request for personal protective equipment.', 'Pending', '2024-08-22 13:26:40'),
(196, 1106, 'Medical Assistance', 'Request for cold and flu medications.', 'In Progress', '2024-08-22 13:26:40'),
(197, 1101, 'Supplies', 'Need torches and batteries.', 'Pending', '2024-08-22 13:26:40'),
(198, 1102, 'Other', 'Request for garbage bags and bins.', 'Resolved', '2024-08-22 13:26:40'),
(199, 1103, 'Medical Assistance', 'Request for antipyretics and anti-inflammatory drugs.', 'Pending', '2024-08-22 13:26:40'),
(200, 1106, 'Supplies', 'Need camp furniture.', 'Pending', '2024-08-22 13:26:40'),
(201, 1101, 'Other', 'Request for wireless communication systems.', 'Pending', '2024-08-22 13:26:40'),
(202, 1102, 'Medical Assistance', 'Request for hydration salts.', 'Resolved', '2024-08-22 13:26:40'),
(203, 1103, 'Supplies', 'Need flashlights and lanterns.', 'In Progress', '2024-08-22 13:26:40'),
(204, 1106, 'Other', 'Request for shelter building materials.', 'Pending', '2024-08-22 13:26:40'),
(205, 1101, 'Medical Assistance', 'Request for glucose monitors and strips.', 'Pending', '2024-08-22 13:26:40'),
(206, 1102, 'Supplies', 'Need cleaning supplies.', 'Resolved', '2024-08-22 13:26:40'),
(207, 1103, 'Other', 'Request for emergency medical kits.', 'Pending', '2024-08-22 13:26:40'),
(208, 1106, 'Medical Assistance', 'Request for oxygen tanks and masks.', 'Pending', '2024-08-22 13:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

DROP TABLE IF EXISTS `transaction`;
CREATE TABLE IF NOT EXISTS `transaction` (
  `transaction_id` varchar(55) COLLATE utf8mb4_general_ci NOT NULL,
  `amount` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `received_to` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`transaction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`transaction_id`, `amount`, `received_to`, `transaction_date`) VALUES
('1', '100.00', 'Vendor A', '2024-08-01 04:30:00'),
('10', '270.00', 'Vendor J', '2024-08-10 07:00:00'),
('2', '200.00', 'Vendor B', '2024-08-02 06:00:00'),
('3', '150.00', 'Vendor C', '2024-08-03 03:45:00'),
('4', '250.00', 'Vendor D', '2024-08-04 09:15:00'),
('5', '300.00', 'Vendor E', '2024-08-05 10:50:00'),
('6', '180.00', 'Vendor F', '2024-08-06 03:25:00'),
('7', '220.00', 'Vendor G', '2024-08-07 07:40:00'),
('8', '350.00', 'Vendor H', '2024-08-08 11:55:00'),
('848yriiuery483', '20000', '', '2024-10-17 02:02:37'),
('9', '120.00', 'Vendor I', '2024-08-09 05:10:00'),
('dskkja646ghvh44', '3000.00', '', '2024-10-16 11:28:40'),
('TXN-m2cog7kl-ik1ht5', '1000', 'Admin Account', '2024-10-17 02:24:00'),
('TXN-m2coio7g-3ip083', '1340', 'Admin Account', '2024-10-17 02:25:58'),
('TXN-m2e8x5w8-kmcypu', '3000', 'Admin Account', '2024-10-18 04:44:53'),
('TXN-m2h2678m-ix2lwh', '', 'Admin Account', '2024-10-20 03:59:23');

-- --------------------------------------------------------

--
-- Table structure for table `usedinventory`
--

DROP TABLE IF EXISTS `usedinventory`;
CREATE TABLE IF NOT EXISTS `usedinventory` (
  `victim_id` int NOT NULL,
  `item_id` int NOT NULL,
  `quantity` int NOT NULL,
  `item_name` varchar(40) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usedinventory`
--

INSERT INTO `usedinventory` (`victim_id`, `item_id`, `quantity`, `item_name`) VALUES
(2, 1, 3, 'Tent'),
(2, 3, 2, 'First Aid Kit'),
(2, 4, 4, 'Water Bottle'),
(2, 4, 6, 'Water Bottle'),
(2, 1, -1, 'Tent');

-- --------------------------------------------------------

--
-- Table structure for table `usedmedicines`
--

DROP TABLE IF EXISTS `usedmedicines`;
CREATE TABLE IF NOT EXISTS `usedmedicines` (
  `medicine_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `quantity` int NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usedmedicines`
--

INSERT INTO `usedmedicines` (`medicine_id`, `patient_id`, `quantity`, `name`) VALUES
(1, 1, 13, 'Paracetamol'),
(2, 1, 20, 'Ibuprofen');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('Administrator','Camp Officer','Medical Officer','Volunteer','Public') COLLATE utf8mb4_general_ci NOT NULL,
  `camp_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `role`, `camp_id`, `created_at`) VALUES
(111, 'admin1', '$2y$10$BfvJVCB54hXR4IOgRxHKhOxIGEQ6Y1DEsb0XP4VW3FuNSle/U2p76', 'admin1@mail.com', 'Administrator', 0, '2024-07-22 00:51:18'),
(112, 'admin2', '$2y$10$rtLD4F92zvcdZjm74apSOu3Nn9c95GspCvBhoZDRP4hae99B5iFzu', 'admin2@gmail.com', 'Administrator', NULL, '2024-07-29 14:09:37'),
(113, 'admin3', '$2y$10$LwFRA9z9s6.O99o8hWcatuTHy47UkRETzMhFgEBicw/nJI5fUXSra', 'admin3@mail.com', 'Administrator', NULL, '2024-08-28 18:30:00'),
(201, 'Sabu', '$2y$10$AHYnMpMZWfq/Y1TBs2SF0e/.GUte21tk2fjKmWLEco9DMkQCeBJki', 'sabu123@gmail.com', 'Camp Officer', 1101, '2024-07-29 14:10:59'),
(202, 'Sunil', '$2y$10$WITkZWs/fH0xj8hBGmhkGOcb/N9RjtnTvxrDn6dj97QXh31esaiOy', 'sunil@gmail.com', 'Camp Officer', 1102, '2024-08-01 03:30:07'),
(203, 'Melbin', '$2y$10$tOsHgZbYX/.tyvzYG6MukOlbvPffq2YT11f4tK2BULOcpK9k1APMW', 'melbin123@yahoo.com', 'Camp Officer', 1103, '2024-08-01 03:33:23'),
(204, 'Nygil', '$2y$10$6uUEPf4Ynwq4winSOiO9quzf.TL6y0ctGsuojzJDMEViTG45ePoNm', 'nygil84@gmail.com', 'Camp Officer', 1106, '2024-08-02 01:23:19'),
(301, 'Babu', '$2y$10$KdIbvG.fWIEVELUx6Mnqx.DV69KZfiwYFxmYZcB42h0P5.FmlrjDG', 'babu@mail.com', 'Medical Officer', 1101, '2024-08-01 03:15:33'),
(302, 'Rahul', '$2y$10$80mc88V9ED25MgRohSnyX.o0tbPQotb6J6ZFGqAB7ZILL2ePF/FAW', 'rahul123@mail.com', 'Medical Officer', 1102, '2024-08-01 03:30:07'),
(303, 'Noel', '$2y$10$Zzse.7lFiG0JTFDGlcd9Ue2rtDUeQwvx8tAU.L6x6XsjoyQMhhRjq', 'Noel1234@mail.mai.com', 'Medical Officer', 1103, '2024-08-01 03:33:23'),
(304, 'Anil', 'anil123', 'anil@mail.com', 'Medical Officer', 1106, '2024-08-02 01:23:19'),
(307, 'Annit', '$2y$10$UmF872SFAk8G7yQK454VUOy0KwZdhiVCFHgUhjUO6U5frCjM/bEDu', 'anit@23.com', 'Medical Officer', 1107, '2024-08-08 05:33:58'),
(308, 'Done', '$2y$10$ulnQ30PBPHi9hZtIV7k4Weerw9PMqzZNPSBJqv3HpeS8ZN/0mKqyy', 'done@2020', 'Camp Officer', 1107, '2024-08-08 05:34:41'),
(309, 'Sunil', '$2y$10$cwKbuDWhbq2342giBKoos.zMfACVNxamfUbb06MgECNUZKh2QYydG', 'sunil@mail.com', 'Camp Officer', 1108, '2024-08-09 09:38:56'),
(310, 'Sujaid', '$2y$10$7Zw/uH5wkCH6qoLVoWdQfOx89MzwHQlpEhCMjplp3v5xClsG3FM72', 'sujaid@mail.com', 'Medical Officer', 1108, '2024-08-09 09:39:35'),
(311, 'Arun', '$2y$10$JDXnRMJ6Y15LYUbXnrUCKeG8kDxDNf4zUSgcE4nodkYIGKXSwEJC2', 'arun@mail.com', 'Camp Officer', NULL, '2024-09-07 09:55:41');

-- --------------------------------------------------------

--
-- Table structure for table `victims`
--

DROP TABLE IF EXISTS `victims`;
CREATE TABLE IF NOT EXISTS `victims` (
  `victim_id` int NOT NULL AUTO_INCREMENT,
  `camp_id` int DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `age` int NOT NULL,
  `gender` enum('Male','Female','Other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `officer_id` int DEFAULT NULL,
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`victim_id`),
  KEY `camp_id` (`camp_id`)
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `victims`
--

INSERT INTO `victims` (`victim_id`, `camp_id`, `name`, `age`, `gender`, `address`, `officer_id`, `registered_at`) VALUES
(2, 1101, 'Jane Smith', 29, 'Female', '245, Pachdy', 6, '2023-01-15 13:00:00'),
(3, 1101, 'Alice Johnson', 45, 'Female', '', 0, '2023-01-16 13:00:00'),
(4, 1101, 'Michael Brown', 52, 'Male', '', 0, '2023-01-17 13:00:00'),
(5, 1101, 'Emily Davis', 40, 'Female', '', 0, '2023-01-18 13:00:00'),
(6, 1101, 'William Wilson', 28, 'Male', '', 0, '2023-01-19 13:00:00'),
(7, 1101, 'Olivia Martinez', 33, 'Female', '', 0, '2023-01-20 13:00:00'),
(8, 1101, 'James Anderson', 37, 'Male', '', 0, '2023-01-21 13:00:00'),
(9, 1101, 'Sophia Thompson', 50, 'Female', '', 0, '2023-01-22 13:00:00'),
(10, 1101, 'Benjamin Harris', 47, 'Male', '', 0, '2023-01-23 13:00:00'),
(11, 1102, 'Emma Clark', 41, 'Female', '', 0, '2023-01-24 13:00:00'),
(12, 1102, 'Liam Lewis', 35, 'Male', '', 0, '2023-01-25 13:00:00'),
(13, 1102, 'Mason Robinson', 30, 'Male', '', 0, '2023-01-26 13:00:00'),
(14, 1102, 'Mia Walker', 44, 'Female', '', 0, '2023-01-27 13:00:00'),
(15, 1102, 'Lucas Hall', 38, 'Male', '', 0, '2023-01-28 13:00:00'),
(16, 1102, 'Harper Allen', 46, 'Female', '', 0, '2023-01-29 13:00:00'),
(17, 1102, 'Henry Young', 53, 'Male', '', 0, '2023-01-30 13:00:00'),
(18, 1102, 'Avery King', 42, 'Female', '', 0, '2023-01-31 13:00:00'),
(19, 1102, 'Ella Wright', 36, 'Female', '', 0, '2023-02-01 13:00:00'),
(20, 1102, 'Sebastian Scott', 32, 'Male', '', 0, '2023-02-02 13:00:00'),
(21, 1103, 'Amelia Green', 39, 'Female', '', 0, '2023-02-03 13:00:00'),
(22, 1103, 'Alexander Baker', 43, 'Male', '', 0, '2023-02-04 13:00:00'),
(23, 1103, 'Charlotte Adams', 48, 'Female', '', 0, '2023-02-05 13:00:00'),
(24, 1103, 'Jack Hill', 31, 'Male', '', 0, '2023-02-06 13:00:00'),
(25, 1103, 'Scarlett Edwards', 27, 'Female', '', 0, '2023-02-07 13:00:00'),
(26, 1103, 'Oliver Collins', 29, 'Male', '', 0, '2023-02-08 13:00:00'),
(27, 1103, 'Aiden Stewart', 50, 'Male', '', 0, '2023-02-09 13:00:00'),
(28, 1103, 'Grace Morris', 45, 'Female', '', 0, '2023-02-10 13:00:00'),
(29, 1103, 'Isabella Rogers', 34, 'Female', '', 0, '2023-02-11 13:00:00'),
(30, 1103, 'Carter Cook', 37, 'Male', '', 0, '2023-02-12 13:00:00'),
(31, 1101, 'Victoria Cooper', 40, 'Female', '', 0, '2023-02-13 13:00:00'),
(32, 1101, 'Daniel Carter', 33, 'Male', '', 0, '2023-02-14 13:00:00'),
(33, 1101, 'Zoey Ramirez', 38, 'Female', '', 0, '2023-02-15 13:00:00'),
(34, 1101, 'Wyatt Reed', 41, 'Male', '', 0, '2023-02-16 13:00:00'),
(35, 1101, 'Nora Sanders', 35, 'Female', '', 0, '2023-02-17 13:00:00'),
(36, 1101, 'David Price', 29, 'Male', '', 0, '2023-02-18 13:00:00'),
(37, 1101, 'Penelope Rivera', 30, 'Female', '', 0, '2023-02-19 13:00:00'),
(38, 1101, 'Joseph Perez', 36, 'Male', '', 0, '2023-02-20 13:00:00'),
(39, 1101, 'Levi Myers', 42, 'Male', '', 0, '2023-02-21 13:00:00'),
(40, 1101, 'Stella Long', 47, 'Female', '', 0, '2023-02-22 13:00:00'),
(41, 1102, 'Matthew Ross', 52, 'Male', '', 0, '2023-02-23 13:00:00'),
(42, 1102, 'Hannah Foster', 31, 'Female', '', 0, '2023-02-24 13:00:00'),
(43, 1102, 'Nathan Gray', 28, 'Male', '', 0, '2023-02-25 13:00:00'),
(44, 1102, 'Addison Hughes', 40, 'Female', '', 0, '2023-02-26 13:00:00'),
(45, 1102, 'Joshua Ward', 33, 'Male', '', 0, '2023-02-27 13:00:00'),
(46, 1102, 'Layla Fisher', 45, 'Female', '', 0, '2023-02-28 13:00:00'),
(47, 1102, 'Andrew Bryant', 50, 'Male', '', 0, '2023-03-01 13:00:00'),
(48, 1102, 'Evelyn Alexander', 38, 'Female', '', 0, '2023-03-02 13:00:00'),
(49, 1102, 'Elijah Harris', 39, 'Male', '', 0, '2023-03-03 13:00:00'),
(50, 1102, 'Zoey Adams', 42, 'Female', '', 0, '2023-03-04 13:00:00'),
(103, 1101, 'Sonet', 25, 'Male', 'Koonanickal (h)', 6, '2024-10-19 04:02:23');

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

DROP TABLE IF EXISTS `volunteers`;
CREATE TABLE IF NOT EXISTS `volunteers` (
  `volunteer_id` int NOT NULL,
  `camp_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `skills` text COLLATE utf8mb4_general_ci,
  `availability` enum('Full-Time','Part-Time') COLLATE utf8mb4_general_ci NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`volunteer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteers`
--

INSERT INTO `volunteers` (`volunteer_id`, `camp_id`, `name`, `email`, `phone`, `skills`, `availability`, `registered_at`) VALUES
(1, 1101, 'John Doe', 'john.doe@example.com', '123-456-7890', 'First Aid, CPR', 'Full-Time', '2024-07-01 04:30:00'),
(2, 1102, 'Jane Smith', 'jane.smith@example.com', '123-456-7891', 'Cooking, Logistics', 'Part-Time', '2024-07-02 05:30:00'),
(3, 1103, 'Emily Johnson', 'emily.johnson@example.com', '123-456-7892', 'Child Care, Teaching', 'Full-Time', '2024-07-03 06:30:00'),
(4, 1101, 'Michael Brown', 'michael.brown@example.com', '123-456-7893', 'Construction, Maintenance', 'Part-Time', '2024-07-04 07:30:00'),
(5, 1102, 'Sarah Davis', 'sarah.davis@example.com', '123-456-7894', 'First Aid, CPR', 'Full-Time', '2024-07-05 08:30:00'),
(6, 1103, 'David Wilson', 'david.wilson@example.com', '123-456-7895', 'Cooking, Logistics', 'Part-Time', '2024-07-06 09:30:00'),
(7, 1101, 'Jessica Martinez', 'jessica.martinez@example.com', '123-456-7896', 'Child Care, Teaching', 'Full-Time', '2024-07-07 10:30:00'),
(8, 1102, 'Chris Taylor', 'chris.taylor@example.com', '123-456-7897', 'Construction, Maintenance', 'Part-Time', '2024-07-08 11:30:00'),
(9, 1103, 'Amanda Thomas', 'amanda.thomas@example.com', '123-456-7898', 'First Aid, CPR', 'Full-Time', '2024-07-09 12:30:00'),
(10, 1101, 'Joshua Anderson', 'joshua.anderson@example.com', '123-456-7899', 'Cooking, Logistics', 'Part-Time', '2024-07-10 13:30:00'),
(11, 1102, 'Megan Jackson', 'megan.jackson@example.com', '123-456-7800', 'Child Care, Teaching', 'Full-Time', '2024-07-11 14:30:00'),
(12, 1103, 'Andrew White', 'andrew.white@example.com', '123-456-7801', 'Construction, Maintenance', 'Part-Time', '2024-07-12 15:30:00'),
(13, 1101, 'Stephanie Harris', 'stephanie.harris@example.com', '123-456-7802', 'First Aid, CPR', 'Full-Time', '2024-07-13 16:30:00'),
(14, 1102, 'Matthew Martin', 'matthew.martin@example.com', '123-456-7803', 'Cooking, Logistics', 'Part-Time', '2024-07-14 17:30:00'),
(15, 1103, 'Olivia Thompson', 'olivia.thompson@example.com', '123-456-7804', 'Child Care, Teaching', 'Full-Time', '2024-07-15 03:30:00'),
(16, 1101, 'Ryan Garcia', 'ryan.garcia@example.com', '123-456-7805', 'Construction, Maintenance', 'Part-Time', '2024-07-16 02:30:00'),
(17, 1102, 'Samantha Martinez', 'samantha.martinez@example.com', '123-456-7806', 'First Aid, CPR', 'Full-Time', '2024-07-17 01:30:00'),
(18, 1103, 'Brandon Rodriguez', 'brandon.rodriguez@example.com', '123-456-7807', 'Cooking, Logistics', 'Part-Time', '2024-07-18 00:30:00'),
(19, 1101, 'Ashley Lewis', 'ashley.lewis@example.com', '123-456-7808', 'Child Care, Teaching', 'Full-Time', '2024-07-18 23:30:00'),
(20, 1102, 'James Walker', 'james.walker@example.com', '123-456-7809', 'Construction, Maintenance', 'Part-Time', '2024-07-19 22:30:00');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
