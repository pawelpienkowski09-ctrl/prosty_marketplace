-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2026 at 09:08 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nocturne_games`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `ogloszenia`
--

CREATE TABLE `ogloszenia` (
  `id` int(11) NOT NULL,
  `tytul` varchar(100) NOT NULL,
  `opis` text NOT NULL,
  `cena` decimal(10,2) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sprzedane` tinyint(1) DEFAULT 0,
  `data_dodania` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `ogloszenia`
--

INSERT INTO `ogloszenia` (`id`, `tytul`, `opis`, `cena`, `user_id`, `sprzedane`, `data_dodania`) VALUES
(6, 'Tomb Raider', 'Gra Tomb Raider przedstawia historię pochodzenia Lary Croft oraz jej przemianę z młodej dziewczyny w twardą kobietę, walczącą o przetrwanie.', 90.00, 1, 1, '2026-04-16 10:16:14'),
(7, 'Devil may Cry HD Collection', 'Popularne stylowe gry akcji Devil May Cry, Devil May Cry 2 oraz Devil May Cry 3 Special Edition powracają zebrane w jednej kolekcji!', 130.00, 1, 1, '2026-04-16 10:17:37'),
(8, 'Metro 2033', 'Set in the shattered subway of a post apocalyptic Moscow, Metro 2033 is a story of intensive underground survival where the fate of mankind rests in your hands. In 2013 the world was devastated by an apocalyptic event, annihilating almost all mankind and turning the earth’s surface into a poisonous wasteland.', 58.00, 2, 0, '2026-04-16 10:27:16'),
(9, 'Wiedźmin 3: Dziki Gon', 'Nazywasz się Geralt z Rivii i jesteś wiedźminem w świecie zniszczonym wojną i pełnym krwiożerczych bestii. Twoje zadanie? Musisz odnaleźć Ciri — swoją przybraną córkę obdarzoną mocą zdolną uratować świat lub pogrążyć go w ruinie.', 150.00, 2, 0, '2026-04-16 10:28:02'),
(10, 'DEATH STRANDING', 'Legendarny twórca gier, Hideo Kojima, przedstawia swoje nowe, nieszablonowe dzieło. Sam Bridges musi stawić czoła światu, który uległ całkowitej przemianie po Wdarciu Śmierci. Niosąc szczątki przyszłości w swoich rękach, wyrusz w podróż, by scalić zrujnowany świat – krok za krokiem.', 200.00, 2, 1, '2026-04-16 10:30:15'),
(11, 'Dying Light', 'Pierwszoosobowa gra action-survival osadzona w otwartym, postapokaliptycznym świecie opanowanym przez krwiożercze zombie. Przemierzaj miasto zniszczone przez epidemię tajemniczego wirusa. Szukaj zasobów, twórz broń i staw czoła hordom zarażonych.', 90.00, 2, 0, '2026-04-16 10:56:18'),
(12, 'test', 'test', 12.00, 4, 0, '2026-04-17 07:25:06');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `uzytkownicy`
--

CREATE TABLE `uzytkownicy` (
  `id` int(11) NOT NULL,
  `nazwa` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `haslo` varchar(255) NOT NULL,
  `data_utworzenia` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `uzytkownicy`
--

INSERT INTO `uzytkownicy` (`id`, `nazwa`, `mail`, `haslo`, `data_utworzenia`) VALUES
(1, 'pawel', 'paul@gmail.com', '$2y$10$YYmbkqLHCvqPTHX5qDsOZuULYWUSwSGS9pncRulXjxH4lMvc4KBJy', '2026-04-16 08:17:45'),
(2, 'piotr', 'bndfcuiabwfva@gamil.com', '$2y$10$PO4RGi.2J1NEzIvPKz79i.FkseJF6ESKASEgedtwwdiMHKzoV6M7q', '2026-04-16 10:19:05'),
(3, 'Marek', 'marek@marek.com', '$2y$10$DscrhG4ZrcRdLfcOYirGVuJx8bGAb5BfiyWUae/To8hJnCHPk854O', '2026-04-16 10:53:40'),
(4, 'test', 'test@gamil.com', '$2y$10$7fLi.gLKhuvtbo36HTtVoe12myv9.aHm48yuZ2yHt2PBixBFZFPbC', '2026-04-17 07:24:28');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `ogloszenia`
--
ALTER TABLE `ogloszenia`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nazwa` (`nazwa`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ogloszenia`
--
ALTER TABLE `ogloszenia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
