#
# TABLE STRUCTURE FOR: Account
#

DROP TABLE IF EXISTS `Account`;

CREATE TABLE `Account` (
  `accountNumber` int(11) NOT NULL AUTO_INCREMENT,
  `accountName` varchar(50) DEFAULT NULL,
  `accountBalance` int(11) DEFAULT NULL,
  `accountType` varchar(1) DEFAULT NULL,
  `branchID` int(11) DEFAULT NULL,
  `dateCreated` date DEFAULT NULL,
  PRIMARY KEY (`accountNumber`),
  KEY `branchID` (`branchID`),
  CONSTRAINT `Account_ibfk_1` FOREIGN KEY (`branchID`) REFERENCES `Branch` (`branchID`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (1, 'Miss Jaqueline Crist', 392844706, 'a', 1, '2004-02-17');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (2, 'Skylar Schiller', 0, 'a', 2, '1990-06-24');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (3, 'Joel Deckow I', 6107, ' ', 3, '2014-09-03');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (4, 'Adelia Treutel', 0, 'a', 4, '1983-10-17');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (5, 'Prof. Newell O\'Reilly', 14564, 'a', 5, '2003-01-13');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (6, 'Arlo Mayert', 870878, ' ', 6, '2015-11-13');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (7, 'Miss Shany Larson Sr.', 0, ' ', 7, '2011-12-02');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (8, 'London Ward', 355, ' ', 8, '1986-04-12');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (9, 'Millie Borer', 203416, ' ', 9, '1977-01-28');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (10, 'Hans Predovic', 290, ' ', 10, '1988-02-15');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (11, 'Virginie Jast', 0, ' ', 11, '1996-10-05');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (12, 'Prof. Enid Windler DDS', 15415733, ' ', 12, '2020-08-21');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (13, 'Darien Goldner', 0, ' ', 13, '1970-10-15');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (14, 'Angelita Schuster', 336389, ' ', 14, '2018-08-14');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (15, 'Prof. Anderson Goyette', 107310, ' ', 15, '2019-05-26');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (16, 'Clifton Gerhold', 36728198, ' ', 16, '1991-08-16');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (17, 'Mrs. Kiana Heathcote DDS', 1, 'a', 17, '1982-10-18');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (18, 'Kristin Gottlieb', 28767, 'a', 18, '2007-06-10');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (19, 'Akeem Eichmann', 2163, ' ', 19, '1981-10-16');
INSERT INTO `Account` (`accountNumber`, `accountName`, `accountBalance`, `accountType`, `branchID`, `dateCreated`) VALUES (20, 'Mr. Bertrand Thiel', 592392, 'a', 20, '1999-04-04');

#
# TABLE STRUCTURE FOR: Customer
#

DROP TABLE IF EXISTS `Customer`;

CREATE TABLE `Customer` (
  `accountNumber` int(11) NOT NULL,
  `firstName` varchar(255) DEFAULT NULL,
  `lastName` varchar(255) DEFAULT NULL,
  `username` varchar(10) DEFAULT NULL,
  `password` varchar(8) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `dateCreated` date DEFAULT NULL,
  PRIMARY KEY (`accountNumber`),
  CONSTRAINT `Customer_ibfk_1` FOREIGN KEY (`accountNumber`) REFERENCES `Account` (`accountNumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (1, 'Nathen', 'Nikolaus', 'aterry', 'f01c0c6f', '04985113939', 'baumbach.julie@example.org', '2005-09-23');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (2, 'Nichole', 'Reinger', 'hills.hele', 'e6f65232', '+02(7)462985828', 'omurphy@example.com', '1972-12-04');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (3, 'Claudie', 'Turner', 'erdman.ale', '910a8b96', '(544)815-2877x9', 'steuber.nelda@example.net', '2000-02-16');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (4, 'Estrella', 'Witting', 'mitchell.r', 'a1ea72eb', '763.260.5996x00', 'antonetta.bode@example.net', '1978-04-17');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (5, 'Trycia', 'Crooks', 'marvin.con', '25d7c243', '(059)066-9293x0', 'kiehn.terry@example.com', '1971-09-06');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (6, 'Darron', 'Legros', 'bpfannerst', 'bb80d463', '(576)223-3132x6', 'ktorphy@example.com', '1988-03-02');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (7, 'Cheyanne', 'Runte', 'logan82', 'def2690a', '(181)728-6532x2', 'hugh.mann@example.org', '2020-01-13');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (8, 'Ignatius', 'Crist', 'annamae91', 'e5a90fc7', '1-353-258-6002x', 'dessie81@example.net', '1973-09-21');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (9, 'Fatima', 'Sipes', 'lboyle', 'bda6d1e8', '07612144882', 'ramona58@example.net', '2003-01-09');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (10, 'Al', 'Roob', 'cwyman', '98ead2f8', '1-673-185-9184', 'ike18@example.com', '2008-10-24');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (11, 'Penelope', 'Beier', 'tgulgowski', '89f805dc', '(867)774-5034x2', 'arlene.altenwerth@example.net', '1974-02-16');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (12, 'Randal', 'Crooks', 'hmonahan', '81e9c910', '515-747-9249', 'asmitham@example.org', '2008-07-25');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (13, 'Odessa', 'Fahey', 'amie06', '9844fd2f', '+89(9)025623176', 'breitenberg.vilma@example.net', '1999-02-05');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (14, 'Rubie', 'Thiel', 'qquitzon', '18533ae7', '1-334-509-5617x', 'leone49@example.net', '2015-05-19');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (15, 'Sunny', 'Schamberger', 'tarmstrong', '173ce6c9', '945-476-3093', 'darrel48@example.org', '1977-10-12');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (16, 'Virginia', 'Volkman', 'vhoppe', '5f003a3d', '945.531.0795x99', 'rwilderman@example.net', '2014-05-24');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (17, 'Laney', 'Becker', 'gloria56', '07394af8', '1-823-575-8745x', 'imcglynn@example.net', '2016-12-25');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (18, 'Vern', 'Lesch', 'mcclure.wa', '442cd653', '1-638-608-0101x', 'qkilback@example.org', '1984-06-24');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (19, 'Rupert', 'Luettgen', 'lwolff', '14bfedfb', '1-388-450-2306x', 'bfeest@example.com', '1995-12-05');
INSERT INTO `Customer` (`accountNumber`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `dateCreated`) VALUES (20, 'Shanon', 'Hegmann', 'bpfannerst', 'cbb78650', '(045)298-1653x0', 'uorn@example.net', '1974-01-13');


#
# TABLE STRUCTURE FOR: Transaction
#

DROP TABLE IF EXISTS `Transaction`;

CREATE TABLE `Transaction` (
  `transactionID` int(11) NOT NULL AUTO_INCREMENT,
  `receiverAccountNumber` int(11) DEFAULT NULL,
  `senderAccountNumber` int(11) DEFAULT NULL,
  `transferAmount` int(11) DEFAULT NULL,
  `transferType` varchar(5) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `dateCreated` date DEFAULT NULL,
  PRIMARY KEY (`transactionID`),
  KEY `receiverAccountNumber` (`receiverAccountNumber`),
  KEY `senderAccountNumber` (`senderAccountNumber`),
  CONSTRAINT `Transaction_ibfk_1` FOREIGN KEY (`receiverAccountNumber`) REFERENCES `Account` (`accountNumber`),
  CONSTRAINT `Transaction_ibfk_2` FOREIGN KEY (`senderAccountNumber`) REFERENCES `Account` (`accountNumber`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (1, 1, 1, 0, '\"tran', 'Veritatis perferendis atque totam harum facilis velit. Reprehenderit consequatur illum enim deserunt sed.', '1979-12-15');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (2, 2, 2, 0, '\"tran', 'Asperiores aut veritatis amet veniam sed. Quis ut voluptate beatae facilis omnis sit id. Incidunt itaque veniam enim ut dolorum eos.', '1999-07-27');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (3, 3, 3, 0, 'array', 'Eligendi ea debitis ratione eum. In et culpa sed sint sapiente possimus. Rerum dolorem velit quo labore quaerat autem et corrupti.', '1987-09-10');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (4, 4, 4, 0, '\"tran', 'Reprehenderit nam maxime corrupti soluta et quas excepturi. Iste maiores rerum nesciunt deserunt et similique explicabo molestiae. Iusto incidunt quisquam aspernatur voluptatem ut assumenda.', '1975-06-18');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (5, 5, 5, 0, '\"tran', 'Optio tenetur velit omnis est. Atque cumque atque quisquam dolores. Distinctio quidem et voluptatem et error est omnis aut.', '2011-09-22');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (6, 6, 6, 0, '\"tran', 'Aut cupiditate possimus harum exercitationem. Accusantium delectus aliquid repudiandae. Est distinctio reiciendis sed sint eos velit quia.', '1983-02-02');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (7, 7, 7, 0, 'array', 'Autem voluptatem illum praesentium explicabo ipsam. Perferendis ad quo dolor commodi. Molestiae nesciunt voluptas consequuntur quidem ad ea.', '1970-12-17');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (8, 8, 8, 0, 'array', 'Voluptas hic qui ipsa numquam cum numquam. Pariatur dolorum facilis hic dolorum. Quae odit tenetur asperiores et ipsam omnis dicta.', '1972-06-20');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (9, 9, 9, 0, '\"tran', 'Aspernatur nihil dolorum illo ipsa. Doloremque neque aut repellendus minus quae. Rerum atque quas veritatis id. Deserunt aspernatur iusto eius quia aliquid ab et.', '2009-04-05');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (10, 10, 10, 0, '\"tran', 'Sed a ab est harum accusamus tempore. Consequuntur error veritatis inventore sed est consequatur.', '1970-06-17');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (11, 11, 11, 0, '\"tran', 'Nam quidem rem non aut et. Odit et facilis quisquam et possimus non animi porro. Rerum architecto ea doloremque. Hic quis quas quis ducimus saepe.', '1992-02-27');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (12, 12, 12, 0, '\"tran', 'Dignissimos animi ea sint ad soluta nam ullam consequatur. Et sit nam aperiam quia saepe et odio quam.', '2008-05-17');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (13, 13, 13, 0, 'array', 'Omnis dolores alias et qui veniam et rerum. Debitis quia architecto sit asperiores perspiciatis nostrum omnis. Non consectetur natus omnis voluptate quia. Aut eum veritatis et sed minima ut impedit.', '2019-03-07');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (14, 14, 14, 0, 'array', 'Et beatae et porro id suscipit assumenda aliquid amet. Laudantium eos mollitia quae earum pariatur libero consequatur inventore. Ea ab aliquam error dolor facilis distinctio rerum. Vitae recusandae quo culpa suscipit.', '1979-07-05');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (15, 15, 15, 0, '\"tran', 'Tenetur tempore eum corporis molestiae. Tenetur alias nulla a ipsam blanditiis. Dolores omnis quo numquam ducimus aliquid.', '2005-06-21');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (16, 16, 16, 0, 'array', 'Omnis laudantium deserunt et odit. Dolorem ut eius est expedita ut veritatis quidem fugit. Dicta est id sit distinctio.', '1983-02-01');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (17, 17, 17, 0, 'array', 'Mollitia rerum officia quas nemo quia. Porro reprehenderit voluptatem possimus mollitia. Est veritatis voluptas minus qui voluptatem praesentium.', '2004-04-05');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (18, 18, 18, 0, '\"tran', 'Impedit ratione et ipsa quo mollitia sint sed quia. Sed cum consequatur in rerum ut voluptatem dolorem accusamus. Pariatur ut sunt eveniet atque molestias minima. Itaque odit provident porro veritatis delectus.', '1971-07-21');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (19, 19, 19, 0, '\"tran', 'Placeat sunt dolore qui reiciendis. Dicta minus odio sunt atque et odit aut totam. Recusandae sed illum qui aut.', '2019-07-05');
INSERT INTO `Transaction` (`transactionID`, `receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (20, 20, 20, 0, 'array', 'Omnis rem dolorem exercitationem quis nemo possimus delectus. Officiis maiores ea quia est unde ipsa non dolor. Dicta voluptatem aut officiis et natus eos quaerat.', '1984-08-04');

