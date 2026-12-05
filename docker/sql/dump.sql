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
-- Table structure for table `announcement_comments`
--

DROP TABLE IF EXISTS `announcement_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcement_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `text` varchar(500) NOT NULL,
  `createdAt` datetime NOT NULL,
  `author` varchar(100) NOT NULL,
  `announcement_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `announcement_comments_announcements_id_fk` (`announcement_id`),
  CONSTRAINT `announcement_comments_announcements_id_fk` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcement_comments`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `announcement_comments` WRITE;
/*!40000 ALTER TABLE `announcement_comments` DISABLE KEYS */;
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (1,'Vďaka za pripomenutie, liečivá už mám doma.','2026-10-10 16:00:00','Jožo',1);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (2,'Kto je dôverník pre okres Trnava?','2026-10-11 10:00:00','Zuzka',1);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (3,'Zuzka, kontakt nájdeš na stránke svojej ZO, prípadne mi napíš.','2026-10-11 13:00:00','Peter',1);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (4,'Super, idem sa prihlásiť! Bude aj praktická časť?','2026-10-22 11:30:00','Zuzka',2);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (5,'Áno, na jar bude praktická časť priamo na včelnici.','2026-10-22 17:30:00','Peter',2);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (6,'Pri kočovaní to treba nahlásiť aj pri každom presune stanovišťa, nezabudnite.','2026-11-05 19:00:00','Ondrej',3);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (7,'Už mám nahlásené, cez internet to bolo rýchle.','2026-11-06 20:00:00','Marta',3);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (8,'Dostaneme to aj elektronicky?','2026-11-21 08:45:00','Jožo',4);
INSERT INTO `announcement_comments` (`id`, `text`, `createdAt`, `author`, `announcement_id`) VALUES (9,'Áno, predsedovia ZO ho dostanú mailom a môžu ho preposlať členom.','2026-11-21 13:45:00','Peter',4);
/*!40000 ALTER TABLE `announcement_comments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `text` text NOT NULL,
  `createdAt` datetime NOT NULL,
  `author` varchar(100) NOT NULL,
  `type` varchar(20) NOT NULL,
  `pinned` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` (`id`, `title`, `text`, `createdAt`, `author`, `type`, `pinned`) VALUES (1,'Jesenné ošetrenie včelstiev – termíny','Pripomíname, že [b]jesenné ošetrenie proti varroáze[/b] je potrebné vykonať do 15. novembra. Liečivá si vyzdvihnite u svojho dôverníka.','2026-10-10 10:00:00','Peter','termin',0);
INSERT INTO `announcements` (`id`, `title`, `text`, `createdAt`, `author`, `type`, `pinned`) VALUES (2,'Školenie pre začínajúcich včelárov','Zväz organizuje bezplatné školenie pre začínajúcich včelárov. Prihlásiť sa dá do konca novembra na sekretariáte.','2026-10-22 08:30:00','Peter','skolenie',0);
INSERT INTO `announcements` (`id`, `title`, `text`, `createdAt`, `author`, `type`, `pinned`) VALUES (3,'Hlásenie počtu včelstiev','Nezabudnite nahlásiť aktuálny počet včelstiev do centrálneho registra hospodárskych zvierat. Termín je do 31. decembra.','2026-11-05 14:00:00','Admin','termin',1);
INSERT INTO `announcements` (`id`, `title`, `text`, `createdAt`, `author`, `type`, `pinned`) VALUES (4,'Zmena stanov zväzu','Na zjazde boli schválené nové stanovy. Najväčšia zmena sa týka hlasovania delegátov. Plné znenie majú predsedovia ZO.','2026-11-20 17:45:00','Peter','zvaz',0);
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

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
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`) VALUES (10,'Oznamy','Správy a oznamy od vedenia zväzu a fóra',NULL);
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
-- Table structure for table `photos`
--

