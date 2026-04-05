<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-logo">
        <span class="sidebar-logo-icon"></span>
        <div class="sidebar-logo-text">
            Фанки Манки
            <small>Панель управления</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <span class="sidebar-label">Основное</span>

        <a href="index.php" class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="sidebar-link-icon"></span>
            Дашборд
        </a>

        <?php $newOrdersCount = (bool)$link->query("SELECT 1 FROM orders WHERE status_id = 1 LIMIT 1")->fetch_row(); ?>
        <a href="orders.php" class="sidebar-link <?= $currentPage === 'orders' ? 'active' : '' ?>">
            <span class="sidebar-link-icon"></span>
            Заявки на билеты
            <?php if ($newOrdersCount): ?>
                <span class="sidebar-badge sidebar-badge-dot"></span>
            <?php endif; ?>
        </a>
        <?php $newCount = (bool)$link->query("SELECT 1 FROM birthdays WHERE status_id = '1' LIMIT 1")->fetch_row(); ?>
        <a href="birthdays.php" class="sidebar-link <?= $currentPage === 'birthdays' ? 'active' : '' ?>">
            <span class="sidebar-link-icon"></span>
            Дни рождения
            <?php if ($newCount > 0): ?>
                <span class="sidebar-badge sidebar-badge-dot"></span>
            <?php endif; ?>
        </a>

        <span class="sidebar-label">Коммуникация</span>

        <?php $unreadCount = (bool)$link->query("SELECT 1 FROM messages WHERE status = 'unread' LIMIT 1")->fetch_row(); ?>
        <a href="messages.php" class="sidebar-link <?= $currentPage === 'messages' ? 'active' : '' ?>">
            <span class="sidebar-link-icon"></span>
            Обращения
            <?php if ($unreadCount > 0): ?>
                <span class="sidebar-badge sidebar-badge-dot"></span>
            <?php endif; ?>
        </a>

        <span class="sidebar-label">Контент</span>

        <a href="events.php" class="sidebar-link <?= $currentPage === 'events' ? 'active' : '' ?>">
            <span class="sidebar-link-icon"></span>
            Акции
        </a>

        <a href="promo-codes.php" class="sidebar-link <?= $currentPage === 'promo-codes' ? 'active' : '' ?>">
            <span class="sidebar-link-icon"></span>
            Промокоды
        </a>

        <span class="sidebar-label">Ссылки</span>

        <a href="../index.php" class="sidebar-link" target="_blank">
            <span class="sidebar-link-icon"></span>
            Перейти на сайт
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">А</div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">Администратор</div>
                <div class="sidebar-user-role">Главный</div>
            </div>
            <a href="login.php" class="sidebar-logout" title="Выйти"></a>
        </div>
    </div>
</aside>