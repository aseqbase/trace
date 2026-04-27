-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: %%DATABASE%%:3306
-- Generation Time: Jan 07, 2025 at 03:39 PM
-- Server version: 10.5.27-MariaDB
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `%%DATABASE%%` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `%%DATABASE%%`;

--
-- Table structure for table `%%PREFIX%%Trace`
--

CREATE TABLE IF NOT EXISTS `%%PREFIX%%Trace` (
    `Id` int(11) NOT NULL AUTO_INCREMENT,
    `UserId` int(11) DEFAULT NULL COMMENT 'Visitor user`s id',
    `UserGroupId` int(11) DEFAULT NULL COMMENT 'Visitor user`s Group Id',
    `ClientIp` TEXT DEFAULT NULL COMMENT 'Visitor user`s Ip or Pattern',
    `ClientCode` TEXT DEFAULT NULL COMMENT 'Visitor user`s Code or Pattern',
    `Pattern` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'The path pattern',
    `Method` TINYTEXT DEFAULT NULL,
    `Access` int(11) NOT NULL DEFAULT 0,
    `Status` TINYTEXT DEFAULT NULL,
    `Task` TINYTEXT DEFAULT NULL COMMENT 'What is this tracer tasks',
    `Track` TINYINT(1) DEFAULT 1 COMMENT 'To record all traced items',
    `Numbers` int(11) NOT NULL DEFAULT 0 COMMENT 'Numbers of visit',
    `CreateTime` datetime NOT NULL DEFAULT current_timestamp(),
    `UpdateTime` datetime NOT NULL DEFAULT current_timestamp(),
    `MetaData` longtext DEFAULT NULL,
    PRIMARY KEY (`Id`)
) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `%%PREFIX%%Trace_Track`
--

CREATE TABLE IF NOT EXISTS `%%PREFIX%%Trace_Track` (
    `Id` int(11) NOT NULL AUTO_INCREMENT,
    `TraceId` int(11) DEFAULT NULL,
    `UserId` int(11) DEFAULT NULL COMMENT 'Visitor user`s Id',
    `ClientIp` TINYTEXT DEFAULT NULL COMMENT 'Visitor user`s Ip',
    `ClientCode` TINYTEXT DEFAULT NULL COMMENT 'Visitor user`s Code',
    `Path` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
    `Method` TINYTEXT DEFAULT NULL,
    `Request` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
    `Task` TINYTEXT DEFAULT NULL COMMENT 'What task was occured',
    `CreateTime` datetime NOT NULL DEFAULT current_timestamp(),
    `MetaData` longtext DEFAULT NULL,
    PRIMARY KEY (`Id`)
) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_bin;

-- --------------------------------------------------------

COMMIT;