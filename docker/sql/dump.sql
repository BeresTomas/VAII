/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.0.2-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: vaiicko_db
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB-ubu2604

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_categories_id_fk` (`parent_id`),
  CONSTRAINT `categories_categories_id_fk` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (1,'Slovenský Zväz Včelárov','Oficiálne oznamy a diskusie zväzu',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (2,'Začínajúci včelár','Otázky a rady pre začínajúcich včelárov',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (3,'Chov včelích matiek','Odchov, výmena a označovanie matiek',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (4,'Liečenie včiel','Choroby a škodcovia včiel a ich liečenie',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (5,'Včelie produkty','Med, vosk, peľ, propolis a ich spracovanie',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (6,'Bazár','Predaj a kúpa včelstiev, medu a vybavenia',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (7,'Stroje a náradie','Medomety, úle, rámiky a ďalšie vybavenie',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (8,'FAQ','Najčastejšie otázky a odpovede',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (9,'Voľná debata','Priestor na voľnú diskusiu o všetkom okolo včiel a včelárenia – skúsenosti, otázky, tipy aj bežné rozhovory medzi včelármi.',NULL);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (10,'Oznamy zväzu','Správy a oznamy od vedenia zväzu',1);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (11,'Tlačivá a dotácie','Tlačivá, žiadosti a informácie o dotáciách',1);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (12,'Varroáza','Kliešť Varroa a jeho liečenie',4);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (13,'Mor včelieho plodu','Príznaky, hlásenie a opatrenia',4);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (14,'Nosematóza','Hnačkové ochorenie včiel a prevencia',4);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (15,'Predám','Ponuky na predaj',6);
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (16,'Kúpim','Dopyty po kúpe',6);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `text` text NOT NULL,
  `createdAt` datetime NOT NULL,
  `author` varchar(100) NOT NULL,
  `topic_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `posts_topics_id_fk` (`topic_id`),
  CONSTRAINT `posts_topics_id_fk` FOREIGN KEY (`topic_id`) REFERENCES `topics` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (1,'Ja soľ nedávam, kŕmim len čistým sirupom a včelám nič nechýba.','2026-10-20 20:15:00','Fero',1);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (2,'Dnes ráno som skúsil prvú várku so štipkou soli, včely ju zobrali bez problémov.','2026-10-21 09:30:00','Jožo',1);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (3,'Ja dávam naozaj len štipku na päť litrov. Viac by som nedávala, včelám to škodí.','2026-10-21 17:05:00','Anka',1);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (4,'Vôbec nie. Skús najprv chodiť k úľom so skúseným včelárom, možno ťa to chytí.','2026-10-16 08:40:00','Jožo',2);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (5,'Ak ťa to nebaví, radšej ich predaj niekomu, kto sa o ne postará. Včelám to len prospeje.','2026-10-17 19:20:00','Anka',2);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (6,'Úľ daj čeľusťou na juhovýchod a pred neho vysaď živý plot, včely potom vyletia vyššie nad susedov.','2026-10-13 10:05:00','Fero',4);
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `topics`
--

DROP TABLE IF EXISTS `topics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `topics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `text` text NOT NULL,
  `createdAt` datetime NOT NULL,
  `author` varchar(100) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `topics_categories_id_fk` (`category_id`),
  CONSTRAINT `topics_categories_id_fk` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `topics`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `topics` WRITE;
