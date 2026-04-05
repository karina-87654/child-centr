<?php
    require_once '../components/core.php';
    isAdmin();
    $currentPage = 'events';
    $pageTitle = 'Акции и события';

    $perPage = 10;
    $page = max(1, (int)($_GET['page'] ?? 1));
    $status = $_GET['status'] ?? 'all';

    $where = [];
    if ($status === 'active')   $where[] = "is_active = 1";
    if ($status === 'inactive') $where[] = "is_active = 0";
    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $totalFiltered = (int)$link->query("SELECT COUNT(*) FROM events $whereSQL")->fetch_row()[0];
    $totalAll      = (int)$link->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
    $totalActive   = (int)$link->query("SELECT COUNT(*) FROM events WHERE is_active = 1")->fetch_row()[0];
    $totalInactive = $totalAll - $totalActive;

    $offset = ($page - 1) * $perPage;
    $events = $link->query("
        SELECT e.*, b.slug AS badge_slug, b.name AS badge_name
        FROM events e
        LEFT JOIN event_badges b ON e.badge_id = b.id
        $whereSQL ORDER BY e.created_at DESC LIMIT $perPage OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);

    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));

    $badges = $link->query("SELECT * FROM event_badges")->fetch_all(MYSQLI_ASSOC);

    function evPageUrl($p, $status) {
        $q = http_build_query(array_filter([
            'page'   => $p > 1 ? $p : null,
            'status' => $status !== 'all' ? $status : null,
        ]));
        return '/admin/events.php' . ($q ? '?' . $q : '');
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Акции — Админ-панель</title>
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
                        <a href="<?= evPageUrl(1, 'all') ?>" class="toolbar-filter <?= $status === 'all' ? 'active' : '' ?>">Все (<?= $totalAll ?>)</a>
                        <a href="<?= evPageUrl(1, 'active') ?>" class="toolbar-filter <?= $status === 'active' ? 'active' : '' ?>">Активные (<?= $totalActive ?>)</a>
                        <a href="<?= evPageUrl(1, 'inactive') ?>" class="toolbar-filter <?= $status === 'inactive' ? 'active' : '' ?>">Неактивные (<?= $totalInactive ?>)</a>
                    </div>
                </div>
                <div class="toolbar-right">
                    <button class="btn-admin btn-admin-primary" onclick="openEventModal()">
                        ➕ Добавить акцию
                    </button>
                </div>
            </div>

            <div class="table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Скидка</th>
                            <th>Бейдж</th>
                            <th>Начало</th>
                            <th>Окончание</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $ev): ?>
                        <tr>
                            <td class="table-id">#<?= $ev['id'] ?></td>
                            <td class="table-name"><?= htmlspecialchars($ev['title']) ?></td>
                            <td class="table-price"><?= htmlspecialchars($ev['discount']) ?></td>
                            <td><?= htmlspecialchars($ev['badge_name']) ?></td>
                            <td class="table-date"><?= date('d.m.Y', strtotime($ev['date_start'])) ?></td>
                            <td class="table-date"><?= date('d.m.Y', strtotime($ev['date_end'])) ?></td>
                            <td>
                                <?php if ($ev['is_active']): ?>
                                    <span class="status-badge status-completed">● Активна</span>
                                <?php else: ?>
                                    <span class="status-badge status-cancelled">● Неактивна</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <button class="action-btn edit" title="Редактировать"
                                        onclick="openEventModal(<?= $ev['id'] ?>, '<?= htmlspecialchars(addslashes($ev['title']), ENT_QUOTES) ?>', '<?= htmlspecialchars(addslashes($ev['description']), ENT_QUOTES) ?>', '<?= htmlspecialchars($ev['discount'], ENT_QUOTES) ?>', <?= $ev['badge_id'] ?>, '<?= $ev['date_start'] ?>', '<?= $ev['date_end'] ?>', <?= $ev['is_active'] ?>)">✏️</button>
                                    <form method="POST" action="/controllers/events/delete.php" style="display:inline">
                                        <input type="hidden" name="id" value="<?= $ev['id'] ?>">
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(evPageUrl($page, $status)) ?>">
                                        <button type="submit" class="action-btn delete" title="Удалить">🗑</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="table-card-footer">
                    <span>Показано <?= count($events) ?> из <?= $totalFiltered ?> акций</span>
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?= evPageUrl($page - 1, $status) ?>" class="pagination-btn">‹</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= evPageUrl($i, $status) ?>" class="pagination-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= evPageUrl($page + 1, $status) ?>" class="pagination-btn">›</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        <!-- Модалка создания/редактирования -->
        <div class="admin-modal-overlay" id="eventFormModal">
            <div class="admin-modal">
                <button class="admin-modal-close" onclick="closeAdminModal('eventFormModal')">✕</button>
                <h3 id="eventModalTitle"> Создание акции</h3>
                <p class="modal-subtitle">Заполните данные акции</p>

                <form class="admin-form" method="POST" id="eventForm">
                    <input type="hidden" name="id" id="eventId">
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(evPageUrl($page, $status)) ?>">

                    <div class="form-group">
                        <label>Название акции</label>
                        <input type="text" name="title" id="eventTitle" placeholder="Например: Счастливые часы" required>
                    </div>

                    <div class="form-group">
                        <label>Описание</label>
                        <textarea name="description" id="eventDescription" placeholder="Подробное описание акции..." rows="4" required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Скидка / Условие</label>
                            <input type="text" name="discount" id="eventDiscount" placeholder="Например: -30%" required>
                        </div>
                        <div class="form-group">
                            <label>Тип бейджа</label>
                            <select name="badge_id" id="eventBadge">
                                <?php foreach ($badges as $b): ?>
                                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Дата начала</label>
                            <input type="date" name="date_start" id="eventDateStart" required>
                        </div>
                        <div class="form-group">
                            <label>Дата окончания</label>
                            <input type="date" name="date_end" id="eventDateEnd" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_active" id="eventActive" value="1" checked>
                            <span class="toggle-track"></span>
                            <span class="toggle-label">Акция активна</span>
                        </label>
                    </div>

                    <div class="admin-form-actions">
                        <button type="button" class="btn-admin btn-admin-secondary" onclick="closeAdminModal('eventFormModal')">Отмена</button>
                        <button type="submit" class="btn-admin btn-admin-primary">💾 Сохранить</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
        function openEventModal(id, title, description, discount, badgeId, dateStart, dateEnd, isActive) {
            if (id) {
                document.getElementById('eventModalTitle').textContent = '✏️ Редактирование акции';
                document.getElementById('eventForm').action = '/controllers/events/update.php';
                document.getElementById('eventId').value = id;
                document.getElementById('eventTitle').value = title;
                document.getElementById('eventDescription').value = description;
                document.getElementById('eventDiscount').value = discount;
                document.getElementById('eventBadge').value = badgeId;
                document.getElementById('eventDateStart').value = dateStart;
                document.getElementById('eventDateEnd').value = dateEnd;
                document.getElementById('eventActive').checked = !!isActive;
            } else {
                document.getElementById('eventModalTitle').textContent = ' Создание акции';
                document.getElementById('eventForm').action = '/controllers/events/create.php';
                document.getElementById('eventForm').reset();
                document.getElementById('eventId').value = '';
            }
            openAdminModal('eventFormModal');
        }
        </script>

<?php include 'components/footer.php'; ?>
