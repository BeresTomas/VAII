SET NAMES utf8mb4;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories`
(
    `id`          int(11)      NOT NULL AUTO_INCREMENT,
    `name`        varchar(100) NOT NULL,
    `description` varchar(255) NOT NULL,
    `parent_id`   int(11)      NULL,
    PRIMARY KEY (`id`),
    KEY `categories_categories_id_fk` (`parent_id`),
    CONSTRAINT `categories_categories_id_fk` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4;

INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`)
VALUES (1, 'Slovenský Zväz Včelárov', 'Oficiálne oznamy a diskusie zväzu', NULL),
       (2, 'Začínajúci včelár', 'Otázky a rady pre začínajúcich včelárov', NULL),
       (3, 'Chov včelích matiek', 'Odchov, výmena a označovanie matiek', NULL),
       (4, 'Liečenie včiel', 'Choroby a škodcovia včiel a ich liečenie', NULL),
       (5, 'Včelie produkty', 'Med, vosk, peľ, propolis a ich spracovanie', NULL),
       (6, 'Bazár', 'Predaj a kúpa včelstiev, medu a vybavenia', NULL),
       (7, 'Stroje a náradie', 'Medomety, úle, rámiky a ďalšie vybavenie', NULL),
       (8, 'FAQ', 'Najčastejšie otázky a odpovede', NULL),
       (9, 'Voľná debata',
        'Priestor na voľnú diskusiu o všetkom okolo včiel a včelárenia – skúsenosti, otázky, tipy aj bežné rozhovory medzi včelármi.',
        NULL);

INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`)
VALUES (10, 'Oznamy zväzu', 'Správy a oznamy od vedenia zväzu', 1),
       (11, 'Tlačivá a dotácie', 'Tlačivá, žiadosti a informácie o dotáciách', 1),
       (12, 'Varroáza', 'Kliešť Varroa a jeho liečenie', 4),
       (13, 'Mor včelieho plodu', 'Príznaky, hlásenie a opatrenia', 4),
       (14, 'Nosematóza', 'Hnačkové ochorenie včiel a prevencia', 4),
       (15, 'Predám', 'Ponuky na predaj', 6),
       (16, 'Kúpim', 'Dopyty po kúpe', 6);
