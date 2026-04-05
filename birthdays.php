<?php
    require_once '../components/core.php';
    isAdmin();
    $currentPage = 'birthdays';
    $pageTitle = 'Заявки на день рождения';

    $perPage = 10;
    $page = max(1, (int)($_GET['page'] ?? 1));
    $status = $_GET['status'] ?? 'all';
    $search = trim($_GET['search'] ?? '');

    $statuses = $link->query("SELECT * FROM order_statuses")->fetch_all(MYSQLI_ASSOC);

    $where = [];
    if ($status !== 'all') $where[] = "s.slug = '$status'";
    if ($search !== '') {
        $s = $link->real_escape_string($search);
        $where[] = "(b.parent_name LIKE '%$s%' OR b.child_name LIKE '%$s%' OR b.phone LIKE '%$s%')";
    }
    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $totalFiltered = (int)$link->query("
        SELECT COUNT(*) FROM birthdays b
        LEFT JOIN order_statuses s ON b.status_id = s.id $whereSQL
    ")->fetch_row()[0];

    $searchWhere = $search !== '' ? "WHERE (parent_name LIKE '%$s%' OR child_name LIKE '%$s%' OR phone LIKE '%$s%')" : '';
    $totalAll = (int)$link->query("SELECT COUNT(*) FROM birthdays $searchWhere")->fetch_row()[0];
    $counts = [];
    foreach ($statuses as $st) {
        $cw = $searchWhere ? "$searchWhere AND status_id = {$st['id']}" : "WHERE status_id = {$st['id']}";
        $counts[$st['slug']] = (int)$link->query("SELECT COUNT(*) FROM birthdays $cw")->fetch_row()[0];
    }

    $offset = ($page - 1) * $perPage;
    $birthdays = $link->query("
        SELECT b.*, s.slug AS status_slug, s.name AS status_name
        FROM birthdays b
        LEFT JOIN order_statuses s ON b.status_id = s.id
        $whereSQL
        ORDER BY b.created_at DESC
        LIMIT $perPage OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);

    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));

    $statusColors = ['new' => 'secondary', 'confirmed' => 'blue', 'completed' => 'green', 'cancelled' => 'red'];
    $statusBySlug = array_column($statuses, null, 'slug');

    function bdPageUrl($p, $status, $search = '') {
        $q = http_build_query(array_filter([
            'page'   => $p > 1 ? $p : null,
            'status' => $status !== 'all' ? $status : null,
            'search' => $search ?: null,
        ]));
        return '/admin/birthdays.php' . ($q ? '?' . $q : '');
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дни рождения — Админ-панель</title>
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
                        <a href="<?= bdPageUrl(1, 'all', $search) ?>" class="toolbar-filter <?= $status === 'all' ? 'active' : '' ?>">Все (<?= $totalAll ?>)</a>
                        <?php foreach ($statuses as $st): ?>
                        <a href="<?= bdPageUrl(1, $st['slug'], $search) ?>" class="toolbar-filter <?= $status === $st['slug'] ? 'active' : '' ?>"><?= htmlspecialchars($st['name']) ?> (<?= $counts[$st['slug']] ?>)</a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="toolbar-right">
                    <form method="GET" action="/admin/birthdays.php" class="toolbar-search">
                        <?php if ($status !== 'all'): ?>
                            <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
                        <?php endif; ?>
                        <span class="toolbar-search-icon">🔍</span>
                        <input type="text" name="search" placeholder="Поиск по имени, телефону..." value="<?= htmlspecialchars($search) ?>">
                    </form>
                </div>
            </div>

            <div class="table-card">
                <table class="admin-table" id="ordersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Родитель</th>
                            <th>Ребёнок</th>
                            <th>Возраст</th>
                            <th>Дата</th>
                            <th>Пакет</th>
                            <th>Гостей</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($birthdays as $bd): ?>
                        <tr>
                            <td class="table-id"><?= str_pad($bd['id'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td class="table-name"><?= htmlspecialchars($bd['parent_name']) ?></td>
                            <td><?= htmlspecialchars($bd['child_name']) ?></td>
                            <td><?= htmlspecialchars($bd['child_age']) ?></td>
                            <td class="table-date"><?= date('d.m.Y', strtotime($bd['visit_date'])) ?></td>
                            <td><?= htmlspecialchars($bd['package']) ?></td>
                            <td><?= $bd['guests_count'] ?></td>
                            <td><span class="status-badge status-<?= $bd['status_slug'] ?>">● <?= htmlspecialchars($bd['status_name']) ?></span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="action-btn view" title="Просмотр"
                                        onclick="openBdDetail(<?= $bd['id'] ?>, '<?= htmlspecialchars($bd['parent_name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($bd['phone'], ENT_QUOTES) ?>', '<?= htmlspecialchars($bd['child_name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($bd['child_age'], ENT_QUOTES) ?>', <?= $bd['guests_count'] ?>, '<?= date('d.m.Y', strtotime($bd['visit_date'])) ?>', '<?= htmlspecialchars($bd['package'], ENT_QUOTES) ?>', '<?= htmlspecialchars(addslashes($bd['wishes']), ENT_QUOTES) ?>', '<?= $bd['status_slug'] ?>')">👁</button>
                                    <?php if ($bd['status_slug'] === 'new'): ?>
                                        <form method="POST" action="/controllers/birthdays/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $bd['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['confirmed']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(bdPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn confirm" title="Подтвердить">✓</button>
                                        </form>
                                        <form method="POST" action="/controllers/birthdays/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $bd['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['cancelled']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(bdPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn delete" title="Отменить">✕</button>
                                        </form>
                                    <?php elseif ($bd['status_slug'] === 'confirmed'): ?>
                                        <form method="POST" action="/controllers/birthdays/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $bd['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['completed']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(bdPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn confirm" title="Завершить">✓</button>
                                        </form>
                                        <form method="POST" action="/controllers/birthdays/status.php" style="display:inline">
                                            <input type="hidden" name="id" value="<?= $bd['id'] ?>">
                                            <input type="hidden" name="status_id" value="<?= $statusBySlug['cancelled']['id'] ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(bdPageUrl($page, $status, $search)) ?>">
                                            <button type="submit" class="action-btn delete" title="Отменить">✕</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="table-card-footer">
                    <span>Показано <?= count($birthdays) ?> из <?= $totalFiltered ?> заявок</span>
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?= bdPageUrl($page - 1, $status, $search) ?>" class="pagination-btn">‹</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= bdPageUrl($i, $status, $search) ?>" class="pagination-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= bdPageUrl($page + 1, $status, $search) ?>" class="pagination-btn">›</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        <!-- Модалка детали -->
        <div class="admin-modal-overlay" id="bdDetailModal">
            <div class="admin-modal">
                <button class="admin-modal-close" onclick="closeAdminModal('bdDetailModal')">✕</button>
                <h3>Заявка на День рождения #<span id="bdId"></span></h3>
                <p class="modal-subtitle">Детали праздника</p>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-item-label">Родитель</div>
                        <div class="detail-item-value" id="bdParent"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Телефон</div>
                        <div class="detail-item-value" id="bdPhone"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Именинник</div>
                        <div class="detail-item-value" id="bdChild"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Дата праздника</div>
                        <div class="detail-item-value" id="bdDate"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Пакет</div>
                        <div class="detail-item-value" id="bdPackage"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Количество гостей</div>
                        <div class="detail-item-value" id="bdGuests"></div>
                    </div>
                    <div class="detail-item detail-item-full">
                        <div class="detail-item-label">Пожелания</div>
                        <div class="detail-item-value" id="bdWishes"></div>
                    </div>
                </div>

                <div class="detail-status-actions">
                    <?php foreach ($statuses as $st): if ($st['slug'] === 'new') continue; ?>
                    <form method="POST" action="/controllers/birthdays/status.php" style="display:inline" data-target-slug="<?= $st['slug'] ?>">
                        <input type="hidden" name="id" class="bd-status-id">
                        <input type="hidden" name="status_id" value="<?= $st['id'] ?>">
                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(bdPageUrl($page, $status, $search)) ?>">
                        <button type="submit" class="btn-admin btn-admin-<?= $statusColors[$st['slug']] ?? 'secondary' ?>">
                            <?= htmlspecialchars($st['name']) ?>
                        </button>
                    </form>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <script>
        const transitions = {
            new:       ['confirmed', 'cancelled'],
            confirmed: ['completed', 'cancelled'],
            completed: [],
            cancelled: [],
        };

        function openBdDetail(id, parent, phone, child, age, guests, date, pkg, wishes, statusSlug) {
            document.getElementById('bdId').textContent = id;
            document.getElementById('bdParent').textContent = parent;
            document.getElementById('bdPhone').textContent = phone;
            document.getElementById('bdChild').textContent = child + ', ' + age;
            document.getElementById('bdDate').textContent = date;
            document.getElementById('bdPackage').textContent = pkg;
            document.getElementById('bdGuests').textContent = guests + ' гостей';
            document.getElementById('bdWishes').textContent = wishes || '—';
            document.querySelectorAll('.bd-status-id').forEach(el => el.value = id);

            const allowed = transitions[statusSlug] ?? [];
            document.querySelectorAll('.detail-status-actions form').forEach(form => {
                form.style.display = allowed.includes(form.dataset.targetSlug) ? 'inline' : 'none';
            });

            openAdminModal('bdDetailModal');
        }
        </script>

<?php include 'components/footer.php'; ?>
