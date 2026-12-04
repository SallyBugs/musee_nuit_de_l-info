-- =========================================================
-- Musée des inventions 2006 - 2046 (Nuit de l'info)
-- Script de création de la base de données
-- A exécuter dans phpMyAdmin (onglet SQL) ou :
--   mariadb -u root -p < sql/fichier1.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS `rke_musee_nuit_de_info`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rke_musee_nuit_de_info`;

DROP TABLE IF EXISTS `realiser`;
DROP TABLE IF EXISTS `faits`;
DROP TABLE IF EXISTS `auteur`;
DROP TABLE IF EXISTS `theme`;
DROP TABLE IF EXISTS `message_contact`;
DROP TABLE IF EXISTS `utilisateur`;

-- ---------------------------------------------------------
-- Tables
-- ---------------------------------------------------------

CREATE TABLE `utilisateur` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mdp` varchar(255) NOT NULL,          -- hachage password_hash()
  `est_admin` boolean NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `uk_utilisateur_email` (`email`)
) ENGINE = InnoDB;

CREATE TABLE `theme` (
  `id_theme` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`id_theme`)
) ENGINE = InnoDB;

CREATE TABLE `auteur` (
  `id_auteur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL DEFAULT '',
  `biographie` text NOT NULL,
  PRIMARY KEY (`id_auteur`)
) ENGINE = InnoDB;

CREATE TABLE `faits` (
  `id_faits` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(100) NOT NULL,
  `description_faits` text NOT NULL,
  `annee_faits` smallint NOT NULL,      -- année entre 2006 et 2046
  `image` varchar(255) DEFAULT NULL,    -- chemin relatif à public/
  `est_ephemere` boolean NOT NULL DEFAULT 0,
  `est_valide` boolean NOT NULL DEFAULT 0,
  `ref_utilisateur` int NOT NULL,
  `ref_theme` int NOT NULL,
  PRIMARY KEY (`id_faits`)
) ENGINE = InnoDB;

CREATE TABLE `realiser` (
  `ref_auteur` int NOT NULL,
  `ref_faits` int NOT NULL,
  PRIMARY KEY (`ref_auteur`, `ref_faits`)
) ENGINE = InnoDB;

CREATE TABLE `message_contact` (
  `id_message` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sujet` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_message`)
) ENGINE = InnoDB;

-- ---------------------------------------------------------
-- Clés étrangères
-- ---------------------------------------------------------

ALTER TABLE `faits`
  ADD CONSTRAINT `fk_faits_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `fk_faits_theme` FOREIGN KEY (`ref_theme`) REFERENCES `theme` (`id_theme`);

ALTER TABLE `realiser`
  ADD CONSTRAINT `fk_realiser_auteur` FOREIGN KEY (`ref_auteur`) REFERENCES `auteur` (`id_auteur`),
  ADD CONSTRAINT `fk_realiser_faits` FOREIGN KEY (`ref_faits`) REFERENCES `faits` (`id_faits`) ON DELETE CASCADE;

-- ---------------------------------------------------------
-- Données de départ
-- ---------------------------------------------------------

-- Compte administrateur : admin@musee.fr / admin1234 (à changer !)
INSERT INTO `utilisateur` (`nom`, `prenom`, `email`, `mdp`, `est_admin`) VALUES
('Admin', 'Musée', 'admin@musee.fr', '$2y$12$quyyDv4sv3ny.ugwac0BVeEm6PgDm5RXPMvqXaxFhUYYPjSRU9bXe', 1);

INSERT INTO `theme` (`id_theme`, `nom`, `description`) VALUES
(1, 'Santé', 'Médecine, biotechnologies et bien-être.'),
(2, 'Espace', 'Exploration spatiale et astronomie.'),
(3, 'Environnement', 'Climat, océans, énergie et biodiversité.'),
(4, 'Numérique / IA', 'Informatique, réseaux et intelligence artificielle.'),
(5, 'Autre', 'Les inventions qui ne rentrent dans aucune salle.');

INSERT INTO `auteur` (`id_auteur`, `nom`, `prenom`, `biographie`) VALUES
(1, 'Apple', '', 'Entreprise américaine d''électronique grand public.'),
(2, 'SpaceX', '', 'Entreprise américaine de transport spatial.'),
(3, 'Charpentier', 'Emmanuelle', 'Microbiologiste française, prix Nobel de chimie 2020.'),
(4, 'Doudna', 'Jennifer', 'Biochimiste américaine, prix Nobel de chimie 2020.'),
(5, 'OpenAI', '', 'Laboratoire américain de recherche en intelligence artificielle.');

INSERT INTO `faits` (`id_faits`, `titre`, `description_faits`, `annee_faits`, `image`, `est_ephemere`, `est_valide`, `ref_utilisateur`, `ref_theme`) VALUES
(1, 'Le smartphone tactile', 'Le premier iPhone popularise l''écran tactile multipoint et change notre rapport au numérique.', 2007, 'images/muse_test.png', 0, 1, 1, 4),
(2, 'CRISPR-Cas9', 'Des « ciseaux génétiques » permettent de modifier l''ADN de façon précise.', 2012, 'images/muse_test2.jpeg', 0, 1, 1, 1),
(3, 'La fusée réutilisable', 'Le premier étage d''une fusée Falcon 9 revient se poser après un lancement orbital.', 2015, 'images/muse_test3.jpeg', 0, 1, 1, 2),
(4, 'Les IA conversationnelles', 'Les grands modèles de langage deviennent accessibles au grand public.', 2022, 'images/muse_test4.jpeg', 0, 1, 1, 4),
(5, 'Le nettoyage des océans', 'Des barrières flottantes collectent les déchets plastiques des grands gyres océaniques.', 2030, 'images/muse_test5.jpeg', 1, 1, 1, 3);

INSERT INTO `realiser` (`ref_auteur`, `ref_faits`) VALUES
(1, 1), (3, 2), (4, 2), (2, 3), (5, 4);
