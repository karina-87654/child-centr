<?php
    require_once '../components/core.php';
    isAdmin();
    $currentPage = 'orders';
    $pageTitle = 'Заявки на билеты';

    $perPage = 10;
    $page = max(1, (int)($_GET['page'] ?? 1));
    $status = $_GET['status'] ?? 'all';
    $search = trim($_GET['search'] ?? '');

    $statuses = $link->query("SELECT * FROM order_statuses")->fetch_all(MYSQLI_ASSOC);

    $where = [];
    if ($status !== 'all') $where[] = "s.slug = '$status'";
    if ($search !== '') {
        $s = $link->real_escape_string($search);
        $where[] = "(o.name LIKE '%$s%' OR o.phone LIKE '%$s%' OR o.email LIKE '%$s%')";
    }
    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $searchWhere = $search !== '' ? "WHERE (name LIKE '%$s%' OR phone LIKE '%$s%' OR email LIKE '%$s%')" : '';
    $totalAll = (int)$link->query("SELECT COUNT(*) FROM orders $searchWhere")->fetch_row()[0];
    $counts = [];
    foreach ($statuses as $st) {
        $cw = $searchWhere ? "$searchWhere AND status_id = {$st['id']}" : "WHERE status_id = {$st['id']}";
        $counts[$st['slug']] = (int)$link->query("SELECT COUNT(*) FROM orders $cw")->fetch_row()[0];
    }

    $totalFiltered = (int)$link->query("
        SELECT COUNT(*) FROM orders o
        LEFT JOIN order_statuses s ON o.status_id = s.id $whereSQL
    ")->fetch_row()[0];

    $offset = ($page - 1) * $perPage;
    $orders = $link->query("
        SELECT o.*, s.slug AS status_slug, s.name AS status_name
        FROM orders o
        LEFT JOIN order_statuses s ON o.status_id = s.id
        $whereSQL
        ORDER BY o.created_at DESC
        LIMIT $perPage OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);

    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));

    $statusColors = ['new' => 'secondary', 'confirmed' => 'blue', 'completed' => 'green', 'cancelled' => 'red'];
    $statusBySlug = array_column($statuses, null, 'slug');

    function ordPageUrl($p, $status, $search = '') {
        $q = http_build_query(array_filter([
            'page'   => $p > 1 ? $p : null,
            'status' => $status !== 'all' ? $status : null,
            'search' => $search ?: null,
        ]));
        return '/admin/orders.php' . ($q ? '?' . $q : '');
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявки — Админ-панель</title>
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
                        <a href="<?= ordPageUrl(1, 'all', $search) ?>" class="toolbar-filter <?= $status === 'all' ? 'active' : '' ?>">Все (<?= $totalAll ?>)</a>
                        <?php foreach ($statuses as $st): ?>
                        <a href="<?= ordPageUrl(1, $st['slug'], $search) ?>" class="toolbar-filter <?= $status === $st['slug'] ? 'active' : '' ?>"><?= htmlspecialchars($st['name']) ?> (<?= $counts[$st['slug']] ?>)</a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="toolbar-right">
                    <form method="GET" action="/admin/orders.php" class="toolbar-search">
                        <?php if ($status !== 'all'): ?>
                            <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
                        <?php endif; ?>
                        <span class="toolbar-search-icon">🔍</span>
                        <input type="text" name="search" placeholder="Поиск по имени, телефону..." value="<?= htmlspecialchars($search) ?>">
                    </form>
                </div>
            </div>

            <div class="table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ФИО</th>
                            <th>Телефон</th>
                            <th>Тариф</th>
                            <th>Дата</th>
                            <th>Детей</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                        <tr>
                            <td class="table-id">#FM-<?= str_pad($ord['id'], 6, '0', STR_PAD_LEFT) ?></td>
                            <td class="table-name"><?= htmlspecialchars($ord['name']) ?></td>
                            <td><?= htmlspecialchars($ord['phone']) ?></td>
                            <td><?= htmlspecialchars($ord['plan']) ?></td>
                            <td class="table-date"><?= date('d.m.Y', strtotime($ord['visit_date'])) ?></td>
                            <td><?= $ord['children_count'] ?></td>
                            <td><?= number_format($ord['total_price'], 0, '', ' ') ?> ₽</td>
                            <td><span class="status-badge status-<?= $ord['status_slug'] ?>">● <?= htmlspecialchars($ord['status_name']) ?></span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="action-btn view" title="Просмотр"
                                        onclick="openOrdDetail(
                                            <?= $ord['id'] ?>,
                                            '<?= htmlspecialchars($ord['name'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($ord['phone'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($ord['email'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($ord['plan'], ENT_QUOTES) ?>',
                                            '<?= date('d.m.Y', strtotime($ord['visit_date'])) ?>',
                                            '<?= htmlspecialchars($ord['visit_time'], ENT_QUOTES) ?>',
                                            <?= $ord['children_count'] ?>,
                                            '<?= htmlspecialchars($ord['children_age'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars(addslashes($ord['extras']), ENT_QUOTES) ?>',
                                            <?= $ord['discount'] ?>,
                                            <?= $ord['total_price'] ?>,
                                            '<?= htmlspecialchars(addslashes($ord['comment']), ENT_QUOTES) ?>',
                                            '<?= $ord['status_slug'] ?>'
                                        )">👁</button>
                                    <?php if ($ord['status_slug'] === 'new'): ?>
                                        <form method="POST" action="/controllers/orders/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $ord['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['confirmed']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(ordPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn confirm" title="Подтвердить">✓</button>
                                        </form>
                                        <form method="POST" action="/controllers/orders/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $ord['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['cancelled']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(ordPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn delete" title="Отменить">✕</button>
                                        </form>
                                    <?php elseif ($ord['status_slug'] === 'confirmed'): ?>
                                        <form method="POST" action="/controllers/orders/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $ord['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['completed']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(ordPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn confirm" title="Завершить">✓</button>
                                        </form>
                                        <form method="POST" action="/controllers/orders/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $ord['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['cancelled']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(ordPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn delete" title="Отменить">✕</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($orders)): ?>
                        <tr><td colspan="9" style="text-align:center;padding:2rem;color:#999">Заявки не найдены</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="table-card-footer">
                    <span>Показано <?= count($orders) ?> из <?= $totalFiltered ?> заявок</span>
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?= ordPageUrl($page - 1, $status, $search) ?>" class="pagination-btn">‹</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= ordPageUrl($i, $status, $search) ?>" class="pagination-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= ordPageUrl($page + 1, $status, $search) ?>" class="pagination-btn">›</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Модалка детали -->
<div class="admin-modal-overlay" id="ordDetailModal">
    <div class="admin-modal">
        <button class="admin-modal-close" onclick="closeAdminModal('ordDetailModal')">✕</button>
        <h3>Заявка #FM-<span id="ordId"></span></h3>
        <p class="modal-subtitle">Детали заказа</p>

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-item-label">ФИО</div>
                <div class="detail-item-value" id="ordName"></div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Телефон</div>
                <div class="detail-item-value" id="ordPhone"></div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Email</div>
                <div class="detail-item-value" id="ordEmail"></div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Тариф</div>
                <div class="detail-item-value" id="ordPlan"></div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Дата и время</div>
                <div class="detail-item-value" id="ordDateTime"></div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Детей / Возраст</div>
                <div class="detail-item-value" id="ordChildren"></div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Скидка</div>
                <div class="detail-item-value" id="ordDiscount"></div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Итого</div>
                <div class="detail-item-value" id="ordTotal"></div>
            </div>
            <div class="detail-item detail-item-full">
                <div class="detail-item-label">Доп. услуги</div>
                <div class="detail-item-value" id="ordExtras"></div>
            </div>
            <div class="detail-item detail-item-full">
                <div class="detail-item-label">Комментарий</div>
                <div class="detail-item-value" id="ordComment"></div>
            </div>
        </div>

        <div class="detail-status-actions">
            <?php foreach ($statuses as $st): if ($st['slug'] === 'new') continue; ?>
            <form method="POST" action="/controllers/orders/status.php" style="display:inline" data-target-slug="<?= $st['slug'] ?>">
                <input type="hidden" name="id" class="ord-status-id">
                <input type="hidden" name="status_id" value="<?= $st['id'] ?>">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars(ordPageUrl($page, $status, $search)) ?>">
                <button type="submit" class="btn-admin btn-admin-<?= $statusColors[$st['slug']] ?? 'secondary' ?>">
                    <?= htmlspecialchars($st['name']) ?>
                </button>
            </form>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
