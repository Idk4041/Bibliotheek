CREATE SCHEMA IF NOT EXISTS `bibliotheek` DEFAULT CHARACTER SET utf8mb4;
USE `bibliotheek`;

CREATE TABLE IF NOT EXISTS `klant` (
  `klant_id` INT NOT NULL AUTO_INCREMENT,
  `Gebruikersnaam` VARCHAR(45) NOT NULL UNIQUE,
  `wachtwoord` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`klant_id`)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `boek` (
  `boek_id` INT NOT NULL AUTO_INCREMENT,
  `klant_id` INT NULL,
  `titel` VARCHAR(45) NOT NULL,
  `auteur` VARCHAR(45) NULL,
  `status` VARCHAR(45) NOT NULL DEFAULT 'beschikbaar',
  PRIMARY KEY (`boek_id`),
  INDEX `klant_id_idx` (`klant_id`),
  CONSTRAINT `fk_boek_klant`
    FOREIGN KEY (`klant_id`) REFERENCES `klant` (`klant_id`)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `student` (
  `studentnummer` INT NOT NULL,
  PRIMARY KEY (`studentnummer`)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `uitlening` (
  `uitlening_id` INT NOT NULL AUTO_INCREMENT,
  `studentnummer` INT NOT NULL,
  `boek_id` INT NOT NULL,
  `uitleendatum` DATE NOT NULL,
  `inleverdatum` DATE NULL,
  PRIMARY KEY (`uitlening_id`),
  INDEX `studentnummer_idx` (`studentnummer`),
  INDEX `boek_id_idx` (`boek_id`),
  CONSTRAINT `fk_uitlening_student`
    FOREIGN KEY (`studentnummer`) REFERENCES `student` (`studentnummer`),
  CONSTRAINT `fk_uitlening_boek`
    FOREIGN KEY (`boek_id`) REFERENCES `boek` (`boek_id`)
) ENGINE = InnoDB;
-- De gebruiker uit docker-compose.yml krijgt toegang tot deze database.
GRANT SELECT, INSERT, UPDATE, DELETE ON `bibliotheek`.* TO 'student'@'%';

-- Eerste login voor de klant: klant / welkom123 (wijzig dit voor oplevering).
INSERT IGNORE INTO `klant` (`Gebruikersnaam`, `wachtwoord`) VALUES ('klant', '$2y$10$AXYSb5Xk2axKqWhFPzWIP.OV/Axh0lRX8tFLRmTdsHeULz9Q1VQ3K');
