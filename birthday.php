<?php require_once 'components/core.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>День рождения — Фанки Манки</title>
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
    <section class="page-hero page-hero-birthday">
        <div class="container">
            <div class="page-hero-content">
                <nav class="breadcrumbs"><a href="index.php">Главная</a><span>/</span><span>День рождения</span></nav>
                <h1 class="page-hero-title">День рождения <span>в Фанки Манки!</span></h1>
                <p class="page-hero-subtitle">Подарите ребёнку самый яркий и незабываемый праздник</p>
            </div>
        </div>
        <div class="page-hero-wave">
            <svg viewBox="0 0 1440 120" fill="none"><path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="var(--purple-dark)"/></svg>
        </div>
    </section>

    <!-- КАК ЭТО РАБОТАЕТ -->
    <section class="section birthday-steps">
        <div class="container">
            <h2 class="section-title">Как это <span>работает?</span></h2>
            <p class="section-subtitle">Всего 4 простых шага до идеального праздника</p>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-icon"></div>
                    <h3>Позвоните нам</h3>
                    <p>Свяжитесь с нашим менеджером по телефону или оставьте заявку на сайте</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-icon"></div>
                    <h3>Выберите пакет</h3>
                    <p>Подберём идеальную программу под возраст ребёнка и количество гостей</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-icon"></div>
                    <h3>Забронируйте дату</h3>
                    <p>Выберите удобную дату и время. Рекомендуем бронировать за 2 недели</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <div class="step-icon"></div>
                    <h3>Празднуйте!</h3>
                    <p>Приходите и наслаждайтесь праздником — обо всём остальном позаботимся мы</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ПАКЕТЫ -->
    <section class="section birthday-packages">
        <div class="container">
            <h2 class="section-title">Праздничные <span>пакеты</span></h2>
            <p class="section-subtitle">Три уровня веселья — от уютного до грандиозного</p>

            <div class="packages-grid">

                <!-- Пакет 1 -->
                <div class="package-card">
                    <div class="package-header package-header-green">
                        <span class="package-emoji"></span>
                        <h3>Стартовый</h3>
                        <p>До 8 детей</p>
                    </div>
                    <div class="package-price">
                        <span class="package-amount">8 990</span>
                        <span class="package-currency">₽</span>
                    </div>
                    <ul class="package-features">
                        <li>✅ 2 часа аттракционов</li>
                        <li>✅ 1 час в банкетной зоне</li>
                        <li>✅ Аниматор (1 час)</li>
                        <li>✅ Праздничная посуда</li>
                        <li>✅ Музыкальное сопровождение</li>
                        <li>❌ Шоу-программа</li>
                        <li>❌ Торт</li>
                        <li>❌ Фотограф</li>
                    </ul>
                    <button class="btn btn-secondary package-btn" onclick="openModal('birthday')">Забронировать</button>
                </div>

                <!-- Пакет 2 -->
                <div class="package-card package-card-popular">
                    <div class="package-badge">🔥 Хит продаж</div>
                    <div class="package-header package-header-pink">
                        <span class="package-emoji"></span>
                        <h3>Оптимальный</h3>
                        <p>До 15 детей</p>
                    </div>
                    <div class="package-price">
                        <span class="package-amount">14 990</span>
                        <span class="package-currency">₽</span>
                    </div>
                    <ul class="package-features">
                        <li>✅ 3 часа аттракционов</li>
                        <li>✅ 1.5 часа в банкетной зоне</li>
                        <li>✅ 2 аниматора (1.5 часа)</li>
                        <li>✅ Шоу-программа</li>
                        <li>✅ Праздничный торт 3 кг</li>
                        <li>✅ Праздничная посуда</li>
                        <li>✅ Музыка и свет</li>
                        <li>❌ Фотограф</li>
                    </ul>
                    <button class="btn btn-pink package-btn" onclick="openModal('birthday')">Забронировать</button>
                </div>

                <!-- Пакет 3 -->
                <div class="package-card">
                    <div class="package-header package-header-gold">
                        <span class="package-emoji"></span>
                        <h3>Премиум</h3>
                        <p>До 25 детей</p>
                    </div>
                    <div class="package-price">
                        <span class="package-amount">24 990</span>
                        <span class="package-currency">₽</span>
                    </div>
                    <ul class="package-features">
                        <li>✅ Безлимит аттракционов</li>
                        <li>✅ 2 часа в VIP-зоне</li>
                        <li>✅ 3 аниматора (2 часа)</li>
                        <li>✅ Крио-шоу или шоу мыльных пузырей</li>
                        <li>✅ Торт на заказ 5 кг</li>
                        <li>✅ Профессиональный фотограф</li>
                        <li>✅ Подарки каждому гостю</li>
                        <li>✅ Candy Bar</li>
                    </ul>
                    <button class="btn btn-secondary package-btn" onclick="openModal('birthday')">Забронировать</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ЧТО ВКЛЮЧЕНО -->
    <section class="section birthday-included">
        <div class="container">
            <h2 class="section-title">Что вас <span>ждёт</span></h2>
            <div class="included-grid">
                <div class="included-item">
                    <div class="included-img placeholder-img" style="height:200px;border-radius:var(--border-radius);"></div>
                    <h4>Аниматоры</h4>
                    <p>Профессиональные аниматоры проведут весёлые конкурсы, квесты и игры</p>
                </div>
                <div class="included-item">
                    <div class="included-img placeholder-img" style="height:200px;border-radius:var(--border-radius);"></div>
                    <h4>Шоу-программа</h4>
                    <p>Крио-шоу, шоу мыльных пузырей, фокусы или научное шоу на выбор</p>
                </div>
                <div class="included-item">
                    <div class="included-img placeholder-img" style="height:200px;border-radius:var(--border-radius);"></div>
                    <h4>Банкетная зона</h4>
                    <p>Уютная зона с праздничным оформлением, посудой и всем необходимым</p>
                </div>
                <div class="included-item">
                    <div class="included-img placeholder-img" style="height:200px;border-radius:var(--border-radius);"></div>
                    <h4>Праздничный торт</h4>
                    <p>Красивый торт от нашего кондитера. Любой дизайн и вкус на ваш выбор</p>
                </div>
            </div>
        </div>
    </section>

    <!-- МОДАЛЬНОЕ ОКНО -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal" id="birthdayModal">
            <button class="modal-close" onclick="closeModal()">✕</button>
            <h3> Заявка на День рождения</h3>
            <p>Заполните форму, и мы свяжемся с вами в течение часа</p>
            <?php if (isset($_GET['success'])): ?>
                <div class="form-success">Заявка отправлена! Мы свяжемся с вами в течение часа.</div>
            <?php endif; ?>
            <form class="modal-form" id="birthdayForm" method="POST" action="/controllers/birthdays/create.php">
                <div class="form-group">
                    <label>Имя родителя</label>
                    <input type="text" name="parent_name" placeholder="Введите ваше имя" required>
                </div>
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="tel" name="phone" placeholder="+7 (___) ___-__-__" required>
                </div>
                <div class="form-group">
                    <label>Имя ребёнка</label>
                    <input type="text" name="child_name" placeholder="Как зовут именинника?" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Возраст ребёнка</label>
                        <select name="child_age" required>
                            <option value="">Выберите</option>
                            <option value="1-3 года">1-3 года</option>
                            <option value="3-5 лет">3-5 лет</option>
                            <option value="5-7 лет">5-7 лет</option>
                            <option value="7-10 лет">7-10 лет</option>
                            <option value="10-14 лет">10-14 лет</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество гостей</label>
                        <input type="number" name="guests_count" placeholder="8" min="1" max="30" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Желаемая дата</label>
                    <input type="date" name="visit_date" required>
                </div>
                <div class="form-group">
                    <label>Пакет</label>
                    <select name="package" required>
                        <option value="">Выберите пакет</option>
                        <option value="Стартовый">Стартовый — 8 990 ₽</option>
                        <option value="Оптимальный">Оптимальный — 14 990 ₽</option>
                        <option value="Премиум">Премиум — 24 990 ₽</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Комментарий</label>
                    <textarea name="wishes" placeholder="Особые пожелания, тематика праздника..." rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Отправить заявку</button>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
   <?php require 'components/mobile-menu.php' ?>

    <script src="js/main.js"></script>
</body>
</html>