<?php require_once 'components/core.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — Фанки Манки</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- HEADER -->
   <?php require 'components/header.php'?>

    <?php require 'components/mobile-menu.php' ?>

    <!-- PAGE HERO -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <nav class="breadcrumbs"><a href="index.php">Главная</a><span>/</span><span>Контакты</span></nav>
                <h1 class="page-hero-title">Наши <span>контакты</span></h1>
                <p class="page-hero-subtitle">Приходите в гости, звоните или пишите — мы всегда рады!</p>
            </div>
        </div>
        <div class="page-hero-wave">
            <svg viewBox="0 0 1440 120" fill="none"><path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="var(--purple-dark)"/></svg>
        </div>
    </section>

    <!-- КОНТАКТНАЯ ИНФОРМАЦИЯ -->
    <section class="section contacts-section">
        <div class="container">

            <div class="contacts-grid">

                <!-- Контактные карточки -->
                <div class="contacts-info">
                    <div class="contact-card">
                        <div class="contact-card-icon"></div>
                        <div class="contact-card-content">
                            <h3>Адрес</h3>
                            <p>г. Омск, ул. Бульвар Архитекторов, 35</p>
                            <p>ТЦ «Мега», 3 этаж</p>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="contact-card-icon"></div>
                        <div class="contact-card-content">
                            <h3>Телефон</h3>
                            <p><a href="tel:+79001234567">+7 (900) 123-45-67</a></p>
                            <p><a href="tel:+79001234568">+7 (900) 123-45-68</a></p>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="contact-card-icon"></div>
                        <div class="contact-card-content">
                            <h3>Email</h3>
                            <p><a href="mailto:info@funkymonkey.ru">info@funkymonkey.ru</a></p>
                            <p><a href="mailto:birthday@funkymonkey.ru">birthday@funkymonkey.ru</a></p>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="contact-card-icon"></div>
                        <div class="contact-card-content">
                            <h3>Время работы</h3>
                            <div class="work-schedule">
                                <div class="schedule-row">
                                    <span>Пн — Пт:</span>
                                    <span>10:00 — 22:00</span>
                                </div>
                                <div class="schedule-row">
                                    <span>Сб — Вс:</span>
                                    <span>10:00 — 22:00</span>
                                </div>
                                <div class="schedule-row">
                                    <span>Праздники:</span>
                                    <span>10:00 — 22:00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Соцсети -->
                    <div class="contacts-socials">
                        <h3>Мы в социальных сетях</h3>
                        <div class="contacts-socials-list">
                            <a href="#" class="social-link social-vk">
                                <span>VK</span> ВКонтакте
                            </a>
                            <a href="#" class="social-link social-tg">
                                <span>TG</span> Telegram
                            </a>
                            <a href="#" class="social-link social-ig">
                                <span>IG</span> Instagram
                            </a>
                            <a href="#" class="social-link social-yt">
                                <span>YT</span> YouTube
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Форма обратной связи -->
                <div class="contacts-form-wrapper">
                    <h2>Напишите нам</h2>
                    <p>Задайте вопрос или оставьте отзыв — мы ответим в течение часа</p>
                    <?php if (isset($_GET['success'])): ?>
                        <div class="form-success">Ваше обращение отправлено! Мы ответим в течение часа.</div>
                    <?php endif; ?>

                    <form class="contact-form" id="contactForm" method="POST" action="/controllers/messages/create.php">
                        <div class="form-group">
                            <label>Ваше имя</label>
                            <input type="text" name="name" placeholder="Как вас зовут?" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Телефон</label>
                                <input type="tel" name="phone" placeholder="+7 (___) ___-__-__">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" placeholder="email@example.com" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Тема</label>
                            <select name="topic_id" required>
                                <option value="">Выберите тему обращения</option>
                                <?php
                                $topics = $link->query("SELECT * FROM message_topics")->fetch_all(MYSQLI_ASSOC);
                                foreach ($topics as $topic):
                                ?>
                                <option value="<?= $topic['id'] ?>"><?= $topic['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Сообщение</label>
                            <textarea name="message" placeholder="Опишите ваш вопрос подробнее..." rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Отправить сообщение</button>
                    </form>
                </div>
            </div>

            <!-- КАРТА -->
            <div class="contacts-map">
                <h2 class="section-title">Как нас <span>найти</span></h2>
                <p class="section-subtitle">ТЦ «Мега»</p>
                <div class="how-to-get">
                    <div class="how-to-get-item">
                        <span class="how-icon"></span>
                        <div>
                            <h4>На автомобиле</h4>
                            <p>Бесплатная парковка ТЦ «Мега» на 500 мест. Въезд со стороны ул. Бульвар Архитекторов.</p>
                        </div>
                    </div>
                    <div class="how-to-get-item">
                        <span class="how-icon"></span>
                        <div>
                            <h4>На общественном транспорте</h4>
                            <p>Остановка «Мега» — автобусы №95, 212 маршрутки №272, 503, 120, 100</p>
                        </div>
                    </div>
                    <div class="how-to-get-item">
                        <span class="how-icon"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php require 'components/mobile-menu.php' ?>

    <script src="js/main.js"></script>
</body>
</html>