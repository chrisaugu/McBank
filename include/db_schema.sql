-- 
CREATE SCHEMA `mcbank`;

CREATE DATABASE `mcbank`;

USE `mcbank`;

-- 
CREATE TABLE Bank (
  `bankID` INT NOT NULL AUTO_INCREMENT,
  `bankName` VARCHAR(100),
  `bankAddress` VARCHAR(100),
  `dateCreated` DATE,
  PRIMARY KEY (`bankID`)
);

-- 
CREATE TABLE Branch (
  `branchID` INT NOT NULL AUTO_INCREMENT,
  `branchName` VARCHAR(100),
  `branchBankID` INT,
  `branchAddress` VARCHAR(100),
  `dateCreated` DATE,
  PRIMARY KEY (`branchID`),
  FOREIGN KEY (`branchBankID`) REFERENCES Bank(bankID)
);

-- Account tables depends on customer table 
CREATE TABLE Account (
  `accountNumber` INT NOT NULL AUTO_INCREMENT,
  `accountName` VARCHAR(50),
  `accountBalance` INT,
  `accountType` VARCHAR(1),
  `branchID` INT,
  `dateCreated` DATE,
  PRIMARY KEY (`accountNumber`),
  FOREIGN KEY (`branchID`) REFERENCES Branch(branchID)
);

-- 
CREATE TABLE Customer (
  `accountNumber` INT,
  `firstName` VARCHAR(255),
  `lastName` VARCHAR(255),
  `username` VARCHAR(10),
  `password` VARCHAR(8),
  `phone` VARCHAR(15),
  `email` VARCHAR(50),
  `dateCreated` DATE,
  PRIMARY KEY (`accountNumber`),
  FOREIGN KEY (`accountNumber`) REFERENCES Account(accountNumber)
);

-- 
CREATE TABLE Transaction (
  `transactionID` INT NOT NULL AUTO_INCREMENT,
  `receiverAccountNumber` INT,
  `senderAccountNumber` INT,
  `transferAmount` INT,
  `transferType` VARCHAR(5),
  `description` VARCHAR(255),
  `dateCreated` DATE,
  PRIMARY KEY (`transactionID`),
  FOREIGN KEY (`receiverAccountNumber`) REFERENCES Account(accountNumber),
  FOREIGN KEY (`senderAccountNumber`) REFERENCES Account(accountNumber)
);

-- 
CREATE TABLE History (
  ``
);