const ordTransitions = {
    new:       ['confirmed', 'cancelled'],
    confirmed: ['completed', 'cancelled'],
    completed: [],
    cancelled: [],
};

function openOrdDetail(id, name, phone, email, plan, date, time, count, age, extras, discount, total, comment, statusSlug) {
    document.getElementById('ordId').textContent = String(id).padStart(6, '0');
    document.getElementById('ordName').textContent = name;
    document.getElementById('ordPhone').textContent = phone;
    document.getElementById('ordEmail').textContent = email;
    document.getElementById('ordPlan').textContent = plan;
    document.getElementById('ordDateTime').textContent = date + ' в ' + time;
    document.getElementById('ordChildren').textContent = count + ' чел., ' + age;
    document.getElementById('ordDiscount').textContent = discount > 0 ? discount + '%' : '—';
    document.getElementById('ordTotal').textContent = Number(total).toLocaleString('ru-RU') + ' ₽';
    document.getElementById('ordExtras').textContent = extras || '—';
    document.getElementById('ordComment').textContent = comment || '—';
    document.querySelectorAll('.ord-status-id').forEach(el => el.value = id);

    const allowed = ordTransitions[statusSlug] ?? [];
    document.querySelectorAll('#ordDetailModal .detail-status-actions form').forEach(form => {
        form.style.display = allowed.includes(form.dataset.targetSlug) ? 'inline' : 'none';
    });

    openAdminModal('ordDetailModal');
}
</script>

<?php include 'components/footer.php'; ?>
