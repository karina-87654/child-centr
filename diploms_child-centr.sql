-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 11, 2026 at 04:47 PM
-- Server version: 10.8.4-MariaDB
-- PHP Version: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `diploms_child-centr`
--

-- --------------------------------------------------------

--
-- Table structure for table `birthdays`
--

CREATE TABLE `birthdays` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `child_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `child_age` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guests_count` tinyint(3) UNSIGNED NOT NULL,
  `visit_date` date NOT NULL,
  `package` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wishes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_id` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `birthdays`
--

INSERT INTO `birthdays` (`id`, `parent_name`, `phone`, `child_name`, `child_age`, `guests_count`, `visit_date`, `package`, `wishes`, `status_id`, `created_at`) VALUES
(1, '123123', '12312312', '3123123123', '1-3 года', 1, '2026-03-11', 'Стартовый', '123123123', 1, '2026-03-10 15:07:27'),
(2, 'Иванова Мария', '+7 (913) 111-22-33', 'Дима', '5-7 лет', 10, '2024-06-15', 'Оптимальный', 'Тема — Человек-паук, торт шоколадный', 3, '2026-03-10 15:10:19'),
(3, 'Петров Андрей', '+7 (923) 222-33-44', 'Соня', '3-5 лет', 8, '2024-06-20', 'Стартовый', 'Украсить зал шарами в розовых тонах', 3, '2026-03-10 15:10:19'),
(4, 'Сидорова Елена', '+7 (933) 333-44-55', 'Максим', '7-10 лет', 15, '2024-06-22', 'Премиум', 'Тема Minecraft, аниматор обязателен', 4, '2026-03-10 15:10:19'),
(5, 'Козлов Дмитрий', '+7 (943) 444-55-66', 'Алина', '5-7 лет', 12, '2024-06-25', 'Оптимальный', '', 3, '2026-03-10 15:10:19'),
(6, 'Новикова Анна', '+7 (953) 555-66-77', 'Артём', '10-14 лет', 20, '2024-06-28', 'Премиум', 'Лазертаг и квест-комната обязательно', 2, '2026-03-10 15:10:19'),
(7, 'Морозов Игорь', '+7 (963) 666-77-88', 'Катя', '3-5 лет', 6, '2024-07-02', 'Стартовый', 'Аллергия на орехи', 1, '2026-03-10 15:10:19'),
(8, 'Волкова Наталья', '+7 (973) 777-88-99', 'Лёша', '7-10 лет', 18, '2024-07-05', 'Премиум', 'Тема — Звёздные войны', 4, '2026-03-10 15:10:19'),
(9, 'Лебедев Павел', '+7 (983) 888-99-00', 'Вика', '5-7 лет', 11, '2024-07-08', 'Оптимальный', 'Торт с единорогом', 1, '2026-03-10 15:10:19'),
(10, 'Зайцева Ольга', '+7 (903) 999-00-11', 'Рома', '10-14 лет', 14, '2024-07-10', 'Оптимальный', '', 2, '2026-03-10 15:10:19'),
(11, 'Соколов Виктор', '+7 (913) 000-11-22', 'Настя', '3-5 лет', 9, '2024-07-12', 'Стартовый', 'Тема принцессы Диснея', 2, '2026-03-10 15:10:19'),
(12, 'Попова Людмила', '+7 (923) 111-33-55', 'Илья', '5-7 лет', 13, '2024-07-15', 'Премиум', 'Фотозона с супергероями', 3, '2026-03-10 15:10:19'),
(13, 'Кузнецов Сергей', '+7 (933) 222-44-66', 'Маша', '7-10 лет', 7, '2024-07-18', 'Стартовый', '', 1, '2026-03-10 15:10:19'),
(14, 'Орлова Татьяна', '+7 (943) 333-55-77', 'Женя', '1-3 года', 5, '2024-07-20', 'Стартовый', 'Мягкие игровые зоны для малышей', 2, '2026-03-10 15:10:19'),
(15, 'Фёдоров Алексей', '+7 (953) 444-66-88', 'Полина', '7-10 лет', 16, '2024-07-22', 'Премиум', 'Тема — Гарри Поттер, мантии в аренду', 1, '2026-03-10 15:10:19'),
(16, 'Михайлова Светлана', '+7 (963) 555-77-99', 'Коля', '5-7 лет', 10, '2024-07-25', 'Оптимальный', 'Без глютена в меню', 4, '2026-03-10 15:10:19'),
(17, 'фыв', '12211212', '1212', '1-3 года', 2, '0012-12-13', 'Стартовый', '121212', 1, '2026-03-11 13:25:18');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge_id` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `date_start` date NOT NULL,
  `date_end` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `discount`, `badge_id`, `date_start`, `date_end`, `is_active`, `created_at`) VALUES
