/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: location_voitures
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorie` (
  `id_categorie` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom_categorie` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_categorie`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorie`
--

LOCK TABLES `categorie` WRITE;
/*!40000 ALTER TABLE `categorie` DISABLE KEYS */;
INSERT INTO `categorie` VALUES
(1,'Citadine','Petite voiture pour la ville'),
(2,'Berline','Confort pour les longs trajets'),
(3,'SUV','Grande voiture familiale');
/*!40000 ALTER TABLE `categorie` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client`
--

DROP TABLE IF EXISTS `client`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `client` (
  `id_client` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `CIN` varchar(255) NOT NULL,
  `telephone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `numero_permis` varchar(255) NOT NULL,
  PRIMARY KEY (`id_client`),
  UNIQUE KEY `client_cin_unique` (`CIN`),
  UNIQUE KEY `client_numero_permis_unique` (`numero_permis`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client`
--

LOCK TABLES `client` WRITE;
/*!40000 ALTER TABLE `client` DISABLE KEYS */;
INSERT INTO `client` VALUES
(1,'Alami','Sara','AA111111','0600000001','sara@example.com','Rabat','P-0001'),
(2,'Idrissi','Omar','BB222222','0600000002','omar@example.com','Salé','P-0002');
/*!40000 ALTER TABLE `client` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contrat_location`
--

DROP TABLE IF EXISTS `contrat_location`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contrat_location` (
  `id_contrat` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date_signature` date NOT NULL,
  `montant_caution` decimal(10,2) NOT NULL,
  `conditions` text DEFAULT NULL,
  `id_reservation` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id_contrat`),
  UNIQUE KEY `contrat_location_id_reservation_unique` (`id_reservation`),
  CONSTRAINT `contrat_location_id_reservation_foreign` FOREIGN KEY (`id_reservation`) REFERENCES `reservation` (`id_reservation`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contrat_location`
--

LOCK TABLES `contrat_location` WRITE;
/*!40000 ALTER TABLE `contrat_location` DISABLE KEYS */;
INSERT INTO `contrat_location` VALUES
(1,'2026-12-19',3000.00,NULL,1),
(2,'2026-12-27',3000.00,NULL,2);
/*!40000 ALTER TABLE `contrat_location` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `entretien`
--

DROP TABLE IF EXISTS `entretien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `entretien` (
  `id_entretien` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date_entretien` date NOT NULL,
  `description` varchar(255) NOT NULL,
  `cout` decimal(10,2) NOT NULL,
  `id_voiture` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id_entretien`),
  KEY `entretien_id_voiture_foreign` (`id_voiture`),
  CONSTRAINT `entretien_id_voiture_foreign` FOREIGN KEY (`id_voiture`) REFERENCES `voiture` (`id_voiture`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `entretien`
--

LOCK TABLES `entretien` WRITE;
/*!40000 ALTER TABLE `entretien` DISABLE KEYS */;
INSERT INTO `entretien` VALUES
(1,'2026-12-29','Vidange et freins',1200.00,3);
/*!40000 ALTER TABLE `entretien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'creer_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `paiement` (
  `id_paiement` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `montant` decimal(10,2) NOT NULL,
  `date_paiement` date NOT NULL,
  `mode_paiement` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'payé',
  `id_contrat` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id_paiement`),
  KEY `paiement_id_contrat_foreign` (`id_contrat`),
  CONSTRAINT `paiement_id_contrat_foreign` FOREIGN KEY (`id_contrat`) REFERENCES `contrat_location` (`id_contrat`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paiement`
--

LOCK TABLES `paiement` WRITE;
/*!40000 ALTER TABLE `paiement` DISABLE KEYS */;
INSERT INTO `paiement` VALUES
(1,900.00,'2026-12-19','carte','payé',1),
(2,500.00,'2026-12-27','espèces','payé',2);
/*!40000 ALTER TABLE `paiement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation` (
  `id_reservation` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'en attente',
  `montant_estime` decimal(10,2) NOT NULL,
  `id_client` bigint(20) unsigned NOT NULL,
  `id_voiture` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id_reservation`),
  KEY `reservation_id_client_foreign` (`id_client`),
  KEY `reservation_id_voiture_foreign` (`id_voiture`),
  CONSTRAINT `reservation_id_client_foreign` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  CONSTRAINT `reservation_id_voiture_foreign` FOREIGN KEY (`id_voiture`) REFERENCES `voiture` (`id_voiture`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation`
--

LOCK TABLES `reservation` WRITE;
/*!40000 ALTER TABLE `reservation` DISABLE KEYS */;
INSERT INTO `reservation` VALUES
(1,'2026-12-19','2026-12-22','terminée',900.00,1,1),
(2,'2026-12-27','2027-01-01','confirmée',1400.00,2,2);
/*!40000 ALTER TABLE `reservation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retour_voiture`
--

DROP TABLE IF EXISTS `retour_voiture`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `retour_voiture` (
  `id_retour` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date_retour` date NOT NULL,
  `kilometrage_retour` int(10) unsigned NOT NULL,
  `etat_voiture` varchar(255) NOT NULL,
  `frais_supplementaires` decimal(10,2) NOT NULL DEFAULT 0.00,
  `id_contrat` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id_retour`),
  UNIQUE KEY `retour_voiture_id_contrat_unique` (`id_contrat`),
  CONSTRAINT `retour_voiture_id_contrat_foreign` FOREIGN KEY (`id_contrat`) REFERENCES `contrat_location` (`id_contrat`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retour_voiture`
--

LOCK TABLES `retour_voiture` WRITE;
/*!40000 ALTER TABLE `retour_voiture` DISABLE KEYS */;
INSERT INTO `retour_voiture` VALUES
(1,'2026-12-22',42600,'bon',0.00,1);
/*!40000 ALTER TABLE `retour_voiture` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'agence@example.com','$2y$12$zscSIl8IekqiTVUMnysyy.JxK4tKx67VvuT9bAEND5lELi3lR67DC');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `voiture`
--

DROP TABLE IF EXISTS `voiture`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voiture` (
  `id_voiture` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `marque` varchar(255) NOT NULL,
  `modele` varchar(255) NOT NULL,
  `immatriculation` varchar(255) NOT NULL,
  `annee` year(4) NOT NULL,
  `kilometrage` int(10) unsigned NOT NULL DEFAULT 0,
  `prix_jour` decimal(8,2) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'disponible',
  `id_categorie` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id_voiture`),
  UNIQUE KEY `voiture_immatriculation_unique` (`immatriculation`),
  KEY `voiture_id_categorie_foreign` (`id_categorie`),
  CONSTRAINT `voiture_id_categorie_foreign` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id_categorie`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `voiture`
--

LOCK TABLES `voiture` WRITE;
/*!40000 ALTER TABLE `voiture` DISABLE KEYS */;
INSERT INTO `voiture` VALUES
(1,'Renault','Clio','12345-A-1',2023,42600,300.00,'disponible',1),
(2,'Dacia','Logan','23456-B-1',2024,18000,280.00,'louée',2),
(3,'Hyundai','Tucson','34567-D-6',2022,65000,600.00,'entretien',3),
(4,'Dacia','Duster','45678-A-26',2024,21000,450.00,'disponible',3);
/*!40000 ALTER TABLE `voiture` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
