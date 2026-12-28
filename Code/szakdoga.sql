-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2026. Dec 28. 17:25
-- Kiszolgáló verziója: 10.4.32-MariaDB
-- PHP verzió: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `szakdoga`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `beosztas`
--

CREATE TABLE `beosztas` (
  `b_id` int(11) NOT NULL COMMENT 'Beosztás azonositó',
  `sz_id` int(11) NOT NULL COMMENT 'Szoba azonosizo (FK)',
  `f_id` int(11) NOT NULL COMMENT 'Felhasználó azonositó (FK)',
  `datum` date NOT NULL COMMENT 'Beosztás napja',
  `muszak` enum('Éjjel','Nappal','','') NOT NULL COMMENT 'Műszak tipusa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `beosztas`
--

INSERT INTO `beosztas` (`b_id`, `sz_id`, `f_id`, `datum`, `muszak`) VALUES
(1, 1, 1, '2026-04-01', 'Nappal'),
(2, 1, 3, '2026-04-01', 'Éjjel'),
(3, 2, 2, '2026-04-01', 'Nappal'),
(4, 4, 4, '2026-04-02', 'Nappal'),
(5, 3, 5, '2026-04-02', 'Éjjel'),
(6, 1, 6, '2026-04-03', 'Nappal'),
(7, 2, 7, '2026-04-03', 'Éjjel'),
(8, 3, 8, '2026-04-03', 'Nappal'),
(9, 4, 9, '2026-04-04', 'Nappal'),
(10, 5, 10, '2026-04-04', 'Éjjel'),
(11, 1, 11, '2026-04-04', 'Éjjel'),
(12, 2, 12, '2026-04-05', 'Nappal'),
(13, 3, 13, '2026-04-05', 'Éjjel'),
(14, 4, 14, '2026-04-05', 'Nappal'),
(15, 5, 15, '2026-04-05', 'Éjjel');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `betegek`
--

CREATE TABLE `betegek` (
  `bt_id` int(11) NOT NULL COMMENT 'Beteg azonositója',
  `sz_id` int(11) NOT NULL COMMENT 'Szoba azonositója (FK)',
  `nev` varchar(50) NOT NULL COMMENT 'Beteg neve',
  `taj` char(9) NOT NULL COMMENT 'Beteg taj-száma',
  `email` varchar(30) NOT NULL COMMENT 'Beteg email cime',
  `telefonszam` char(12) NOT NULL COMMENT 'Beteg telefonszáma',
  `nem` enum('Férfi','Nő','Egyéb','') NOT NULL COMMENT 'Beteg neme',
  `szuldatum` date NOT NULL COMMENT 'Beteg születési dátuma',
  `anyjaneve` varchar(50) NOT NULL COMMENT 'Beteg anyjának neve',
  `allergia` varchar(60) DEFAULT NULL COMMENT 'Beteg mire allergiás',
  `diagnozis` varchar(100) NOT NULL COMMENT 'Rövid diagnózi s a betegről',
  `ver` enum('A+','A-','B+','B-','AB+','AB-','0+','0-') NOT NULL COMMENT 'Beteg vércsoportja'
) ;

--
-- A tábla adatainak kiíratása `betegek`
--

INSERT INTO `betegek` (`bt_id`, `sz_id`, `nev`, `taj`, `email`, `telefonszam`, `nem`, `szuldatum`, `anyjaneve`, `allergia`, `diagnozis`, `ver`) VALUES
(1, 15, 'Kiss Lajos', '123456789', 'l.kiss@email.com', '+36203456765', 'Férfi', '1975-05-12', 'Tóth Ilona', NULL, 'Heveny vakbélgyulladás (Appendicitis acuta)', 'A+'),
(2, 2, 'Fehér Márta', '987654321', 'marta.f@email.com', '+36301298456', 'Nő', '1988-10-20', 'Kiss Mária', NULL, '2-es típusú cukorbetegség, szövődménymentes', 'B-'),
(3, 14, 'Horváth Béla', '456123789', 'belah@email.com', '+36305673298', 'Férfi', '1960-01-30', 'Szabó Júlia', 'Dió', 'Esszenciális hipertónia (Magasvérnyomás)', '0+'),
(4, 4, 'Varga Judit', '321654987', 'v.judit@email.com', '+36709843739', 'Nő', '1995-07-15', 'Nagy Tamara', 'Penicilin', 'Elülső keresztszalag szakadás (ACL)', 'AB-'),
(5, 13, 'Pásztor Imre', '741852963', 'p.imre@email.com', '+36309127364', 'Férfi', '1952-12-05', 'Győri Ilona', NULL, 'Combnyaktörés utáni állapot', 'A-'),
(6, 2, 'Kovács István', '234567890', 'k.istvan@email.com', '+36301112222', 'Férfi', '1980-03-15', 'Szabó Mária', NULL, 'Epehólyag-gyulladás', 'A+'),
(7, 5, 'Tóth Zsófia', '345678901', 'toth.zsofi@email.com', '+36203334444', 'Nő', '1992-08-22', 'Varga Katalin', 'Laktóz', 'Enyhe agyrázkódás', '0-'),
(8, 1, 'Szilágyi Gábor', '456789012', 'szilagyi.g@email.com', '+36705556666', 'Férfi', '1971-11-05', 'Németh Éva', NULL, 'Tüdőgyulladás (Pneumonia)', 'B+'),
(9, 4, 'Farkas Anna', '567890123', 'anna.farkas@email.com', '+36307778888', 'Nő', '1965-02-10', 'Kiss Ilona', 'Lidocain', 'Mélyvénás trombózis', 'AB+'),
(10, 14, 'Balogh László', '678901234', 'laci.balogh@email.com', '+36209990000', 'Férfi', '1958-09-30', 'Török Erzsébet', NULL, 'Krónikus veseelégtelenség', 'A-'),
(11, 2, 'Mészáros Eszter', '789012345', 'meszaros.e@email.com', '+36702223333', 'Nő', '2001-12-12', 'Fekete Zsuzsanna', 'Macskaszőr', 'Akut mandulagyulladás', '0+'),
(12, 5, 'Pintér Zoltán', '890123456', 'pinter.zoli@email.com', '+36304445555', 'Férfi', '1985-06-18', 'Hegedűs Anna', NULL, 'Kézcsonttörés', 'B-'),
(13, 1, 'Takács Bernadett', '901234567', 'b.takacs@email.com', '+36206667777', 'Nő', '1979-04-25', 'Molnár Klára', 'Méhcsípés', 'Asztmás roham', 'A+'),
(14, 14, 'Juhász Péter', '012345678', 'juhasz.p@email.com', '+36708889999', 'Férfi', '1948-01-08', 'Simon Mária', NULL, 'Szívelégtelenség', 'AB-'),
(15, 3, 'Simon Kitti', '192837465', 'kitti.simon@email.com', '+36301357924', 'Nő', '1995-10-02', 'Gáspár Edit', 'Glutén', 'Vírusos bélfertőzés', '0+');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `felhasznalok`
--

CREATE TABLE `felhasznalok` (
  `f_id` int(11) NOT NULL COMMENT 'Felhasználók azonositója',
  `nev` varchar(50) NOT NULL COMMENT 'Felhasználók neve',
  `email` varchar(40) NOT NULL COMMENT 'Felhasználók email cime',
  `telefonszam` char(12) NOT NULL COMMENT 'Felhasználók telefonszáma',
  `osztaly` varchar(20) DEFAULT NULL COMMENT 'Kórházi osztály neve',
  `felhasznalonev` char(20) NOT NULL COMMENT 'Felhasználó egyedi felhasználóneve',
  `jelszo` varchar(255) NOT NULL COMMENT 'Felhasználó jelszava',
  `statusz` enum('Aktiv','Szabadságon','Betegszabadságon','') NOT NULL DEFAULT 'Aktiv' COMMENT 'Felhasználó státusza',
  `szakkepzettseg` varchar(20) DEFAULT NULL COMMENT 'Ápoló szakképzettsége',
  `jogosultsag` enum('Admin','Felhasználó','','') NOT NULL COMMENT 'Felhasználó jogosultsága',
  `ketfaktoros_kod` char(6) DEFAULT NULL,
  `ketfaktoros_lejarat` datetime DEFAULT NULL
) ;

--
-- A tábla adatainak kiíratása `felhasznalok`
--

INSERT INTO `felhasznalok` (`f_id`, `nev`, `email`, `telefonszam`, `osztaly`, `felhasznalonev`, `jelszo`, `statusz`, `szakkepzettseg`, `jogosultsag`, `ketfaktoros_kod`, `ketfaktoros_lejarat`) VALUES
(1, 'Kovács Anna', 'anna.kovacs@korhaz.hu', '+3620124567', 'Belgyógyászat', 'kovacsa01', '$2y$10$HUK/6U4SUepCiw2e2QjMrOyT7QgCLraeeyGQrakmSK8FBNO4oFGNy', 'Aktiv', 'Diplomás ápoló', 'Felhasználó', NULL, NULL),
(2, 'Nagy Péter', 'peter.nagy@korhaz.hu', '+36701234523', 'Sebészet', 'nagyp02', '$2y$10$xQG5mZXYZvx18I0sAsCn9OqWuJQTTYFRV.1HVVQFserZC6oT3yi0.', 'Szabadságon', 'OKJ Ápoló', 'Felhasználó', '870155', '2026-09-15 10:13:52'),
(3, 'Szabó Edit', 'edit.szabo@korhaz.hu', '+36708978765', 'Intenzív', 'szaboe03', '$2y$10$pUG4NUAopJwtWnwJ4cfNOuI73OpejV9qmSFvNoJT0MyPHgfpI2OkG', 'Aktiv', 'Szakápoló', 'Felhasználó', '105509', '2026-09-15 10:19:48'),
(4, 'Tóth Gábor', 'gabor.toth@korhaz.hu', '+36708978756', 'Sürgősségi', 'tothg04', 'tg', 'Aktiv', 'Mentőápoló', 'Felhasználó', NULL, NULL),
(5, 'Molnár Rita', 'rita.molnar@korhaz.hu', '+36305467932', 'Sebészet', 'molnarr05', 'mr', 'Betegszabadságon', 'Diplomás ápoló', 'Felhasználó', NULL, NULL),
(6, 'Németh Zsófia', 'nemeth.zsofia@korhaz.hu', '+36209876543', 'Belgyógyászat', 'nemethzs06', 'nz', 'Aktiv', 'OKJ Ápoló', 'Felhasználó', NULL, NULL),
(7, 'Varga Balázs', 'varga.balazs@korhaz.hu', '+36301239876', 'Intenzív', 'vargab07', 'vb', 'Aktiv', 'Szakápoló', 'Felhasználó', NULL, NULL),
(8, 'Fekete Klára', 'fekete.klara@korhaz.hu', '+36706543210', 'Traumatológia', 'feketek08', 'fk', 'Szabadságon', 'Diplomás ápoló', 'Felhasználó', NULL, NULL),
(9, 'Balogh Bence', 'balogh.bence@korhaz.hu', '+36203456789', 'Sürgősségi', 'baloghb09', 'bb', 'Aktiv', 'Mentőápoló', 'Felhasználó', NULL, NULL),
(10, 'Kiss Viktória', 'kiss.viktoria@korhaz.hu', '+36309871234', 'Sebészet', 'kissv10', 'kv', 'Betegszabadságon', 'OKJ Ápoló', 'Felhasználó', NULL, NULL),
(11, 'Simon Gábor', 'simon.gabor@korhaz.hu', '+36701122334', 'Sebészet', 'simong11', 'sg', 'Aktiv', 'Szakápoló', 'Felhasználó', NULL, NULL),
(12, 'Papp Laura', 'papp.laura@korhaz.hu', '+36205566778', 'Belgyógyászat', 'pappl12', 'pl', 'Aktiv', 'Diplomás ápoló', 'Felhasználó', NULL, NULL),
(13, 'Lukács Dávid', 'lukacs.david@korhaz.hu', '+36304433221', 'Intenzív', 'lukacsd13', 'ld', 'Szabadságon', 'Szakápoló', 'Felhasználó', NULL, NULL),
(14, 'Juhász Andrea', 'juhasz.andrea@korhaz.hu', '+36709988776', 'Sürgősségi', 'juhasza14', 'ja', 'Aktiv', 'Diplomás ápoló', 'Felhasználó', NULL, NULL),
(15, 'Mészáros Tamás', 'meszaros.tamas@korhaz.hu', '+36207766554', 'Traumatológia', 'meszarost15', 'mt', 'Aktiv', 'Mentőápoló', 'Felhasználó', NULL, NULL),
(16, 'Józan Jonatán', 'jozanj@korhaz.hu', '06706548732', NULL, 'admin', '$2y$10$alKdJZiHk7rpeejF7MBu3.lEb04551CGQHIDfSGJNn6XibRlYtI/6', 'Aktiv', NULL, 'Admin', NULL, NULL),
(17, 'Pörgő Péter', 'peter.porgo@korhaz.hu', '+36208734986', 'Intenzív', 'porgop04', 'pp', 'Aktiv', 'Szakápoló', 'Felhasználó', NULL, NULL),
(18, 'Kalányos Kázmér', 'kazmer.kalanyos@korhaz.hu', '+36208734985', 'Belgyógyászet', 'kalanyosk98', 'kk', 'Szabadságon', 'Főorvos', 'Felhasználó', NULL, NULL);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `gyogyszer`
--

CREATE TABLE `gyogyszer` (
  `gy_id` int(11) NOT NULL COMMENT 'Gyógyszer azonositó',
  `nev` varchar(30) NOT NULL COMMENT 'Gyógyszer kereskedelmi neve',
  `hatoanyag` varchar(30) NOT NULL COMMENT 'Gyógyszerben lévő hatóanyag',
  `kiszereles` varchar(15) NOT NULL COMMENT 'Gyógyszer kiszerelése',
  `tarolas` varchar(20) NOT NULL COMMENT 'Gyógyszer tárolásának módja'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `gyogyszer`
--

INSERT INTO `gyogyszer` (`gy_id`, `nev`, `hatoanyag`, `kiszereles`, `tarolas`) VALUES
(1, 'Algopyrin', 'Metamizol-nátrium', '500mg tabletta', 'Szobahőmérséklet'),
(2, 'Clexane', 'Enoxaparin-nátrium', '4000 NE injekci', '25°C alatt'),
(3, 'Controloc', 'Pantoprazol', '40mg tabletta', 'Szobahőmérséklet'),
(4, 'Insulin Aspart', 'Inzulin', '100 E/ml patron', 'Hűtőszekrény'),
(5, 'Xanax', 'Alprazolám', '0.5mg tabletta', 'Szobahőmérséklet'),
(6, 'Augmentin', 'Amoxicillin', '1000mg tabletta', 'Szobahőmérséklet'),
(7, 'Quamatel', 'Famotidin', '20mg ampulla', 'Fénytől védve'),
(8, 'Furosemid', 'Furoszemid', '40mg tabletta', 'Szobahőmérséklet'),
(9, 'Betadine', 'Povidon-jód', '1000ml oldat', 'Szobahőmérséklet'),
(10, 'Cordarone', 'Amiodaron', '150mg injekció', 'Szobahőmérséklet'),
(11, 'Rocephin', 'Ceftriaxon', '1g por ampulla', '25°C alatt'),
(12, 'Tavegyl', 'Klemastin', '2mg injekció', 'Szobahőmérséklet'),
(13, 'Kálium-R', 'Kálium-klorid', '1000mg tabletta', 'Szobahőmérséklet'),
(14, 'Cataflam', 'Diklofenák', '50mg tabletta', 'Szobahőmérséklet'),
(15, 'Ringer-Laktát', 'Elektrolitok', '500ml infúzió', 'Szobahőmérséklet');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `gyogyszereles`
--

CREATE TABLE `gyogyszereles` (
  `gysz_id` int(11) NOT NULL COMMENT 'Gyógyszrelés azonositó',
  `gy_id` int(11) NOT NULL COMMENT 'Gyógyszer azonositó (FK)',
  `bt_id` int(11) NOT NULL COMMENT 'Beteg azonositó (FK)',
  `adagolas` varchar(20) NOT NULL COMMENT 'Gyógyszer adagolása',
  `beadas` varchar(20) NOT NULL COMMENT 'Gyógyszer beadásának módja'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `gyogyszereles`
--

INSERT INTO `gyogyszereles` (`gysz_id`, `gy_id`, `bt_id`, `adagolas`, `beadas`) VALUES
(1, 1, 1, '1 tabletta', 'Szájon át'),
(2, 2, 4, '1 fecskendő', 'Szubkután'),
(3, 3, 2, '1 tabletta reggel', 'Szájon át'),
(4, 4, 5, '12 egység étkezés el', 'Injekció'),
(5, 5, 3, '1/2 tabletta este', 'Szájon át'),
(6, 6, 6, '2x1 tabletta', 'Szájon át'),
(7, 8, 10, '1 tabletta reggel', 'Szájon át'),
(8, 15, 12, '500ml/nap', 'Intravénás'),
(9, 9, 7, 'Napi 1x', 'Helyileg'),
(10, 11, 8, '1 ampulla napi 1x', 'Intramuszkuláris'),
(11, 14, 11, 'Napi 2x1 tabletta', 'Szájon át'),
(12, 7, 9, '1 ampulla este', 'Intravénás'),
(13, 10, 14, '1 tabletta', 'Szájon át'),
(14, 12, 13, '1 ampulla', 'Intravénás'),
(15, 13, 15, '1 tabletta este', 'Szájon át');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `meresek`
--

CREATE TABLE `meresek` (
  `me_id` int(11) NOT NULL COMMENT 'Mérések azonosítója',
  `bt_id` int(11) NOT NULL COMMENT 'Betegek azonosítója',
  `f_id` int(11) NOT NULL COMMENT 'Felhasználó azonosítója',
  `vernyomas` char(10) NOT NULL COMMENT 'Beteg vérnyomása',
  `pulzus` int(3) NOT NULL COMMENT 'Beteg pulzusa',
  `veroxigen` int(3) NOT NULL COMMENT 'Beteg véroxigénszintje',
  `homerseklet` char(4) NOT NULL COMMENT 'Beteg hőmérséklete',
  `idopont` datetime NOT NULL COMMENT 'Mérés időpontja'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `meresek`
--

INSERT INTO `meresek` (`me_id`, `bt_id`, `f_id`, `vernyomas`, `pulzus`, `veroxigen`, `homerseklet`, `idopont`) VALUES
(1, 1, 1, '120/80', 72, 98, '36.6', '2026-05-18 08:00:00'),
(2, 3, 3, '165/95', 88, 96, '37.1', '2026-05-19 09:15:00'),
(3, 2, 1, '130/85', 75, 99, '36.8', '2026-05-19 12:30:00'),
(4, 4, 4, '110/70', 65, 100, '36.5', '2026-05-19 14:00:00'),
(5, 1, 2, '125/82', 78, 97, '37.5', '2026-05-19 16:45:00'),
(6, 6, 6, '130/85', 76, 98, '36.7', '2026-05-20 08:15:00'),
(7, 7, 8, '115/75', 68, 99, '36.5', '2026-05-20 09:30:00'),
(8, 8, 11, '140/90', 85, 95, '37.8', '2026-05-20 11:00:00'),
(9, 9, 15, '125/80', 72, 97, '36.6', '2026-05-20 14:20:00'),
(10, 10, 2, '155/95', 90, 94, '37.2', '2026-05-20 16:45:00'),
(11, 11, 4, '110/70', 64, 100, '36.4', '2026-05-21 07:30:00'),
(12, 12, 7, '135/85', 80, 98, '36.9', '2026-05-21 10:15:00'),
(13, 13, 9, '120/75', 70, 99, '36.5', '2026-05-21 12:45:00'),
(14, 14, 10, '160/100', 95, 98, '37.5', '2026-05-21 15:00:00'),
(15, 15, 14, '118/78', 74, 98, '36.7', '2026-05-22 08:00:00'),
(16, 12, 1, '130/70', 80, 97, '37', '2026-05-30 10:03:46'),
(17, 2, 1, '160/100', 72, 99, '37', '2026-06-01 19:47:47'),
(18, 5, 1, '150/70', 80, 94, '37', '2026-06-08 21:02:10'),
(19, 1, 1, '134/75', 90, 97, '37', '2026-12-23 15:36:50');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `mutet`
--

CREATE TABLE `mutet` (
  `m_id` int(11) NOT NULL COMMENT 'Műtét azonositó',
  `bt_id` int(11) NOT NULL COMMENT 'Beteg azonositó (FK)',
  `o_id` int(11) NOT NULL COMMENT 'Orvos azonositó (FK)',
  `idopont` datetime NOT NULL COMMENT 'Műtét kezdésének dátuma',
  `leiras` varchar(100) NOT NULL COMMENT 'Műtét részletes leirása',
  `hossz` time NOT NULL COMMENT 'Műtét hossza',
  `altatas` tinyint(1) NOT NULL COMMENT 'Altatás volt-e?',
  `prioritas` tinyint(1) DEFAULT NULL COMMENT 'Prioritás volt-e?',
  `tipus` varchar(20) NOT NULL COMMENT 'Műtét tipusa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `mutet`
--

INSERT INTO `mutet` (`m_id`, `bt_id`, `o_id`, `idopont`, `leiras`, `hossz`, `altatas`, `prioritas`, `tipus`) VALUES
(1, 1, 1, '2026-04-10 08:00:00', 'Vakbélműtét (Laparoszkópos appendectomia)', '01:30:00', 1, 2, 'Tervezett'),
(2, 4, 3, '2026-04-10 11:00:00', 'Artroszkópos keresztszalag-pótlás (ACL rekonstrukció)', '02:45:00', 1, 1, 'Tervezett'),
(3, 2, 1, '2026-04-11 09:30:00', 'Szöveti glükózmonitor (CGM szenzor) beültetése', '01:00:00', 0, 1, 'Tervezett'),
(4, 5, 4, '2026-04-12 14:00:00', 'Csípőízületi protézis beültetés (combnyaktörésre)', '02:00:00', 0, 3, 'Sürgős'),
(5, 3, 2, '2026-04-13 10:00:00', 'Veseartéria ultrahang és kardiológiai kivizsgálás', '00:45:00', 1, 1, 'Vizsgálat'),
(6, 6, 1, '2026-04-15 09:00:00', 'Laparoszkópos epehólyag-eltávolítás (Cholecystectomia)', '01:15:00', 1, 2, 'Tervezett'),
(7, 14, 4, '2026-04-16 10:30:00', 'Pacemaker (CRT-D) beültetés', '01:30:00', 0, 2, 'Tervezett'),
(8, 11, 1, '2026-04-17 08:30:00', 'Mandulaeltávolítás (Tonsillectomia)', '00:45:00', 1, 3, 'Tervezett'),
(9, 12, 3, '2026-04-18 14:00:00', 'Kézcsonttörés feltárása és rögzítése lemezzel', '02:00:00', 1, 1, 'Sürgős'),
(10, 8, 2, '2026-04-19 11:00:00', 'Diagnosztikus hörgőtükrözés (Bronchoscopia)', '00:30:00', 0, 3, 'Vizsgálat'),
(11, 10, 4, '2026-04-20 09:00:00', 'AV-fistula műtét (érösszeköttetés hemodialízishez)', '01:45:00', 0, 1, 'Sürgős'),
(12, 7, 3, '2026-04-21 13:00:00', 'Koponya CT vizsgálat', '00:45:00', 1, 2, 'Vizsgálat'),
(13, 15, 1, '2026-04-22 10:00:00', 'Diagnosztikus endoszkópia és infúziós terápia', '00:40:00', 0, 3, 'Tervezett'),
(14, 9, 1, '2026-04-23 08:00:00', 'Katéteres vérrög-eltávolítás (Thrombectomia)', '03:15:00', 1, 2, 'Tervezett'),
(15, 13, 5, '2026-04-24 15:30:00', 'Sürgősségi légútbiztosítás és bronchodilatáció', '00:25:00', 0, 1, 'Sürgős');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `orvosok`
--

CREATE TABLE `orvosok` (
  `o_id` int(11) NOT NULL COMMENT 'Orvos azonositója',
  `nev` varchar(50) NOT NULL COMMENT 'Orvos neve',
  `szakterulet` varchar(20) NOT NULL COMMENT 'Orvos szakterülete',
  `email` varchar(30) NOT NULL COMMENT 'Orvos email cime',
  `telefonszam` char(12) NOT NULL COMMENT 'Orvos telefonszama',
  `szobaszam` char(6) DEFAULT NULL COMMENT 'Orvos szobája'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `orvosok`
--

INSERT INTO `orvosok` (`o_id`, `nev`, `szakterulet`, `email`, `telefonszam`, `szobaszam`) VALUES
(1, 'Dr. Bíró Jenő', 'Sebész', 'jeno.biro@korhaz.hu', '+36708642560', 'S01'),
(2, 'Dr. Lakatos Éva', 'Belgyógyász', 'eva.lakatos@korhaz.hu', '+36201349873', 'B12'),
(3, 'Dr. Sipos Áron', 'Aneszteziológus', 'aron.sipos@korhaz.hu', '+36203267459', 'A05'),
(4, 'Dr. Fazekas Pál', 'Kardiológus', 'pal.fazekas@korhaz.hu', '+36301287463', 'K08'),
(5, 'Dr. Nemes Ilona', 'Geriáter', 'ilona.nemes@korhaz.hu', '+36205792369', 'B15'),
(6, 'Dr. Fekete András', 'Traumatológus', 'andras.fekete@korhaz.hu', '+36201122334', 'T01'),
(7, 'Dr. Varga Judit', 'Neurológus', 'judit.varga@korhaz.hu', '+36304455667', 'N05'),
(8, 'Dr. Kovács Zoltán', 'Ortopédus', 'zoltan.kovacs@korhaz.hu', '+36709988776', 'O03'),
(9, 'Dr. Szilágyi Márta', 'Radiológus', 'marta.szilagyi@korhaz.hu', '+36203344556', 'R12'),
(10, 'Dr. Tóth Gergely', 'Urológus', 'gergely.toth@korhaz.hu', '+36301239876', 'U02'),
(11, 'Dr. Németh Klára', 'Szemész', 'klara.nemeth@korhaz.hu', '+36705556666', 'SZ01'),
(12, 'Dr. Balogh Péter', 'Fül-orr-gégész', 'peter.balogh@korhaz.hu', '+36209871234', 'F04'),
(13, 'Dr. Kiss Gabriella', 'Bőrgyógyász', 'gabriella.kiss@korhaz.hu', '+36301119999', 'B03'),
(14, 'Dr. Mészáros Dávid', 'Pszichiáter', 'david.meszaros@korhaz.hu', '+36704443333', 'P07'),
(15, 'Dr. Takács Eszter', 'Onkológus', 'eszter.takacs@korhaz.hu', '+36207778888', 'ON02');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `szobak`
--

CREATE TABLE `szobak` (
  `sz_id` int(11) NOT NULL COMMENT 'Szobák azonositója',
  `szobaszam` int(3) NOT NULL COMMENT 'Szobaszám',
  `emelet` int(2) NOT NULL COMMENT 'Szoba emeleten való elhelyezkedése',
  `kapacitas` int(2) NOT NULL COMMENT 'Szoba maximális kapacitása',
  `tipus` varchar(20) NOT NULL COMMENT 'Szoba tipusa',
  `nemspecifikus` enum('Igen','Nem','','') NOT NULL COMMENT 'Szoba nemspecifikus-e'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `szobak`
--

INSERT INTO `szobak` (`sz_id`, `szobaszam`, `emelet`, `kapacitas`, `tipus`, `nemspecifikus`) VALUES
(1, 101, 1, 2, 'Normál', 'Nem'),
(2, 102, 1, 4, 'Normál', 'Igen'),
(3, 205, 2, 1, 'VIP', 'Igen'),
(4, 310, 3, 2, 'Intenzív', 'Nem'),
(5, 105, 1, 3, 'Normál', 'Nem'),
(6, 103, 1, 4, 'Normál', 'Nem'),
(7, 104, 1, 2, 'Normál', 'Igen'),
(8, 201, 2, 4, 'Normál', 'Nem'),
(9, 202, 2, 3, 'Normál', 'Nem'),
(10, 206, 2, 1, 'VIP', 'Igen'),
(11, 301, 3, 2, 'Intenzív', 'Nem'),
(12, 302, 3, 2, 'Intenzív', 'Nem'),
(13, 311, 3, 4, 'Normál', 'Igen'),
(14, 401, 4, 4, 'Normál', 'Nem'),
(15, 402, 4, 1, 'VIP', 'Igen');

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `beosztas`
--
ALTER TABLE `beosztas`
  ADD PRIMARY KEY (`b_id`),
  ADD KEY `szobak-beosztas` (`sz_id`),
  ADD KEY `felhasznalok-beosztas` (`f_id`);

--
-- A tábla indexei `betegek`
--
ALTER TABLE `betegek`
  ADD PRIMARY KEY (`bt_id`),
  ADD UNIQUE KEY `taj` (`taj`),
  ADD KEY `beteg-szoba` (`sz_id`);

--
-- A tábla indexei `felhasznalok`
--
ALTER TABLE `felhasznalok`
  ADD PRIMARY KEY (`f_id`),
  ADD UNIQUE KEY `email` (`email`) USING BTREE,
  ADD UNIQUE KEY `felhasznalonev_2` (`felhasznalonev`),
  ADD KEY `felhasznalonev` (`felhasznalonev`);

--
-- A tábla indexei `gyogyszer`
--
ALTER TABLE `gyogyszer`
  ADD PRIMARY KEY (`gy_id`);

--
-- A tábla indexei `gyogyszereles`
--
ALTER TABLE `gyogyszereles`
  ADD PRIMARY KEY (`gysz_id`),
  ADD KEY `gyogyszreles-gyogyszer` (`gy_id`),
  ADD KEY `gyogyszereles-beteg` (`bt_id`);

--
-- A tábla indexei `meresek`
--
ALTER TABLE `meresek`
  ADD PRIMARY KEY (`me_id`),
  ADD KEY `Meresek-betegek` (`bt_id`),
  ADD KEY `meresek-felhasznalok` (`f_id`);

--
-- A tábla indexei `mutet`
--
ALTER TABLE `mutet`
  ADD PRIMARY KEY (`m_id`),
  ADD KEY `mutet-beteg` (`bt_id`),
  ADD KEY `mutet-orvos` (`o_id`);

--
-- A tábla indexei `orvosok`
--
ALTER TABLE `orvosok`
  ADD PRIMARY KEY (`o_id`);

--
-- A tábla indexei `szobak`
--
ALTER TABLE `szobak`
  ADD PRIMARY KEY (`sz_id`),
  ADD UNIQUE KEY `szobaszam` (`szobaszam`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `beosztas`
--
ALTER TABLE `beosztas`
  MODIFY `b_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Beosztás azonositó', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT a táblához `betegek`
--
ALTER TABLE `betegek`
  MODIFY `bt_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Beteg azonositója';

--
-- AUTO_INCREMENT a táblához `felhasznalok`
--
ALTER TABLE `felhasznalok`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Felhasználók azonositója';

--
-- AUTO_INCREMENT a táblához `gyogyszer`
--
ALTER TABLE `gyogyszer`
  MODIFY `gy_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Gyógyszer azonositó', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT a táblához `gyogyszereles`
--
ALTER TABLE `gyogyszereles`
  MODIFY `gysz_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Gyógyszrelés azonositó', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT a táblához `meresek`
--
ALTER TABLE `meresek`
  MODIFY `me_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Mérések azonosítója', AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT a táblához `mutet`
--
ALTER TABLE `mutet`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Műtét azonositó', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT a táblához `orvosok`
--
ALTER TABLE `orvosok`
  MODIFY `o_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Orvos azonositója', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT a táblához `szobak`
--
ALTER TABLE `szobak`
  MODIFY `sz_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Szobák azonositója', AUTO_INCREMENT=16;

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `beosztas`
--
ALTER TABLE `beosztas`
  ADD CONSTRAINT `felhasznalok-beosztas` FOREIGN KEY (`f_id`) REFERENCES `felhasznalok` (`f_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `szobak-beosztas` FOREIGN KEY (`sz_id`) REFERENCES `szobak` (`sz_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `betegek`
--
ALTER TABLE `betegek`
  ADD CONSTRAINT `beteg-szoba` FOREIGN KEY (`sz_id`) REFERENCES `szobak` (`sz_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `gyogyszereles`
--
ALTER TABLE `gyogyszereles`
  ADD CONSTRAINT `gyogyszereles-beteg` FOREIGN KEY (`bt_id`) REFERENCES `betegek` (`bt_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `gyogyszreles-gyogyszer` FOREIGN KEY (`gy_id`) REFERENCES `gyogyszer` (`gy_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `meresek`
--
ALTER TABLE `meresek`
  ADD CONSTRAINT `Meresek-betegek` FOREIGN KEY (`bt_id`) REFERENCES `betegek` (`bt_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `meresek-felhasznalok` FOREIGN KEY (`f_id`) REFERENCES `felhasznalok` (`f_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `mutet`
--
ALTER TABLE `mutet`
  ADD CONSTRAINT `mutet-beteg` FOREIGN KEY (`bt_id`) REFERENCES `betegek` (`bt_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `mutet-orvos` FOREIGN KEY (`o_id`) REFERENCES `orvosok` (`o_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