(1, 'Счастливые часы', 'С 10:00 до 13:00 в будние дни — скидка 30% на все билеты! Успейте воспользоваться.', '-30%', 1, '2024-01-01', '2024-12-31', 1, '2026-03-10 14:07:43'),
(2, 'Приведи друга', 'Приведи друга, который ещё не был в Фанки Манки, и оба получите скидку 20% на безлимитный билет.', '-20%', 2, '2024-06-01', '2024-06-30', 1, '2026-03-10 14:07:43'),
(3, 'Семейный билет', 'При покупке билетов для 3 и более детей — каждый 3-й билет бесплатно. Выгодно для больших семей!', '3=2', 3, '2024-01-01', '2024-12-31', 1, '2026-03-10 14:07:43'),
(4, 'Весенняя распродажа', 'Успейте воспользоваться весенними скидками на все виды билетов!', '-40%', 1, '2024-03-01', '2024-03-31', 1, '2026-03-10 14:07:43'),
(5, 'ыфва', 'ыфвап', '14', 4, '2026-03-11', '2026-03-12', 0, '2026-03-10 14:33:57');

-- --------------------------------------------------------

--
-- Table structure for table `event_badges`
--

CREATE TABLE `event_badges` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `slug` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_badges`
--

INSERT INTO `event_badges` (`id`, `slug`, `name`) VALUES
(1, 'hot', 'Хит'),
(2, 'new', 'Новинка'),
(3, 'family', 'Семья'),
(4, 'birthday', 'ДР');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `topic_id` int(11) NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('unread','read') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unread',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `phone`, `email`, `topic_id`, `message`, `status`, `created_at`) VALUES
(3, 'Елена Красикова', '+7 (900) 555-12-34', 'elena.k@mail.ru', 1, 'Здравствуйте! Можно ли прийти группой из 20 детей в будний день? Есть ли скидки для школьных групп?', 'unread', '2024-06-15 14:32:00'),
(4, 'Дмитрий Полев', '+7 (912) 333-44-55', 'd.polev@yandex.ru', 3, 'Добрый день! Хотим организовать групповое посещение для детского сада, 30 детей. Как оформить заявку?', 'read', '2024-06-14 10:15:00'),
(5, 'Анна Верещагина', '+7 (923) 111-22-33', 'anna.v@gmail.com', 2, 'Хотим забронировать день рождения на 25 июня для дочки, ей исполняется 7 лет. Какие пакеты доступны?', 'read', '2024-06-14 09:00:00'),
(6, 'Олег Сафонов', '+7 (950) 777-88-99', 'oleg.s@mail.ru', 4, 'Представляю детский бренд одежды. Хотел бы обсудить возможность партнёрства и совместных акций.', 'read', '2024-06-13 16:45:00'),
(7, 'Мария Литвинова', '+7 (913) 222-33-44', 'm.litvinova@ya.ru', 5, 'В прошлое посещение батут был неисправен, но нас всё равно пустили. Ребёнок упал. Прошу разобраться.', 'read', '2024-06-12 11:20:00'),
(8, 'Наталья Соколова', '+7 (909) 444-55-66', 'nat.sok@gmail.com', 1, 'Добрый день, подскажите режим работы в праздничные дни и есть ли ограничения по возрасту?', 'unread', '2024-06-16 08:30:00'),
(9, 'Игорь Романов', '+7 (960) 888-11-22', 'i.romanov@mail.ru', 3, 'Планируем корпоратив с детьми сотрудников, около 40 детей. Возможно ли закрытое мероприятие?', 'unread', '2024-06-16 12:10:00'),
(10, 'Светлана Козлова', '+7 (916) 123-45-67', 'sv.kozlova@yandex.ru', 2, 'Хотим отметить день рождения сына (10 лет). Интересует пакет с аниматором и дополнительными аттракционами.', 'read', '2024-06-11 15:00:00'),
(11, 'Павел Новиков', '+7 (901) 234-56-78', 'p.novikov@gmail.com', 1, 'Здравствуйте! Работают ли у вас карты лояльности и можно ли купить абонемент на месяц?', 'unread', '2024-06-17 09:45:00'),
(12, 'Ксения Морозова', '+7 (925) 345-67-89', 'ks.mor@mail.ru', 5, 'Очень громкая музыка в зале — у моего ребёнка заболели уши. Пожалуйста, снизьте громкость.', 'unread', '2024-06-17 13:20:00'),
(13, 'Виктор Зайцев', '+7 (911) 456-78-90', 'v.zaitsev@ya.ru', 4, 'Являюсь владельцем кафе, хотел бы предложить поставку десертов для вашего заведения.', 'read', '2024-06-10 10:00:00'),
(14, 'Татьяна Громова', '+7 (926) 567-89-01', 'tgromova@gmail.com', 2, 'Добрый день! Можно ли провести тематический день рождения в стиле «Человек-паук»? Есть ли такая возможность?', 'unread', '2024-06-18 11:30:00'),
(15, 'Алексей Борисов', '+7 (903) 678-90-12', 'a.borisov@mail.ru', 1, 'Здравствуйте, есть ли у вас зона для детей до 1 года? Хотим прийти с малышом 8 месяцев.', 'read', '2024-06-09 14:00:00'),
(16, 'Юлия Фёдорова', '+7 (917) 789-01-23', 'yu.fed@yandex.ru', 3, 'Хотим организовать выпускной для группы детского сада, 25 детей. Есть ли специальные предложения?', 'unread', '2024-06-18 16:00:00'),
(17, 'Сергей Кузнецов', '+7 (932) 890-12-34', 's.kuz@gmail.com', 5, 'Туалеты в плохом состоянии, не было мыла и бумаги. Обратите внимание на чистоту.', 'read', '2024-06-08 12:30:00'),
(18, 'Ирина Лебедева', '+7 (906) 901-23-45', 'i.leb@mail.ru', 2, 'Планируем день рождения на 15 детей. Интересует пакет «Премиум». Можно ли добавить аквагрим?', 'read', '2024-06-07 10:45:00'),
(19, 'Максим Волков', '+7 (919) 012-34-56', 'm.volkov@ya.ru', 1, 'Добрый день! Принимаете ли оплату картой? Есть ли скидка для многодетных семей?', 'unread', '2024-06-19 09:00:00'),
(20, 'Екатерина Попова', '+7 (928) 111-23-45', 'ek.pop@gmail.com', 4, 'Предлагаю фотосъёмку мероприятий — праздники, будни. Готова предоставить портфолио.', 'read', '2024-06-06 15:30:00'),
(21, 'Андрей Смирнов', '+7 (904) 222-34-56', 'a.smir@mail.ru', 3, 'Школьный класс, 28 детей, хотим посетить в пятницу. Нужна ли предварительная запись?', 'unread', '2024-06-19 14:20:00'),
(22, 'Людмила Орлова', '+7 (921) 333-45-67', 'l.orlov@yandex.ru', 1, 'Здравствуйте! Какова максимальная вместимость парка? Планируем большой семейный выезд.', 'read', '2024-06-05 11:00:00'),
(23, 'Денис Соловьёв', '+7 (937) 444-56-78', 'd.sol@gmail.com', 5, 'Очередь на кассе была 40 минут — это недопустимо. Рекомендую открыть дополнительные кассы.', 'unread', '2024-06-20 10:00:00'),
(24, 'Валентина Тихонова', '+7 (908) 555-67-89', 'v.tikh@mail.ru', 2, 'Хотим отпраздновать день рождения двойняшек! Возможна ли скидка при заказе сразу двух пакетов?', 'read', '2024-06-04 13:00:00'),
(25, 'Роман Беляев', '+7 (922) 666-78-90', 'r.bel@ya.ru', 1, 'Добрый вечер! Можно ли арендовать парк целиком на несколько часов для закрытого мероприятия?', 'unread', '2024-06-20 18:30:00'),
(26, 'Оксана Савельева', '+7 (935) 777-89-01', 'ok.sav@gmail.com', 3, 'Детский лагерь, 45 детей, ищем площадку для экскурсии. Какие условия для организованных групп?', 'read', '2024-06-03 09:30:00'),
(27, 'Николай Макаров', '+7 (907) 888-90-12', 'n.mak@mail.ru', 6, 'Нашёл телефон ребёнка на вашей территории, хотел бы вернуть владельцу. Как с вами связаться?', 'read', '2024-06-02 17:00:00'),
(28, 'Жанна Фомина', '+7 (920) 999-01-23', 'zh.fom@yandex.ru', 2, 'День рождения 5 августа, 12 детей, пакет «Оптимальный». Хотим торт с персонажем Фиксиков.', 'unread', '2024-06-21 10:15:00'),
(29, 'Кирилл Антонов', '+7 (933) 100-20-30', 'k.ant@gmail.com', 4, 'Представляю агентство аниматоров. Хотели бы сотрудничать с вашим парком на праздниках.', 'unread', '2024-06-21 12:00:00'),
(30, 'Марина Громова', '+7 (905) 200-30-40', 'mar.gr@mail.ru', 1, 'Здравствуйте, есть ли у вас wi-fi для посетителей?', 'read', '2024-06-01 16:00:00'),
(31, 'Владимир Крылов', '+7 (918) 300-40-50', 'vl.krylov@ya.ru', 5, 'Аниматор нагрубил моему ребёнку. Прошу принять меры и рассмотреть жалобу.', 'unread', '2024-06-21 14:45:00'),
(32, 'Дарья Шилова', '+7 (929) 400-50-60', 'd.shil@gmail.com', 2, 'Можно ли провести день рождения для 8 детей в будний день? Будет ли скидка?', 'read', '2024-05-31 11:30:00'),
(33, 'Евгений Ковалёв', '+7 (902) 500-60-70', 'e.kov@mail.ru', 3, 'Детский спортивный клуб, 20 ребят 8–12 лет. Интересует посещение для награждения победителей турнира.', 'unread', '2024-06-22 09:30:00'),
(34, 'Людмила Панова', '+7 (915) 600-70-80', 'l.pan@yandex.ru', 1, 'Добрый день! Можно ли фотографировать детей на площадках? Какие правила фотосъёмки?', 'read', '2024-05-30 14:00:00'),
(35, 'Артём Соболев', '+7 (930) 700-80-90', 'a.sob@gmail.com', 6, 'Оставил зонт в раздевалке в прошлую субботу. Можно ли узнать, есть ли он в бюро находок?', 'read', '2024-05-29 10:00:00'),
(36, 'Нина Белова', '+7 (910) 800-90-01', 'n.bel@mail.ru', 2, 'Хочу забронировать праздник на сентябрь, пока не знаю точную дату. Можно ли предварительная бронь?', 'unread', '2024-06-22 13:00:00'),
(37, 'Константин Ильин', '+7 (923) 900-01-12', 'k.il@ya.ru', 4, 'Производим детские мягкие модули. Хотим предложить сотрудничество по оснащению игровых зон.', 'read', '2024-05-28 09:00:00'),
(38, 'Алина Гусева', '+7 (936) 010-12-23', 'al.gus@gmail.com', 1, 'Здравствуйте, принимаете ли вы сертификаты других сетей развлечений в качестве оплаты?', 'unread', '2024-06-22 15:30:00'),
(39, 'Пётр Медведев', '+7 (909) 120-23-34', 'p.med@mail.ru', 5, 'Нет пандуса для колясок — с коляской очень неудобно. Просьба решить вопрос доступности.', 'read', '2024-05-27 12:00:00'),
(40, 'Галина Рябова', '+7 (924) 230-34-45', 'g.ryab@yandex.ru', 3, 'Воскресная школа, 18 детей 6–10 лет. Хотим посетить парк в качестве поощрения. Как лучше оформить?', 'unread', '2024-06-23 08:45:00'),
(41, 'Тимур Халилов', '+7 (939) 340-45-56', 't.khal@gmail.com', 2, 'Планируем тематический праздник «Звёздные войны» на 20 детей. Возможно ли оформление в этом стиле?', 'read', '2024-05-26 16:30:00'),
(42, 'Вера Никитина', '+7 (903) 450-56-67', 'v.nik@mail.ru', 1, 'Добрый день! Есть ли у вас раздевалки с локерами для вещей? Сколько стоит аренда?', 'unread', '2024-06-23 11:00:00'),
(43, 'Борис Тарасов', '+7 (916) 560-67-78', 'b.tar@ya.ru', 6, 'Хочу поблагодарить аниматора Алину — она была просто замечательна! Ребёнок в восторге.', 'read', '2024-05-25 13:00:00'),
(44, 'Полина Захарова', '+7 (931) 670-78-89', 'p.zakh@gmail.com', 2, 'День рождения 3 июля, 15 детей. Интересует добавление квест-комнаты к пакету. Возможно?', 'read', '2024-06-23 14:20:00'),
(45, 'Григорий Лазарев', '+7 (905) 780-89-90', 'g.laz@mail.ru', 4, 'Занимаюсь организацией детских праздников. Хотел бы стать партнёром и направлять к вам клиентов.', 'read', '2024-05-24 10:30:00'),
(46, 'Зоя Степанова', '+7 (918) 890-90-01', 'z.step@yandex.ru', 5, 'Ребёнок поскользнулся на мокром полу у бассейна. Персонал не отреагировал. Требую объяснений.', 'unread', '2024-06-24 09:00:00'),
(47, 'Михаил Громов', '+7 (929) 901-01-12', 'm.grom@gmail.com', 1, 'Здравствуйте! Можно ли приходить со своей едой или только покупать в вашем кафе?', 'read', '2024-05-23 15:00:00'),
(48, 'Ангелина Власова', '+7 (902) 012-12-23', 'an.vl@mail.ru', 3, 'Хор из 35 детей, хотим провести неформальную встречу после концерта. Можно ли совместить с посещением?', 'read', '2024-06-24 12:30:00'),
(49, 'Илья Фролов', '+7 (915) 123-23-34', 'il.frol@ya.ru', 2, 'Сыну исполняется 6 лет в августе. Хотим скромный праздник на 10 детей, без лишней суеты.', 'read', '2024-05-22 11:00:00'),
(50, 'Снежана Путина', '+7 (930) 234-34-45', 'sn.put@gmail.com', 1, 'Добрый день! Работаете ли вы в новогодние праздники и есть ли тематические программы?', 'read', '2024-06-24 16:00:00'),
(51, 'Леонид Щербаков', '+7 (910) 345-45-56', 'l.sch@mail.ru', 6, 'Нашёл игрушку на территории парка. Хочу вернуть — как связаться с администрацией?', 'read', '2024-05-21 09:30:00'),
(52, 'Тамара Егорова', '+7 (923) 456-56-67', 't.eg@yandex.ru', 4, 'Детская студия рисования. Предлагаем мастер-классы для ваших гостей по выходным. Готовы к переговорам.', 'read', '2024-06-25 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `message_topics`
--

CREATE TABLE `message_topics` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `message_topics`
--

INSERT INTO `message_topics` (`id`, `name`) VALUES
(1, 'Общий вопрос'),
(2, 'Бронирование дня рождения'),
(3, 'Групповое посещение'),
(4, 'Сотрудничество'),
(5, 'Жалоба / предложение'),
(6, 'Другое');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `children_count` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `children_age` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `extras` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promo_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `total_price` int(10) UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_id` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `phone`, `email`, `visit_date`, `visit_time`, `plan`, `children_count`, `children_age`, `extras`, `promo_code`, `discount`, `total_price`, `comment`, `status_id`, `created_at`) VALUES
(1, '121212', '121212', '1@12', '2026-03-12', '11:00', 'Безлимит', 2, '1–3 года', ' Антискользящие носки,  Фотосессия (10 фото),  Комбо-обед (пицца + сок),  Шкафчик для вещей', 'QWERTY', 12, 2974, '121212', 3, '2026-03-11 13:38:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_statuses`
--

CREATE TABLE `order_statuses` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `slug` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_statuses`
--

INSERT INTO `order_statuses` (`id`, `slug`, `name`) VALUES
(1, 'new', 'Новая'),
(2, 'confirmed', 'Подтверждена'),
(3, 'completed', 'Завершена'),
(4, 'cancelled', 'Отменена');

-- --------------------------------------------------------

--
-- Table structure for table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount` tinyint(3) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_codes`
--

INSERT INTO `promo_codes` (`id`, `code`, `discount`, `is_active`, `created_at`) VALUES
(1, 'QWERTY', 12, 1, '2026-03-11 13:21:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `login`, `password`) VALUES
(1, '1@1', '$2y$12$sdzsTk.l4gs6Cz3HO8hjG.XJMGCrctZn7MWgiC8ZvFX8b7QgeceV2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `birthdays`
--
ALTER TABLE `birthdays`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_events_badge` (`badge_id`);

--
-- Indexes for table `event_badges`
--
ALTER TABLE `event_badges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `topic_id` (`topic_id`);

--
-- Indexes for table `message_topics`
--
ALTER TABLE `message_topics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `order_statuses`
--
ALTER TABLE `order_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `birthdays`
--
ALTER TABLE `birthdays`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `event_badges`
--
ALTER TABLE `event_badges`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `message_topics`
--
ALTER TABLE `message_topics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_statuses`
--
ALTER TABLE `order_statuses`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `birthdays`
--
ALTER TABLE `birthdays`
  ADD CONSTRAINT `birthdays_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `order_statuses` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_events_badge` FOREIGN KEY (`badge_id`) REFERENCES `event_badges` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`topic_id`) REFERENCES `message_topics` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `order_statuses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
