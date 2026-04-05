<?php
    require_once '../components/core.php';
    isAdmin();
    $currentPage = 'dashboard';
    $pageTitle = 'Дашборд';

    $lastOrders = $link->query("
        SELECT o.*, s.slug AS status_slug, s.name AS status_name
        FROM orders o
        LEFT JOIN order_statuses s ON o.status_id = s.id
        ORDER BY o.created_at DESC LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);

    $lastMessages = $link->query("
        SELECT m.*, t.name AS topic_name
        FROM messages m
        LEFT JOIN message_topics t ON m.topic_id = t.id
        ORDER BY m.created_at DESC LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);

    $lastBirthdays = $link->query("
        SELECT b.*, s.slug AS status_slug, s.name AS status_name
        FROM birthdays b
        LEFT JOIN order_statuses s ON b.status_id = s.id
        ORDER BY b.created_at DESC LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дашборд — Админ-панель</title>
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

            <div class="dash-tables">

                <div class="dash-table-card">
                    <div class="dash-table-header">
                        <h3>Последние заявки</h3>
                        <a href="orders.php">Все заявки →</a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Клиент</th>
                                <th>Тариф</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lastOrders as $ord): ?>
                            <tr>
                                <td class="table-name"><?= htmlspecialchars($ord['name']) ?></td>
                                <td><?= htmlspecialchars($ord['plan']) ?></td>
                                <td><?= number_format($ord['total_price'], 0, '', ' ') ?> ₽</td>
                                <td><span class="status-badge status-<?= $ord['status_slug'] ?>">● <?= htmlspecialchars($ord['status_name']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($lastOrders)): ?>
                            <tr><td colspan="4" style="text-align:center;color:#999;padding:1rem">Нет заявок</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="dash-table-card">
                    <div class="dash-table-header">
                        <h3>Последние обращения</h3>
                        <a href="messages.php">Все обращения →</a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Имя</th>
                                <th>Тема</th>
                                <th>Дата</th>
                                <th>Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lastMessages as $msg): ?>
                            <tr>
                                <td class="table-name"><?= htmlspecialchars($msg['name']) ?></td>
                                <td><?= htmlspecialchars($msg['topic_name'] ?? '—') ?></td>
                                <td class="table-date"><?= date('d.m.Y', strtotime($msg['created_at'])) ?></td>
                                <td><span class="status-badge status-<?= $msg['status'] ?>">● <?= $msg['status'] === 'unread' ? 'Новое' : 'Прочитано' ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($lastMessages)): ?>
                            <tr><td colspan="4" style="text-align:center;color:#999;padding:1rem">Нет обращений</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="dash-table-card">
                    <div class="dash-table-header">
                        <h3>Последние дни рождения</h3>
                        <a href="birthdays.php">Все заявки →</a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Родитель</th>
                                <th>Именинник</th>
                                <th>Дата</th>
                                <th>Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lastBirthdays as $bd): ?>
                            <tr>
                                <td class="table-name"><?= htmlspecialchars($bd['parent_name']) ?></td>
                                <td><?= htmlspecialchars($bd['child_name']) ?></td>
                                <td class="table-date"><?= date('d.m.Y', strtotime($bd['visit_date'])) ?></td>
                                <td><span class="status-badge status-<?= $bd['status_slug'] ?>">● <?= htmlspecialchars($bd['status_name']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($lastBirthdays)): ?>
                            <tr><td colspan="4" style="text-align:center;color:#999;padding:1rem">Нет заявок</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </main>
</div>

<?php include 'components/footer.php'; ?>
