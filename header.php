<header class="admin-header">
    <div class="admin-header-left">
        <button class="admin-burger" id="adminBurger" onclick="toggleSidebar()">☰</button>
        <h1 class="admin-page-title"><?= $pageTitle ?? 'Дашборд' ?></h1>
    </div>
    <div class="admin-header-right">
        <span class="admin-header-date"><?= date('d.m.Y, l') ?></span>
        <a href="/controllers/users/logout.php" class="admin-header-btn">
            Выйти
        </a>
    </div>
</header>