/*!40000 ALTER TABLE `topics` DISABLE KEYS */;
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (1,'Primiešavate aj vy štipku soli do sirupu?','Čítal som, že štipka soli v cukrovom sirupe prospieva včelám, lebo im dodá minerály. Skúšal to už niekto z vás? Koľko soli dávate na liter sirupu a pozorovali ste nejaký rozdiel?','2026-10-20 18:42:00','Jožo',9);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (2,'Som zlý človek, ak nemám rád včely?','Zdedil som po dedovi tri úle, ale včely mám rád skôr z diaľky. Med je super, práca okolo nich ma však nebaví. Mám to skúsiť, alebo úle radšej predať?','2026-10-15 20:10:00','Fero',9);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (3,'Odporučíte spoľahlivý medomet?','Chystám sa kúpiť nový medomet pre 20 včelstiev. Nerezový, ručný alebo elektrický? Ktorú značku máte overenú a čo by ste už druhýkrát nekúpili?','2026-10-24 09:15:00','Anka',9);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (4,'Najlepšie miesto na úľ v záhrade','Na jar chcem postaviť prvý úľ do záhrady pri dome. Kam ho dať, aby mali včely ranné slnko a susedia neboli v ich letovej dráhe?','2026-10-12 16:30:00','Jožo',9);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (5,'Pravidlá fóra','Vitajte na ApiForum. Píšte slušne a k téme. Pred založením novej témy skúste vyhľadať, či už podobná neexistuje. Inzeráty patria do Bazáru.','2026-10-01 08:00:00','Admin',NULL);
/*!40000 ALTER TABLE `topics` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `createdAt` datetime NOT NULL,
  `bio` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_login_unique` (`login`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (1,'Admin','$2y$12$X6jQYfeOxQU2lnqECQjxAOPaDkUJq9tNtwuPSkUImgsD7hWpIe23q','admin','2026-09-01 10:00:00','Správca fóra ApiForum. Starám sa o kategórie, pravidlá a o to, aby fórum bežalo bez problémov.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (2,'Anka','$2y$12$4VT6vY4eiI1CUZu0kYuwb.0J8xlCfMCDXqedmXg.vSBUSdl9PN8Iu','moderator','2026-09-03 18:20:00','Moderátorka fóra. Včelárim 12 rokov na Kysuciach, mám 18 včelstiev v nadstavkových úľoch.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (3,'Jožo','$2y$12$t5fks0FFsMJJ3sccphaUGe7naaa.c6qxM8lEkIm3dxBECJiEvunRi','user','2026-09-10 20:05:00','Včelár z Liptova, začínal som s dvomi úľmi po dedovi. Dnes mám 24 včelstiev a najradšej chovám matky.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (4,'Fero','$2y$12$x8nRO7FozZpkgerIKLbKb.2bWWdiRAAckOrnVlrYfvXVAmdSTIJJ2','user','2026-09-14 07:45:00','Úle som zdedil po dedovi a zatiaľ sa len učím. Zaujíma ma hlavne, ako sa o včely starať čo najjednoduchšie.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (5,'Marta','$2y$12$ZSJfEZyHq.nICe/bJscCfuxMKamXzkDzUOGKnv92kISnLTEvtUoIm','user','2026-09-18 19:30:00','Včelárka z Oravy, mám 8 včelstiev. Med predávam zo dvora a z vlastného vosku robím sviečky.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (6,'Peter','$2y$12$1e9epnpoZy5WFVIw2UMvBesZzZB32c9K/F236lGfpmfFxG7RGOjd2','moderator','2026-09-20 08:15:00','Moderátor a dlhoročný člen SZV. Včelárim od roku 1998, venujem sa hlavne prevencii a liečeniu chorôb včiel.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (7,'Zuzka','$2y$12$.v8bomUdEIfs0J8mAhVmnOE3vHefiNhbnGt67jzMDPNlTwNQ4uFla','user','2026-09-25 21:40:00','Začínajúca včelárka z Trnavy, prvý rok s dvomi včelstvami. Pýtam sa veľa, ďakujem za trpezlivosť.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (8,'Ondrej','$2y$12$9VER4Qg0.UEakQN9GKSB8ekcgrkIjnhLOpd75CRVGDlHXaA63uvNC','user','2026-09-28 17:05:00','Kočovný včelár zo Záhoria, 60 včelstiev. Rád poradím s technikou – medomety, vozíky a úle.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (9,'Lucia','$2y$12$pQynogtsKjq.ILLXx0G.7.P3M4mXSHs28g/SFMG9m/efOiaITnnzu','user','2026-10-02 12:20:00','Biologička a hobby včelárka. Zaujímajú ma včelie produkty – peľ, propolis a materská kašička.');
INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`, `bio`) VALUES (10,'Milan','$2y$12$eO9XTG.1jplJfPCmXFW04Od4i.xVARJAte/4s.7l.jBsfJNZ37zjq','user','2026-10-05 09:50:00','Stolár a včelár z Gemera. Úle a rámiky si vyrábam sám a rád sa podelím o nákresy.');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed
