-- Это выгрузка из рабочего phpMyAdmin и так как я проверяла работу 
-- функций,не во всех полях есть 10-15 данных
-- Однако все данные которыми можно заполнить таблицы 
-- находятся в нужном количестве, требуемому по тз в файле seed.sql





-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 04 2026 г., 07:55
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `hotel_intranet`
--

-- --------------------------------------------------------

--
-- Структура таблицы `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `guest_name` varchar(150) NOT NULL,
  `guest_phone` varchar(20) DEFAULT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `status` enum('active','completed','cancelled') DEFAULT 'active',
  `created_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `bookings`
--

INSERT INTO `bookings` (`id`, `room_id`, `guest_name`, `guest_phone`, `check_in`, `check_out`, `status`, `created_by`, `created_at`) VALUES
(1, 1, 'Ковалёв Артём Игоревич', '+7 921 345-67-89', '2026-11-25', '2026-11-28', 'active', 2, '2026-11-20 14:00:00'),
(2, 6, 'Захарова Екатерина Павловна', '+7 911 234-56-78', '2026-11-24', '2026-11-27', 'active', 1, '2026-11-21 10:30:00'),
(3, 10, 'Семья Орловых', '+7 905 876-54-32', '2026-12-31', '2027-01-04', 'active', 2, '2026-11-22 11:00:00'),
(4, 2, 'Морозов Денис Андреевич', '+7 900 111-22-33', '2026-11-18', '2026-11-20', 'completed', 2, '2026-11-15 09:00:00'),
(5, 3, 'Васильева Ирина Олеговна', '+7 903 444-55-66', '2026-11-15', '2026-11-17', 'completed', 1, '2026-11-10 16:20:00'),
(6, 7, 'Гусев Сергей Петрович', '+7 916 777-88-99', '2026-11-10', '2026-11-12', 'completed', 2, '2026-11-08 13:15:00'),
(7, 9, 'Лебедева Ольга Ивановна', NULL, '2026-11-05', '2026-11-07', 'completed', 1, '2026-11-01 12:00:00'),
(8, 5, 'Тихонов Максим Юрьевич', '+7 925 000-11-22', '2026-11-28', '2026-11-30', 'active', 2, '2026-11-23 15:40:00'),
(9, 8, 'Фролова Дарья Сергеевна', '+7 909 333-44-55', '2026-11-22', '2026-11-25', 'cancelled', 1, '2026-11-12 10:00:00'),
(10, 11, 'Белов Андрей Викторович', '+7 921 666-77-88', '2026-12-05', '2026-12-08', 'active', 2, '2026-11-24 09:30:00'),
(11, 2, 'Сорокина Елена Михайловна', '+7 903 222-33-44', '2026-12-01', '2026-12-03', 'active', 1, '2026-11-24 18:10:00'),
(12, 7, 'Крылов Павел Дмитриевич', '+7 916 555-66-77', '2026-11-14', '2026-11-15', 'cancelled', 2, '2026-11-05 11:45:00');

-- --------------------------------------------------------

--
-- Структура таблицы `cleaning_tasks`
--

CREATE TABLE `cleaning_tasks` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `assignee_id` int(11) NOT NULL,
  `task_date` date NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `status` enum('new','done') DEFAULT 'new',
  `created_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `cleaning_tasks`
--

INSERT INTO `cleaning_tasks` (`id`, `room_id`, `assignee_id`, `task_date`, `note`, `status`, `created_by`, `created_at`) VALUES
(1, 3, 3, '2026-11-26', 'Уборка после выезда: полная смена белья, санузел, проверить мини-бар', 'new', 1, '2026-11-26 12:05:00'),
(2, 9, 4, '2026-11-26', 'Генеральная: окна, шторы на проветривание, ковролин', 'new', 1, '2026-11-25 17:30:00'),
(3, 4, 3, '2026-11-26', 'Номер на ремонте — только вынос мусора после техников', 'new', 1, '2026-11-26 09:00:00'),
(4, 6, 4, '2026-11-25', 'Уборка после выезда', 'done', 1, '2026-11-25 11:00:00'),
(5, 7, 3, '2026-11-25', 'Поддерживающая уборка', 'done', 1, '2026-11-25 08:30:00'),
(6, 2, 4, '2026-11-24', 'Уборка после выезда', 'done', 1, '2026-11-24 12:10:00'),
(7, 11, 3, '2026-11-27', 'Подготовка к новогодней брони: проверить украшения, доп. бельё', 'new', 1, '2026-11-26 10:00:00'),
(8, 5, 4, '2026-11-24', 'Поддерживающая уборка', 'done', 1, '2026-11-24 09:00:00'),
(9, 8, 3, '2026-11-23', 'Уборка после выезда, гость просил проверить сейф', 'done', 1, '2026-11-23 13:00:00'),
(10, 10, 4, '2026-11-26', 'Поддерживающая уборка для проживающих гостей', 'new', 1, '2026-11-26 08:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `departments`
--

INSERT INTO `departments` (`id`, `name`) VALUES
(1, 'Ресепшн'),
(2, 'Служба номерного фонда'),
(3, 'Техслужба'),
(4, 'Ресторан');

-- --------------------------------------------------------

--
-- Структура таблицы `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `documents`
--

INSERT INTO `documents` (`id`, `title`, `description`, `filename`, `uploaded_by`, `created_at`) VALUES
(1, 'Инструкция по заселению гостей', 'Актуальная версия от 10.11.2026. Порядок проверки документов, выдача ключей, информирование о правилах проживания.', NULL, 1, '2026-11-10 09:00:00'),
(3, 'Инструкция по пожарной безопасности', 'План эвакуации, расположение огнетушителей, ответственные по этажам.', NULL, 1, '2026-10-15 10:00:00'),
(6, 'Прайс-лист на дополнительные услуги', 'Поздний выезд, ранний заезд, трансфер, завтрак в номер.', NULL, 1, '2026-11-01 09:30:00'),
(9, 'Инструкция по работе с порталом', 'Как пользоваться интранетом: бронирования, заявки на ремонт, задания на уборку.', NULL, 1, '2026-11-11 10:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `maintenance_requests`
--

CREATE TABLE `maintenance_requests` (
  `id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `status` enum('new','in_progress','done') DEFAULT 'new',
  `author_id` int(11) NOT NULL,
  `assignee_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `maintenance_requests`
--

INSERT INTO `maintenance_requests` (`id`, `room_id`, `location`, `title`, `description`, `priority`, `status`, `author_id`, `assignee_id`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 'Течёт смеситель в ванной', '', 'high', 'in_progress', 3, 5, '2026-11-25 09:15:00', '2026-11-28 11:30:05'),
(2, NULL, 'холл 2 этажа', 'Не работает розетка у дивана', '', 'low', 'new', 2, NULL, '2026-11-26 11:40:00', '2026-11-28 11:30:05'),
(3, 12, NULL, 'Замена перегоревшей лампы в торшере', '', 'low', 'done', 3, 6, '2026-11-24 14:00:00', '2026-11-28 11:30:05'),
(4, 1, NULL, 'Кондиционер шумит при работе', '', 'medium', 'in_progress', 2, 5, '2026-11-23 10:20:00', '2026-11-28 11:30:05'),
(5, 7, NULL, 'Перекосило дверь балкона', '', 'medium', 'new', 2, NULL, '2026-11-26 08:50:00', '2026-11-28 11:30:05'),
(6, NULL, 'кухня ресторана', 'Не включается посудомоечная машина', '', 'high', 'in_progress', 7, 6, '2026-11-25 15:30:00', '2026-11-28 11:30:05'),
(7, 6, NULL, 'Заменить уплотнитель в душе', '', 'medium', 'done', 3, 5, '2026-11-22 12:00:00', '2026-11-28 11:30:05'),
(8, 10, NULL, 'Скрипит кровать', '', 'low', 'done', 2, 6, '2026-11-20 16:45:00', '2026-11-28 11:30:05'),
(9, NULL, 'коридор 3 этажа', 'Отклеились обои возле лифта', '', 'low', 'new', 4, NULL, '2026-11-26 10:10:00', '2026-11-28 11:30:05'),
(10, 8, NULL, 'Слабый напор горячей воды', '', 'high', 'new', 2, NULL, '2026-11-26 13:25:00', '2026-11-28 11:30:05');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `author_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `author_id`, `created_at`) VALUES
(7, 'Завтраки теперь с 6:30', 'По просьбам гостей ресторан начинает завтраки на полчаса раньше — с 6:30.', 1, '2026-11-15 08:00:00'),
(8, 'Итоги проверки пожарной безопасности', 'Проверка пройдена без замечаний. Спасибо техслужбе за подготовку.', 1, '2026-11-17 16:40:00'),
(9, 'Новогоднее корпоративное мероприятие', '26 декабря — новогодний ужин для сотрудников в ресторане. Желающих помочь с организацией просим откликнуться.', 1, '2026-11-20 13:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'employee');

-- --------------------------------------------------------

--
-- Структура таблицы `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `number` varchar(10) NOT NULL,
  `floor` int(11) NOT NULL,
  `category` enum('standard','comfort','lux') DEFAULT 'standard',
  `price` decimal(10,2) NOT NULL,
  `status` enum('free','occupied','cleaning','repair') DEFAULT 'free'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `rooms`
--

INSERT INTO `rooms` (`id`, `number`, `floor`, `category`, `price`, `status`) VALUES
(1, '101', 1, 'standard', 3500.00, 'occupied'),
(2, '102', 1, 'standard', 3500.00, 'free'),
(3, '103', 1, 'standard', 3500.00, 'cleaning'),
(4, '104', 1, 'standard', 3200.00, 'repair'),
(5, '105', 1, 'standard', 3500.00, 'free'),
(6, '201', 2, 'comfort', 5000.00, 'occupied'),
(7, '202', 2, 'comfort', 5000.00, 'free'),
(8, '203', 2, 'comfort', 5200.00, 'free'),
(9, '204', 2, 'comfort', 5000.00, 'cleaning'),
(10, '301', 3, 'lux', 8500.00, 'occupied'),
(11, '302', 3, 'lux', 8500.00, 'free'),
(12, '303', 3, 'lux', 9000.00, 'repair');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password_hash`, `full_name`, `email`, `phone`, `role_id`, `department_id`, `created_at`) VALUES
(1, 'admin', '$2y$10$skon6Ym6/CYwgkea2xooOuwAPx5/Wt.2yyYlTZQuOVhjRDn.Kvs/a', 'Смирнова Анна Петровна', 'smirnova@avrora.local', '+7 900 111-11-11', 1, 1, '2026-11-25 23:05:48'),
(2, 'ivanov', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Иванов Игорь Сергеевич', 'ivanov@avrora.local', '+7 900 222-22-22', 2, 1, '2026-11-25 23:05:48'),
(3, 'petrova', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Петрова Мария Андреевна', 'petrova@avrora.local', '+7 900 333-33-33', 2, 2, '2026-11-25 23:05:48'),
(4, 'kuzmina', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Кузьмина Ольга Викторовна', 'kuzmina@avrora.local', '+7 900 444-44-44', 2, 2, '2026-11-25 23:05:48'),
(5, 'sidorov', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Сидоров Павел Николаевич', 'sidorov@avrora.local', '+7 900 555-55-55', 2, 3, '2026-11-25 23:05:48'),
(6, 'vorobev', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Воробьёв Дмитрий Олегович', 'vorobev@avrora.local', '+7 900 666-66-66', 2, 3, '2026-11-25 23:05:48'),
(7, 'orlova', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Орлова Елена Дмитриевна', 'orlova@avrora.local', '+7 900 777-77-77', 2, 4, '2026-11-25 23:05:48'),
(8, 'semenova', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Семёнова Алина Игоревна', 'semenova@avrora.local', '+7 900 101-01-01', 2, 1, '2026-12-03 21:25:07'),
(9, 'markov', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Марков Григорий Павлович', 'markov@avrora.local', '+7 900 202-02-02', 2, 2, '2026-12-03 21:25:07'),
(10, 'zaitseva', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Зайцева Вера Николаевна', 'zaitseva@avrora.local', '+7 900 303-03-03', 2, 3, '2026-12-03 21:25:07'),
(11, 'fedorov', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Фёдоров Артём Владимирович', 'fedorov@avrora.local', '+7 900 404-04-04', 2, 4, '2026-12-03 21:25:07'),
(12, 'nikitina', '$2y$10$1qVIwU7834d9ZjwpW9wx/.bvYDBz6wlNXgkx.mJLIil81xrXypUhO', 'Никитина Полина Андреевна', 'nikitina@avrora.local', '+7 900 505-05-05', 2, 1, '2026-12-03 21:25:07');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Индексы таблицы `cleaning_tasks`
--
ALTER TABLE `cleaning_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `assignee_id` (`assignee_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Индексы таблицы `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Индексы таблицы `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `assignee_id` (`assignee_id`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `number` (`number`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `department_id` (`department_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `cleaning_tasks`
--
ALTER TABLE `cleaning_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `cleaning_tasks`
--
ALTER TABLE `cleaning_tasks`
  ADD CONSTRAINT `cleaning_tasks_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `cleaning_tasks_ibfk_2` FOREIGN KEY (`assignee_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cleaning_tasks_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  ADD CONSTRAINT `maintenance_requests_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `maintenance_requests_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `maintenance_requests_ibfk_3` FOREIGN KEY (`assignee_id`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
