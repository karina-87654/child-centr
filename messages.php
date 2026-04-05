<?php
    require_once '../components/core.php';
    isAdmin();
    $currentPage = 'messages';
    $pageTitle = 'Обращения';

    $perPage = 10;
    $page = max(1, (int)($_GET['page'] ?? 1));
    $search = trim($_GET['search'] ?? '');
    $status = $_GET['status'] ?? 'all';

    $where = [];
    if ($status === 'unread') $where[] = "m.status = 'unread'";
    if ($status === 'read')   $where[] = "m.status = 'read'";
    if ($search !== '') {
        $s = $link->real_escape_string($search);
        $where[] = "(m.name LIKE '%$s%' OR m.email LIKE '%$s%')";
    }
    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $totalFiltered = (int)$link->query("
        SELECT COUNT(*) FROM messages m LEFT JOIN message_topics t ON m.topic_id = t.id $whereSQL
    ")->fetch_row()[0];

    // Счётчики для вкладок — только по поисковому запросу, без фильтра статуса
    $tabWhere = [];
    if ($search !== '') $tabWhere[] = "(name LIKE '%$s%' OR email LIKE '%$s%')";
    $tabWhereAll    = $tabWhere ? 'WHERE ' . implode(' AND ', $tabWhere) : '';
    $tabWhereUnread = $tabWhere ? 'WHERE ' . implode(' AND ', $tabWhere) . " AND status = 'unread'" : "WHERE status = 'unread'";

    $totalAll    = (int)$link->query("SELECT COUNT(*) FROM messages $tabWhereAll")->fetch_row()[0];
    $totalUnread = (int)$link->query("SELECT COUNT(*) FROM messages $tabWhereUnread")->fetch_row()[0];
    $totalRead   = $totalAll - $totalUnread;

    $offset = ($page - 1) * $perPage;
    $messages = $link->query("
        SELECT m.*, t.name AS topic_name
        FROM messages m
        LEFT JOIN message_topics t ON m.topic_id = t.id
        $whereSQL
        ORDER BY m.created_at DESC
        LIMIT $perPage OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);

    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));

    function pageUrl($p, $search, $status) {
        $q = http_build_query(array_filter([
            'page'   => $p > 1 ? $p : null,
            'search' => $search ?: null,
            'status' => $status !== 'all' ? $status : null,
        ]));
        return '/admin/messages.php' . ($q ? '?' . $q : '');
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обращения — Админ-панель</title>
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
                        <a href="<?= pageUrl(1, $search, 'all') ?>" class="toolbar-filter <?= $status === 'all' ? 'active' : '' ?>">Все (<?= $totalAll ?>)</a>
                        <a href="<?= pageUrl(1, $search, 'unread') ?>" class="toolbar-filter <?= $status === 'unread' ? 'active' : '' ?>">Непрочитанные (<?= $totalUnread ?>)</a>
                        <a href="<?= pageUrl(1, $search, 'read') ?>" class="toolbar-filter <?= $status === 'read' ? 'active' : '' ?>">Прочитанные (<?= $totalRead ?>)</a>
                    </div>
                </div>
                <div class="toolbar-right">
                    <form method="GET" action="/admin/messages.php" class="toolbar-search">
                        <?php if ($status !== 'all'): ?>
                            <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
                        <?php endif; ?>
                        <span class="toolbar-search-icon">🔍</span>
                        <input type="text" name="search" placeholder="Поиск..." value="<?= htmlspecialchars($search) ?>">
                    </form>
                </div>
            </div>

            <div class="table-card">
                <table class="admin-table" id="ordersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Тема</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                        <tr data-status="<?= $msg['status'] ?>">
                            <td class="table-id">#<?= $msg['id'] ?></td>
                            <td class="table-name"><?= htmlspecialchars($msg['name']) ?></td>
                            <td><?= htmlspecialchars($msg['email']) ?></td>
                            <td><?= htmlspecialchars($msg['topic_name']) ?></td>
                            <td class="table-date"><?= date('d.m.Y', strtotime($msg['created_at'])) ?></td>
                            <td>
                                <?php if ($msg['status'] === 'unread'): ?>
                                    <span class="status-badge status-unread">● Новое</span>
                                <?php else: ?>
                                    <span class="status-badge status-read">● Прочитано</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <button class="action-btn view" title="Читать"
                                        onclick="openMsgDetail(<?= $msg['id'] ?>, '<?= htmlspecialchars($msg['name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($msg['email'], ENT_QUOTES) ?>', '<?= htmlspecialchars($msg['phone'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($msg['topic_name'], ENT_QUOTES) ?>', '<?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?>', '<?= htmlspecialchars(addslashes($msg['message']), ENT_QUOTES) ?>')">👁</button>
                                    <form method="POST" action="/controllers/messages/delete.php" style="display:inline">
                                        <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(pageUrl($page, $search, $status)) ?>">
                                        <button type="submit" class="action-btn delete" title="Удалить">🗑</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="table-card-footer">
                    <span>Показано <?= count($messages) ?> из <?= $totalFiltered ?> обращений</span>
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?= pageUrl($page - 1, $search, $status) ?>" class="pagination-btn">‹</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= pageUrl($i, $search, $status) ?>" class="pagination-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= pageUrl($page + 1, $search, $status) ?>" class="pagination-btn">›</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        <!-- Модалка чтения -->
        <div class="admin-modal-overlay" id="msgDetailModal">
            <div class="admin-modal">
                <button class="admin-modal-close" onclick="closeAdminModal('msgDetailModal')">✕</button>
                <h3>✉️ Обращение #<span id="detailMsgId"></span></h3>
                <p class="modal-subtitle" id="detailMsgTopic"></p>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-item-label">Имя</div>
                        <div class="detail-item-value" id="detailMsgName"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Email</div>
                        <div class="detail-item-value" id="detailMsgEmail"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Телефон</div>
                        <div class="detail-item-value" id="detailMsgPhone"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Дата</div>
                        <div class="detail-item-value" id="detailMsgDate"></div>
                    </div>
                </div>

                <div class="message-body" id="detailMsgBody"></div>

                <div class="detail-status-actions">
                    <form method="POST" action="/controllers/messages/delete.php">
                        <input type="hidden" name="id" id="deleteMsgId">
                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(pageUrl($page, $search, $status)) ?>">
                        <button type="submit" class="btn-admin btn-admin-red">🗑 Удалить</button>
                    </form>
                </div>
            </div>
        </div>

        <script>
        function openMsgDetail(id, name, email, phone, topic, date, message) {
            document.getElementById('detailMsgId').textContent = id;
            document.getElementById('detailMsgTopic').textContent = topic;
            document.getElementById('detailMsgName').textContent = name;
            document.getElementById('detailMsgEmail').textContent = email;
            document.getElementById('detailMsgPhone').textContent = phone || '—';
            document.getElementById('detailMsgDate').textContent = date;
            document.getElementById('detailMsgBody').textContent = message;
            document.getElementById('deleteMsgId').value = id;
            openAdminModal('msgDetailModal');

            const data = new FormData();
            data.append('id', id);
            fetch('/controllers/messages/read.php', { method: 'POST', body: data });
        }
        </script>

<?php include 'components/footer.php'; ?>
