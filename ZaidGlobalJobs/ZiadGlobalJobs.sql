-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ZaidGlobalJobs
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `applicantform`
--

DROP TABLE IF EXISTS `applicantform`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `applicantform` (
  `ApplicantID` int(11) NOT NULL AUTO_INCREMENT,
  `JobID` int(11) DEFAULT NULL,
  `JobName` varchar(30) DEFAULT NULL,
  `Applicant_Name` varchar(50) DEFAULT NULL,
  `Skills` varchar(30) DEFAULT NULL,
  `Docoments` varchar(100) DEFAULT NULL,
  `FinancialDocs` varchar(100) DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ApplicantID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applicantform`
--

LOCK TABLES `applicantform` WRITE;
/*!40000 ALTER TABLE `applicantform` DISABLE KEYS */;
/*!40000 ALTER TABLE `applicantform` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobpostings`
--

DROP TABLE IF EXISTS `jobpostings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobpostings` (
  `JobID` int(11) NOT NULL AUTO_INCREMENT,
  `CompanyName` varchar(100) NOT NULL,
  `JobTitle` varchar(100) NOT NULL,
  `Description` text NOT NULL,
  `DateOfPosting` date NOT NULL,
  `NumberOfVacancies` int(11) DEFAULT 1,
  `RequiredSkills` varchar(255) NOT NULL,
  `SalaryRange` varchar(50) DEFAULT NULL,
  `JobLocation` varchar(100) NOT NULL,
  `JobType` enum('Full-Time','Part-Time','Remote','Internship','Contract') DEFAULT 'Full-Time',
  `ReferenceImage` varchar(150) DEFAULT NULL,
  `ApplicationDeadline` date NOT NULL,
  PRIMARY KEY (`JobID`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobpostings`
--

LOCK TABLES `jobpostings` WRITE;
/*!40000 ALTER TABLE `jobpostings` DISABLE KEYS */;
INSERT INTO `jobpostings` VALUES (1,'','','','0000-00-00',0,'','','','','','0000-00-00'),(2,'Ammad Ltd','IT Engeneer','dakjfdajfadkjhfajdhfjkdahfljadhfluaihfjadfajkd','2025-11-05',0,'c++','','','Full-Time','','0000-00-00'),(3,'Ammad Ltd','IT Engeneer','dakjfdajfadkjhfajdhfjkdahfljadhfluaihfjadfajkd','2025-11-05',0,'c++','','','Full-Time','','0000-00-00');
/*!40000 ALTER TABLE `jobpostings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `UserID` int(11) NOT NULL AUTO_INCREMENT,
  `UserType` varchar(30) DEFAULT NULL,
  `Name` varchar(30) DEFAULT NULL,
  `Email` varchar(30) DEFAULT NULL,
  `CNIC` int(11) DEFAULT NULL,
  `Address` text DEFAULT NULL,
  `Gender` varchar(30) DEFAULT NULL,
  `Phone` varchar(11) DEFAULT NULL,
  `ProfilePicture` varchar(50) DEFAULT NULL,
  `Password` varchar(8) DEFAULT NULL,
  `Remember_me_Key` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`UserID`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'JobOwner','AMMAD AHMAD','ammad@gmil.com',17201,'Railway Colony Nowshera Cantt','male','03359002887','ProfilePic/dp_1762355783.jpg','Ammad123','cf734397af8e47a373d120acb4f9bb69709a2187936df8b03f'),(2,'admin','Ammad','ammad@gmil.com',17201,'House AB Block 22 Railway Station colony Nowshera Cantt KP','male','03251788419','ProfilePic/dp_1762356063.jpg','',NULL),(3,'admin','Ammad','ammad@gmil.com',17201,'House AB Block 22 Railway Station colony Nowshera Cantt KP','male','03251788419','ProfilePic/dp_1762357945.jpg','',NULL),(4,'JobOwner','Moiz ','moiz@gmail.com',17201,'Railway Colony Nowshera Cantt','male','03359002887','ProfilePic/dp_1762591002.jpg','moiz1234',NULL),(5,'JobOwner','Ayesha','ayesha@gmail.com',17201,'Railway Colony Nowshera Cantt','male','03359002887','ProfilePic/dp_1762591194.jpg','ayesha12',NULL),(6,'Applicant','AMMAD AHMAD','asad123@gmail.com',17201,'Railway Colony Nowshera Cantt','male','03359002887','ProfilePic/dp_1762591351.jpg','0987654',NULL),(7,'JobOwner','AMMAD AHMAD','khan@gmial.com',17201,'Railway Colony Nowshera Cantt','male','03359002887','ProfilePic/dp_1762591412.jpg','1234567',NULL),(8,'JobOwner','khan','khan@gmial.com',17201,'Railway Colony Nowshera Cantt','male','03359002887','ProfilePic/dp_1762591552.jpg','12345678',NULL),(9,'Admin','Yaseen Khan','yaseen@gmial.com',17201,'Railway station Nowshera cantt','male','03126547896','ProfilePic/dp_1763996392.jpg','yaseen12',NULL),(10,'Agent','AMMAD AHMAD','ammad@gmil.com',17201,'Railway Colony Nowshera Cantt','male','03359002887','ProfilePic/dp_1763997685.jpg','Ammad987',NULL);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-28 21:34:24
