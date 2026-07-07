-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 30 juin 2026 à 19:26
-- Version du serveur : 8.0.42
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gpo_bd`
--

-- --------------------------------------------------------

--
-- Structure de la table `gpotb001`
--

DROP TABLE IF EXISTS `gpotb001`;
CREATE TABLE IF NOT EXISTS `gpotb001` (
  `CodePays` varchar(20) NOT NULL,
  `Nom` varchar(150) NOT NULL,
  `CodeISO2` char(2) DEFAULT NULL,
  `CodeISO3` char(3) DEFAULT NULL,
  `Indicatif` varchar(10) DEFAULT NULL,
  `Monnaie` varchar(100) DEFAULT NULL,
  `Devise` varchar(10) DEFAULT NULL,
  `Drapeau` varchar(255) DEFAULT NULL,
  `Armoirie` varchar(255) DEFAULT NULL,
  `Continent` varchar(50) DEFAULT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodePays`),
  UNIQUE KEY `CodeISO2` (`CodeISO2`),
  UNIQUE KEY `CodeISO3` (`CodeISO3`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb002`
--

DROP TABLE IF EXISTS `gpotb002`;
CREATE TABLE IF NOT EXISTS `gpotb002` (
  `CodeRegion` varchar(20) NOT NULL,
  `CodePays` varchar(20) NOT NULL,
  `Nom` varchar(150) NOT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeRegion`),
  KEY `fk_GPOTB002_GPOTB001` (`CodePays`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb003`
--

DROP TABLE IF EXISTS `gpotb003`;
CREATE TABLE IF NOT EXISTS `gpotb003` (
  `CodeDepartement` varchar(20) NOT NULL,
  `CodeRegion` varchar(20) NOT NULL,
  `Nom` varchar(150) NOT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeDepartement`),
  KEY `fk_GPOTB003_GPOTB002` (`CodeRegion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb004`
--

DROP TABLE IF EXISTS `gpotb004`;
CREATE TABLE IF NOT EXISTS `gpotb004` (
  `CodeCommune` varchar(20) NOT NULL,
  `CodeDepartement` varchar(20) NOT NULL,
  `Nom` varchar(150) NOT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeCommune`),
  KEY `fk_GPOTB004_GPOTB003` (`CodeDepartement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb005`
--

DROP TABLE IF EXISTS `gpotb005`;
CREATE TABLE IF NOT EXISTS `gpotb005` (
  `CodeVille` varchar(20) NOT NULL,
  `CodeCommune` varchar(20) NOT NULL,
  `Nom` varchar(150) NOT NULL,
  `CodePostal` varchar(20) DEFAULT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeVille`),
  KEY `fk_GPOTB005_GPOTB004` (`CodeCommune`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb006`
--

DROP TABLE IF EXISTS `gpotb006`;
CREATE TABLE IF NOT EXISTS `gpotb006` (
  `CodeQuartier` varchar(20) NOT NULL,
  `CodeVille` varchar(20) NOT NULL,
  `Nom` varchar(150) NOT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeQuartier`),
  KEY `fk_GPOTB006_GPOTB005` (`CodeVille`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb007`
--

DROP TABLE IF EXISTS `gpotb007`;
CREATE TABLE IF NOT EXISTS `gpotb007` (
  `CodeAdresse` varchar(20) NOT NULL,
  `CodeQuartier` varchar(20) DEFAULT NULL,
  `Rue` varchar(150) DEFAULT NULL,
  `BoitePostale` varchar(100) DEFAULT NULL,
  `Longitude` decimal(10,7) DEFAULT NULL,
  `Latitude` decimal(10,7) DEFAULT NULL,
  PRIMARY KEY (`CodeAdresse`),
  KEY `fk_GPOTB007_GPOTB006` (`CodeQuartier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb008`
--

DROP TABLE IF EXISTS `gpotb008`;
CREATE TABLE IF NOT EXISTS `gpotb008` (
  `CodeDevise` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Symbole` varchar(10) DEFAULT NULL,
  `CodeISO` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`CodeDevise`),
  UNIQUE KEY `CodeISO` (`CodeISO`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb009`
--

DROP TABLE IF EXISTS `gpotb009`;
CREATE TABLE IF NOT EXISTS `gpotb009` (
  `CodeLangue` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `CodeISO` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`CodeLangue`),
  UNIQUE KEY `CodeISO` (`CodeISO`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb010`
--

DROP TABLE IF EXISTS `gpotb010`;
CREATE TABLE IF NOT EXISTS `gpotb010` (
  `CodeFuseau` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `UTC` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`CodeFuseau`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb011`
--

DROP TABLE IF EXISTS `gpotb011`;
CREATE TABLE IF NOT EXISTS `gpotb011` (
  `CodeTypeOrganisation` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeOrganisation`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb012`
--

DROP TABLE IF EXISTS `gpotb012`;
CREATE TABLE IF NOT EXISTS `gpotb012` (
  `CodeCategorieOrganisation` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeCategorieOrganisation`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb013`
--

DROP TABLE IF EXISTS `gpotb013`;
CREATE TABLE IF NOT EXISTS `gpotb013` (
  `CodeStatutOrganisation` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeStatutOrganisation`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb014`
--

DROP TABLE IF EXISTS `gpotb014`;
CREATE TABLE IF NOT EXISTS `gpotb014` (
  `CodeSecteurActivite` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeSecteurActivite`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb015`
--

DROP TABLE IF EXISTS `gpotb015`;
CREATE TABLE IF NOT EXISTS `gpotb015` (
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeOrganisation` varchar(20) NOT NULL,
  `CodeCategorieOrganisation` varchar(20) NOT NULL,
  `CodeStatutOrganisation` varchar(20) NOT NULL,
  `CodeSecteurActivite` varchar(20) DEFAULT NULL,
  `CodeAdresse` varchar(20) DEFAULT NULL,
  `Nom` varchar(200) NOT NULL,
  `Sigle` varchar(50) DEFAULT NULL,
  `NumeroRecepisse` varchar(100) DEFAULT NULL,
  `NumeroFiscal` varchar(100) DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `SiteWeb` varchar(255) DEFAULT NULL,
  `Logo` varchar(255) DEFAULT NULL,
  `DateCreation` date DEFAULT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeOrganisation`),
  KEY `fk_GPOTB015_GPOTB011` (`CodeTypeOrganisation`),
  KEY `fk_GPOTB015_GPOTB012` (`CodeCategorieOrganisation`),
  KEY `fk_GPOTB015_GPOTB013` (`CodeStatutOrganisation`),
  KEY `fk_GPOTB015_GPOTB014` (`CodeSecteurActivite`),
  KEY `fk_GPOTB015_GPOTB007` (`CodeAdresse`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb016`
--

DROP TABLE IF EXISTS `gpotb016`;
CREATE TABLE IF NOT EXISTS `gpotb016` (
  `CodeUtilisateur` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeProfil` varchar(20) DEFAULT NULL,
  `Nom` varchar(100) NOT NULL,
  `Prenoms` varchar(150) NOT NULL,
  `Sexe` enum('M','F') DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  `Email` varchar(150) NOT NULL,
  `Login` varchar(100) NOT NULL,
  `MotDePasse` varchar(255) NOT NULL,
  `Photo` varchar(255) DEFAULT NULL,
  `DerniereConnexion` datetime DEFAULT NULL,
  `Statut` enum('ACTIF','INACTIF','BLOQUE') DEFAULT 'ACTIF',
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeUtilisateur`),
  UNIQUE KEY `Email` (`Email`),
  UNIQUE KEY `Login` (`Login`),
  KEY `fk_GPOTB016_GPOTB015` (`CodeOrganisation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb017`
--

DROP TABLE IF EXISTS `gpotb017`;
CREATE TABLE IF NOT EXISTS `gpotb017` (
  `CodeGroupe` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeGroupe`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb018`
--

DROP TABLE IF EXISTS `gpotb018`;
CREATE TABLE IF NOT EXISTS `gpotb018` (
  `CodeUtilisateurGroupe` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `CodeGroupe` varchar(20) NOT NULL,
  `DateAffectation` date DEFAULT NULL,
  PRIMARY KEY (`CodeUtilisateurGroupe`),
  KEY `fk_GPOTB018_GPOTB016` (`CodeUtilisateur`),
  KEY `fk_GPOTB018_GPOTB017` (`CodeGroupe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb019`
--

DROP TABLE IF EXISTS `gpotb019`;
CREATE TABLE IF NOT EXISTS `gpotb019` (
  `CodeProfil` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeProfil`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb020`
--

DROP TABLE IF EXISTS `gpotb020`;
CREATE TABLE IF NOT EXISTS `gpotb020` (
  `CodeRole` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeRole`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb021`
--

DROP TABLE IF EXISTS `gpotb021`;
CREATE TABLE IF NOT EXISTS `gpotb021` (
  `CodePermission` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Description` text,
  `Module` varchar(100) DEFAULT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodePermission`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb022`
--

DROP TABLE IF EXISTS `gpotb022`;
CREATE TABLE IF NOT EXISTS `gpotb022` (
  `CodeMenu` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Icone` varchar(100) DEFAULT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `OrdreAffichage` int DEFAULT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeMenu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb023`
--

DROP TABLE IF EXISTS `gpotb023`;
CREATE TABLE IF NOT EXISTS `gpotb023` (
  `CodeSousMenu` varchar(20) NOT NULL,
  `CodeMenu` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `OrdreAffichage` int DEFAULT NULL,
  PRIMARY KEY (`CodeSousMenu`),
  KEY `fk_GPOTB023_GPOTB022` (`CodeMenu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb024`
--

DROP TABLE IF EXISTS `gpotb024`;
CREATE TABLE IF NOT EXISTS `gpotb024` (
  `CodeGroupeMenu` varchar(20) NOT NULL,
  `CodeGroupe` varchar(20) DEFAULT NULL,
  `CodeMenu` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`CodeGroupeMenu`),
  KEY `fk_GPOTB024_GPOTB017` (`CodeGroupe`),
  KEY `fk_GPOTB024_GPOTB022` (`CodeMenu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb025`
--

DROP TABLE IF EXISTS `gpotb025`;
CREATE TABLE IF NOT EXISTS `gpotb025` (
  `CodeGroupePermission` varchar(20) NOT NULL,
  `CodeGroupe` varchar(20) DEFAULT NULL,
  `CodePermission` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`CodeGroupePermission`),
  KEY `fk_GPOTB025_GPOTB017` (`CodeGroupe`),
  KEY `fk_GPOTB025_GPOTB021` (`CodePermission`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb026`
--

DROP TABLE IF EXISTS `gpotb026`;
CREATE TABLE IF NOT EXISTS `gpotb026` (
  `CodeSession` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) DEFAULT NULL,
  `AdresseIP` varchar(50) DEFAULT NULL,
  `Navigateur` varchar(255) DEFAULT NULL,
  `DateConnexion` datetime DEFAULT NULL,
  `DateDeconnexion` datetime DEFAULT NULL,
  `Statut` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`CodeSession`),
  KEY `fk_GPOTB026_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb027`
--

DROP TABLE IF EXISTS `gpotb027`;
CREATE TABLE IF NOT EXISTS `gpotb027` (
  `CodeHistoriqueConnexion` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) DEFAULT NULL,
  `DateConnexion` datetime DEFAULT NULL,
  `AdresseIP` varchar(50) DEFAULT NULL,
  `Navigateur` varchar(255) DEFAULT NULL,
  `Resultat` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`CodeHistoriqueConnexion`),
  KEY `fk_GPOTB027_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb028`
--

DROP TABLE IF EXISTS `gpotb028`;
CREATE TABLE IF NOT EXISTS `gpotb028` (
  `CodeJournalAudit` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) DEFAULT NULL,
  `Module` varchar(100) DEFAULT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `AdresseIP` varchar(50) DEFAULT NULL,
  `DateAction` datetime DEFAULT NULL,
  PRIMARY KEY (`CodeJournalAudit`),
  KEY `fk_GPOTB028_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb029`
--

DROP TABLE IF EXISTS `gpotb029`;
CREATE TABLE IF NOT EXISTS `gpotb029` (
  `CodeParametreGeneral` varchar(20) NOT NULL,
  `CleParametre` varchar(150) DEFAULT NULL,
  `ValeurParametre` text,
  PRIMARY KEY (`CodeParametreGeneral`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb030`
--

DROP TABLE IF EXISTS `gpotb030`;
CREATE TABLE IF NOT EXISTS `gpotb030` (
  `CodeParametreOrganisation` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) DEFAULT NULL,
  `CleParametre` varchar(150) DEFAULT NULL,
  `ValeurParametre` text,
  PRIMARY KEY (`CodeParametreOrganisation`),
  KEY `fk_GPOTB030_GPOTB015` (`CodeOrganisation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb031`
--

DROP TABLE IF EXISTS `gpotb031`;
CREATE TABLE IF NOT EXISTS `gpotb031` (
  `CodeGroupeRole` varchar(20) NOT NULL,
  `CodeGroupe` varchar(20) NOT NULL,
  `CodeRole` varchar(20) NOT NULL,
  `DateCreation` datetime DEFAULT CURRENT_TIMESTAMP,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeGroupeRole`),
  KEY `fk_GPOTB031_GPOTB017` (`CodeGroupe`),
  KEY `fk_GPOTB031_GPOTB020` (`CodeRole`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb032`
--

DROP TABLE IF EXISTS `gpotb032`;
CREATE TABLE IF NOT EXISTS `gpotb032` (
  `CodeMembre` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeMembre` varchar(20) DEFAULT NULL,
  `CodeSexe` varchar(20) DEFAULT NULL,
  `CodeSituationMatrimoniale` varchar(20) DEFAULT NULL,
  `CodeProfession` varchar(20) DEFAULT NULL,
  `CodeNiveauInstruction` varchar(20) DEFAULT NULL,
  `CodeStatutMembre` varchar(20) DEFAULT NULL,
  `CodeFonctionMembre` varchar(20) DEFAULT NULL,
  `CodeAdresse` varchar(20) DEFAULT NULL,
  `Nom` varchar(100) NOT NULL,
  `Prenoms` varchar(150) NOT NULL,
  `DateNaissance` date DEFAULT NULL,
  `LieuNaissance` varchar(150) DEFAULT NULL,
  `Nationalite` varchar(100) DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Photo` varchar(255) DEFAULT NULL,
  `DateAdhesion` date DEFAULT NULL,
  `DateSortie` date DEFAULT NULL,
  `MotifSortie` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeMembre`),
  KEY `fk_GPOTB032_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB032_GPOTB033` (`CodeTypeMembre`),
  KEY `fk_GPOTB032_GPOTB034` (`CodeSexe`),
  KEY `fk_GPOTB032_GPOTB035` (`CodeSituationMatrimoniale`),
  KEY `fk_GPOTB032_GPOTB036` (`CodeProfession`),
  KEY `fk_GPOTB032_GPOTB037` (`CodeNiveauInstruction`),
  KEY `fk_GPOTB032_GPOTB042` (`CodeStatutMembre`),
  KEY `fk_GPOTB032_GPOTB043` (`CodeFonctionMembre`),
  KEY `fk_GPOTB032_GPOTB007` (`CodeAdresse`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb033`
--

DROP TABLE IF EXISTS `gpotb033`;
CREATE TABLE IF NOT EXISTS `gpotb033` (
  `CodeTypeMembre` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeMembre`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb034`
--

DROP TABLE IF EXISTS `gpotb034`;
CREATE TABLE IF NOT EXISTS `gpotb034` (
  `CodeSexe` varchar(20) NOT NULL,
  `Libelle` varchar(20) NOT NULL,
  PRIMARY KEY (`CodeSexe`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb035`
--

DROP TABLE IF EXISTS `gpotb035`;
CREATE TABLE IF NOT EXISTS `gpotb035` (
  `CodeSituationMatrimoniale` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  PRIMARY KEY (`CodeSituationMatrimoniale`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb036`
--

DROP TABLE IF EXISTS `gpotb036`;
CREATE TABLE IF NOT EXISTS `gpotb036` (
  `CodeProfession` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  PRIMARY KEY (`CodeProfession`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb037`
--

DROP TABLE IF EXISTS `gpotb037`;
CREATE TABLE IF NOT EXISTS `gpotb037` (
  `CodeNiveauInstruction` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  PRIMARY KEY (`CodeNiveauInstruction`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb038`
--

DROP TABLE IF EXISTS `gpotb038`;
CREATE TABLE IF NOT EXISTS `gpotb038` (
  `CodeTypePiece` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  PRIMARY KEY (`CodeTypePiece`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb039`
--

DROP TABLE IF EXISTS `gpotb039`;
CREATE TABLE IF NOT EXISTS `gpotb039` (
  `CodePieceMembre` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `CodeTypePiece` varchar(20) NOT NULL,
  `NumeroPiece` varchar(100) DEFAULT NULL,
  `DateDelivrance` date DEFAULT NULL,
  `DateExpiration` date DEFAULT NULL,
  `Fichier` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`CodePieceMembre`),
  KEY `fk_GPOTB039_GPOTB032` (`CodeMembre`),
  KEY `fk_GPOTB039_GPOTB038` (`CodeTypePiece`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb040`
--

DROP TABLE IF EXISTS `gpotb040`;
CREATE TABLE IF NOT EXISTS `gpotb040` (
  `CodeBeneficiaire` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `CodeLienParente` varchar(20) DEFAULT NULL,
  `Nom` varchar(100) DEFAULT NULL,
  `Prenoms` varchar(150) DEFAULT NULL,
  `DateNaissance` date DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`CodeBeneficiaire`),
  KEY `fk_GPOTB040_GPOTB032` (`CodeMembre`),
  KEY `fk_GPOTB040_GPOTB041` (`CodeLienParente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb041`
--

DROP TABLE IF EXISTS `gpotb041`;
CREATE TABLE IF NOT EXISTS `gpotb041` (
  `CodeLienParente` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeLienParente`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb042`
--

DROP TABLE IF EXISTS `gpotb042`;
CREATE TABLE IF NOT EXISTS `gpotb042` (
  `CodeStatutMembre` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeStatutMembre`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb043`
--

DROP TABLE IF EXISTS `gpotb043`;
CREATE TABLE IF NOT EXISTS `gpotb043` (
  `CodeFonctionMembre` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeFonctionMembre`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb044`
--

DROP TABLE IF EXISTS `gpotb044`;
CREATE TABLE IF NOT EXISTS `gpotb044` (
  `CodeHistoriqueMembre` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) NOT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `AdresseIP` varchar(50) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueMembre`),
  KEY `fk_GPOTB044_GPOTB032` (`CodeMembre`),
  KEY `fk_GPOTB044_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb045`
--

DROP TABLE IF EXISTS `gpotb045`;
CREATE TABLE IF NOT EXISTS `gpotb045` (
  `CodeTypeCotisation` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Periodicite` enum('HEBDOMADAIRE','MENSUELLE','TRIMESTRIELLE','SEMESTRIELLE','ANNUELLE','PONCTUELLE') DEFAULT NULL,
  `MontantParDefaut` decimal(15,2) DEFAULT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeCotisation`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb046`
--

DROP TABLE IF EXISTS `gpotb046`;
CREATE TABLE IF NOT EXISTS `gpotb046` (
  `CodeCotisation` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeCotisation` varchar(20) NOT NULL,
  `Libelle` varchar(200) NOT NULL,
  `Montant` decimal(15,2) NOT NULL,
  `DateDebut` date DEFAULT NULL,
  `DateFin` date DEFAULT NULL,
  `DateLimitePaiement` date DEFAULT NULL,
  `Observation` text,
  `Statut` enum('ACTIVE','TERMINEE','ANNULEE') DEFAULT 'ACTIVE',
  PRIMARY KEY (`CodeCotisation`),
  KEY `fk_GPOTB046_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB046_GPOTB045` (`CodeTypeCotisation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb047`
--

DROP TABLE IF EXISTS `gpotb047`;
CREATE TABLE IF NOT EXISTS `gpotb047` (
  `CodePaiementCotisation` varchar(20) NOT NULL,
  `CodeCotisation` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `CodeModePaiement` varchar(20) DEFAULT NULL,
  `MontantPaye` decimal(15,2) NOT NULL,
  `DatePaiement` datetime DEFAULT CURRENT_TIMESTAMP,
  `ReferencePaiement` varchar(100) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodePaiementCotisation`),
  KEY `fk_GPOTB047_GPOTB046` (`CodeCotisation`),
  KEY `fk_GPOTB047_GPOTB032` (`CodeMembre`),
  KEY `fk_GPOTB047_GPOTB048` (`CodeModePaiement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb048`
--

DROP TABLE IF EXISTS `gpotb048`;
CREATE TABLE IF NOT EXISTS `gpotb048` (
  `CodeModePaiement` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeModePaiement`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb049`
--

DROP TABLE IF EXISTS `gpotb049`;
CREATE TABLE IF NOT EXISTS `gpotb049` (
  `CodeRecuCotisation` varchar(20) NOT NULL,
  `CodePaiementCotisation` varchar(20) NOT NULL,
  `NumeroRecu` varchar(100) NOT NULL,
  `DateEmission` datetime DEFAULT CURRENT_TIMESTAMP,
  `FichierPDF` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`CodeRecuCotisation`),
  UNIQUE KEY `NumeroRecu` (`NumeroRecu`),
  KEY `fk_GPOTB049_GPOTB047` (`CodePaiementCotisation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb050`
--

DROP TABLE IF EXISTS `gpotb050`;
CREATE TABLE IF NOT EXISTS `gpotb050` (
  `CodeExoneration` varchar(20) NOT NULL,
  `CodeCotisation` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `Motif` text,
  `MontantExonere` decimal(15,2) DEFAULT NULL,
  `DateDecision` date DEFAULT NULL,
  PRIMARY KEY (`CodeExoneration`),
  KEY `fk_GPOTB050_GPOTB046` (`CodeCotisation`),
  KEY `fk_GPOTB050_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb051`
--

DROP TABLE IF EXISTS `gpotb051`;
CREATE TABLE IF NOT EXISTS `gpotb051` (
  `CodePenalite` varchar(20) NOT NULL,
  `CodeCotisation` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `MontantPenalite` decimal(15,2) NOT NULL,
  `Motif` text,
  `DatePenalite` date DEFAULT NULL,
  PRIMARY KEY (`CodePenalite`),
  KEY `fk_GPOTB051_GPOTB046` (`CodeCotisation`),
  KEY `fk_GPOTB051_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb052`
--

DROP TABLE IF EXISTS `gpotb052`;
CREATE TABLE IF NOT EXISTS `gpotb052` (
  `CodeHistoriqueCotisation` varchar(20) NOT NULL,
  `CodeCotisation` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) NOT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueCotisation`),
  KEY `fk_GPOTB052_GPOTB046` (`CodeCotisation`),
  KEY `fk_GPOTB052_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb053`
--

DROP TABLE IF EXISTS `gpotb053`;
CREATE TABLE IF NOT EXISTS `gpotb053` (
  `CodeTypeDecaissement` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeDecaissement`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb054`
--

DROP TABLE IF EXISTS `gpotb054`;
CREATE TABLE IF NOT EXISTS `gpotb054` (
  `CodeDemandeDecaissement` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeBeneficiaireDecaissement` varchar(20) DEFAULT NULL,
  `CodeTypeDecaissement` varchar(20) NOT NULL,
  `Objet` varchar(255) NOT NULL,
  `MontantDemande` decimal(15,2) NOT NULL,
  `DateDemande` date DEFAULT NULL,
  `Motif` text,
  `Statut` enum('EN_ATTENTE','VALIDEE','REJETEE') DEFAULT 'EN_ATTENTE',
  PRIMARY KEY (`CodeDemandeDecaissement`),
  KEY `fk_GPOTB054_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB054_GPOTB053` (`CodeTypeDecaissement`),
  KEY `fk_GPOTB054_GPOTB058` (`CodeBeneficiaireDecaissement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb055`
--

DROP TABLE IF EXISTS `gpotb055`;
CREATE TABLE IF NOT EXISTS `gpotb055` (
  `CodeValidationDecaissement` varchar(20) NOT NULL,
  `CodeDemandeDecaissement` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `Decision` enum('VALIDEE','REJETEE') DEFAULT NULL,
  `Observation` text,
  `DateValidation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeValidationDecaissement`),
  KEY `fk_GPOTB055_GPOTB054` (`CodeDemandeDecaissement`),
  KEY `fk_GPOTB055_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb056`
--

DROP TABLE IF EXISTS `gpotb056`;
CREATE TABLE IF NOT EXISTS `gpotb056` (
  `CodeDecaissement` varchar(20) NOT NULL,
  `CodeDemandeDecaissement` varchar(20) NOT NULL,
  `CodeModeDecaissement` varchar(20) DEFAULT NULL,
  `Montant` decimal(15,2) NOT NULL,
  `DateDecaissement` date DEFAULT NULL,
  `Reference` varchar(100) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeDecaissement`),
  KEY `fk_GPOTB056_GPOTB054` (`CodeDemandeDecaissement`),
  KEY `fk_GPOTB056_GPOTB059` (`CodeModeDecaissement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb057`
--

DROP TABLE IF EXISTS `gpotb057`;
CREATE TABLE IF NOT EXISTS `gpotb057` (
  `CodeJustificatif` varchar(20) NOT NULL,
  `CodeDecaissement` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Fichier` varchar(255) DEFAULT NULL,
  `DateDepot` date DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeJustificatif`),
  KEY `fk_GPOTB057_GPOTB056` (`CodeDecaissement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb058`
--

DROP TABLE IF EXISTS `gpotb058`;
CREATE TABLE IF NOT EXISTS `gpotb058` (
  `CodeBeneficiaireDecaissement` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) DEFAULT NULL,
  `NomBeneficiaire` varchar(200) DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Adresse` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`CodeBeneficiaireDecaissement`),
  KEY `fk_GPOTB058_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb059`
--

DROP TABLE IF EXISTS `gpotb059`;
CREATE TABLE IF NOT EXISTS `gpotb059` (
  `CodeModeDecaissement` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeModeDecaissement`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb060`
--

DROP TABLE IF EXISTS `gpotb060`;
CREATE TABLE IF NOT EXISTS `gpotb060` (
  `CodeHistoriqueDecaissement` varchar(20) NOT NULL,
  `CodeDecaissement` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueDecaissement`),
  KEY `fk_GPOTB060_GPOTB056` (`CodeDecaissement`),
  KEY `fk_GPOTB060_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb061`
--

DROP TABLE IF EXISTS `gpotb061`;
CREATE TABLE IF NOT EXISTS `gpotb061` (
  `CodeTypeOpportunite` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeOpportunite`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb062`
--

DROP TABLE IF EXISTS `gpotb062`;
CREATE TABLE IF NOT EXISTS `gpotb062` (
  `CodeDomaineOpportunite` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeDomaineOpportunite`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb063`
--

DROP TABLE IF EXISTS `gpotb063`;
CREATE TABLE IF NOT EXISTS `gpotb063` (
  `CodeOpportunite` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeOpportunite` varchar(20) NOT NULL,
  `CodeDomaineOpportunite` varchar(20) NOT NULL,
  `Titre` varchar(255) NOT NULL,
  `Description` text,
  `DatePublication` date DEFAULT NULL,
  `DateLimite` date DEFAULT NULL,
  `Lieu` varchar(150) DEFAULT NULL,
  `Statut` enum('OUVERTE','FERMEE','ANNULEE') DEFAULT 'OUVERTE',
  PRIMARY KEY (`CodeOpportunite`),
  KEY `fk_GPOTB063_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB063_GPOTB061` (`CodeTypeOpportunite`),
  KEY `fk_GPOTB063_GPOTB062` (`CodeDomaineOpportunite`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb064`
--

DROP TABLE IF EXISTS `gpotb064`;
CREATE TABLE IF NOT EXISTS `gpotb064` (
  `CodeBeneficiaireOpportunite` varchar(20) NOT NULL,
  `CodeOpportunite` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) DEFAULT NULL,
  `Nom` varchar(100) DEFAULT NULL,
  `Prenoms` varchar(150) DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`CodeBeneficiaireOpportunite`),
  KEY `fk_GPOTB064_GPOTB063` (`CodeOpportunite`),
  KEY `fk_GPOTB064_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb065`
--

DROP TABLE IF EXISTS `gpotb065`;
CREATE TABLE IF NOT EXISTS `gpotb065` (
  `CodeCandidature` varchar(20) NOT NULL,
  `CodeOpportunite` varchar(20) NOT NULL,
  `CodeBeneficiaireOpportunite` varchar(20) NOT NULL,
  `CodeStatutCandidature` varchar(20) DEFAULT NULL,
  `DateCandidature` date DEFAULT NULL,
  `Motivation` text,
  `Observation` text,
  PRIMARY KEY (`CodeCandidature`),
  KEY `fk_GPOTB065_GPOTB063` (`CodeOpportunite`),
  KEY `fk_GPOTB065_GPOTB064` (`CodeBeneficiaireOpportunite`),
  KEY `fk_GPOTB065_GPOTB067` (`CodeStatutCandidature`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb066`
--

DROP TABLE IF EXISTS `gpotb066`;
CREATE TABLE IF NOT EXISTS `gpotb066` (
  `CodePieceCandidature` varchar(20) NOT NULL,
  `CodeCandidature` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Fichier` varchar(255) DEFAULT NULL,
  `DateDepot` date DEFAULT NULL,
  PRIMARY KEY (`CodePieceCandidature`),
  KEY `fk_GPOTB066_GPOTB065` (`CodeCandidature`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb067`
--

DROP TABLE IF EXISTS `gpotb067`;
CREATE TABLE IF NOT EXISTS `gpotb067` (
  `CodeStatutCandidature` varchar(20) NOT NULL,
  `Libelle` varchar(100) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeStatutCandidature`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb068`
--

DROP TABLE IF EXISTS `gpotb068`;
CREATE TABLE IF NOT EXISTS `gpotb068` (
  `CodeHistoriqueOpportunite` varchar(20) NOT NULL,
  `CodeOpportunite` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueOpportunite`),
  KEY `fk_GPOTB068_GPOTB063` (`CodeOpportunite`),
  KEY `fk_GPOTB068_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb069`
--

DROP TABLE IF EXISTS `gpotb069`;
CREATE TABLE IF NOT EXISTS `gpotb069` (
  `CodeTypeReunion` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeReunion`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb070`
--

DROP TABLE IF EXISTS `gpotb070`;
CREATE TABLE IF NOT EXISTS `gpotb070` (
  `CodeReunion` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeReunion` varchar(20) NOT NULL,
  `Objet` varchar(255) NOT NULL,
  `Description` text,
  `DateReunion` date NOT NULL,
  `HeureDebut` time DEFAULT NULL,
  `HeureFin` time DEFAULT NULL,
  `Lieu` varchar(255) DEFAULT NULL,
  `Statut` enum('PROGRAMMEE','EN_COURS','TERMINEE','ANNULEE') DEFAULT 'PROGRAMMEE',
  PRIMARY KEY (`CodeReunion`),
  KEY `fk_GPOTB070_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB070_GPOTB069` (`CodeTypeReunion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb071`
--

DROP TABLE IF EXISTS `gpotb071`;
CREATE TABLE IF NOT EXISTS `gpotb071` (
  `CodeOrdreJour` varchar(20) NOT NULL,
  `CodeReunion` varchar(20) NOT NULL,
  `NumeroPoint` int DEFAULT NULL,
  `Libelle` varchar(255) NOT NULL,
  `Description` text,
  PRIMARY KEY (`CodeOrdreJour`),
  KEY `fk_GPOTB071_GPOTB070` (`CodeReunion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb072`
--

DROP TABLE IF EXISTS `gpotb072`;
CREATE TABLE IF NOT EXISTS `gpotb072` (
  `CodeParticipantReunion` varchar(20) NOT NULL,
  `CodeReunion` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `Fonction` varchar(150) DEFAULT NULL,
  `ConvocationEnvoyee` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`CodeParticipantReunion`),
  KEY `fk_GPOTB072_GPOTB070` (`CodeReunion`),
  KEY `fk_GPOTB072_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb073`
--

DROP TABLE IF EXISTS `gpotb073`;
CREATE TABLE IF NOT EXISTS `gpotb073` (
  `CodePresence` varchar(20) NOT NULL,
  `CodeParticipantReunion` varchar(20) NOT NULL,
  `Presence` tinyint(1) DEFAULT '0',
  `HeureArrivee` time DEFAULT NULL,
  `HeureDepart` time DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodePresence`),
  KEY `fk_GPOTB073_GPOTB072` (`CodeParticipantReunion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb074`
--

DROP TABLE IF EXISTS `gpotb074`;
CREATE TABLE IF NOT EXISTS `gpotb074` (
  `CodeCompteRendu` varchar(20) NOT NULL,
  `CodeReunion` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) DEFAULT NULL,
  `Resume` text,
  `Conclusions` text,
  `DateRedaction` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeCompteRendu`),
  KEY `fk_GPOTB074_GPOTB070` (`CodeReunion`),
  KEY `fk_GPOTB074_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb075`
--

DROP TABLE IF EXISTS `gpotb075`;
CREATE TABLE IF NOT EXISTS `gpotb075` (
  `CodeDecision` varchar(20) NOT NULL,
  `CodeReunion` varchar(20) NOT NULL,
  `Libelle` varchar(255) NOT NULL,
  `Responsable` varchar(150) DEFAULT NULL,
  `DateExecution` date DEFAULT NULL,
  `Statut` enum('A_FAIRE','EN_COURS','REALISEE') DEFAULT 'A_FAIRE',
  `Observation` text,
  PRIMARY KEY (`CodeDecision`),
  KEY `fk_GPOTB075_GPOTB070` (`CodeReunion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb076`
--

DROP TABLE IF EXISTS `gpotb076`;
CREATE TABLE IF NOT EXISTS `gpotb076` (
  `CodeHistoriqueReunion` varchar(20) NOT NULL,
  `CodeReunion` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueReunion`),
  KEY `fk_GPOTB076_GPOTB070` (`CodeReunion`),
  KEY `fk_GPOTB076_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb077`
--

DROP TABLE IF EXISTS `gpotb077`;
CREATE TABLE IF NOT EXISTS `gpotb077` (
  `CodeTypeAide` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `MontantMaximum` decimal(15,2) DEFAULT NULL,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeAide`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb078`
--

DROP TABLE IF EXISTS `gpotb078`;
CREATE TABLE IF NOT EXISTS `gpotb078` (
  `CodeDemandeAide` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `CodeTypeAide` varchar(20) NOT NULL,
  `Objet` varchar(255) NOT NULL,
  `Description` text,
  `MontantDemande` decimal(15,2) DEFAULT NULL,
  `DateDemande` date DEFAULT NULL,
  `Statut` enum('EN_ATTENTE','VALIDEE','REJETEE') DEFAULT 'EN_ATTENTE',
  PRIMARY KEY (`CodeDemandeAide`),
  KEY `fk_GPOTB078_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB078_GPOTB032` (`CodeMembre`),
  KEY `fk_GPOTB078_GPOTB077` (`CodeTypeAide`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb079`
--

DROP TABLE IF EXISTS `gpotb079`;
CREATE TABLE IF NOT EXISTS `gpotb079` (
  `CodeEvaluationAide` varchar(20) NOT NULL,
  `CodeDemandeAide` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `Observation` text,
  `Avis` enum('FAVORABLE','DEFAVORABLE') DEFAULT NULL,
  `DateEvaluation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeEvaluationAide`),
  KEY `fk_GPOTB079_GPOTB078` (`CodeDemandeAide`),
  KEY `fk_GPOTB079_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb080`
--

DROP TABLE IF EXISTS `gpotb080`;
CREATE TABLE IF NOT EXISTS `gpotb080` (
  `CodeValidationAide` varchar(20) NOT NULL,
  `CodeDemandeAide` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `Decision` enum('VALIDEE','REJETEE') DEFAULT NULL,
  `Observation` text,
  `DateValidation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeValidationAide`),
  KEY `fk_GPOTB080_GPOTB078` (`CodeDemandeAide`),
  KEY `fk_GPOTB080_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb081`
--

DROP TABLE IF EXISTS `gpotb081`;
CREATE TABLE IF NOT EXISTS `gpotb081` (
  `CodeAide` varchar(20) NOT NULL,
  `CodeDemandeAide` varchar(20) NOT NULL,
  `MontantAccorde` decimal(15,2) DEFAULT NULL,
  `DateAccord` date DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeAide`),
  KEY `fk_GPOTB081_GPOTB078` (`CodeDemandeAide`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb082`
--

DROP TABLE IF EXISTS `gpotb082`;
CREATE TABLE IF NOT EXISTS `gpotb082` (
  `CodeVersementAide` varchar(20) NOT NULL,
  `CodeAide` varchar(20) NOT NULL,
  `DateVersement` date DEFAULT NULL,
  `MontantVerse` decimal(15,2) DEFAULT NULL,
  `ReferenceVersement` varchar(100) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeVersementAide`),
  KEY `fk_GPOTB082_GPOTB081` (`CodeAide`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb083`
--

DROP TABLE IF EXISTS `gpotb083`;
CREATE TABLE IF NOT EXISTS `gpotb083` (
  `CodeSuiviAide` varchar(20) NOT NULL,
  `CodeAide` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) DEFAULT NULL,
  `DateSuivi` datetime DEFAULT CURRENT_TIMESTAMP,
  `CompteRendu` text,
  `Statut` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`CodeSuiviAide`),
  KEY `fk_GPOTB083_GPOTB081` (`CodeAide`),
  KEY `fk_GPOTB083_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb084`
--

DROP TABLE IF EXISTS `gpotb084`;
CREATE TABLE IF NOT EXISTS `gpotb084` (
  `CodeHistoriqueAide` varchar(20) NOT NULL,
  `CodeAide` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueAide`),
  KEY `fk_GPOTB084_GPOTB081` (`CodeAide`),
  KEY `fk_GPOTB084_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb085`
--

DROP TABLE IF EXISTS `gpotb085`;
CREATE TABLE IF NOT EXISTS `gpotb085` (
  `CodeTypeProjet` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeProjet`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb086`
--

DROP TABLE IF EXISTS `gpotb086`;
CREATE TABLE IF NOT EXISTS `gpotb086` (
  `CodeProjet` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeProjet` varchar(20) NOT NULL,
  `Intitule` varchar(255) NOT NULL,
  `Description` text,
  `DateDebut` date DEFAULT NULL,
  `DateFin` date DEFAULT NULL,
  `BudgetPrevisionnel` decimal(15,2) DEFAULT NULL,
  `Statut` enum('PLANIFIE','EN_COURS','TERMINE','SUSPENDU') DEFAULT 'PLANIFIE',
  PRIMARY KEY (`CodeProjet`),
  KEY `fk_GPOTB086_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB086_GPOTB085` (`CodeTypeProjet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb087`
--

DROP TABLE IF EXISTS `gpotb087`;
CREATE TABLE IF NOT EXISTS `gpotb087` (
  `CodeActiviteProjet` varchar(20) NOT NULL,
  `CodeProjet` varchar(20) NOT NULL,
  `Libelle` varchar(255) NOT NULL,
  `Description` text,
  `DateDebut` date DEFAULT NULL,
  `DateFin` date DEFAULT NULL,
  `Statut` enum('PLANIFIEE','EN_COURS','TERMINEE') DEFAULT 'PLANIFIEE',
  PRIMARY KEY (`CodeActiviteProjet`),
  KEY `fk_GPOTB087_GPOTB086` (`CodeProjet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb088`
--

DROP TABLE IF EXISTS `gpotb088`;
CREATE TABLE IF NOT EXISTS `gpotb088` (
  `CodeTacheProjet` varchar(20) NOT NULL,
  `CodeActiviteProjet` varchar(20) NOT NULL,
  `Libelle` varchar(255) NOT NULL,
  `Description` text,
  `DateDebut` date DEFAULT NULL,
  `DateFin` date DEFAULT NULL,
  `Priorite` enum('FAIBLE','MOYENNE','HAUTE') DEFAULT NULL,
  `Statut` enum('A_FAIRE','EN_COURS','TERMINEE') DEFAULT 'A_FAIRE',
  PRIMARY KEY (`CodeTacheProjet`),
  KEY `fk_GPOTB088_GPOTB087` (`CodeActiviteProjet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb089`
--

DROP TABLE IF EXISTS `gpotb089`;
CREATE TABLE IF NOT EXISTS `gpotb089` (
  `CodeMembreProjet` varchar(20) NOT NULL,
  `CodeProjet` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `Fonction` varchar(150) DEFAULT NULL,
  `DateAffectation` date DEFAULT NULL,
  PRIMARY KEY (`CodeMembreProjet`),
  KEY `fk_GPOTB089_GPOTB086` (`CodeProjet`),
  KEY `fk_GPOTB089_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb090`
--

DROP TABLE IF EXISTS `gpotb090`;
CREATE TABLE IF NOT EXISTS `gpotb090` (
  `CodeBudgetProjet` varchar(20) NOT NULL,
  `CodeProjet` varchar(20) NOT NULL,
  `MontantPrevisionnel` decimal(15,2) DEFAULT NULL,
  `MontantConsomme` decimal(15,2) DEFAULT '0.00',
  `DateBudget` date DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeBudgetProjet`),
  KEY `fk_GPOTB090_GPOTB086` (`CodeProjet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb091`
--

DROP TABLE IF EXISTS `gpotb091`;
CREATE TABLE IF NOT EXISTS `gpotb091` (
  `CodeRapportProjet` varchar(20) NOT NULL,
  `CodeProjet` varchar(20) NOT NULL,
  `Titre` varchar(255) DEFAULT NULL,
  `Resume` text,
  `DateRapport` date DEFAULT NULL,
  `Fichier` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`CodeRapportProjet`),
  KEY `fk_GPOTB091_GPOTB086` (`CodeProjet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb092`
--

DROP TABLE IF EXISTS `gpotb092`;
CREATE TABLE IF NOT EXISTS `gpotb092` (
  `CodeEvaluationProjet` varchar(20) NOT NULL,
  `CodeProjet` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) DEFAULT NULL,
  `Note` decimal(5,2) DEFAULT NULL,
  `Observation` text,
  `DateEvaluation` date DEFAULT NULL,
  PRIMARY KEY (`CodeEvaluationProjet`),
  KEY `fk_GPOTB092_GPOTB086` (`CodeProjet`),
  KEY `fk_GPOTB092_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb093`
--

DROP TABLE IF EXISTS `gpotb093`;
CREATE TABLE IF NOT EXISTS `gpotb093` (
  `CodeIndicateurProjet` varchar(20) NOT NULL,
  `CodeProjet` varchar(20) NOT NULL,
  `Libelle` varchar(255) DEFAULT NULL,
  `ValeurCible` decimal(15,2) DEFAULT NULL,
  `ValeurActuelle` decimal(15,2) DEFAULT NULL,
  `Unite` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`CodeIndicateurProjet`),
  KEY `fk_GPOTB093_GPOTB086` (`CodeProjet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb094`
--

DROP TABLE IF EXISTS `gpotb094`;
CREATE TABLE IF NOT EXISTS `gpotb094` (
  `CodeHistoriqueProjet` varchar(20) NOT NULL,
  `CodeProjet` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueProjet`),
  KEY `fk_GPOTB094_GPOTB086` (`CodeProjet`),
  KEY `fk_GPOTB094_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb095`
--

DROP TABLE IF EXISTS `gpotb095`;
CREATE TABLE IF NOT EXISTS `gpotb095` (
  `CodeTypeEvenement` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeEvenement`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb096`
--

DROP TABLE IF EXISTS `gpotb096`;
CREATE TABLE IF NOT EXISTS `gpotb096` (
  `CodeEvenement` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeEvenement` varchar(20) NOT NULL,
  `Intitule` varchar(255) NOT NULL,
  `Description` text,
  `DateDebut` date DEFAULT NULL,
  `DateFin` date DEFAULT NULL,
  `HeureDebut` time DEFAULT NULL,
  `HeureFin` time DEFAULT NULL,
  `Lieu` varchar(255) DEFAULT NULL,
  `Budget` decimal(15,2) DEFAULT NULL,
  `Statut` enum('PROGRAMME','EN_COURS','TERMINE','ANNULE') DEFAULT 'PROGRAMME',
  PRIMARY KEY (`CodeEvenement`),
  KEY `fk_GPOTB096_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB096_GPOTB095` (`CodeTypeEvenement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb097`
--

DROP TABLE IF EXISTS `gpotb097`;
CREATE TABLE IF NOT EXISTS `gpotb097` (
  `CodeProgrammeEvenement` varchar(20) NOT NULL,
  `CodeEvenement` varchar(20) NOT NULL,
  `HeureDebut` time DEFAULT NULL,
  `HeureFin` time DEFAULT NULL,
  `Activite` varchar(255) DEFAULT NULL,
  `Description` text,
  PRIMARY KEY (`CodeProgrammeEvenement`),
  KEY `fk_GPOTB097_GPOTB096` (`CodeEvenement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb098`
--

DROP TABLE IF EXISTS `gpotb098`;
CREATE TABLE IF NOT EXISTS `gpotb098` (
  `CodeIntervenant` varchar(20) NOT NULL,
  `Nom` varchar(100) DEFAULT NULL,
  `Prenoms` varchar(150) DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Profession` varchar(150) DEFAULT NULL,
  `Organisation` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`CodeIntervenant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb099`
--

DROP TABLE IF EXISTS `gpotb099`;
CREATE TABLE IF NOT EXISTS `gpotb099` (
  `CodeIntervenantEvenement` varchar(20) NOT NULL,
  `CodeEvenement` varchar(20) NOT NULL,
  `CodeIntervenant` varchar(20) NOT NULL,
  `Theme` varchar(255) DEFAULT NULL,
  `HeurePassage` time DEFAULT NULL,
  PRIMARY KEY (`CodeIntervenantEvenement`),
  KEY `fk_GPOTB099_GPOTB096` (`CodeEvenement`),
  KEY `fk_GPOTB099_GPOTB098` (`CodeIntervenant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb100`
--

DROP TABLE IF EXISTS `gpotb100`;
CREATE TABLE IF NOT EXISTS `gpotb100` (
  `CodeInscriptionEvenement` varchar(20) NOT NULL,
  `CodeEvenement` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) NOT NULL,
  `DateInscription` datetime DEFAULT CURRENT_TIMESTAMP,
  `Statut` enum('EN_ATTENTE','VALIDEE','ANNULEE') DEFAULT 'EN_ATTENTE',
  PRIMARY KEY (`CodeInscriptionEvenement`),
  KEY `fk_GPOTB100_GPOTB096` (`CodeEvenement`),
  KEY `fk_GPOTB100_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb101`
--

DROP TABLE IF EXISTS `gpotb101`;
CREATE TABLE IF NOT EXISTS `gpotb101` (
  `CodeParticipantEvenement` varchar(20) NOT NULL,
  `CodeInscriptionEvenement` varchar(20) NOT NULL,
  `Presence` tinyint(1) DEFAULT '0',
  `HeureArrivee` time DEFAULT NULL,
  `HeureDepart` time DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeParticipantEvenement`),
  KEY `fk_GPOTB101_GPOTB100` (`CodeInscriptionEvenement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb102`
--

DROP TABLE IF EXISTS `gpotb102`;
CREATE TABLE IF NOT EXISTS `gpotb102` (
  `CodeEvaluationEvenement` varchar(20) NOT NULL,
  `CodeEvenement` varchar(20) NOT NULL,
  `CodeMembre` varchar(20) DEFAULT NULL,
  `Note` decimal(4,2) DEFAULT NULL,
  `Commentaire` text,
  `DateEvaluation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeEvaluationEvenement`),
  KEY `fk_GPOTB102_GPOTB096` (`CodeEvenement`),
  KEY `fk_GPOTB102_GPOTB032` (`CodeMembre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb103`
--

DROP TABLE IF EXISTS `gpotb103`;
CREATE TABLE IF NOT EXISTS `gpotb103` (
  `CodeSponsorEvenement` varchar(20) NOT NULL,
  `CodeEvenement` varchar(20) NOT NULL,
  `NomSponsor` varchar(200) DEFAULT NULL,
  `Telephone` varchar(30) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Montant` decimal(15,2) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeSponsorEvenement`),
  KEY `fk_GPOTB103_GPOTB096` (`CodeEvenement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb104`
--

DROP TABLE IF EXISTS `gpotb104`;
CREATE TABLE IF NOT EXISTS `gpotb104` (
  `CodeHistoriqueEvenement` varchar(20) NOT NULL,
  `CodeEvenement` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueEvenement`),
  KEY `fk_GPOTB104_GPOTB096` (`CodeEvenement`),
  KEY `fk_GPOTB104_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb105`
--

DROP TABLE IF EXISTS `gpotb105`;
CREATE TABLE IF NOT EXISTS `gpotb105` (
  `CodeTypeNotification` varchar(20) NOT NULL,
  `Libelle` varchar(150) NOT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTypeNotification`),
  UNIQUE KEY `Libelle` (`Libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb106`
--

DROP TABLE IF EXISTS `gpotb106`;
CREATE TABLE IF NOT EXISTS `gpotb106` (
  `CodeNotification` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CodeTypeNotification` varchar(20) NOT NULL,
  `Titre` varchar(255) NOT NULL,
  `Message` text NOT NULL,
  `DateCreation` datetime DEFAULT CURRENT_TIMESTAMP,
  `DateExpiration` datetime DEFAULT NULL,
  `Statut` enum('BROUILLON','PUBLIEE','ARCHIVEE') DEFAULT 'BROUILLON',
  PRIMARY KEY (`CodeNotification`),
  KEY `fk_GPOTB106_GPOTB015` (`CodeOrganisation`),
  KEY `fk_GPOTB106_GPOTB105` (`CodeTypeNotification`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb107`
--

DROP TABLE IF EXISTS `gpotb107`;
CREATE TABLE IF NOT EXISTS `gpotb107` (
  `CodeNotificationUtilisateur` varchar(20) NOT NULL,
  `CodeNotification` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `DateLecture` datetime DEFAULT NULL,
  `Lu` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`CodeNotificationUtilisateur`),
  KEY `fk_GPOTB107_GPOTB106` (`CodeNotification`),
  KEY `fk_GPOTB107_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb108`
--

DROP TABLE IF EXISTS `gpotb108`;
CREATE TABLE IF NOT EXISTS `gpotb108` (
  `CodeMessage` varchar(20) NOT NULL,
  `CodeUtilisateurExpediteur` varchar(20) NOT NULL,
  `CodeUtilisateurDestinataire` varchar(20) NOT NULL,
  `Objet` varchar(255) DEFAULT NULL,
  `Contenu` text NOT NULL,
  `DateEnvoi` datetime DEFAULT CURRENT_TIMESTAMP,
  `Lu` tinyint(1) DEFAULT '0',
  `DateLecture` datetime DEFAULT NULL,
  PRIMARY KEY (`CodeMessage`),
  KEY `fk_GPOTB108_GPOTB016_EXP` (`CodeUtilisateurExpediteur`),
  KEY `fk_GPOTB108_GPOTB016_DEST` (`CodeUtilisateurDestinataire`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb109`
--

DROP TABLE IF EXISTS `gpotb109`;
CREATE TABLE IF NOT EXISTS `gpotb109` (
  `CodeConversation` varchar(20) NOT NULL,
  `Sujet` varchar(255) DEFAULT NULL,
  `DateCreation` datetime DEFAULT CURRENT_TIMESTAMP,
  `Statut` enum('ACTIVE','FERMEE') DEFAULT 'ACTIVE',
  PRIMARY KEY (`CodeConversation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb110`
--

DROP TABLE IF EXISTS `gpotb110`;
CREATE TABLE IF NOT EXISTS `gpotb110` (
  `CodeMessageConversation` varchar(20) NOT NULL,
  `CodeConversation` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `Message` text NOT NULL,
  `DateEnvoi` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeMessageConversation`),
  KEY `fk_GPOTB110_GPOTB109` (`CodeConversation`),
  KEY `fk_GPOTB110_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb111`
--

DROP TABLE IF EXISTS `gpotb111`;
CREATE TABLE IF NOT EXISTS `gpotb111` (
  `CodeAnnonce` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `Titre` varchar(255) NOT NULL,
  `Contenu` text NOT NULL,
  `DatePublication` datetime DEFAULT CURRENT_TIMESTAMP,
  `DateExpiration` datetime DEFAULT NULL,
  `Statut` enum('PUBLIEE','EXPIREE') DEFAULT 'PUBLIEE',
  PRIMARY KEY (`CodeAnnonce`),
  KEY `fk_GPOTB111_GPOTB015` (`CodeOrganisation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb112`
--

DROP TABLE IF EXISTS `gpotb112`;
CREATE TABLE IF NOT EXISTS `gpotb112` (
  `CodeHistoriqueCommunication` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `Module` varchar(100) DEFAULT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `Observation` text,
  PRIMARY KEY (`CodeHistoriqueCommunication`),
  KEY `fk_GPOTB112_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb113`
--

DROP TABLE IF EXISTS `gpotb113`;
CREATE TABLE IF NOT EXISTS `gpotb113` (
  `CodeParametreSysteme` varchar(20) NOT NULL,
  `CleParametre` varchar(150) NOT NULL,
  `ValeurParametre` text,
  `Description` text,
  `DateModification` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeParametreSysteme`),
  UNIQUE KEY `CleParametre` (`CleParametre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb114`
--

DROP TABLE IF EXISTS `gpotb114`;
CREATE TABLE IF NOT EXISTS `gpotb114` (
  `CodeParametreOrganisation` varchar(20) NOT NULL,
  `CodeOrganisation` varchar(20) NOT NULL,
  `CleParametre` varchar(150) NOT NULL,
  `ValeurParametre` text,
  `Description` text,
  PRIMARY KEY (`CodeParametreOrganisation`),
  KEY `fk_GPOTB114_GPOTB015` (`CodeOrganisation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb115`
--

DROP TABLE IF EXISTS `gpotb115`;
CREATE TABLE IF NOT EXISTS `gpotb115` (
  `CodeJournalActivite` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `Module` varchar(150) DEFAULT NULL,
  `ActionEffectuee` varchar(255) DEFAULT NULL,
  `DateAction` datetime DEFAULT CURRENT_TIMESTAMP,
  `AdresseIP` varchar(50) DEFAULT NULL,
  `Navigateur` varchar(255) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeJournalActivite`),
  KEY `fk_GPOTB115_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb116`
--

DROP TABLE IF EXISTS `gpotb116`;
CREATE TABLE IF NOT EXISTS `gpotb116` (
  `CodePisteAudit` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) NOT NULL,
  `TableConcernee` varchar(100) DEFAULT NULL,
  `ClePrimaire` varchar(100) DEFAULT NULL,
  `TypeOperation` enum('INSERT','UPDATE','DELETE') DEFAULT NULL,
  `AncienneValeur` text,
  `NouvelleValeur` text,
  `DateOperation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodePisteAudit`),
  KEY `fk_GPOTB116_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb117`
--

DROP TABLE IF EXISTS `gpotb117`;
CREATE TABLE IF NOT EXISTS `gpotb117` (
  `CodeSauvegarde` varchar(20) NOT NULL,
  `NomFichier` varchar(255) DEFAULT NULL,
  `Emplacement` varchar(255) DEFAULT NULL,
  `Taille` decimal(15,2) DEFAULT NULL,
  `DateSauvegarde` datetime DEFAULT CURRENT_TIMESTAMP,
  `EffectuePar` varchar(150) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeSauvegarde`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb118`
--

DROP TABLE IF EXISTS `gpotb118`;
CREATE TABLE IF NOT EXISTS `gpotb118` (
  `CodeRestauration` varchar(20) NOT NULL,
  `CodeSauvegarde` varchar(20) NOT NULL,
  `DateRestauration` datetime DEFAULT CURRENT_TIMESTAMP,
  `EffectuePar` varchar(150) DEFAULT NULL,
  `Observation` text,
  PRIMARY KEY (`CodeRestauration`),
  KEY `fk_GPOTB118_GPOTB117` (`CodeSauvegarde`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb119`
--

DROP TABLE IF EXISTS `gpotb119`;
CREATE TABLE IF NOT EXISTS `gpotb119` (
  `CodeTableauBord` varchar(20) NOT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Description` text,
  `Actif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`CodeTableauBord`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb120`
--

DROP TABLE IF EXISTS `gpotb120`;
CREATE TABLE IF NOT EXISTS `gpotb120` (
  `CodeStatistique` varchar(20) NOT NULL,
  `CodeTableauBord` varchar(20) DEFAULT NULL,
  `Libelle` varchar(150) DEFAULT NULL,
  `Valeur` decimal(15,2) DEFAULT NULL,
  `DateCalcul` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeStatistique`),
  KEY `fk_GPOTB120_GPOTB119` (`CodeTableauBord`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb121`
--

DROP TABLE IF EXISTS `gpotb121`;
CREATE TABLE IF NOT EXISTS `gpotb121` (
  `CodeJournalErreur` varchar(20) NOT NULL,
  `Module` varchar(150) DEFAULT NULL,
  `NiveauErreur` varchar(50) DEFAULT NULL,
  `MessageErreur` text,
  `TraceErreur` text,
  `DateErreur` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeJournalErreur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gpotb122`
--

DROP TABLE IF EXISTS `gpotb122`;
CREATE TABLE IF NOT EXISTS `gpotb122` (
  `CodeHistoriqueSysteme` varchar(20) NOT NULL,
  `CodeUtilisateur` varchar(20) DEFAULT NULL,
  `Evenement` varchar(255) DEFAULT NULL,
  `Description` text,
  `DateEvenement` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CodeHistoriqueSysteme`),
  KEY `fk_GPOTB122_GPOTB016` (`CodeUtilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `gpotb002`
--
ALTER TABLE `gpotb002`
  ADD CONSTRAINT `fk_GPOTB002_GPOTB001` FOREIGN KEY (`CodePays`) REFERENCES `gpotb001` (`CodePays`);

--
-- Contraintes pour la table `gpotb003`
--
ALTER TABLE `gpotb003`
  ADD CONSTRAINT `fk_GPOTB003_GPOTB002` FOREIGN KEY (`CodeRegion`) REFERENCES `gpotb002` (`CodeRegion`);

--
-- Contraintes pour la table `gpotb004`
--
ALTER TABLE `gpotb004`
  ADD CONSTRAINT `fk_GPOTB004_GPOTB003` FOREIGN KEY (`CodeDepartement`) REFERENCES `gpotb003` (`CodeDepartement`);

--
-- Contraintes pour la table `gpotb005`
--
ALTER TABLE `gpotb005`
  ADD CONSTRAINT `fk_GPOTB005_GPOTB004` FOREIGN KEY (`CodeCommune`) REFERENCES `gpotb004` (`CodeCommune`);

--
-- Contraintes pour la table `gpotb006`
--
ALTER TABLE `gpotb006`
  ADD CONSTRAINT `fk_GPOTB006_GPOTB005` FOREIGN KEY (`CodeVille`) REFERENCES `gpotb005` (`CodeVille`);

--
-- Contraintes pour la table `gpotb007`
--
ALTER TABLE `gpotb007`
  ADD CONSTRAINT `fk_GPOTB007_GPOTB006` FOREIGN KEY (`CodeQuartier`) REFERENCES `gpotb006` (`CodeQuartier`);

--
-- Contraintes pour la table `gpotb015`
--
ALTER TABLE `gpotb015`
  ADD CONSTRAINT `fk_GPOTB015_GPOTB007` FOREIGN KEY (`CodeAdresse`) REFERENCES `gpotb007` (`CodeAdresse`),
  ADD CONSTRAINT `fk_GPOTB015_GPOTB011` FOREIGN KEY (`CodeTypeOrganisation`) REFERENCES `gpotb011` (`CodeTypeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB015_GPOTB012` FOREIGN KEY (`CodeCategorieOrganisation`) REFERENCES `gpotb012` (`CodeCategorieOrganisation`),
  ADD CONSTRAINT `fk_GPOTB015_GPOTB013` FOREIGN KEY (`CodeStatutOrganisation`) REFERENCES `gpotb013` (`CodeStatutOrganisation`),
  ADD CONSTRAINT `fk_GPOTB015_GPOTB014` FOREIGN KEY (`CodeSecteurActivite`) REFERENCES `gpotb014` (`CodeSecteurActivite`);

--
-- Contraintes pour la table `gpotb016`
--
ALTER TABLE `gpotb016`
  ADD CONSTRAINT `fk_GPOTB016_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`);

--
-- Contraintes pour la table `gpotb018`
--
ALTER TABLE `gpotb018`
  ADD CONSTRAINT `fk_GPOTB018_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB018_GPOTB017` FOREIGN KEY (`CodeGroupe`) REFERENCES `gpotb017` (`CodeGroupe`);

--
-- Contraintes pour la table `gpotb023`
--
ALTER TABLE `gpotb023`
  ADD CONSTRAINT `fk_GPOTB023_GPOTB022` FOREIGN KEY (`CodeMenu`) REFERENCES `gpotb022` (`CodeMenu`);

--
-- Contraintes pour la table `gpotb024`
--
ALTER TABLE `gpotb024`
  ADD CONSTRAINT `fk_GPOTB024_GPOTB017` FOREIGN KEY (`CodeGroupe`) REFERENCES `gpotb017` (`CodeGroupe`),
  ADD CONSTRAINT `fk_GPOTB024_GPOTB022` FOREIGN KEY (`CodeMenu`) REFERENCES `gpotb022` (`CodeMenu`);

--
-- Contraintes pour la table `gpotb025`
--
ALTER TABLE `gpotb025`
  ADD CONSTRAINT `fk_GPOTB025_GPOTB017` FOREIGN KEY (`CodeGroupe`) REFERENCES `gpotb017` (`CodeGroupe`),
  ADD CONSTRAINT `fk_GPOTB025_GPOTB021` FOREIGN KEY (`CodePermission`) REFERENCES `gpotb021` (`CodePermission`);

--
-- Contraintes pour la table `gpotb026`
--
ALTER TABLE `gpotb026`
  ADD CONSTRAINT `fk_GPOTB026_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`);

--
-- Contraintes pour la table `gpotb027`
--
ALTER TABLE `gpotb027`
  ADD CONSTRAINT `fk_GPOTB027_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`);

--
-- Contraintes pour la table `gpotb028`
--
ALTER TABLE `gpotb028`
  ADD CONSTRAINT `fk_GPOTB028_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`);

--
-- Contraintes pour la table `gpotb030`
--
ALTER TABLE `gpotb030`
  ADD CONSTRAINT `fk_GPOTB030_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`);

--
-- Contraintes pour la table `gpotb031`
--
ALTER TABLE `gpotb031`
  ADD CONSTRAINT `fk_GPOTB031_GPOTB017` FOREIGN KEY (`CodeGroupe`) REFERENCES `gpotb017` (`CodeGroupe`),
  ADD CONSTRAINT `fk_GPOTB031_GPOTB020` FOREIGN KEY (`CodeRole`) REFERENCES `gpotb020` (`CodeRole`);

--
-- Contraintes pour la table `gpotb032`
--
ALTER TABLE `gpotb032`
  ADD CONSTRAINT `fk_GPOTB032_GPOTB007` FOREIGN KEY (`CodeAdresse`) REFERENCES `gpotb007` (`CodeAdresse`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB033` FOREIGN KEY (`CodeTypeMembre`) REFERENCES `gpotb033` (`CodeTypeMembre`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB034` FOREIGN KEY (`CodeSexe`) REFERENCES `gpotb034` (`CodeSexe`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB035` FOREIGN KEY (`CodeSituationMatrimoniale`) REFERENCES `gpotb035` (`CodeSituationMatrimoniale`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB036` FOREIGN KEY (`CodeProfession`) REFERENCES `gpotb036` (`CodeProfession`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB037` FOREIGN KEY (`CodeNiveauInstruction`) REFERENCES `gpotb037` (`CodeNiveauInstruction`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB042` FOREIGN KEY (`CodeStatutMembre`) REFERENCES `gpotb042` (`CodeStatutMembre`),
  ADD CONSTRAINT `fk_GPOTB032_GPOTB043` FOREIGN KEY (`CodeFonctionMembre`) REFERENCES `gpotb043` (`CodeFonctionMembre`);

--
-- Contraintes pour la table `gpotb039`
--
ALTER TABLE `gpotb039`
  ADD CONSTRAINT `fk_GPOTB039_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB039_GPOTB038` FOREIGN KEY (`CodeTypePiece`) REFERENCES `gpotb038` (`CodeTypePiece`);

--
-- Contraintes pour la table `gpotb040`
--
ALTER TABLE `gpotb040`
  ADD CONSTRAINT `fk_GPOTB040_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB040_GPOTB041` FOREIGN KEY (`CodeLienParente`) REFERENCES `gpotb041` (`CodeLienParente`);

--
-- Contraintes pour la table `gpotb044`
--
ALTER TABLE `gpotb044`
  ADD CONSTRAINT `fk_GPOTB044_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB044_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`);

--
-- Contraintes pour la table `gpotb046`
--
ALTER TABLE `gpotb046`
  ADD CONSTRAINT `fk_GPOTB046_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB046_GPOTB045` FOREIGN KEY (`CodeTypeCotisation`) REFERENCES `gpotb045` (`CodeTypeCotisation`);

--
-- Contraintes pour la table `gpotb047`
--
ALTER TABLE `gpotb047`
  ADD CONSTRAINT `fk_GPOTB047_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB047_GPOTB046` FOREIGN KEY (`CodeCotisation`) REFERENCES `gpotb046` (`CodeCotisation`),
  ADD CONSTRAINT `fk_GPOTB047_GPOTB048` FOREIGN KEY (`CodeModePaiement`) REFERENCES `gpotb048` (`CodeModePaiement`);

--
-- Contraintes pour la table `gpotb049`
--
ALTER TABLE `gpotb049`
  ADD CONSTRAINT `fk_GPOTB049_GPOTB047` FOREIGN KEY (`CodePaiementCotisation`) REFERENCES `gpotb047` (`CodePaiementCotisation`);

--
-- Contraintes pour la table `gpotb050`
--
ALTER TABLE `gpotb050`
  ADD CONSTRAINT `fk_GPOTB050_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB050_GPOTB046` FOREIGN KEY (`CodeCotisation`) REFERENCES `gpotb046` (`CodeCotisation`);

--
-- Contraintes pour la table `gpotb051`
--
ALTER TABLE `gpotb051`
  ADD CONSTRAINT `fk_GPOTB051_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB051_GPOTB046` FOREIGN KEY (`CodeCotisation`) REFERENCES `gpotb046` (`CodeCotisation`);

--
-- Contraintes pour la table `gpotb052`
--
ALTER TABLE `gpotb052`
  ADD CONSTRAINT `fk_GPOTB052_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB052_GPOTB046` FOREIGN KEY (`CodeCotisation`) REFERENCES `gpotb046` (`CodeCotisation`);

--
-- Contraintes pour la table `gpotb054`
--
ALTER TABLE `gpotb054`
  ADD CONSTRAINT `fk_GPOTB054_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB054_GPOTB053` FOREIGN KEY (`CodeTypeDecaissement`) REFERENCES `gpotb053` (`CodeTypeDecaissement`),
  ADD CONSTRAINT `fk_GPOTB054_GPOTB058` FOREIGN KEY (`CodeBeneficiaireDecaissement`) REFERENCES `gpotb058` (`CodeBeneficiaireDecaissement`);

--
-- Contraintes pour la table `gpotb055`
--
ALTER TABLE `gpotb055`
  ADD CONSTRAINT `fk_GPOTB055_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB055_GPOTB054` FOREIGN KEY (`CodeDemandeDecaissement`) REFERENCES `gpotb054` (`CodeDemandeDecaissement`);

--
-- Contraintes pour la table `gpotb056`
--
ALTER TABLE `gpotb056`
  ADD CONSTRAINT `fk_GPOTB056_GPOTB054` FOREIGN KEY (`CodeDemandeDecaissement`) REFERENCES `gpotb054` (`CodeDemandeDecaissement`),
  ADD CONSTRAINT `fk_GPOTB056_GPOTB059` FOREIGN KEY (`CodeModeDecaissement`) REFERENCES `gpotb059` (`CodeModeDecaissement`);

--
-- Contraintes pour la table `gpotb057`
--
ALTER TABLE `gpotb057`
  ADD CONSTRAINT `fk_GPOTB057_GPOTB056` FOREIGN KEY (`CodeDecaissement`) REFERENCES `gpotb056` (`CodeDecaissement`);

--
-- Contraintes pour la table `gpotb058`
--
ALTER TABLE `gpotb058`
  ADD CONSTRAINT `fk_GPOTB058_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`);

--
-- Contraintes pour la table `gpotb060`
--
ALTER TABLE `gpotb060`
  ADD CONSTRAINT `fk_GPOTB060_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB060_GPOTB056` FOREIGN KEY (`CodeDecaissement`) REFERENCES `gpotb056` (`CodeDecaissement`);

--
-- Contraintes pour la table `gpotb063`
--
ALTER TABLE `gpotb063`
  ADD CONSTRAINT `fk_GPOTB063_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB063_GPOTB061` FOREIGN KEY (`CodeTypeOpportunite`) REFERENCES `gpotb061` (`CodeTypeOpportunite`),
  ADD CONSTRAINT `fk_GPOTB063_GPOTB062` FOREIGN KEY (`CodeDomaineOpportunite`) REFERENCES `gpotb062` (`CodeDomaineOpportunite`);

--
-- Contraintes pour la table `gpotb064`
--
ALTER TABLE `gpotb064`
  ADD CONSTRAINT `fk_GPOTB064_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB064_GPOTB063` FOREIGN KEY (`CodeOpportunite`) REFERENCES `gpotb063` (`CodeOpportunite`);

--
-- Contraintes pour la table `gpotb065`
--
ALTER TABLE `gpotb065`
  ADD CONSTRAINT `fk_GPOTB065_GPOTB063` FOREIGN KEY (`CodeOpportunite`) REFERENCES `gpotb063` (`CodeOpportunite`),
  ADD CONSTRAINT `fk_GPOTB065_GPOTB064` FOREIGN KEY (`CodeBeneficiaireOpportunite`) REFERENCES `gpotb064` (`CodeBeneficiaireOpportunite`),
  ADD CONSTRAINT `fk_GPOTB065_GPOTB067` FOREIGN KEY (`CodeStatutCandidature`) REFERENCES `gpotb067` (`CodeStatutCandidature`);

--
-- Contraintes pour la table `gpotb066`
--
ALTER TABLE `gpotb066`
  ADD CONSTRAINT `fk_GPOTB066_GPOTB065` FOREIGN KEY (`CodeCandidature`) REFERENCES `gpotb065` (`CodeCandidature`);

--
-- Contraintes pour la table `gpotb068`
--
ALTER TABLE `gpotb068`
  ADD CONSTRAINT `fk_GPOTB068_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB068_GPOTB063` FOREIGN KEY (`CodeOpportunite`) REFERENCES `gpotb063` (`CodeOpportunite`);

--
-- Contraintes pour la table `gpotb070`
--
ALTER TABLE `gpotb070`
  ADD CONSTRAINT `fk_GPOTB070_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB070_GPOTB069` FOREIGN KEY (`CodeTypeReunion`) REFERENCES `gpotb069` (`CodeTypeReunion`);

--
-- Contraintes pour la table `gpotb071`
--
ALTER TABLE `gpotb071`
  ADD CONSTRAINT `fk_GPOTB071_GPOTB070` FOREIGN KEY (`CodeReunion`) REFERENCES `gpotb070` (`CodeReunion`);

--
-- Contraintes pour la table `gpotb072`
--
ALTER TABLE `gpotb072`
  ADD CONSTRAINT `fk_GPOTB072_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB072_GPOTB070` FOREIGN KEY (`CodeReunion`) REFERENCES `gpotb070` (`CodeReunion`);

--
-- Contraintes pour la table `gpotb073`
--
ALTER TABLE `gpotb073`
  ADD CONSTRAINT `fk_GPOTB073_GPOTB072` FOREIGN KEY (`CodeParticipantReunion`) REFERENCES `gpotb072` (`CodeParticipantReunion`);

--
-- Contraintes pour la table `gpotb074`
--
ALTER TABLE `gpotb074`
  ADD CONSTRAINT `fk_GPOTB074_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB074_GPOTB070` FOREIGN KEY (`CodeReunion`) REFERENCES `gpotb070` (`CodeReunion`);

--
-- Contraintes pour la table `gpotb075`
--
ALTER TABLE `gpotb075`
  ADD CONSTRAINT `fk_GPOTB075_GPOTB070` FOREIGN KEY (`CodeReunion`) REFERENCES `gpotb070` (`CodeReunion`);

--
-- Contraintes pour la table `gpotb076`
--
ALTER TABLE `gpotb076`
  ADD CONSTRAINT `fk_GPOTB076_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB076_GPOTB070` FOREIGN KEY (`CodeReunion`) REFERENCES `gpotb070` (`CodeReunion`);

--
-- Contraintes pour la table `gpotb078`
--
ALTER TABLE `gpotb078`
  ADD CONSTRAINT `fk_GPOTB078_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB078_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB078_GPOTB077` FOREIGN KEY (`CodeTypeAide`) REFERENCES `gpotb077` (`CodeTypeAide`);

--
-- Contraintes pour la table `gpotb079`
--
ALTER TABLE `gpotb079`
  ADD CONSTRAINT `fk_GPOTB079_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB079_GPOTB078` FOREIGN KEY (`CodeDemandeAide`) REFERENCES `gpotb078` (`CodeDemandeAide`);

--
-- Contraintes pour la table `gpotb080`
--
ALTER TABLE `gpotb080`
  ADD CONSTRAINT `fk_GPOTB080_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB080_GPOTB078` FOREIGN KEY (`CodeDemandeAide`) REFERENCES `gpotb078` (`CodeDemandeAide`);

--
-- Contraintes pour la table `gpotb081`
--
ALTER TABLE `gpotb081`
  ADD CONSTRAINT `fk_GPOTB081_GPOTB078` FOREIGN KEY (`CodeDemandeAide`) REFERENCES `gpotb078` (`CodeDemandeAide`);

--
-- Contraintes pour la table `gpotb082`
--
ALTER TABLE `gpotb082`
  ADD CONSTRAINT `fk_GPOTB082_GPOTB081` FOREIGN KEY (`CodeAide`) REFERENCES `gpotb081` (`CodeAide`);

--
-- Contraintes pour la table `gpotb083`
--
ALTER TABLE `gpotb083`
  ADD CONSTRAINT `fk_GPOTB083_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB083_GPOTB081` FOREIGN KEY (`CodeAide`) REFERENCES `gpotb081` (`CodeAide`);

--
-- Contraintes pour la table `gpotb084`
--
ALTER TABLE `gpotb084`
  ADD CONSTRAINT `fk_GPOTB084_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB084_GPOTB081` FOREIGN KEY (`CodeAide`) REFERENCES `gpotb081` (`CodeAide`);

--
-- Contraintes pour la table `gpotb086`
--
ALTER TABLE `gpotb086`
  ADD CONSTRAINT `fk_GPOTB086_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB086_GPOTB085` FOREIGN KEY (`CodeTypeProjet`) REFERENCES `gpotb085` (`CodeTypeProjet`);

--
-- Contraintes pour la table `gpotb087`
--
ALTER TABLE `gpotb087`
  ADD CONSTRAINT `fk_GPOTB087_GPOTB086` FOREIGN KEY (`CodeProjet`) REFERENCES `gpotb086` (`CodeProjet`);

--
-- Contraintes pour la table `gpotb088`
--
ALTER TABLE `gpotb088`
  ADD CONSTRAINT `fk_GPOTB088_GPOTB087` FOREIGN KEY (`CodeActiviteProjet`) REFERENCES `gpotb087` (`CodeActiviteProjet`);

--
-- Contraintes pour la table `gpotb089`
--
ALTER TABLE `gpotb089`
  ADD CONSTRAINT `fk_GPOTB089_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB089_GPOTB086` FOREIGN KEY (`CodeProjet`) REFERENCES `gpotb086` (`CodeProjet`);

--
-- Contraintes pour la table `gpotb090`
--
ALTER TABLE `gpotb090`
  ADD CONSTRAINT `fk_GPOTB090_GPOTB086` FOREIGN KEY (`CodeProjet`) REFERENCES `gpotb086` (`CodeProjet`);

--
-- Contraintes pour la table `gpotb091`
--
ALTER TABLE `gpotb091`
  ADD CONSTRAINT `fk_GPOTB091_GPOTB086` FOREIGN KEY (`CodeProjet`) REFERENCES `gpotb086` (`CodeProjet`);

--
-- Contraintes pour la table `gpotb092`
--
ALTER TABLE `gpotb092`
  ADD CONSTRAINT `fk_GPOTB092_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB092_GPOTB086` FOREIGN KEY (`CodeProjet`) REFERENCES `gpotb086` (`CodeProjet`);

--
-- Contraintes pour la table `gpotb093`
--
ALTER TABLE `gpotb093`
  ADD CONSTRAINT `fk_GPOTB093_GPOTB086` FOREIGN KEY (`CodeProjet`) REFERENCES `gpotb086` (`CodeProjet`);

--
-- Contraintes pour la table `gpotb094`
--
ALTER TABLE `gpotb094`
  ADD CONSTRAINT `fk_GPOTB094_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB094_GPOTB086` FOREIGN KEY (`CodeProjet`) REFERENCES `gpotb086` (`CodeProjet`);

--
-- Contraintes pour la table `gpotb096`
--
ALTER TABLE `gpotb096`
  ADD CONSTRAINT `fk_GPOTB096_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB096_GPOTB095` FOREIGN KEY (`CodeTypeEvenement`) REFERENCES `gpotb095` (`CodeTypeEvenement`);

--
-- Contraintes pour la table `gpotb097`
--
ALTER TABLE `gpotb097`
  ADD CONSTRAINT `fk_GPOTB097_GPOTB096` FOREIGN KEY (`CodeEvenement`) REFERENCES `gpotb096` (`CodeEvenement`);

--
-- Contraintes pour la table `gpotb099`
--
ALTER TABLE `gpotb099`
  ADD CONSTRAINT `fk_GPOTB099_GPOTB096` FOREIGN KEY (`CodeEvenement`) REFERENCES `gpotb096` (`CodeEvenement`),
  ADD CONSTRAINT `fk_GPOTB099_GPOTB098` FOREIGN KEY (`CodeIntervenant`) REFERENCES `gpotb098` (`CodeIntervenant`);

--
-- Contraintes pour la table `gpotb100`
--
ALTER TABLE `gpotb100`
  ADD CONSTRAINT `fk_GPOTB100_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB100_GPOTB096` FOREIGN KEY (`CodeEvenement`) REFERENCES `gpotb096` (`CodeEvenement`);

--
-- Contraintes pour la table `gpotb101`
--
ALTER TABLE `gpotb101`
  ADD CONSTRAINT `fk_GPOTB101_GPOTB100` FOREIGN KEY (`CodeInscriptionEvenement`) REFERENCES `gpotb100` (`CodeInscriptionEvenement`);

--
-- Contraintes pour la table `gpotb102`
--
ALTER TABLE `gpotb102`
  ADD CONSTRAINT `fk_GPOTB102_GPOTB032` FOREIGN KEY (`CodeMembre`) REFERENCES `gpotb032` (`CodeMembre`),
  ADD CONSTRAINT `fk_GPOTB102_GPOTB096` FOREIGN KEY (`CodeEvenement`) REFERENCES `gpotb096` (`CodeEvenement`);

--
-- Contraintes pour la table `gpotb103`
--
ALTER TABLE `gpotb103`
  ADD CONSTRAINT `fk_GPOTB103_GPOTB096` FOREIGN KEY (`CodeEvenement`) REFERENCES `gpotb096` (`CodeEvenement`);

--
-- Contraintes pour la table `gpotb104`
--
ALTER TABLE `gpotb104`
  ADD CONSTRAINT `fk_GPOTB104_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB104_GPOTB096` FOREIGN KEY (`CodeEvenement`) REFERENCES `gpotb096` (`CodeEvenement`);

--
-- Contraintes pour la table `gpotb106`
--
ALTER TABLE `gpotb106`
  ADD CONSTRAINT `fk_GPOTB106_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`),
  ADD CONSTRAINT `fk_GPOTB106_GPOTB105` FOREIGN KEY (`CodeTypeNotification`) REFERENCES `gpotb105` (`CodeTypeNotification`);

--
-- Contraintes pour la table `gpotb107`
--
ALTER TABLE `gpotb107`
  ADD CONSTRAINT `fk_GPOTB107_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB107_GPOTB106` FOREIGN KEY (`CodeNotification`) REFERENCES `gpotb106` (`CodeNotification`);

--
-- Contraintes pour la table `gpotb108`
--
ALTER TABLE `gpotb108`
  ADD CONSTRAINT `fk_GPOTB108_GPOTB016_DEST` FOREIGN KEY (`CodeUtilisateurDestinataire`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB108_GPOTB016_EXP` FOREIGN KEY (`CodeUtilisateurExpediteur`) REFERENCES `gpotb016` (`CodeUtilisateur`);

--
-- Contraintes pour la table `gpotb110`
--
ALTER TABLE `gpotb110`
  ADD CONSTRAINT `fk_GPOTB110_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`),
  ADD CONSTRAINT `fk_GPOTB110_GPOTB109` FOREIGN KEY (`CodeConversation`) REFERENCES `gpotb109` (`CodeConversation`);

--
-- Contraintes pour la table `gpotb111`
--
ALTER TABLE `gpotb111`
  ADD CONSTRAINT `fk_GPOTB111_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`);

--
-- Contraintes pour la table `gpotb112`
--
ALTER TABLE `gpotb112`
  ADD CONSTRAINT `fk_GPOTB112_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`);

--
-- Contraintes pour la table `gpotb114`
--
ALTER TABLE `gpotb114`
  ADD CONSTRAINT `fk_GPOTB114_GPOTB015` FOREIGN KEY (`CodeOrganisation`) REFERENCES `gpotb015` (`CodeOrganisation`);

--
-- Contraintes pour la table `gpotb115`
--
ALTER TABLE `gpotb115`
  ADD CONSTRAINT `fk_GPOTB115_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`);

--
-- Contraintes pour la table `gpotb116`
--
ALTER TABLE `gpotb116`
  ADD CONSTRAINT `fk_GPOTB116_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`);

--
-- Contraintes pour la table `gpotb118`
--
ALTER TABLE `gpotb118`
  ADD CONSTRAINT `fk_GPOTB118_GPOTB117` FOREIGN KEY (`CodeSauvegarde`) REFERENCES `gpotb117` (`CodeSauvegarde`);

--
-- Contraintes pour la table `gpotb120`
--
ALTER TABLE `gpotb120`
  ADD CONSTRAINT `fk_GPOTB120_GPOTB119` FOREIGN KEY (`CodeTableauBord`) REFERENCES `gpotb119` (`CodeTableauBord`);

--
-- Contraintes pour la table `gpotb122`
--
ALTER TABLE `gpotb122`
  ADD CONSTRAINT `fk_GPOTB122_GPOTB016` FOREIGN KEY (`CodeUtilisateur`) REFERENCES `gpotb016` (`CodeUtilisateur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
