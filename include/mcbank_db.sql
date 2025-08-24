-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2023 at 06:15 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mcbank_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `accountNumber` int(11) NOT NULL,
  `accountName` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accountBalance` int(11) DEFAULT NULL,
  `accountType` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branchID` int(11) DEFAULT NULL,
  `customerID` int(11) DEFAULT NULL,
  `dateCreated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES
(1, 'Callie Abernathy', 0, 'transactional', 1, 2, '1979-10-28'),
(2, 'Marcus Carroll', 13153, 'savings', 2, 3, '1974-10-19'),
(3, 'Rey Reichel', 290, 'term-deposit', 3, 4, '1993-04-02'),
(4, 'Lila Cummings', 46356, 'term-deposit', 4, 6, '1997-04-08'),
(5, 'Savannah Tkachenko', 33, 'term-deposit', 5, 8, '2012-06-14'),
(6, 'Darrell Hane', 2807, 'term-deposit', 1, 9, '1981-05-20'),
(7, 'Jedidiah Aufderhar', 939, 'transactional', 2, 10, '1983-07-07'),
(8, 'Sarina Hermiston', 2, 'transactional', 3, 1, '1984-07-26'),
(9, 'Kaylin Williamson', 30841, 'savings', 4, 5, '1986-05-29'),
(10, 'Barton Muller', 196836036, 'savings', 5, 7, '2006-06-15'),
(11, 'Marianne Schmidt', 3111053, 'savings', 1, 2, '1982-10-15'),
(12, 'Norval Hackett', 74142, 'transactional', 2, 3, '2018-06-18'),
(13, 'Loyce White', 7, 'transactional', 3, 4, '1995-02-17'),
(14, 'Alvera Olson', 9, 'transactional', 4, 6, '2018-04-03'),
(15, 'Skyla Willms', 0, 'transactional', 5, 5, '2023-01-18');

-- --------------------------------------------------------

--
-- Table structure for table `account_type`
--

CREATE TABLE `account_type` (
  `accountTypeID` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `descriptor` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `account_type`
--

INSERT INTO `account_type` (`accountTypeID`, `name`, `descriptor`) VALUES
(1, 'Savings', 'SA'),
(2, 'Transaction', 'CH'),
(3, 'Term Deposit', 'TD');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminID` int(11) NOT NULL,
  `firstName` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastName` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(6) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateCreated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES
(1, 'John', 'Lenon', 'lemonboy', '3456', '12345678', 'jlenon@example.com', '1996-11-24');

-- --------------------------------------------------------

--
-- Table structure for table `bank`
--

CREATE TABLE `bank` (
  `bankID` int(11) NOT NULL,
  `bankName` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bankAddress` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateCreated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank`
--

INSERT INTO `bank` (`bankID`, `bankName`, `bankAddress`, `dateCreated`) VALUES
(1, 'BSP', '02811 Stacey Rapid Suite 252\nMacejkovicmouth, CO 51689-3916', '2022-09-02'),
(2, 'Kina Bank', '4279 Hyatt Lodge Apt. 312\nSouth Cullenfurt, KY 91120', '1976-10-12'),
(3, 'WestPac', '4279 Hyatt Lodge Apt. 312\nSouth Cullenfurt, KY 91120', '1976-10-12'),
(4, 'ANZ', '4279 Hyatt Lodge Apt. 312\nSouth Cullenfurt, KY 91120', '1976-10-12');

-- --------------------------------------------------------

--
-- Table structure for table `branch`
--

CREATE TABLE `branch` (
  `branchID` int(11) NOT NULL,
  `branchName` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branchBankID` int(11) DEFAULT NULL,
  `branchAddress` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateCreated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branch`
--

INSERT INTO `branch` (`branchID`, `branchName`, `branchBankID`, `branchAddress`, `dateCreated`) VALUES
(1, 'BSP Madang Branch', 1, '4380 Runte Forges Apt. 462\nNorth Edgardostad, MI 10622', '1985-10-16'),
(2, 'BSP Lae Branch', 2, '11256 Carroll Ports Apt. 539\nEast Durwardside, MA 02457', '1990-09-06'),
(3, 'BSP Boroko Branch', 1, '63588 Paucek Cliffs Apt. 719\nLuettgenview, NV 60497', '1980-07-31'),
(4, 'Kina Bank Madang Branch', 2, '8857 Robel Meadows Suite 971\nWest Vincenzabury, SC 41526', '2006-12-18'),
(5, 'WestPac Madang Branch', 1, '580 Gutmann Drives Suite 210\nLake Patricia, HI 98718', '2003-09-29');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customerID` int(11) NOT NULL,
  `firstName` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastName` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(8) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateCreated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES
(1, 'Kelton', 'Reinger', 'cziemann', 'cb5224c4', '00003105487', 'nitzsche.charlie@example.org', '', '1977-12-25'),
(2, 'Golda', 'Runte', 'neha48', '6b77b761', '447.762.1248', 'wilma36@example.net', '', '2018-09-05'),
(3, 'Harry', 'Cremin', 'jerad.weim', '8d79d887', '(409)056-9160', 'luis.heidenreich@example.com', '', '2008-06-09'),
(4, 'Shaniya', 'Hilpert', 'annamarie.', '255febd2', '(070)409-8462x6', 'schamberger.katelin@example.net', '', '2010-11-04'),
(5, 'Leta', 'Morar', 'sporer.elf', 'a267558c', '898-895-2931x86', 'moen.brandon@example.net', '', '2003-04-20'),
(6, 'Raymundo', 'Greenfelder', 'larissa80', 'd4d27094', '(690)611-6282x5', 'otha.miller@example.net', '', '2003-06-11'),
(7, 'Aubrey', 'Beahan', 'abagail.ho', '706fe914', '(272)338-4279x5', 'christian58@example.net', '', '2007-09-09'),
(8, 'Savannah', 'Tkachenko', 'benjamin00', '26482af6', '401-630-4915x25', 'eveline.kunze@example.net', '', '2007-03-26'),
(9, 'Magali', 'Wisozk', 'zfriesen', '0628691a', '+12(3)788390167', 'nash.yundt@example.org', '', '1998-04-06'),
(10, 'Josiane', 'Fadel', 'donnie85', 'd47c9d5e', '08681594304', 'treutel.francisca@example.com', '', '1982-12-18');

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `transactionID` int(11) NOT NULL,
  `receiverAccountNumber` int(11) DEFAULT NULL,
  `senderAccountNumber` int(11) DEFAULT NULL,
  `transferAmount` int(11) DEFAULT NULL,
  `transferType` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateCreated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES
(1, 1, 1, 2222517, 'a', 'Eos quasi non nulla quia. Recusandae tenetur aut voluptatem aliquid dolorem voluptates recusandae ex. In eligendi dignissimos inventore error et.', '1991-06-10'),
(2, 2, 2, 10, 'c', 'Quod aut ea dolorem et consectetur maiores quod. Rem nihil error voluptas provident vero minima et.', '2001-04-10'),
(3, 3, 3, 559312, 'b', 'Eos laboriosam accusantium dignissimos in fugiat cumque. Soluta voluptas et in consequatur totam. Aperiam perferendis dolor voluptatem numquam voluptates reprehenderit.', '1991-09-27'),
(4, 4, 4, 1416710, 'b', 'Qui alias id numquam dignissimos et a. Mollitia inventore enim est temporibus repellendus.', '2018-09-20'),
(5, 5, 5, 6054999, 'c', 'Sunt aut et perspiciatis alias quia vero quo. Minus aut accusantium repellendus nulla. Pariatur libero at recusandae aut distinctio ut. Voluptatem qui soluta qui placeat.', '1989-11-23'),
(6, 6, 6, 56, 'c', 'Placeat accusamus totam et ut inventore fugiat velit. Et omnis dolores nesciunt numquam id. Magni quibusdam illo sint eum quas dolorum voluptates.', '2019-10-03'),
(7, 7, 7, 1779, 'b', 'Consequatur voluptatem dicta vel rerum. Quas et consequatur qui. Fugit iusto debitis voluptas quisquam ullam et vitae molestiae.', '2008-09-25'),
(8, 8, 8, 299055565, 'b', 'Vel rerum velit cupiditate ab. Eos iure suscipit voluptatem placeat. Odit sint incidunt ratione voluptates. Rem rem omnis et est laudantium quam.', '2010-06-04'),
(9, 9, 9, 791540, 'c', 'Possimus veritatis quos fuga velit dolorum. Dolorem impedit quis doloremque quas qui natus. Sint amet voluptatem quaerat praesentium dicta sit eius accusantium.', '1987-07-23'),
(10, 10, 10, 0, 'b', 'Aut quaerat numquam harum excepturi consequuntur id. Quasi nisi nesciunt et quidem deleniti voluptatem officiis. Iure minus et totam necessitatibus ad dignissimos odit occaecati.', '1988-06-13'),
(11, 11, 11, 0, 'a', 'Nostrum iure odio sapiente tempore. Et maxime necessitatibus in officia. Qui eius eum rerum et ea. Sapiente nam quod aut autem molestiae.', '2002-01-10'),
(12, 12, 12, 44273773, 'b', 'Nostrum velit ad nostrum quia at non at excepturi. Veniam aut sit voluptatibus qui tempore et harum. Temporibus voluptatem vel ut voluptas et rerum voluptas qui.', '2007-03-05'),
(13, 13, 13, 2, 'c', 'Quae ad et rerum ut molestiae velit. Repudiandae harum voluptatem officia culpa illo. Et voluptate error sit placeat voluptas eaque qui.', '1978-07-26'),
(14, 14, 14, 4815435, 'b', 'Dolor maxime aliquid quo. Voluptas nulla unde sunt ratione est modi. Soluta corrupti quas iusto est.', '2011-07-24'),
(15, 15, 15, 21572262, 'b', 'Blanditiis cum at consequuntur harum repudiandae hic quasi. Eos illo at et. Laborum numquam rerum ut culpa possimus.', '1988-08-26'),
(16, 16, 16, 169, 'c', 'Dicta ut deleniti molestiae perferendis dolores. Expedita asperiores quia odio et sed. Nesciunt laboriosam qui ad sunt voluptatem omnis ratione. Aut qui repellat et.', '1996-10-09'),
(17, 17, 17, 1, 'a', 'Praesentium aut explicabo veniam quo. Nostrum veniam sed ex animi ut et nisi. Voluptas est consequatur ipsam ex id adipisci. Distinctio quis iusto architecto libero ea.', '1997-10-11'),
(18, 18, 18, 1367, 'a', 'Quia veritatis a est ipsam. Qui rerum amet libero quis illo dolor odit aut. Soluta fuga quia facere sunt pariatur. Ex laboriosam dolor dolores iure id pariatur tempora.', '2017-12-01'),
(19, 19, 19, 14541, 'c', 'Deleniti ullam quibusdam ut nam eos ut. Reiciendis autem exercitationem aspernatur quis sed omnis assumenda. Non nemo voluptatem voluptates tenetur. Excepturi quidem qui illum qui rerum.', '1976-05-13'),
(20, 20, 20, 0, 'a', 'Quia mollitia ex non est. Commodi voluptas est in rem numquam quaerat. Rerum neque consequatur voluptas magnam.', '1996-11-24'),
(21, 1, 2, 2, 'a', 'school fee', '1996-11-24'),
(22, 1, 1, 2, 'a', 'school fee', '1996-11-24'),
(23, 5, 18, 3, 'trans', 'beer', '2023-05-20'),
(28, 7, 18, 2, 'trans', '31', '2023-05-20'),
(29, 6, 5, 10, 'trans', '10 pack', '2023-05-22');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_type`
--

