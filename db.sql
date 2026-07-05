-- 1. Create (or reuse) the jasmine_nursery database
CREATE DATABASE IF NOT EXISTS `jasmine_nursery`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `jasmine_nursery`;

-- 2. Equipment table (static list; no status column)
DROP TABLE IF EXISTS `equipment`;
CREATE TABLE `equipment` (
  `eq_id`   INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `code`    VARCHAR(10)    NOT NULL UNIQUE,         -- e.g. 'inc-01'
  `type`    ENUM('incubator','card','warmer') NOT NULL,
  PRIMARY KEY (`eq_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Pre-load your 19 devices
INSERT INTO `equipment` (`code`,`type`) VALUES
  ('inc-01','incubator'),('inc-02','incubator'),('inc-03','incubator'),('inc-04','incubator'),
  ('inc-05','incubator'),('inc-06','incubator'),('inc-07','incubator'),('inc-08','incubator'),
  ('inc-09','incubator'),('inc-10','incubator'),
  ('c-01','card'),('c-02','card'),('c-03','card'),('c-04','card'),
  ('c-05','card'),('c-06','card'),('c-07','card'),('c-08','card'),
  ('warmer-01','warmer');

-- 4. Patients table, with FK columns for each device
DROP TABLE IF EXISTS `patients`;
CREATE TABLE `patients` (
  `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `parent_name`      VARCHAR(255)    NOT NULL,
  `dob`              DATE            NOT NULL,
  `sex`              ENUM('M','F')   NOT NULL,
  `weight_kg`        DECIMAL(5,2)    NOT NULL,
  `dr_name`          VARCHAR(255)    NOT NULL,
  `ward_no`          VARCHAR(50)     NOT NULL,
  `additional_info`  TEXT            NULL,
  `admit_date`       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `discharge_date`   DATETIME        NULL,
  `incubator_id`     INT UNSIGNED    DEFAULT NULL,
  `card_id`          INT UNSIGNED    DEFAULT NULL,
  `warmer_id`        INT UNSIGNED    DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX (`incubator_id`),
  INDEX (`card_id`),
  INDEX (`warmer_id`),
  CONSTRAINT `fk_pat_incubator`
    FOREIGN KEY (`incubator_id`)
    REFERENCES `equipment`(`eq_id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL,
  CONSTRAINT `fk_pat_card`
    FOREIGN KEY (`card_id`)
    REFERENCES `equipment`(`eq_id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL,
  CONSTRAINT `fk_pat_warmer`
    FOREIGN KEY (`warmer_id`)
    REFERENCES `equipment`(`eq_id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


ALTER TABLE `patients`
  ADD `contact_number` VARCHAR(20) NOT NULL AFTER `ward_no`;
