#
# TABLE STRUCTURE FOR: Bank
#

DROP TABLE IF EXISTS `Bank`;

CREATE TABLE `Bank` (
  `bankID` INT(11) NOT NULL AUTO_INCREMENT,
  `bankName` VARCHAR(100) DEFAULT NULL,
  `bankAddress` VARCHAR(100) DEFAULT NULL,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`bankID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Bank` (`bankID`, `bankName`, `bankAddress`, `dateCreated`) VALUES (1, 'BSP', '02811 Stacey Rapid Suite 252\nMacejkovicmouth, CO 51689-3916', '2022-09-02');
INSERT INTO `Bank` (`bankID`, `bankName`, `bankAddress`, `dateCreated`) VALUES (2, 'Kina Bank', '4279 Hyatt Lodge Apt. 312\nSouth Cullenfurt, KY 91120', '1976-10-12');
INSERT INTO `Bank` (`bankID`, `bankName`, `bankAddress`, `dateCreated`) VALUES (3, 'WestPac', '4279 Hyatt Lodge Apt. 312\nSouth Cullenfurt, KY 91120', '1976-10-12');
INSERT INTO `Bank` (`bankID`, `bankName`, `bankAddress`, `dateCreated`) VALUES (4, 'ANZ', '4279 Hyatt Lodge Apt. 312\nSouth Cullenfurt, KY 91120', '1976-10-12');

#
# TABLE STRUCTURE FOR: Branch
#

DROP TABLE IF EXISTS `Branch`;

CREATE TABLE `Branch` (
  `branchID` INT(11) NOT NULL AUTO_INCREMENT,
  `branchName` VARCHAR(100) DEFAULT NULL,
  `branchBankID` INT(11) DEFAULT NULL,
  `branchAddress` VARCHAR(100) DEFAULT NULL,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`branchID`),
  KEY `branchBankID` (`branchBankID`),
  CONSTRAINT `Branch_ibfk_1` FOREIGN KEY (`branchBankID`) REFERENCES `Bank` (`bankID`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Branch` (`branchID`, `branchName`, `branchBankID`, `branchAddress`, `dateCreated`) VALUES (1, 'BSP Madang Branch', 1, '4380 Runte Forges Apt. 462\nNorth Edgardostad, MI 10622', '1985-10-16');
INSERT INTO `Branch` (`branchID`, `branchName`, `branchBankID`, `branchAddress`, `dateCreated`) VALUES (2, 'BSP Lae Branch', 2, '11256 Carroll Ports Apt. 539\nEast Durwardside, MA 02457', '1990-09-06');
INSERT INTO `Branch` (`branchID`, `branchName`, `branchBankID`, `branchAddress`, `dateCreated`) VALUES (3, 'BSP Boroko Branch', 1, '63588 Paucek Cliffs Apt. 719\nLuettgenview, NV 60497', '1980-07-31');
INSERT INTO `Branch` (`branchID`, `branchName`, `branchBankID`, `branchAddress`, `dateCreated`) VALUES (4, 'Kina Bank Madang Branch', 2, '8857 Robel Meadows Suite 971\nWest Vincenzabury, SC 41526', '2006-12-18');
INSERT INTO `Branch` (`branchID`, `branchName`, `branchBankID`, `branchAddress`, `dateCreated`) VALUES (5, 'WestPac Madang Branch', 1, '580 Gutmann Drives Suite 210\nLake Patricia, HI 98718', '2003-09-29');

#
# TABLE STRUCTURE FOR: Customer
#

DROP TABLE IF EXISTS `Customer`;

CREATE TABLE `Customer` (
  `customerID` INT(11) NOT NULL AUTO_INCREMENT,
  `firstName` VARCHAR(255) DEFAULT NULL,
  `lastName` VARCHAR(255) DEFAULT NULL,
  `username` VARCHAR(10) DEFAULT NULL,
  `password` VARCHAR(8) DEFAULT NULL,
  `phone` VARCHAR(15) DEFAULT NULL,
  `email` VARCHAR(50) DEFAULT NULL,
  `address`: TEXT DEFAULT NULL,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`customerID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (1, 'Kelton', 'Reinger', 'cziemann', 'cb5224c4', '00003105487', 'nitzsche.charlie@example.org', 'address', '1977-12-25');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (2, 'Golda', 'Runte', 'neha48', '6b77b761', '447.762.1248', 'wilma36@example.net', 'address', '2018-09-05');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (3, 'Harry', 'Cremin', 'jerad.weim', '8d79d887', '(409)056-9160', 'luis.heidenreich@example.com', 'address', '2008-06-09');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (4, 'Shaniya', 'Hilpert', 'annamarie.', '255febd2', '(070)409-8462x6', 'schamberger.katelin@example.net', 'address', '2010-11-04');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (5, 'Leta', 'Morar', 'sporer.elf', 'a267558c', '898-895-2931x86', 'moen.brandon@example.net', 'address', '2003-04-20');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (6, 'Raymundo', 'Greenfelder', 'larissa80', 'd4d27094', '(690)611-6282x5', 'otha.miller@example.net', 'address', '2003-06-11');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (7, 'Aubrey', 'Beahan', 'abagail.ho', '706fe914', '(272)338-4279x5', 'christian58@example.net', 'address', '2007-09-09');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (8, 'Maryse', 'Funk', 'benjamin00', '26482af6', '401-630-4915x25', 'eveline.kunze@example.net', 'address', '2007-03-26');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (9, 'Magali', 'Wisozk', 'zfriesen', '0628691a', '+12(3)788390167', 'nash.yundt@example.org', 'address', '1998-04-06');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (10, 'Josiane', 'Fadel', 'donnie85', 'd47c9d5e', '08681594304', 'treutel.francisca@example.com', 'address', '1982-12-18');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (11, 'Domenick', 'Witting', 'roob.april', 'b53ffe3f', '(267)028-1621x9', 'lavern.satterfield@example.org', 'address', '1975-05-17');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (12, 'Brayan', 'Metz', 'lind.brian', '79604c7e', '1-959-643-3099', 'coty.ruecker@example.org', 'address', '1971-07-27');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (13, 'Walker', 'Hirthe', 'anika07', '71605ff3', '1-833-279-2248x', 'cary.bartell@example.org', 'address', '1978-05-07');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (14, 'Floyd', 'Schaden', 'zherman', '81f55cb0', '021.687.1329', 'destini.terry@example.com', 'address', '2002-12-10');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (15, 'Dedrick', 'Hodkiewicz', 'caterina.l', 'f285f74c', '416.633.0450x69', 'natalia35@example.com', 'address', '1976-01-01');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (16, 'Nasir', 'Runte', 'mabelle.gr', '0a270ff7', '(470)926-2825x9', 'gretchen68@example.com', 'address', '1999-05-31');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (17, 'Keon', 'Dickinson', 'lrodriguez', 'c48d1dad', '(106)214-4670', 'aniya.jacobson@example.org', 'address', '2022-05-11');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (18, 'Lawson', 'Veum', 'mschulist', '0298cbef', '1-252-401-2110', 'sigrid.mann@example.com', 'address', '2010-10-30');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (19, 'Louisa', 'Harris', 'boyle.rick', 'ea1c63e1', '(733)971-2054x3', 'lance20@example.net', 'address', '1993-08-23');
INSERT INTO `Customer` (`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES (20, 'Lincoln', 'Zboncak', 'tommie44', 'b4766931', '1-024-630-7614x', 'terrence10@example.net', 'address', '2017-12-10');


#
# TABLE STRUCTURE FOR: Account
#

DROP TABLE IF EXISTS `Account`;

CREATE TABLE `Account` (
  `accountNumber` INT(11) NOT NULL AUTO_INCREMENT,
  `accountName` VARCHAR(50) DEFAULT NULL,
  `accountBalance` INT(11) DEFAULT NULL,
  `accountType` VARCHAR(1) DEFAULT NULL,
  `branchID` INT(11) DEFAULT NULL,
  `customerID` INT(11) DEFAULT NULL,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`accountNumber`),
  KEY `branchID` (`branchID`),
  KEY `customerID` (`customerID`),
  CONSTRAINT `Account_ibfk_1` FOREIGN KEY (`branchID`) REFERENCES `Branch` (`branchID`),
  CONSTRAINT `Account_ibfk_2` FOREIGN KEY (`customerID`) REFERENCES `Customer` (`customerID`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (1, 'Callie Abernathy', 0, ' ', 1, 2, '1979-10-28');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (2, 'Marcus Carroll', 13153, ' ', 2, 3, '1974-10-19');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (3, 'Mr. Rey Reichel PhD', 290, ' ', 3, 4, '1993-04-02');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (4, 'Miss Lila Cummings', 46356, 'a', 4, 6, '1997-04-08');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (5, 'Dr. Savannah Bosco', 40, ' ', 5, 8, '2012-06-14');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (6, 'Darrell Hane I', 2797, ' ', 1, 9, '1981-05-20');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (7, 'Jedidiah Aufderhar DDS', 937, ' ', 2, 10, '1983-07-07');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (8, 'Miss Sarina Hermiston', 2, ' ', 3, 11, '1984-07-26');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (9, 'Kaylin Williamson Jr.', 30841, 'a', 4, 12, '1986-05-29');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (10, 'Barton Muller', 196836036, ' ', 5, 13, '2006-06-15');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (11, 'Marianne Schmidt', 3111053, 'a', 1, 14, '1982-10-15');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (12, 'Norval Hackett', 74142, 'a', 2, 15, '2018-06-18');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (13, 'Loyce White DVM', 7, 'a', 3, 16, '1995-02-17');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (14, 'Alvera Olson', 9, ' ', 4, 17, '2018-04-03');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (15, 'Mrs. Skyla Willms', 0, ' ', 5, 18, '2023-01-18');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (16, 'Althea Lindgren', 20639688, ' ', 1, 19, '1998-03-08');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (17, 'Sven Gusikowski', 34, ' ', 2, 20, '1983-07-20');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (18, 'Dr. Ahmad Kiehn DDS', 0, ' ', 3, 1, '2003-04-27');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (19, 'Larue Champlin', 123251268, ' ', 4, 5, '1988-10-02');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `customerID`, `dateCreated`) VALUES (20, 'Jaclyn Bogan', 2, 'a', 5, 7, '1983-04-16');


#
# TABLE STRUCTURE FOR: Transaction
#

DROP TABLE IF EXISTS `Transaction`;

CREATE TABLE `Transaction` (
  `transactionID` INT(11) NOT NULL AUTO_INCREMENT,
  `receiverAccountNumber` INT(11) DEFAULT NULL,
  `senderAccountNumber` INT(11) DEFAULT NULL,
  `transferAmount` INT(11) DEFAULT NULL,
  `transferType` VARCHAR(5) DEFAULT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`transactionID`),
  KEY `receiverAccountNumber` (`receiverAccountNumber`),
  KEY `senderAccountNumber` (`senderAccountNumber`),
  CONSTRAINT `Transaction_ibfk_1` FOREIGN KEY (`receiverAccountNumber`) REFERENCES `Account` (`accountNumber`),
  CONSTRAINT `Transaction_ibfk_2` FOREIGN KEY (`senderAccountNumber`) REFERENCES `Account` (`accountNumber`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (1, 1, 1, 2222517, 'a', 'Eos quasi non nulla quia. Recusandae tenetur aut voluptatem aliquid dolorem voluptates recusandae ex. In eligendi dignissimos inventore error et.', '1991-06-10');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (2, 2, 2, 10, 'c', 'Quod aut ea dolorem et consectetur maiores quod. Rem nihil error voluptas provident vero minima et.', '2001-04-10');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (3, 3, 3, 559312, 'b', 'Eos laboriosam accusantium dignissimos in fugiat cumque. Soluta voluptas et in consequatur totam. Aperiam perferendis dolor voluptatem numquam voluptates reprehenderit.', '1991-09-27');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (4, 4, 4, 1416710, 'b', 'Qui alias id numquam dignissimos et a. Mollitia inventore enim est temporibus repellendus.', '2018-09-20');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (5, 5, 5, 6054999, 'c', 'Sunt aut et perspiciatis alias quia vero quo. Minus aut accusantium repellendus nulla. Pariatur libero at recusandae aut distinctio ut. Voluptatem qui soluta qui placeat.', '1989-11-23');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (6, 6, 6, 56, 'c', 'Placeat accusamus totam et ut inventore fugiat velit. Et omnis dolores nesciunt numquam id. Magni quibusdam illo sint eum quas dolorum voluptates.', '2019-10-03');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (7, 7, 7, 1779, 'b', 'Consequatur voluptatem dicta vel rerum. Quas et consequatur qui. Fugit iusto debitis voluptas quisquam ullam et vitae molestiae.', '2008-09-25');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (8, 8, 8, 299055565, 'b', 'Vel rerum velit cupiditate ab. Eos iure suscipit voluptatem placeat. Odit sint incidunt ratione voluptates. Rem rem omnis et est laudantium quam.', '2010-06-04');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (9, 9, 9, 791540, 'c', 'Possimus veritatis quos fuga velit dolorum. Dolorem impedit quis doloremque quas qui natus. Sint amet voluptatem quaerat praesentium dicta sit eius accusantium.', '1987-07-23');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (10, 10, 10, 0, 'b', 'Aut quaerat numquam harum excepturi consequuntur id. Quasi nisi nesciunt et quidem deleniti voluptatem officiis. Iure minus et totam necessitatibus ad dignissimos odit occaecati.', '1988-06-13');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (11, 11, 11, 0, 'a', 'Nostrum iure odio sapiente tempore. Et maxime necessitatibus in officia. Qui eius eum rerum et ea. Sapiente nam quod aut autem molestiae.', '2002-01-10');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (12, 12, 12, 44273773, 'b', 'Nostrum velit ad nostrum quia at non at excepturi. Veniam aut sit voluptatibus qui tempore et harum. Temporibus voluptatem vel ut voluptas et rerum voluptas qui.', '2007-03-05');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (13, 13, 13, 2, 'c', 'Quae ad et rerum ut molestiae velit. Repudiandae harum voluptatem officia culpa illo. Et voluptate error sit placeat voluptas eaque qui.', '1978-07-26');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (14, 14, 14, 4815435, 'b', 'Dolor maxime aliquid quo. Voluptas nulla unde sunt ratione est modi. Soluta corrupti quas iusto est.', '2011-07-24');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (15, 15, 15, 21572262, 'b', 'Blanditiis cum at consequuntur harum repudiandae hic quasi. Eos illo at et. Laborum numquam rerum ut culpa possimus.', '1988-08-26');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (16, 16, 16, 169, 'c', 'Dicta ut deleniti molestiae perferendis dolores. Expedita asperiores quia odio et sed. Nesciunt laboriosam qui ad sunt voluptatem omnis ratione. Aut qui repellat et.', '1996-10-09');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (17, 17, 17, 1, 'a', 'Praesentium aut explicabo veniam quo. Nostrum veniam sed ex animi ut et nisi. Voluptas est consequatur ipsam ex id adipisci. Distinctio quis iusto architecto libero ea.', '1997-10-11');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (18, 18, 18, 1367, 'a', 'Quia veritatis a est ipsam. Qui rerum amet libero quis illo dolor odit aut. Soluta fuga quia facere sunt pariatur. Ex laboriosam dolor dolores iure id pariatur tempora.', '2017-12-01');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (19, 19, 19, 14541, 'c', 'Deleniti ullam quibusdam ut nam eos ut. Reiciendis autem exercitationem aspernatur quis sed omnis assumenda. Non nemo voluptatem voluptates tenetur. Excepturi quidem qui illum qui rerum.', '1976-05-13');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (20, 20, 20, 0, 'a', 'Quia mollitia ex non est. Commodi voluptas est in rem numquam quaerat. Rerum neque consequatur voluptas magnam.', '1996-11-24');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (21, 1, 2, 2, 'a', "school fee", '1996-11-24');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (22, 1, 1, 2, 'a', "school fee", '1996-11-24');

#
# TABLE STRUCTURE FOR: History
#

DROP TABLE IF EXISTS `History`;

CREATE TABLE `History` (
  `transactionID` INT(11) NOT NULL AUTO_INCREMENT,
  `receiverAccountNumber` INT(11) DEFAULT NULL,
  `senderAccountNumber` INT(11) DEFAULT NULL,
  `transferAmount` INT(11) DEFAULT NULL,
  `transferType` VARCHAR(5) DEFAULT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`transactionID`),
  KEY `receiverAccountNumber` (`receiverAccountNumber`),
  KEY `senderAccountNumber` (`senderAccountNumber`),
  CONSTRAINT `Transaction_ibfk_1` FOREIGN KEY (`receiverAccountNumber`) REFERENCES `Account` (`accountNumber`),
  CONSTRAINT `Transaction_ibfk_2` FOREIGN KEY (`senderAccountNumber`) REFERENCES `Account` (`accountNumber`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `History` (dateCreated) VALUES (1, "John", "L", '1996-11-24');


#
# TABLE STRUCTURE FOR: Admin
#

DROP TABLE IF EXISTS `Admin`;

CREATE TABLE `Admin` (
  `adminID` INT(11) NOT NULL AUTO_INCREMENT,
  `firstName` VARCHAR(50) DEFAULT NULL,
  `lastName` VARCHAR(50) DEFAULT NULL,
  `username` VARCHAR(50) DEFAULT NULL,
  `password` VARCHAR(6) DEFAULT NULL,
  `phone` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`adminID`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Admin` VALUES (1, "John", "Lenon", "lemonboy", "3456", "12345678", "jlenon@example.com", '1996-11-24');


DROP TABLE IF EXISTS `User`;

CREATE TABLE `User` (
  `userID` INT(11) NOT NULL AUTO_INCREMENT,
  `firstName` VARCHAR(50) DEFAULT NULL,
  `lastName` VARCHAR(50) DEFAULT NULL,
  `username` VARCHAR(50) DEFAULT NULL,
  `password` VARCHAR(6) DEFAULT NULL,
  `phone` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `isAdmin` BOOLEAN,
  `dateCreated` DATE DEFAULT NULL,
  PRIMARY KEY (`UserID`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `User` VALUES (1, "John", "Lenon", "lemonboy", "3456", "12345678", "jlenon@example.com", '', true, '1996-11-24');
