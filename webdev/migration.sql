-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Окт 10 2026 г., 20:57
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `calc`
--

--
-- Дамп данных таблицы `operation`
--

INSERT INTO `operation` (`login`, `operation`, `operation_date`, `id`, `x`, `y`, `z`) VALUES
('admin', 0, '2026-10-10 14:56:19', 1, 1, 2, 0),
('admin', 0, '2026-10-10 15:00:33', 2, 1, 2, 0),
('admin', 0, '2026-10-10 15:29:06', 3, 1, 2, 2),
('admin', 0, '2026-10-10 15:34:42', 4, 1, 2, 3),
('admin', 0, '2026-10-10 16:21:13', 5, 1, 2, 3),
('admin', 0, '2026-10-10 16:25:12', 6, 1, 2, 3),
('admin', 0, '2026-10-10 16:25:54', 7, 1, 2, 3),
('admin', 0, '2026-10-10 16:26:04', 8, 1, 2, 3),
('admin', 0, '2026-10-10 16:26:14', 9, 1, 2, 3),
('admin', 0, '2026-10-10 16:33:52', 10, 1, 2, 3),
('admin', 0, '2026-10-10 16:58:29', 11, 1, 2, 3),
('admin', 0, '2026-10-10 17:11:44', 12, 1, 2, 3),
('admin', 0, '2026-10-10 17:34:00', 13, 1, 3, 4),
('admin', 0, '2026-10-10 17:34:04', 14, 1, 3, 4),
('admin', 0, '2026-10-10 17:34:07', 15, 1, 3, 3),
('admin', 0, '2026-10-10 17:34:12', 16, 1, 3, 3),
('admin', 0, '2026-10-10 17:34:16', 17, 1, 3, -2),
('admin', 0, '2026-10-10 17:35:06', 18, 1, 3, 4),
('admin', 0, '2026-10-10 17:35:14', 19, 1, 3, 4),
('admin', 0, '2026-10-10 17:35:21', 20, 1, 3, 3),
('admin', 0, '2026-10-10 17:40:12', 21, 1, 2, 3),
('RK', 0, '2026-10-10 18:44:46', 22, 1, 2, 3),
('RK', 0, '2026-10-10 18:45:02', 23, 4, 3, 1),
('RK', 0, '2026-10-10 18:45:11', 24, 5, 6, 30);

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`login`, `name`, `pwd_hash`) VALUES
('admin', 'Ivan', '$2y$10$Tf8E932zN2USuB3.2WfwDOiFfOXouQOR1s.DNLlojGyxG.V/LX3jW'),
('RK', 'KosenkovRN', '$2y$10$Tf8E932zN2USuB3.2WfwDOiFfOXouQOR1s.DNLlojGyxG.V/LX3jW'),
('Ruslan', 'Ruslan', '1234567');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
