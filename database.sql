-- Modern List API — Database Schema
-- MySQL / MariaDB

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `modern_to_do_list`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `modern_to_do_list`;

-- --------------------------------------------------------
-- users
-- --------------------------------------------------------

CREATE TABLE `users` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(255) NOT NULL,
    `email`      VARCHAR(255) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `avatar`     VARCHAR(255)          DEFAULT NULL,
    `theme`      CHAR(1)      NOT NULL DEFAULT 'L',  -- L = Light, D = Dark
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- lists
-- --------------------------------------------------------

CREATE TABLE `lists` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `fk_user_id` INT(11)      NOT NULL,
    `name`       VARCHAR(255) NOT NULL,
    `color`      VARCHAR(50)  NOT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    PRIMARY KEY (`id`),
    KEY `listasUsuario` (`fk_user_id`),
    CONSTRAINT `listasUsuario`
        FOREIGN KEY (`fk_user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- tags
-- --------------------------------------------------------

CREATE TABLE `tags` (
    `id`         INT(11)     NOT NULL AUTO_INCREMENT,
    `fk_user_id` INT(11)     NOT NULL,
    `name`       VARCHAR(50) NOT NULL,
    `color`      VARCHAR(50) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `tagsUsuario` (`fk_user_id`),
    CONSTRAINT `tagsUsuario`
        FOREIGN KEY (`fk_user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- tasks
-- --------------------------------------------------------

CREATE TABLE `tasks` (
    `id`           INT(11)      NOT NULL AUTO_INCREMENT,
    `fk_user_id`   INT(11)      NOT NULL,
    `fk_list_id`   INT(11)      NOT NULL,
    `title`        VARCHAR(100) NOT NULL,
    `description`  TEXT                  DEFAULT NULL,
    `favorite`     CHAR(1)      NOT NULL DEFAULT 'F',  -- F = False, V = True
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    `due_datetime` DATETIME              DEFAULT NULL,
    `completed_at` DATETIME              DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `tasksUsuario` (`fk_user_id`),
    KEY `taskLista`    (`fk_list_id`),
    CONSTRAINT `tasksUsuario`
        FOREIGN KEY (`fk_user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `taskLista`
        FOREIGN KEY (`fk_list_id`) REFERENCES `lists` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- task_tags  (pivot)
-- --------------------------------------------------------

CREATE TABLE `task_tags` (
    `task_id` INT(11) NOT NULL,
    `tag_id`  INT(11) NOT NULL,
    KEY `tasksTag` (`task_id`),
    KEY `tagTasks` (`tag_id`),
    CONSTRAINT `tasksTag`
        FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `tagTasks`
        FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
