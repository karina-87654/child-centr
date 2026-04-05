<?php
    require_once '../components/core.php';
    isAdmin();
    $currentPage = 'promo-codes';
    $pageTitle = 'Промокоды';

    $perPage = 10;
    $page = max(1, (int)($_GET['page'] ?? 1));
    $filter = $_GET['filter'] ?? 'all';
    $search = trim($_GET['search'] ?? '');

    $where = [];
    if ($filter === 'active') $where[] = "is_active = 1";
    if ($filter === 'inactive') $where[] = "is_active = 0";
    if ($search !== '') {
        $s = $link->real_escape_string($search);
        $where[] = "code LIKE '%$s%'";
    }
    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $searchWhere = $search !== '' ? "WHERE code LIKE '%$s%'" : '';

    $totalFiltered = (int)$link->query("SELECT COUNT(*) FROM promo_codes $whereSQL")->fetch_row()[0];
    $totalAll = (int)$link->query("SELECT COUNT(*) FROM promo_codes $searchWhere")->fetch_row()[0];
    $totalActive = (int)$link->query("SELECT COUNT(*) FROM promo_codes " . ($searchWhere ? "$searchWhere AND is_active = 1" : "WHERE is_active = 1"))->fetch_row()[0];
    $totalInactive = $totalAll - $totalActive;

    $offset = ($page - 1) * $perPage;
    $codes = $link->query("
        SELECT * FROM promo_codes
        $whereSQL
        ORDER BY created_at DESC
        LIMIT $perPage OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);

    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));

    function promoUrl($p, $filter, $search = '') {
        $q = http_build_query(array_filter([
            'page'   => $p > 1 ? $p : null,
            'filter' => $filter !== 'all' ? $filter : null,
            'search' => $search ?: null,
        ]));
        return '/admin/promo-codes.php' . ($q ? '?' . $q : '');
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Промокоды — Админ-панель</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">

<div class="admin-wrapper">
    <?php include 'components/sidebar.php'; ?>

    <main class="admin-main">
        <?php include 'components/header.php'; ?>

        <div class="admin-content">

            <div class="page-toolbar">
                <div class="toolbar-left">
                    <div class="toolbar-filters">
                        <a href="<?= promoUrl(1, 'all', $search) ?>" class="toolbar-filter <?= $filter === 'all' ? 'active' : '' ?>">Все (<?= $totalAll ?>)</a>
                        <a href="<?= promoUrl(1, 'active', $search) ?>" class="toolbar-filter <?= $filter === 'active' ? 'active' : '' ?>">Активные (<?= $totalActive ?>)</a>
                        <a href="<?= promoUrl(1, 'inactive', $search) ?>" class="toolbar-filter <?= $filter === 'inactive' ? 'active' : '' ?>">Неактивные (<?= $totalInactive ?>)</a>
                    </div>
                </div>
                <div class="toolbar-right">
                    <form method="GET" action="/admin/promo-codes.php" class="toolbar-search">
                        <?php if ($filter !== 'all'): ?>
                            <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                        <?php endif; ?>
                        <span class="toolbar-search-icon">🔍</span>
                        <input type="text" name="search" placeholder="Поиск по коду..." value="<?= htmlspecialchars($search) ?>">
                    </form>
                    <button class="btn-admin btn-admin-primary" onclick="openAdminModal('createPromoModal')">+ Добавить</button>
                </div>
            </div>

            <div class="table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Код</th>
                            <th>Скидка</th>
                            <th>Статус</th>
                            <th>Создан</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($codes as $code): ?>
                        <tr>
                            <td class="table-id">#<?= $code['id'] ?></td>
                            <td><strong><?= htmlspecialchars($code['code']) ?></strong></td>
                            <td><?= $code['discount'] ?>%</td>
                            <td>
                                <?php if ($code['is_active']): ?>
                                    <span class="status-badge status-confirmed">● Активен</span>
                                <?php else: ?>
                                    <span class="status-badge status-cancelled">● Неактивен</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-date"><?= date('d.m.Y', strtotime($code['created_at'])) ?></td>
                            <td>
                                <div class="table-actions">
                                    <form method="POST" action="/controllers/promo-codes/toggle.php" style="display:inline">
                                        <input type="hidden" name="id" value="<?= $code['id'] ?>">
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(promoUrl($page, $filter, $search)) ?>">
                                        <?php if ($code['is_active']): ?>
                                            <button type="submit" class="action-btn delete" title="Деактивировать">⏸</button>
                                        <?php else: ?>
                                            <button type="submit" class="action-btn confirm" title="Активировать">▶</button>
                                        <?php endif; ?>
                                    </form>
                                    <form method="POST" action="/controllers/promo-codes/delete.php" style="display:inline">
                                        <input type="hidden" name="id" value="<?= $code['id'] ?>">
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(promoUrl($page, $filter, $search)) ?>">
                                        <button type="submit" class="action-btn delete" title="Удалить">🗑</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($codes)): ?>
                        <tr><td colspan="6" style="text-align:center;padding:2rem;color:#999">Промокоды не найдены</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="table-card-footer">
                    <span>Показано <?= count($codes) ?> из <?= $totalFiltered ?> промокодов</span>
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?= promoUrl($page - 1, $filter, $search) ?>" class="pagination-btn">‹</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= promoUrl($i, $filter, $search) ?>" class="pagination-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= promoUrl($page + 1, $filter, $search) ?>" class="pagination-btn">›</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Модалка создания -->
<div class="admin-modal-overlay" id="createPromoModal">
    <div class="admin-modal">
        <button class="admin-modal-close" onclick="closeAdminModal('createPromoModal')">✕</button>
        <h3>Новый промокод</h3>
        <p class="modal-subtitle">Заполните данные</p>

        <form method="POST" action="/controllers/promo-codes/create.php" class="admin-form">
            <div class="form-group">
                <label>Код</label>
                <input type="text" name="code" placeholder="SUMMER20" required style="text-transform:uppercase">
            </div>
            <div class="form-group">
                <label>Скидка (%)</label>
                <input type="number" name="discount" placeholder="10" min="1" max="100" required>
            </div>
            <div class="admin-form-actions">
                <button type="button" class="btn-admin btn-admin-secondary" onclick="closeAdminModal('createPromoModal')">Отмена</button>
                <button type="submit" class="btn-admin btn-admin-primary">Создать</button>
            </div>
        </form>
    </div>
</div>

<script src="js/admin.js"></script>
</body>
</html>
