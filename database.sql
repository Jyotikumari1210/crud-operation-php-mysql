#Database Details
**Database Name: crudoperation
**Table Name:crud


CREATE DATABASE `crudoperation`;

USE `crudoperation`;

CREATE TABLE `crud` (
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) 