CREATE TABLE `transaction_type` (
  `transferTypeID` int(2) NOT NULL,
  `name` varchar(10) NOT NULL,
  `descriptor` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int(11) NOT NULL,
  `firstName` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastName` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(6) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isAdmin` tinyint(1) DEFAULT NULL,
  `dateCreated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `isAdmin`, `dateCreated`) VALUES
(1, 'John', 'Lenon', 'lemonboy', '3456', '12345678', 'jlenon@example.com', '', 1, '1996-11-24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`accountNumber`),
  ADD KEY `branchID` (`branchID`),
  ADD KEY `customerID` (`customerID`);

--
-- Indexes for table `account_type`
--
ALTER TABLE `account_type`
  ADD PRIMARY KEY (`accountTypeID`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`);

--
-- Indexes for table `bank`
--
ALTER TABLE `bank`
  ADD PRIMARY KEY (`bankID`);

--
-- Indexes for table `branch`
--
ALTER TABLE `branch`
  ADD PRIMARY KEY (`branchID`),
  ADD KEY `branchBankID` (`branchBankID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customerID`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`transactionID`),
  ADD KEY `receiverAccountNumber` (`receiverAccountNumber`),
  ADD KEY `senderAccountNumber` (`senderAccountNumber`);

--
-- Indexes for table `transaction_type`
--
ALTER TABLE `transaction_type`
  ADD PRIMARY KEY (`transferTypeID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `accountNumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `account_type`
--
ALTER TABLE `account_type`
  MODIFY `accountTypeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `bank`
--
ALTER TABLE `bank`
  MODIFY `bankID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `branch`
--
ALTER TABLE `branch`
  MODIFY `branchID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `transactionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `transaction_type`
--
ALTER TABLE `transaction_type`
  MODIFY `transferTypeID` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `account`
--
ALTER TABLE `account`
  ADD CONSTRAINT `Account_ibfk_1` FOREIGN KEY (`branchID`) REFERENCES `branch` (`branchID`),
  ADD CONSTRAINT `Account_ibfk_2` FOREIGN KEY (`customerID`) REFERENCES `customer` (`customerID`);

--
-- Constraints for table `branch`
--
ALTER TABLE `branch`
  ADD CONSTRAINT `Branch_ibfk_1` FOREIGN KEY (`branchBankID`) REFERENCES `bank` (`bankID`);

--
-- Constraints for table `transaction`
--
ALTER TABLE `transaction`
  ADD CONSTRAINT `Transaction_ibfk_1` FOREIGN KEY (`receiverAccountNumber`) REFERENCES `account` (`accountNumber`),
  ADD CONSTRAINT `Transaction_ibfk_2` FOREIGN KEY (`senderAccountNumber`) REFERENCES `account` (`accountNumber`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
