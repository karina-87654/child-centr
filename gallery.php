<?php require_once 'components/core.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея — Фанки Манки</title>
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
                <nav class="breadcrumbs"><a href="index.php">Главная</a><span>/</span><span>Галерея</span></nav>
                <h1 class="page-hero-title">Фото<span>галерея</span></h1>
                <p class="page-hero-subtitle">Яркие моменты из жизни нашего парка</p>
            </div>
        </div>
        <div class="page-hero-wave">
            <svg viewBox="0 0 1440 120" fill="none"><path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="var(--purple-dark)"/></svg>
        </div>
    </section>

    <!-- ГАЛЕРЕЯ -->
    <section class="section gallery-section">
        <div class="container">

            <!-- Фильтры -->
            <div class="gallery-filters">
                <button class="filter-btn active" data-filter="all">Все</button>
                <button class="filter-btn" data-filter="attractions">Аттракционы</button>
                <button class="filter-btn" data-filter="birthday">Праздники</button>
                <button class="filter-btn" data-filter="events">Мероприятия</button>
                <button class="filter-btn" data-filter="cafe">Кафе</button>
            </div>

            <!-- Сетка фото -->
            <div class="gallery-grid" id="galleryGrid">
                <div class="gallery-item gallery-item-tall" data-category="attractions" onclick="openLightbox(0)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:300px;"></div>
                    <div class="gallery-item-overlay"><span>Лабиринт приключений</span></div>
                </div>
                <div class="gallery-item" data-category="attractions" onclick="openLightbox(1)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>Батутная арена</span></div>
                </div>
                <div class="gallery-item" data-category="birthday" onclick="openLightbox(2)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>День рождения</span></div>
                </div>
                <div class="gallery-item" data-category="attractions" onclick="openLightbox(3)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>Скалодром</span></div>
                </div>
                <div class="gallery-item gallery-item-wide" data-category="events" onclick="openLightbox(4)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:250px;"></div>
                    <div class="gallery-item-overlay"><span>Фестиваль красок</span></div>
                </div>
                <div class="gallery-item" data-category="cafe" onclick="openLightbox(5)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>Наше кафе</span></div>
                </div>
                <div class="gallery-item" data-category="birthday" onclick="openLightbox(6)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>Аниматоры</span></div>
                </div>
                <div class="gallery-item" data-category="attractions" onclick="openLightbox(7)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>VR-арена</span></div>
                </div>
                <div class="gallery-item gallery-item-tall" data-category="events" onclick="openLightbox(8)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:300px;"></div>
                    <div class="gallery-item-overlay"><span>Научное шоу</span></div>
                </div>
                <div class="gallery-item" data-category="cafe" onclick="openLightbox(9)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>Детское меню</span></div>
                </div>
                <div class="gallery-item" data-category="attractions" onclick="openLightbox(10)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>Верёвочный парк</span></div>
                </div>
                <div class="gallery-item" data-category="birthday" onclick="openLightbox(11)">
                    <div class="placeholder-img" style="width:100%;height:100%;min-height:200px;"></div>
                    <div class="gallery-item-overlay"><span>Банкетная зона</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- LIGHTBOX -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" onclick="closeLightbox()">✕</button>
        <button class="lightbox-prev" onclick="changeLightbox(-1)">❮</button>
        <button class="lightbox-next" onclick="changeLightbox(1)">❯</button>
        <div class="lightbox-content">
            <div class="placeholder-img lightbox-img" id="lightboxImg" style="width:80vw;max-width:900px;height:60vh;border-radius:var(--border-radius);"></div>
            <p class="lightbox-caption" id="lightboxCaption"></p>
        </div>
    </div>

    <!-- FOOTER -->
   <?php require 'components/mobile-menu.php' ?>
    <script src="js/main.js"></script>
</body>
</html>