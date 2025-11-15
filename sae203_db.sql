-- Supprimer les tables si elles existent
DROP TABLE IF EXISTS `sae_203_billet`;
DROP TABLE IF EXISTS `sae_203_evenement`;
DROP TABLE IF EXISTS `sae_203_utilisateur`;

-- Table des utilisateurs
CREATE TABLE `sae_203_utilisateur` (
  `id_utilisateur`      INT AUTO_INCREMENT PRIMARY KEY,
  `nom_utilisateur`     VARCHAR(255) NOT NULL,
  `prenom_utilisateur`  VARCHAR(255) NOT NULL,
  `mail_utilisateur`    VARCHAR(255) NOT NULL UNIQUE,
  `login_utilisateur` VARCHAR(50)  NOT NULL UNIQUE,
  `password`      VARCHAR(255) NOT NULL UNIQUE,
  `email_token`      INT (11) NOT NULL UNIQUE,
  `permissionadmin` VARCHAR(50) NOT NULL,
  `role` VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des événements
CREATE TABLE `sae_203_evenement` (
  `id_evenement`    INT AUTO_INCREMENT PRIMARY KEY,
  `nom_evenement`   VARCHAR(255) NOT NULL,
  `lieu`            VARCHAR(255) NOT NULL,
  `date`            DATE         NOT NULL,
  `heure`           VARCHAR(255) NOT NULL,
  `nb_place`        INT          NOT NULL,
  `places_total`    INT          NOT NULL,
  `places_reservees`INT          NOT NULL DEFAULT 0
  `type_event`   VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des billets (réservations)
CREATE TABLE `sae_203_billet` (
  `id_billet`        INT AUTO_INCREMENT PRIMARY KEY,
  `utilisateur_id`   INT NOT NULL,
  `evenement_id`     INT NOT NULL,
  `date_reservation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`utilisateur_id`) REFERENCES `sae_203_utilisateur`(`id_utilisateur`) ON DELETE CASCADE, -- si un user est supprimé alors tout ces données seront suprrimé y compris les billets et les evenements
  FOREIGN KEY (`evenement_id`)   REFERENCES `sae_203_evenement`(`id_evenement`)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