DROP TABLE IF EXISTS `photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `photos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `createdAt` datetime NOT NULL,
  `author` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photos`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `photos` WRITE;
/*!40000 ALTER TABLE `photos` DISABLE KEYS */;
INSERT INTO `photos` (`id`, `title`, `description`, `filename`, `createdAt`, `author`) VALUES (1,'Úle na lúke pod lesom','Rad farebných úľov na slnečnej lúke. Foto: Myrabella, CC BY-SA 3.0, Wikimedia Commons.','demo-ule.jpg','2026-10-12 15:00:00','Marta');
INSERT INTO `photos` (`id`, `title`, `description`, `filename`, `createdAt`, `author`) VALUES (2,'Prehliadka rámika','Kontrola plodu na rámiku počas letnej prehliadky. Foto: Grendelkhan, CC BY-SA 4.0, Wikimedia Commons.','demo-vcelar.jpg','2026-10-27 18:30:00','Jožo');
INSERT INTO `photos` (`id`, `title`, `description`, `filename`, `createdAt`, `author`) VALUES (3,'Vajíčka a larvy v plástoch','Detail plástu s vajíčkami a mladými larvami. Foto: Waugsberg, CC BY-SA 3.0, Wikimedia Commons.','demo-plast.jpg','2026-11-14 10:15:00','Peter');
/*!40000 ALTER TABLE `photos` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=158 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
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
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (7,'U nás v ZO Liptovský Mikuláš sa platí pokladníkovi na výročnej schôdzi, ten to potom posiela ďalej.','2026-10-08 21:00:00','Jožo',6);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (8,'Na Orave je to rovnako, platí sa cez ZO. Termín je do konca januára.','2026-10-09 20:00:00','Marta',6);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (9,'Ďakujem, tak to ostáva po starom. Doplním to aj do oznamov.','2026-10-10 00:00:00','Peter',6);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (10,'My sa stretávame dvakrát do roka – na jar pred sezónou a v novembri po zazimovaní.','2026-10-16 01:30:00','Ondrej',7);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (11,'U nás len raz, v januári. Viac sa nestihne, včelári majú plné ruky práce.','2026-10-16 18:30:00','Milan',7);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (12,'Poistenie včelstiev, prístup k dotáciám, odborné prednášky a hlavne kontakt so skúsenými včelármi v okolí. Ja by som neváhal.','2026-10-29 21:10:00','Peter',8);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (13,'Ja som sa prihlásila hneď na začiatku a hlavne kvôli radám od starších včelárov to stálo za to.','2026-10-30 15:10:00','Zuzka',8);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (14,'Ja zatiaľ členom nie som, ale po tomto asi zmením názor.','2026-10-31 18:10:00','Fero',8);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (15,'Skvelá správa! Bolo by fajn mať tu aj termíny školení.','2026-11-12 13:00:00','Anka',9);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (16,'Pridala by som aj kalendár prednášok o včelích produktoch.','2026-11-13 13:00:00','Lucia',9);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (17,'Vďaka za pripomenutie, liečivá už mám doma.','2026-10-10 16:00:00','Jožo',10);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (18,'Kto je dôverník pre okres Trnava?','2026-10-11 10:00:00','Zuzka',10);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (19,'Zuzka, kontakt nájdeš na stránke svojej ZO, prípadne mi napíš.','2026-10-11 13:00:00','Peter',10);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (20,'Super, idem sa prihlásiť! Bude aj praktická časť?','2026-10-22 11:30:00','Zuzka',11);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (21,'Áno, na jar bude praktická časť priamo na včelnici.','2026-10-22 17:30:00','Peter',11);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (22,'Pri kočovaní to treba nahlásiť aj pri každom presune stanovišťa, nezabudnite.','2026-11-05 19:00:00','Ondrej',12);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (23,'Už mám nahlásené, cez internet to bolo rýchle.','2026-11-06 20:00:00','Marta',12);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (24,'Dostaneme to aj elektronicky?','2026-11-21 08:45:00','Jožo',13);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (25,'Áno, predsedovia ZO ho dostanú mailom a môžu ho preposlať členom.','2026-11-21 13:45:00','Peter',13);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (26,'A ak si úle vyrábam sám, dá sa uplatniť aspoň materiál?','2026-10-12 23:00:00','Milan',14);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (27,'Milan, dotácia je len na úle kúpené od výrobcu, materiál žiaľ nie.','2026-10-13 03:00:00','Peter',14);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (28,'Dobré vedieť, ďakujem za návod.','2026-10-14 01:00:00','Fero',14);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (29,'Treba sa zaregistrovať ako prvovýrobca – tlačivo je na stránke ŠVPS.','2026-10-20 09:15:00','Lucia',15);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (30,'A nezabudni na etikety, musí tam byť tvoje meno, adresa a dátum minimálnej trvanlivosti.','2026-10-20 17:15:00','Anka',15);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (31,'Na regionálnej veterinárnej správe, ideálne aspoň dva týždne dopredu. Potrebuješ aj potvrdenie o zdravotnom stave.','2026-11-03 19:40:00','Peter',16);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (32,'My to riešime vždy cez dôverníka, ten pomôže aj s papiermi.','2026-11-04 17:40:00','Jožo',16);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (33,'Na väčšinu opatrení máš nárok už od prvého včelstva, len musíš byť registrovaná.','2026-11-19 10:00:00','Peter',17);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (34,'Ja som prvý rok dostala príspevok na liečivá, oplatí sa to.','2026-11-19 22:00:00','Marta',17);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (35,'Hlavne ich nerušiť. Raz za čas skontroluj česno, či nie je upchaté mŕtvymi včelami, a vypočuj si úľ.','2026-10-07 20:30:00','Anka',18);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (36,'A daj [b]mriežku na česno[/b] proti myšiam, to je v zime najčastejší problém.','2026-10-07 23:30:00','Jožo',18);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (37,'Ďakujem, mriežky idem kúpiť zajtra.','2026-10-08 14:30:00','Zuzka',18);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (38,'U nás na Orave rátam 18 až 20 kg, v teplejších oblastiach stačí aj 15.','2026-10-14 22:45:00','Marta',19);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (39,'Lepšie trochu viac ako menej. Na jar sa zásoby míňajú najrýchlejšie.','2026-10-15 05:45:00','Ondrej',19);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (40,'Pokojné pohyby, nepracuj v daždi ani pred búrkou a používaj dymák. Po pár mesiacoch to prejde.','2026-10-30 22:00:00','Anka',20);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (41,'Ja nosím rukavice a celú kombinézu, odkedy to robím, som oveľa pokojnejší.','2026-10-31 01:00:00','Fero',20);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (42,'A nevoňaj parfumom a nejedz pred prehliadkou banány, včelám ten pach vadí.','2026-10-31 12:00:00','Milan',20);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (43,'Banány? To by ma nenapadlo, vďaka :)','2026-10-31 19:00:00','Zuzka',20);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (44,'Začnite s učebnicou včelárstva od zväzu a časopisom Včelár, ktorý dostávajú členovia.','2026-11-10 00:20:00','Peter',21);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (45,'Ja odporúčam aj bezplatné kurzy na stránkach výskumného ústavu.','2026-11-10 14:20:00','Lucia',21);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (46,'Nadstavkový. Práca je pohodlnejšia a rámiky sú dnes štandardné.','2026-11-25 22:10:00','Milan',22);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (47,'Súhlasím, B-éčka sú dobré, ale prehliadka trvá dvakrát dlhšie.','2026-11-26 04:10:00','Jožo',22);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (48,'Pri kočovaní sú nadstavkové úle oveľa praktickejšie.','2026-11-26 20:10:00','Ondrej',22);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (49,'Pekný výsledok! Akú lupu používaš na larvy?','2026-10-09 23:00:00','Anka',23);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (50,'Obyčajnú lupu s LED svetlom, úplne stačí.','2026-10-10 01:00:00','Jožo',23);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (51,'70 % na prvý pokus je výborné, gratulujem.','2026-10-11 01:00:00','Peter',23);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (52,'Rok 2026 končí na 6, takže [b]modrá[/b]. Poradie je biela, žltá, červená, zelená, modrá.','2026-10-21 21:30:00','Jožo',24);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (53,'Ďakujem, už si to zapíšem do zošita.','2026-10-21 23:30:00','Marta',24);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (54,'Mám zopár buckfastiek, sú mierne a medné, ale v zime spotrebujú viac zásob.','2026-11-04 23:00:00','Ondrej',25);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (55,'Ja ostávam pri kranskej, je prispôsobená našim zimám.','2026-11-05 01:00:00','Jožo',25);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (56,'Pozor, na Slovensku je povolený chov len kranskej včely, iné línie sa nesmú rozmnožovať.','2026-11-05 18:00:00','Peter',25);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (57,'Mini plus, dajú sa aj zazimovať. Ak chceš, pošlem ti rozmery.','2026-11-22 22:30:00','Jožo',26);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (58,'Určite, rád ich vyrobím aj pre ostatných.','2026-11-23 00:30:00','Milan',26);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (59,'Výborné, konečne sa v tom vyznám.','2026-10-12 01:00:00','Zuzka',27);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (60,'Doplním, že pri kyselinách sú nutné ochranné pomôcky – rukavice a respirátor.','2026-10-12 18:00:00','Anka',27);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (61,'Tymol funguje, ale len pri vyšších teplotách, nad 15 °C.','2026-10-24 21:20:00','Peter',28);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (62,'Ja kombinujem tymol v lete a kyselinu šťaveľovú v zime.','2026-10-25 05:20:00','Ondrej',28);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (63,'Toto si vytlačím, ďakujem!','2026-11-08 22:40:00','Zuzka',29);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (64,'Výborný zoznam. Pri podozrení na mor vždy volajte veterinára.','2026-11-09 03:40:00','Peter',29);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (65,'Pár desiatok denne je normálnych, staré včely umierajú.','2026-11-26 23:00:00','Marta',30);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (66,'Ak je ich veľa a majú pokrčené krídla, môže to byť varroáza. Skontroluj spad klieštikov na podložke.','2026-11-27 07:00:00','Anka',30);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (67,'Sublimáciu, pri 60 včelstvách je rýchlejšia. Ale bez respirátora ani na krok.','2026-10-13 21:15:00','Ondrej',31);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (68,'Kvapkanie je šetrnejšie a pre začiatočníkov jednoduchšie.','2026-10-14 01:15:00','Peter',31);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (69,'Tak ostanem pri kvapkaní, mám len 24 včelstiev.','2026-10-14 20:15:00','Jožo',31);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (70,'Záleží, koľko dní bola podložka v úli. Ak za tri dni, je to dosť a ošetrenie treba zopakovať.','2026-10-23 23:45:00','Peter',32);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (71,'Bola tam tri dni. Takže budem opakovať, ďakujem.','2026-10-24 01:45:00','Zuzka',32);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (72,'Presne toto sa mi stalo minulý rok, v novembri spad znova stúpol.','2026-11-02 22:30:00','Anka',33);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (73,'Pomáha dohodnúť sa so susednými včelármi na rovnakom termíne liečenia.','2026-11-03 14:30:00','Marta',33);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (74,'Áno, spad klieštikov sa dá ľahko kontrolovať a v lete úľ lepšie vetrá.','2026-11-15 20:50:00','Jožo',34);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (75,'Na zimu ich ale treba zakryť podložkou, inak ťahá.','2026-11-15 23:50:00','Ondrej',34);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (76,'Testujem dve matky s VSH, zatiaľ je spad nižší, ale je to krátko.','2026-11-29 00:00:00','Jožo',35);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (77,'Je to budúcnosť, ale liečenie to zatiaľ úplne nenahradí.','2026-11-29 04:00:00','Peter',35);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (78,'Čo je tá skúška zápalkou?','2026-10-16 11:30:00','Zuzka',36);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (79,'Do podozrivej bunky vložíš zápalku a pomaly ju vytiahneš. Ak sa hmota ťahá ako niť, je to podozrivé.','2026-10-16 12:30:00','Peter',36);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (80,'Dôležité je aj vydezinfikovať náradie, choroba sa šíri veľmi ľahko.','2026-10-17 05:30:00','Anka',36);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (81,'Zákaz presunu včelstiev a predaja včiel z pásma a povinná prehliadka všetkých včelstiev veterinárom.','2026-10-27 20:10:00','Peter',37);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (82,'Takže na jar kočovanie asi padá. Škoda.','2026-10-28 00:10:00','Ondrej',37);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (83,'V ohrozených oblastiach je to povinné. Meliva zmetieš z podložky do papierového vrecka, nie do igelitu.','2026-11-11 00:20:00','Peter',38);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (84,'U nás to zbiera dôverník vo februári.','2026-11-11 22:20:00','Marta',38);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (85,'Včelstvá a plásty áno, úle sa dajú vypáliť plameňom a vydezinfikovať. Rozhoduje veterinár.','2026-11-24 22:35:00','Peter',39);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (86,'To je smutné, dúfam, že sa nám to vyhne.','2026-11-25 17:35:00','Fero',39);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (87,'Môže to byť nosematóza, ale aj zlé zásoby alebo dlhá zima. Isté je to len z rozboru.','2026-10-18 22:50:00','Peter',40);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (88,'Rozbor robí veterinárny ústav, stačí poslať asi 30 včiel.','2026-10-19 03:50:00','Lucia',40);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (89,'Výmena plástov je základ, ja vymieňam tretinu každý rok.','2026-10-31 22:30:00','Marta',41);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (90,'Súhlasím, liečivo na nosematózu dnes ani nie je povolené, takže prevencia je všetko.','2026-11-01 05:30:00','Peter',41);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (91,'Áno, nosematóza je ochorenie len včiel, med je pre ľudí bezpečný.','2026-11-14 22:40:00','Lucia',42);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (92,'Uff, ďakujem, to ma potešilo.','2026-11-15 00:40:00','Fero',42);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (93,'To je dobrá správa, asi pomohla teplá jeseň.','2026-11-30 21:00:00','Anka',43);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (94,'U nás na Záhorí to bolo podobne.','2026-12-01 08:00:00','Ondrej',43);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (95,'Česnový peľolapač, vyprázdňujem denne. Peľ hneď sušíme pri 40 °C.','2026-10-09 02:15:00','Ondrej',44);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (96,'Ja ho dávam len na pár dní v máji, aby včely neboli oslabené.','2026-10-09 16:15:00','Marta',44);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (97,'Roztavíš ho vo vode a necháš pomaly vychladnúť. Nečistoty ostanú na spodku.','2026-10-21 00:20:00','Milan',45);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (98,'Ja ho ešte prelievam cez plátno, je potom krásne žltý.','2026-10-21 04:20:00','Lucia',45);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (99,'Plátno vyskúšam, vďaka!','2026-10-21 06:20:00','Marta',45);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (100,'Pridám 10 % už pastovaného medu a niekoľko dní miešam pri 14 °C.','2026-11-01 21:45:00','Marta',46);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (101,'Repkový med sa pastuje najlepšie, kvetový trvá dlhšie.','2026-11-02 01:45:00','Lucia',46);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (102,'Vyskúšam s repkovým, ďakujem.','2026-11-02 20:45:00','Jožo',46);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (103,'Rovnako, len propolis najprv zmrazím a rozdrvím, lepšie sa lúhuje.','2026-11-16 22:00:00','Anka',47);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (104,'Na čo to vlastne pomáha?','2026-11-17 15:00:00','Fero',47);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (105,'Hlavne na drobné rany a na hrdlo pri prechladnutí.','2026-11-17 17:00:00','Lucia',47);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (106,'Zo dvora 9 € za kilo, na trhu 10 €.','2026-11-30 00:30:00','Marta',48);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (107,'Podobne, lesný o euro drahšie.','2026-11-30 03:30:00','Jožo',48);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (108,'Tak aj ja zdvihnem na 9 €.','2026-11-30 22:30:00','Ondrej',48);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (109,'Doplním, že pri predaji včelstiev treba priložiť aj potvrdenie o nákazovej situácii v okolí.','2026-10-06 12:00:00','Peter',49);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (110,'Večer zatvor česno, úle stiahni popruhmi a dno nechaj vetrať. Ráno vyraz pred východom slnka.','2026-10-25 21:50:00','Ondrej',50);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (111,'A ak je teplo, nezabudni včelám dať vodu.','2026-10-26 01:50:00','Milan',50);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (112,'Ja by som mal dve 50-kilové nádoby, ozvem sa súkromne.','2026-11-07 22:25:00','Jožo',51);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (113,'Super, píšem ti.','2026-11-08 00:25:00','Milan',51);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (114,'Ak je nerezový a funkčný, tak okolo polovice ceny nového, teda 150 – 200 €.','2026-11-21 23:05:00','Ondrej',52);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (115,'Je nerezový, dám ho za 180 €, ďakujem.','2026-11-22 01:05:00','Marta',52);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (116,'Rezervujem si dve, ozvem sa.','2026-10-17 21:00:00','Zuzka',53);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (117,'Aj ja by som mal záujem o jednu.','2026-10-18 20:00:00','Fero',53);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (118,'Posielate aj poštou?','2026-10-27 00:30:00','Lucia',54);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (119,'Áno, v bezpečnom balení, poštovné hradí kupujúci.','2026-10-27 02:30:00','Marta',54);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (120,'Robíš aj úle B10?','2026-11-06 19:15:00','Fero',55);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (121,'Na objednávku áno, ozvi sa súkromne.','2026-11-06 21:15:00','Milan',55);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (122,'Videl som jeden u kamaráta, robota je kvalitná.','2026-11-07 15:15:00','Ondrej',55);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (123,'Koľko váži prázdny?','2026-11-20 08:45:00','Jožo',56);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (124,'Okolo 350 kg, dá sa ťahať aj osobným autom.','2026-11-20 10:45:00','Ondrej',56);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (125,'Pekná cena, objednám si.','2026-12-01 22:30:00','Anka',57);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (126,'Na jar budem mať oddelky, ale Liptov je ďaleko. Ak ti nevadí cesta, ozvi sa.','2026-10-12 03:10:00','Jožo',58);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (127,'Nevadí, ďakujem, ozvem sa vo februári.','2026-10-12 05:10:00','Zuzka',58);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (128,'Pozri do Bazáru, chystám sa predávať jeden po otcovi.','2026-10-28 22:40:00','Marta',59);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (129,'Super, počkám na inzerát!','2026-10-29 00:40:00','Fero',59);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (130,'Mám asi 15 kg, ozvem sa.','2026-11-12 00:55:00','Ondrej',60);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (131,'Ja by som mala 5 kg, ak treba.','2026-11-12 04:55:00','Marta',60);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (132,'Zbieram ho zo stropných fólií, mám asi 200 g.','2026-11-27 20:35:00','Anka',61);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (133,'Aj ja mám trochu, môžem poslať.','2026-11-28 15:35:00','Jožo',61);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (134,'Pri takom počte určite. Ušetríš ruky aj čas.','2026-10-09 21:40:00','Jožo',62);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (135,'Pozri sa aj na plynulú reguláciu otáčok, s ňou sa plásty nelámu.','2026-10-10 02:40:00','Milan',62);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (136,'Super, to by som chcel vidieť!','2026-10-22 23:00:00','Fero',63);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (137,'Šikovné, aké rozmery rámikov robíš?','2026-10-23 02:00:00','Anka',63);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (138,'Langstroth aj B10, šablónu mám pre obidva.','2026-10-23 04:00:00','Milan',63);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (139,'Väčší dymák s ochrannou mriežkou, horí aj hodinu.','2026-11-03 21:25:00','Anka',64);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (140,'Ako palivo odporúčam drevené pelety, horia rovnomerne.','2026-11-04 00:25:00','Ondrej',64);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (141,'Elektrický odviečkovací nôž, je to rýchlejšie a med netečie všade.','2026-11-17 21:15:00','Marta',65);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (142,'Ja mám stojan na odviečkovanie, plást sa nehýbe a práca ide rýchlo.','2026-11-18 01:15:00','Milan',65);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (143,'Ja vypaľujem rámiky a dezinfikujem úle, kým je čas.','2026-12-03 00:50:00','Jožo',66);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (144,'A je to dobrý čas opraviť alebo vyrobiť nové úle na jar.','2026-12-03 03:50:00','Milan',66);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (145,'Funguje to, ďakujem!','2026-10-06 18:00:00','Zuzka',67);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (146,'Náhľad je super, konečne vidím, ako to bude vyzerať.','2026-10-07 08:30:00','Fero',68);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (147,'A ako zistím, či nie je priskoro?','2026-10-20 21:00:00','Zuzka',69);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (148,'Zatras plástom nad úľom. Ak z neho kvapká med, je priskoro.','2026-10-20 23:00:00','Anka',69);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (149,'Dobré vedieť, ďakujem.','2026-11-01 14:00:00','Fero',70);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (150,'Doplním, že alergici by mali mať pri sebe adrenalínové pero.','2026-11-01 18:00:00','Lucia',70);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (151,'Ako moderátor potvrdzujem, každé hlásenie si pozrieme.','2026-11-13 14:00:00','Peter',71);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (152,'Keď mi roj sadol na auto suseda deň pred jeho svadbou. Odchytil som ho v obleku.','2026-11-23 22:30:00','Jožo',72);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (153,'Vnučka prvýkrát ochutnala med priamo z plástu a odvtedy chce byť včelárka.','2026-11-24 00:30:00','Marta',72);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (154,'Na kočovisku mi diviaky prevrátili tri úle a včely boli prekvapivo pokojné.','2026-11-24 03:30:00','Ondrej',72);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (155,'Krásne príhody, ja zatiaľ len zbieram skúsenosti :)','2026-11-24 16:30:00','Fero',72);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (156,'Vitajte všetci, tešíme sa na vaše otázky!','2026-10-04 12:00:00','Anka',73);
INSERT INTO `posts` (`id`, `text`, `createdAt`, `author`, `topic_id`) VALUES (157,'Ak niečo nebude jasné, napíšte moderátorom.','2026-10-04 14:00:00','Peter',73);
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
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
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
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (6,'Členský príspevok na rok 2027','Platí sa členský príspevok cez základnú organizáciu, alebo už priamo zväzu? Minulý rok to bolo v každej ZO inak.','2026-10-08 18:00:00','Peter',1);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (7,'Výročné schôdze základných organizácií','Kedy máte výročné schôdze? Chcela by som porovnať, ako často sa vaše ZO stretávajú počas roka.','2026-10-15 20:30:00','Anka',1);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (8,'Má zmysel byť členom zväzu?','Kamarát začína včeláriť a pýta sa, čo mu členstvo v SZV prinesie. Čo by ste mu odporučili?','2026-10-29 19:10:00','Jožo',1);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (9,'Spolupráca fóra so zväzom','Rokujeme so zväzom, aby sa oficiálne oznamy objavovali aj tu na fóre v kategórii Oznamy zväzu. Ak máte nápady, napíšte ich sem.','2026-11-12 09:00:00','Admin',1);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (10,'Jesenné ošetrenie včelstiev – termíny','Pripomíname, že [b]jesenné ošetrenie proti varroáze[/b] je potrebné vykonať do 15. novembra. Liečivá si vyzdvihnite u svojho dôverníka.','2026-10-10 10:00:00','Peter',10);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (11,'Školenie pre začínajúcich včelárov','Zväz organizuje bezplatné školenie pre začínajúcich včelárov. Prihlásiť sa dá do konca novembra na sekretariáte.','2026-10-22 08:30:00','Peter',10);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (12,'Hlásenie počtu včelstiev','Nezabudnite nahlásiť aktuálny počet včelstiev do centrálneho registra hospodárskych zvierat. Termín je do 31. decembra.','2026-11-05 14:00:00','Admin',10);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (13,'Zmena stanov zväzu','Na zjazde boli schválené nové stanovy. Najväčšia zmena sa týka hlasovania delegátov. Plné znenie majú predsedovia ZO.','2026-11-20 17:45:00','Peter',10);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (14,'Dotácia na obnovu úľov – ako vyplniť žiadosť','K žiadosti o dotáciu na úle treba priložiť [b]faktúru, doklad o úhrade a číslo stanovišťa[/b]. Najčastejšia chyba je chýbajúci dátum na faktúre.','2026-10-12 19:00:00','Peter',11);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (15,'Registrácia predaja medu zo dvora','Predávam med zo dvora. Aké tlačivo potrebujem pre regionálnu veterinárnu správu?','2026-10-19 21:15:00','Marta',11);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (16,'Kočovný list – kde ho vybaviť?','Na jar idem kočovať na repku do iného okresu. Kde sa vybavuje kočovný list a koľko dopredu?','2026-11-03 16:40:00','Ondrej',11);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (17,'Nárok na dotáciu ako začínajúci včelár','Mám iba dve včelstvá. Mám nárok na nejaké dotácie, alebo je to až od určitého počtu?','2026-11-18 20:00:00','Zuzka',11);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (18,'Prvá zima so včelami – čo mám kontrolovať?','Je to moja prvá zima. Mám úle len tak nechať, alebo ich treba nejako kontrolovať?','2026-10-07 18:30:00','Zuzka',2);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (19,'Koľko medu nechať včelám na zimu?','Koľko kilogramov zásob by malo mať jedno včelstvo, aby prežilo zimu?','2026-10-14 19:45:00','Fero',2);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (20,'Ako sa nebáť bodnutia?','Pri prehliadkach som stále nervózna a včely to podľa mňa cítia. Máte nejaké rady?','2026-10-30 21:00:00','Zuzka',2);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (21,'Odporúčaná literatúra pre začiatočníkov','Ktoré knihy by ste odporučili niekomu, kto so včelami začína?','2026-11-09 18:20:00','Jožo',2);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (22,'Aký úľ na začiatok?','Kúpiť nadstavkový úľ, alebo zostať pri starých B-éčkach po dedovi?','2026-11-25 20:10:00','Fero',2);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (23,'Prelarvovanie – moje skúsenosti','Tento rok som prvýkrát skúsil prelarvovanie. Z 20 misiek sa prijalo 14, čo považujem za úspech. Najdôležitejšie bolo:\n[list]\n[*]larvy mladšie ako 24 hodín\n[*]silné osirelé včelstvo\n[*]dostatočná vlhkosť v miestnosti\n[/list]','2026-10-09 19:00:00','Jožo',3);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (24,'Označovanie matiek farbami','Akou farbou sa označujú matky z roku 2026? Stále si to pletiem.','2026-10-21 20:30:00','Marta',3);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (25,'Kranská včela alebo Buckfast?','Uvažujem o výmene matiek. Máte skúsenosti s líniami Buckfast v našich podmienkach?','2026-11-04 18:00:00','Anka',3);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (26,'Oplodniačiky – aký typ používate?','Chcem si vyrobiť vlastné oplodniačiky. Aký typ sa vám osvedčil?','2026-11-22 19:30:00','Milan',3);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (27,'Prehľad povolených liečiv','Spísal som prehľad liečiv, ktoré sú u nás povolené. Na jeseň sa používajú hlavne prípravky s amitrazom, v lete kyselina mravčia a v bezplodom období kyselina šťaveľová.','2026-10-11 20:00:00','Peter',4);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (28,'Prírodné metódy proti chorobám','Skúšal niekto tymol alebo éterické oleje? Zaujíma ma, či to má nejaký účinok.','2026-10-24 17:20:00','Lucia',4);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (29,'Ako rozpoznať choré včelstvo?','Pre začiatočníkov: na čo si dávať pozor pri prehliadke? Ja sledujem hlavne:\n[list]\n[*]prepadnuté a prederavené viečka na plode\n[*]včely s pokrčenými krídlami\n[*]škvrny po hnačke na česne\n[/list]','2026-11-08 19:40:00','Anka',4);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (30,'Mŕtve včely pred úľom v novembri','Pred jedným úľom je kôpka mŕtvych včiel. Je to normálne?','2026-11-26 21:00:00','Fero',4);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (31,'Kyselina šťaveľová – kvapkanie alebo sublimácia?','Ktorú metódu aplikácie kyseliny šťaveľovej používate a prečo?','2026-10-13 19:15:00','Jožo',12);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (32,'Koľko klieštikov na podložke je veľa?','Po ošetrení som našla na podložke asi 150 klieštikov. Je to veľa?','2026-10-23 20:45:00','Zuzka',12);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (33,'Pozor na reinváziu klieštika na jeseň','Aj po dobrom ošetrení môžu klieštiky priniesť včely z kolabujúcich včelstiev v okolí. [b]Kontrolujte spad až do zimy.[/b]','2026-11-02 18:30:00','Peter',12);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (34,'Sieťové dno – oplatí sa?','Vyrábam nové dná. Oplatí sa robiť ich so sieťkou kvôli varroáze?','2026-11-15 17:50:00','Milan',12);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (35,'Odolné línie včiel proti klieštikovi','Čítala som o líniách s hygienickým správaním (VSH). Má s nimi niekto skúsenosti?','2026-11-28 19:00:00','Lucia',12);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (36,'Ako postupovať pri podozrení na mor','Ak nájdete prepadnuté viečka s dierkami a ťahavú hmotu po skúške zápalkou, [b]neotvárajte ďalšie úle[/b] a hneď kontaktujte veterinára.','2026-10-16 09:30:00','Peter',13);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (37,'Ochranné pásmo v našom okrese','V susednej obci potvrdili mor a sme v ochrannom pásme. Čo to pre nás znamená?','2026-10-27 18:10:00','Ondrej',13);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (38,'Rozbor zimnej meliva','Posielate každý rok vzorky zimnej meliva na rozbor? Ako ich správne odobrať?','2026-11-10 20:20:00','Anka',13);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (39,'Pálenie úľov po more – je to nutné?','Počul som, že pri more sa musia všetky úle spáliť. Naozaj?','2026-11-24 19:35:00','Jožo',13);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (40,'Hnačka na česne na jar','Minulú jar som mala na česne škvrny od hnačky. Bola to nosematóza?','2026-10-18 18:50:00','Anka',14);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (41,'Prevencia nosematózy','Čo robíte pre prevenciu? Mne sa osvedčilo:\n[list]\n[*]suché a vetrané stanovište\n[*]výmena starých plástov\n[*]kvalitné zimné zásoby\n[/list]','2026-10-31 17:30:00','Lucia',14);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (42,'Je nosematóza nebezpečná pre ľudí?','Môžem jesť med zo včelstva, ktoré malo nosematózu?','2026-11-14 20:40:00','Fero',14);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (43,'Výsledky rozborov za tento rok','Zo vzoriek z našej ZO bola nosematóza potvrdená v 12 % včelstiev, čo je menej ako minulý rok.','2026-11-30 18:00:00','Peter',14);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (44,'Zber peľu – peľolapače','Aký peľolapač používate a ako často ho vyprázdňujete?','2026-10-08 20:15:00','Lucia',5);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (45,'Výroba sviečok z vosku','Robím sviečky z vlastného vosku. Ako vosk najlepšie vyčistiť od nečistôt?','2026-10-20 19:20:00','Marta',5);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (46,'Pastovaný med – ako na to?','Zákazníci chcú pastovaný med. Aký postup sa vám osvedčil?','2026-11-01 18:45:00','Jožo',5);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (47,'Propolisová tinktúra','Ako pripravujete propolisovú tinktúru? Ja používam pomer 1 diel propolisu na 4 diely liehu.','2026-11-16 17:00:00','Lucia',5);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (48,'Cena medu na budúci rok','Za koľko predávate kvetový med? Ceny cukru aj liečiv stúpajú.','2026-11-29 20:30:00','Ondrej',5);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (49,'Pravidlá bazáru','V inzeráte uveďte [b]cenu, lokalitu a kontakt[/b]. Včelstvá predávajte len so zdravotným potvrdením. Neaktuálne inzeráty mažeme.','2026-10-06 10:00:00','Admin',6);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (50,'Ako bezpečne prevážať včelstvá?','Kupujem dve včelstvá 80 km od domu. Ako ich bezpečne previezť?','2026-10-25 19:50:00','Fero',6);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (51,'Výmena náradia namiesto predaja','Mám nadbytočné rámiky a chcel by som ich vymeniť za nádoby na med. Má niekto záujem?','2026-11-07 18:25:00','Milan',6);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (52,'Ako odhadnúť cenu použitého medometu?','Predávam starý štvorrámikový medomet po otcovi. Akú cenu dať?','2026-11-21 20:05:00','Marta',6);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (53,'Predám oplodnené matky kranskej včely 2026','Predám oplodnené matky kranskej včely, ročník 2026, označené modrou farbou. Cena 25 € za kus, Liptovský Mikuláš.','2026-10-17 18:00:00','Jožo',15);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (54,'Predám kvetový med, Orava','Predám kvetový med z tohtoročnej úrody v jednokilových pohároch, 9 €. Osobný odber na Orave.','2026-10-26 19:30:00','Marta',15);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (55,'Predám ručne vyrábané nadstavkové úle','Vyrábam nadstavkové úle Langstroth zo smrekového dreva. Kompletný úľ za 120 €, Gemer.','2026-11-06 17:15:00','Milan',15);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (56,'Predám vozík na kočovanie','Predám vozík na kočovanie pre 16 úľov, s technickým preukazom. Cena dohodou, Záhorie.','2026-11-19 20:45:00','Ondrej',15);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (57,'Predám sušený peľ','Predám sušený kvetový peľ, 100 g za 4 €. Bratislava a okolie.','2026-12-01 18:30:00','Lucia',15);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (58,'Kúpim 2 oddelky na jar','Kúpim na jar dva oddelky s mladou matkou, okres Trnava a okolie.','2026-10-11 21:10:00','Zuzka',16);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (59,'Kúpim použitý medomet','Kúpim menší ručný medomet, stačí na štyri rámiky.','2026-10-28 18:40:00','Fero',16);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (60,'Kúpim včelí vosk na medzistienky','Kúpim čistý včelí vosk, aspoň 20 kg, na výrobu medzistienok.','2026-11-11 19:55:00','Milan',16);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (61,'Kúpim propolis','Kúpim surový propolis na výrobu tinktúr, akékoľvek množstvo.','2026-11-27 17:35:00','Lucia',16);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (62,'Elektrický medomet – áno alebo nie?','Pri 60 včelstvách uvažujem o elektrickom radiálnom medomete. Oplatí sa?','2026-10-09 17:40:00','Ondrej',7);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (63,'Šablóna na skladanie rámikov','Vyrobil som si šablónu na skladanie rámikov. Za hodinu zložím 40 kusov. Fotky pridám do galérie, keď bude hotová.','2026-10-22 20:00:00','Milan',7);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (64,'Najlepší dymák','Aký dymák používate? Môj starý stále zhasína.','2026-11-03 19:25:00','Jožo',7);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (65,'Odviečkovanie – vidlička alebo nôž?','Ako odviečkovávate plásty? Ja to robím vidličkou a trvá to večnosť.','2026-11-17 18:15:00','Fero',7);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (66,'Údržba náradia cez zimu','Čo robíte s náradím v zime? Ja čistím medomet a mažem ložiská.','2026-12-02 19:50:00','Ondrej',7);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (67,'Ako sa registrovať na fóre?','Klikni na Login a potom na Zaregistrujte sa. Stačí prihlasovacie meno a heslo. Po registrácii môžeš zakladať témy a odpovedať.','2026-10-05 12:00:00','Admin',8);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (68,'Ako formátovať text v príspevku?','Nad textovým poľom sú tlačidlá [b]B[/b], [i]i[/i], [u]u[/u], Citát, Kód, Zoznam a Odkaz. Označ text a klikni na tlačidlo. Pred odoslaním si môžeš pozrieť Náhľad.','2026-10-06 12:30:00','Admin',8);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (69,'Kedy sa vytáča med?','Med sa vytáča, keď sú zaviečkované aspoň [b]dve tretiny plástu[/b]. Inak má priveľa vody a môže kvasiť.','2026-10-20 18:00:00','Anka',8);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (70,'Čo robiť, keď vás bodne včela?','Žihadlo vytiahnite nechtom (nestláčajte ho), miesto ochlaďte a sledujte reakciu. Pri opuchu tváre alebo dýchavičnosti volajte 155.','2026-11-01 10:00:00','Peter',8);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (71,'Ako nahlásiť nevhodný príspevok?','Pri každom príspevku je menu ⋯ a v ňom položka Nahlásiť. Moderátori príspevok skontrolujú.','2026-11-13 11:00:00','Admin',8);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (72,'Vaša najkrajšia včelárska príhoda','Aký najkrajší alebo najvtipnejší zážitok so včelami máte?','2026-11-23 20:30:00','Zuzka',9);
INSERT INTO `topics` (`id`, `title`, `text`, `createdAt`, `author`, `category_id`) VALUES (73,'Vitajte na ApiForum','Toto je miesto pre všetkých včelárov zo Slovenska a Česka. Témy zakladajte v správnej kategórii a pred otázkou skúste vyhľadávanie v hlavičke stránky.','2026-10-04 09:00:00','Admin',NULL);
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
