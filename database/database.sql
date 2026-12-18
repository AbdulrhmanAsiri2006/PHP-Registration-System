CREATE DATABASE register_app_database
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE register_app_database;

CREATE TABLE `usersdata` (
    `ID` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(22) NOT NULL,
    `email` varchar(255) NOT NULL,
    `birth_date` date NOT NULL,
    `password` varchar(255) NOT NULL,
    `terms_conditions` tinyint(1) NOT NULL,
    `terms_accepted_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `terms_version` varchar(20) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),

    PRIMARY KEY (`ID`),
    UNIQUE KEY `unique_username` (`username`),
    UNIQUE KEY `unique_email` (`email`)
    
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;