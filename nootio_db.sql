-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: db:3306
-- Tiempo de generación: 05-06-2026 a las 19:13:36
-- Versión del servidor: 9.3.0
-- Versión de PHP: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nootio_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cards`
--

CREATE TABLE `cards` (
  `ID` int NOT NULL,
  `parent_ID` int NOT NULL,
  `type` tinyint NOT NULL DEFAULT '0' COMMENT 'see card_types table',
  `top` smallint NOT NULL COMMENT 'position',
  `left` smallint NOT NULL COMMENT 'position',
  `width` smallint UNSIGNED DEFAULT NULL COMMENT 'Null = auto',
  `height` smallint UNSIGNED DEFAULT NULL COMMENT 'Null = auto',
  `zindex` smallint UNSIGNED NOT NULL DEFAULT '0',
  `rotation` smallint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cards_types`
--

CREATE TABLE `cards_types` (
  `ID` int NOT NULL,
  `name` varchar(20) NOT NULL,
  `displayName` varchar(20) NOT NULL,
  `icon` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `cards_types`
--

INSERT INTO `cards_types` (`ID`, `name`, `displayName`, `icon`) VALUES
(1, 'board', 'Board', 'fa-solid fa-book'),
(2, 'note', 'Note', 'fa-regular fa-note-sticky'),
(3, 'checklist', 'Checklist', 'fa-solid fa-list-ul'),
(4, 'color', 'Color', 'fa-solid fa-paintbrush'),
(5, 'link', 'Link', 'fa-solid fa-link'),
(6, 'image', 'Image', 'fa-regular fa-image'),
(7, 'heading', 'Heading', 'fa-solid fa-heading');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `card_board`
--

CREATE TABLE `card_board` (
  `card_ID` int NOT NULL,
  `title` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `color` varchar(12) NOT NULL,
  `icon_ID` int NOT NULL,
  `public_key` varchar(180) NOT NULL,
  `guid` varchar(180) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `card_checklist`
--

CREATE TABLE `card_checklist` (
  `card_ID` int NOT NULL,
  `checklist` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `card_color`
--

CREATE TABLE `card_color` (
  `card_ID` int NOT NULL,
  `color` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `card_heading`
--

CREATE TABLE `card_heading` (
  `card_ID` int NOT NULL,
  `content` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `color` varchar(7) NOT NULL,
  `family` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `card_image`
--

CREATE TABLE `card_image` (
  `card_ID` int NOT NULL,
  `filename` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `meta` varchar(180) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `card_link`
--

CREATE TABLE `card_link` (
  `card_ID` int NOT NULL,
  `title` varchar(120) NOT NULL,
  `url` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `link_type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=normal, 2=youtube',
  `showImage` tinyint(1) NOT NULL DEFAULT '1',
  `showDescription` tinyint(1) NOT NULL DEFAULT '1',
  `image` varchar(120) NOT NULL,
  `description` varchar(800) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `color` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `card_note`
--

CREATE TABLE `card_note` (
  `card_ID` int NOT NULL,
  `content` varchar(800) NOT NULL,
  `color` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `icons`
--

CREATE TABLE `icons` (
  `ID` smallint NOT NULL,
  `title` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `aliases` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `filename` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `keywords` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `category` int NOT NULL,
  `subcategory` int NOT NULL,
  `display_order` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `icons`
--

INSERT INTO `icons` (`ID`, `title`, `aliases`, `filename`, `keywords`, `category`, `subcategory`, `display_order`) VALUES
(1, 'Sword', 'espada,blade', 'sword', 'swords,melee', 5, 14, 0),
(2, 'Dualsword', 'espada,blade', 'dualsword', 'swords,melee', 5, 14, 0),
(3, 'Bow and Arrow', 'bow,arrow', 'bowandarrow', 'range', 5, 14, 0),
(4, 'Spear', '', 'spear', 'weapons,melee', 5, 14, 0),
(5, 'Knife', 'dagger', 'knife', 'swords,melee', 5, 14, 0),
(6, 'Gun', 'pistol', 'gun', 'range', 5, 14, 0),
(7, 'Shield', '', 'shield', 'equipment,defense', 5, 15, 0),
(8, 'Orb', 'ball', 'orb', 'magic,accesory', 5, 16, 0),
(9, 'Bonfire', 'fireplace', 'bonfire', 'exploration,survival,camping', 5, 17, 0),
(10, 'Potion', 'elixir', 'potion', 'drink', 5, 18, 0),
(11, 'Gem', 'diamond', 'gem', 'gem,material', 5, 16, 0),
(12, 'Monster', '', 'monster', '', 5, 19, 0),
(13, 'World', '', 'world', 'planet', 3, 12, 0),
(14, 'Mountain', 'hill', 'mountain', 'earth,ground', 3, 12, 0),
(15, 'Pine', 'Tree', 'tree', 'earth,ground', 3, 12, 0),
(16, 'Feather', '', 'feather', 'quill', 3, 12, 0),
(17, 'Flower', '', 'flower', 'flora', 3, 12, 0),
(18, 'Flow', 'movement', 'flow', '', 3, 13, 0),
(19, 'Swirl', '', 'swirl', '', 3, 13, 0),
(20, 'Playstation', 'sony', 'playstation', 'gaming,brands,psx', 4, 20, 0),
(21, 'Steam', '', 'steam', 'gaming,brands,pc', 4, 20, 0),
(22, 'XBOX', 'microsoft', 'xbox', 'gaming,brands,xbox', 4, 20, 0),
(23, 'Switch', 'nintendo switch', 'switch', 'gaming,brands,nintendo', 4, 20, 0),
(24, 'a', '', 'a', 'alphabet,letter', 1, 6, 1),
(25, 'b', '', 'b', 'alphabet,letter', 1, 6, 2),
(26, 'c', '', 'c', 'alphabet,letter', 1, 6, 3),
(27, 'd', '', 'd', 'alphabet,letter', 1, 6, 4),
(28, 'e', '', 'e', 'alphabet,letter', 1, 6, 5),
(29, 'f', '', 'f', 'alphabet,letter', 1, 6, 6),
(30, 'g', '', 'g', 'alphabet,letter', 1, 6, 7),
(31, 'h', '', 'h', 'alphabet,letter', 1, 6, 8),
(32, 'i', '', 'i', 'alphabet,letter', 1, 6, 9),
(33, 'j', '', 'j', 'alphabet,letter', 1, 6, 10),
(34, 'k', '', 'k', 'alphabet,letter', 1, 6, 11),
(35, 'l', '', 'l', 'alphabet,letter', 1, 6, 12),
(36, 'm', '', 'm', 'alphabet,letter', 1, 6, 13),
(37, 'n', '', 'n', 'alphabet,letter', 1, 6, 14),
(38, 'o', '', 'o', 'alphabet,letter', 1, 6, 15),
(39, 'p', '', 'p', 'alphabet,letter', 1, 6, 16),
(40, 'q', '', 'q', 'alphabet,letter', 1, 6, 17),
(41, 'r', '', 'r', 'alphabet,letter', 1, 6, 18),
(42, 's', '', 's', 'alphabet,letter', 1, 6, 19),
(43, 't', '', 't', 'alphabet,letter', 1, 6, 20),
(44, 'u', '', 'u', 'alphabet,letter', 1, 6, 21),
(45, 'v', '', 'v', 'alphabet,letter', 1, 6, 22),
(46, 'w', '', 'w', 'alphabet,letter', 1, 6, 23),
(47, 'x', '', 'x', 'alphabet,letter', 1, 6, 24),
(48, 'y', '', 'y', 'alphabet,letter', 1, 6, 25),
(49, 'z', '', 'z', 'alphabet,letter', 1, 6, 26),
(50, '0', 'zero,null', '0', 'number', 1, 7, 1),
(51, '1', 'one,first', '1', 'number', 1, 7, 2),
(52, '2', 'two,second', '2', 'number', 1, 7, 3),
(53, '3', 'tree,third', '3', 'number', 1, 7, 4),
(54, '4', 'four,forth', '4', 'number', 1, 7, 5),
(55, '5', 'five,fifth', '5', 'number', 1, 7, 6),
(56, '6', 'six,sixth', '6', 'number', 1, 7, 7),
(57, '7', 'seven,seventh', '7', 'number', 1, 7, 8),
(58, '8', 'eight,eigthth', '8', 'number', 1, 7, 9),
(59, '9', 'nine,ninth', '9', 'number', 1, 7, 10),
(60, '#', 'numeral,hash', 'numeral', 'symbol,hash,number', 1, 8, 1),
(61, '?', 'question', 'question', 'symbol,question', 1, 8, 2),
(62, '!', 'exclamation', 'exclamation', 'symbol,warning,danger', 1, 8, 3),
(63, '@', 'at', 'at', 'symbol,at', 1, 8, 4),
(64, '%', 'percent', 'percent', 'symbol,percent', 1, 8, 5),
(65, '&', 'ampersand', 'ampersand', 'symbol', 1, 8, 6),
(66, '<', 'lessthan', 'lessthan', 'symbol', 1, 8, 7),
(67, '>', 'morethan', 'morethan', 'symbol', 1, 8, 8),
(68, 'Controller', 'control', 'controller', 'gaming,device', 2, 11, 1),
(69, 'User', '', 'user', 'user', 1, 11, 2),
(70, 'Food', 'food,miku,chunk', 'food', 'survival', 5, 4, 1),
(71, 'Build', 'contruct', 'build', 'building,base,exploration', 5, 4, 1),
(72, 'Tool', 'hatchet', 'tool', 'crafting,gathering,looting', 5, 4, 1),
(73, 'Trex', 'tiranosaur', 'trex', 'dinosaur,fosil', 3, 3, 3),
(74, 'Triceratops', 'trike', 'triceratops', 'dinosaur,fosil', 3, 3, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `icon_category`
--

CREATE TABLE `icon_category` (
  `ID` int NOT NULL,
  `title` varchar(64) NOT NULL,
  `keywords` varchar(255) NOT NULL,
  `parent_ID` int NOT NULL,
  `display_order` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `icon_category`
--

INSERT INTO `icon_category` (`ID`, `title`, `keywords`, `parent_ID`, `display_order`) VALUES
(1, 'writing', 'text', 0, 4),
(2, 'System', '', 0, 5),
(3, 'nature', '', 0, 2),
(4, 'brands', '', 0, 3),
(5, 'gaming', '', 0, 1),
(6, 'alphabet', '', 1, 1),
(7, 'numbers', '', 1, 2),
(8, 'symbols', '', 1, 3),
(9, 'nootio', '', 2, 1),
(10, 'ux', '', 2, 2),
(11, 'general', '', 2, 3),
(12, 'world', '', 3, 1),
(13, 'elements', '', 3, 2),
(14, 'weapons', '', 5, 1),
(15, 'armour', '', 5, 2),
(16, 'accesories', '', 5, 3),
(17, 'survival', '', 5, 4),
(18, 'loot', '', 5, 5),
(19, 'enemies', '', 5, 6),
(20, 'platforms', '', 4, 1),
(21, 'dinosaurs', '', 3, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `ID` int NOT NULL,
  `username` varchar(80) NOT NULL,
  `displaytitle` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `level` enum('god','admin','premium','subscriber','guest') NOT NULL DEFAULT 'guest',
  `email` varchar(80) NOT NULL,
  `google_id` varchar(30) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `public_key` varchar(30) NOT NULL,
  `icon_ID` tinyint NOT NULL DEFAULT '1',
  `icon_color` varchar(8) NOT NULL,
  `icon_bg_color` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_card`
--

CREATE TABLE `user_card` (
  `user_ID` int NOT NULL,
  `card_ID` int NOT NULL,
  `permission` tinyint NOT NULL DEFAULT '0' COMMENT '0=owner, 1=shared, 2=viewer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `cards_types`
--
ALTER TABLE `cards_types`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `card_board`
--
ALTER TABLE `card_board`
  ADD PRIMARY KEY (`card_ID`);

--
-- Indices de la tabla `card_checklist`
--
ALTER TABLE `card_checklist`
  ADD PRIMARY KEY (`card_ID`);

--
-- Indices de la tabla `card_color`
--
ALTER TABLE `card_color`
  ADD PRIMARY KEY (`card_ID`);

--
-- Indices de la tabla `card_heading`
--
ALTER TABLE `card_heading`
  ADD PRIMARY KEY (`card_ID`);

--
-- Indices de la tabla `card_image`
--
ALTER TABLE `card_image`
  ADD PRIMARY KEY (`card_ID`);

--
-- Indices de la tabla `card_link`
--
ALTER TABLE `card_link`
  ADD PRIMARY KEY (`card_ID`);

--
-- Indices de la tabla `card_note`
--
ALTER TABLE `card_note`
  ADD PRIMARY KEY (`card_ID`);

--
-- Indices de la tabla `icons`
--
ALTER TABLE `icons`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `icon_category`
--
ALTER TABLE `icon_category`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `public_key` (`public_key`);

--
-- Indices de la tabla `user_card`
--
ALTER TABLE `user_card`
  ADD PRIMARY KEY (`card_ID`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cards`
--
ALTER TABLE `cards`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cards_types`
--
ALTER TABLE `cards_types`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `card_board`
--
ALTER TABLE `card_board`
  MODIFY `card_ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `card_link`
--
ALTER TABLE `card_link`
  MODIFY `card_ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `icons`
--
ALTER TABLE `icons`
  MODIFY `ID` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT de la tabla `icon_category`
--
ALTER TABLE `icon_category`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
