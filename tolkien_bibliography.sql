-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2026. Máj 17. 12:58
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
-- Adatbázis: `tolkien_bibliography`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `original_title` varchar(255) DEFAULT NULL,
  `publication_year` int(11) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT 'default_book.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `books`
--

INSERT INTO `books` (`id`, `title`, `original_title`, `publication_year`, `category`, `description`, `cover_image`) VALUES
(1, 'A Hobbit', 'The Hobbit', 1937, 'Regény', NULL, 'book_1.jpg'),
(2, 'A Gyűrű Szövetsége', 'The Fellowship of the Ring', 1954, 'Regény', NULL, 'book_2.jpg'),
(3, 'A Két Torony', 'The Two Towers', 1954, 'Regény', NULL, 'book_3.jpg'),
(4, 'A Király Visszatér', 'The Return of the King', 1955, 'Regény', NULL, 'book_4.jpg'),
(5, 'A Szilmarilok', 'The Silmarillion', 1977, 'Posztumusz mű', NULL, 'book_5.jpg'),
(6, 'Beren és Lúthien', 'Beren and Lúthien', 2017, 'Posztumusz mű', NULL, 'book_6.jpg'),
(7, 'Húrin gyermekei', 'The Children of Húrin', 2007, 'Posztumusz mű', NULL, 'book_7.jpg'),
(8, 'Gondolin bukása', 'The Fall of Gondolin', 2018, 'Posztumusz mű', NULL, 'book_8.jpg'),
(9, 'Befejezetlen Regék Númenorról és Középföldéről', 'Unfinished Tales', 1980, 'Posztumusz mű', NULL, 'book_9.jpg'),
(10, 'Középfölde históriája I. – Az elveszett mesék könyve I.', 'The Book of Lost Tales Part I', 1983, 'Középfölde históriája', NULL, 'book_10.jpg'),
(11, 'Középfölde históriája II. – Az elveszett mesék könyve II.', 'The Book of Lost Tales Part II', 1984, 'Középfölde históriája', NULL, 'book_11.jpg'),
(12, 'Középfölde históriája III. – Beleriand dalai', 'The Lays of Beleriand', 1985, 'Középfölde históriája', NULL, 'book_12.jpg'),
(13, 'Középfölde históriája IV. – Középfölde formálódása', 'The Shaping of Middle-earth', 1986, 'Középfölde históriája', NULL, 'book_13.jpg'),
(14, 'Középfölde históriája V. – Az Elveszett Út és más írások', 'The Lost Road and Other Writings', 1987, 'Középfölde históriája', NULL, 'book_14.jpg'),
(15, 'Középfölde históriája VI. – A Homály Visszatér', 'The Return of the Shadow', 1988, 'Középfölde históriája', NULL, 'book_15.jpg'),
(16, 'Középfölde históriája VII. – Vasudvard árulása', 'The Treason of Isengard', 1989, 'Középfölde históriája', NULL, 'book_16.jpg'),
(17, 'Középfölde históriája VIII. – A Gyűrűháború', 'The War of the Ring', 1990, 'Középfölde históriája', NULL, 'book_17.jpg'),
(18, 'Középfölde históriája IX. – Sauron veresége', 'Sauron Defeated', 1992, 'Középfölde históriája', NULL, 'book_18.jpg'),
(19, 'Középfölde históriája X. – Morgoth gyűrűje', 'Morgoth\'s Ring', 1993, 'Középfölde históriája', NULL, 'book_19.jpg'),
(20, 'Középfölde históriája XI. – Az Ékkőháború', 'The War of the Jewels', 1994, 'Középfölde históriája', NULL, 'book_20.jpg'),
(21, 'Középfölde históriája XII. – Középfölde népei', 'The Peoples of Middle-earth', 1996, 'Középfölde históriája', NULL, 'book_21.jpg'),
(22, 'Középfölde természete', 'The Nature of Middle-earth', 2021, 'Egyéb', NULL, 'book_22.jpg'),
(23, 'Tolkien levelei', 'The Letters of J.R.R. Tolkien', 1981, 'Egyéb', NULL, 'book_23.jpg'),
(24, 'Tom Bombaldil', 'The Adventures of Tom Bombadil', 1962, 'Verseskötet', NULL, 'book_24.jpg'),
(25, 'Bilbó utolsó dala', 'Bilbo\'s Last Song', 1974, 'Vers', NULL, 'book_25.jpg'),
(26, 'A hobbit művészete', 'The Art of The Hobbit', 2011, 'Művészeti album', NULL, 'book_26.jpg'),
(27, 'A hobbit története', 'The History of The Hobbit', 2007, 'Kutatás', NULL, 'book_27.jpg'),
(28, 'Tolkien Meséi', 'Tales from the Perilous Realm', 1997, 'Antológia', NULL, 'book_28.jpg');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT a táblához `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
