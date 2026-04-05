<?php require_once 'components/core.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аттракционы — Фанки Манки</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

   
   <?php require 'components/header.php'?>

    <!-- Мобильное меню -->
   <?php require 'components/mobile-menu.php' ?>

    <!-- PAGE HERO -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <nav class="breadcrumbs">
                    <a href="index.php">Главная</a>
                    <span>/</span>
                    <span>Аттракционы</span>
                </nav>
                <h1 class="page-hero-title">Наши <span>аттракционы</span></h1>
                <p class="page-hero-subtitle">Более 50 развлечений для детей любого возраста — от малышей до подростков</p>
            </div>
        </div>
        <div class="page-hero-wave">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="var(--purple-dark)"/>
            </svg>
        </div>
    </section>

    <!-- ФИЛЬТРЫ -->
    <section class="section attractions-section">
        <div class="container">
            <div class="attractions-filters">
                <button class="filter-btn active" data-filter="all">Все</button>
                <button class="filter-btn" data-filter="1-3">1–3 года</button>
                <button class="filter-btn" data-filter="3-7">3–7 лет</button>
                <button class="filter-btn" data-filter="7-12">7–12 лет</button>
                <button class="filter-btn" data-filter="12-14">12–14 лет</button>
            </div>

            <!-- СЕТКА АТТРАКЦИОНОВ -->
            <div class="attractions-grid" id="attractionsGrid">

                <!-- Карточка 1 -->
                <div class="attr-card" data-age="1-3">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">1–3 года</span>
                            <span class="attr-tag attr-tag-type">Игровая зона</span>
                        </div>
                        <h3>Малышландия</h3>
                        <p>Безопасная игровая зона для самых маленьких посетителей. Мягкие модули, сенсорные панели, сухой бассейн с шариками и развивающие игрушки.</p>
                        <div class="attr-card-features">
                            <span> Мягкое покрытие</span>
                            <span> С родителями</span>
                            <span> Музыка</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 2 -->
                <div class="attr-card" data-age="3-7">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">3–7 лет</span>
                            <span class="attr-tag attr-tag-type">Лабиринт</span>
                        </div>
                        <h3>Лабиринт приключений</h3>
                        <p>Многоуровневый лабиринт высотой в три этажа. Горки, туннели, мостики, препятствия и огромный бассейн с шариками на финише!</p>
                        <div class="attr-card-features">
                            <span> 3 уровня</span>
                            <span> 5 горок</span>
                            <span> Хит</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 3 -->
                <div class="attr-card" data-age="3-7">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">3–7 лет</span>
                            <span class="attr-tag attr-tag-type">Батуты</span>
                        </div>
                        <h3>Батутная арена</h3>
                        <p>Просторная арена с профессиональными батутами, поролоновой ямой и мягкими стенками. Прыгай без ограничений!</p>
                        <div class="attr-card-features">
                            <span> 6 батутов</span>
                            <span> Поролоновая яма</span>
                            <span> Инструктор</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 4 -->
                <div class="attr-card" data-age="7-12">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">7–12 лет</span>
                            <span class="attr-tag attr-tag-type">Спорт</span>
                        </div>
                        <h3>Скалодром</h3>
                        <p>Безопасный скалодром высотой 8 метров с автоматической системой страховки. Три маршрута разной сложности для начинающих и опытных.</p>
                        <div class="attr-card-features">
                            <span> 8 метров</span>
                            <span> Автостраховка</span>
                            <span> 3 уровня</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 5 -->
                <div class="attr-card" data-age="7-12">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">7–12 лет</span>
                            <span class="attr-tag attr-tag-type">Приключение</span>
                        </div>
                        <h3>Верёвочный парк</h3>
                        <p>Захватывающие трассы на высоте! Преодолевай препятствия, ходи по канатам и летай на тарзанке под присмотром опытного инструктора.</p>
                        <div class="attr-card-features">
                            <span> 2 трассы</span>
                            <span> Тарзанка</span>
                            <span> Экипировка</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 6 -->
                <div class="attr-card" data-age="12-14">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">12–14 лет</span>
                            <span class="attr-tag attr-tag-type">VR</span>
                        </div>
                        <h3>VR-арена</h3>
                        <p>Погрузись в виртуальную реальность! Космические приключения, гонки, квесты и командные игры с использованием новейшего оборудования.</p>
                        <div class="attr-card-features">
                            <span> VR-очки</span>
                            <span> 10+ игр</span>
                            <span> Командные</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 7 -->
                <div class="attr-card" data-age="3-7">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">3–7 лет</span>
                            <span class="attr-tag attr-tag-type">Творчество</span>
                        </div>
                        <h3>Творческая мастерская</h3>
                        <p>Рисование, лепка, аппликации и поделки. Каждый день новые мастер-классы с профессиональными педагогами. Забери поделку домой!</p>
                        <div class="attr-card-features">
                            <span>Рисование</span>
                            <span> Лепка</span>
                            <span> Поделки</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 8 -->
                <div class="attr-card" data-age="12-14">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">12–14 лет</span>
                            <span class="attr-tag attr-tag-type">Квест</span>
                        </div>
                        <h3>Квест-комнаты</h3>
                        <p>Три тематические квест-комнаты: «Пиратский остров», «Космическая станция» и «Загадки фараона». Разгадай все головоломки за 60 минут!</p>
                        <div class="attr-card-features">
                            <span>3 комнаты</span>
                            <span>60 минут</span>
                            <span>Головоломки</span>
                        </div>
                    </div>
                </div>

                <!-- Карточка 9 -->
                <div class="attr-card" data-age="1-3">
                    <div class="attr-card-img placeholder-img" style="height:220px;"></div>
                    <div class="attr-card-body">
                        <div class="attr-card-tags">
                            <span class="attr-tag attr-tag-age">1–3 года</span>
                            <span class="attr-tag attr-tag-type">Развивающая</span>
                        </div>
                        <h3>Сенсорная комната</h3>
                        <p>Специально оборудованное пространство для развития малышей. Световые панели, тактильные стены, интерактивный пол и мягкие качели.</p>
                        <div class="attr-card-features">
                            <span> Свет</span>
                            <span> Тактильные</span>
                            <span> Развитие</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section page-cta">
        <div class="container">
            <div class="page-cta-inner">
                <h2>Хочешь попробовать всё? </h2>
                <p>Купи безлимитный билет и посети все аттракционы за одну цену!</p>
                <a href="prices.php" class="btn btn-primary btn-lg">Смотреть цены</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
  <?php require 'components/footer.php' ?>

    <script src="js/main.js"></script>
</body>
</html>