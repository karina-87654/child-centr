<?php
require_once '../../components/core.php';
isAdmin();

$id = $_POST['id'] ?? 0;
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$discount = $_POST['discount'] ?? '';
$badge_id = $_POST['badge_id'] ?? 1;
$date_start = $_POST['date_start'] ?? '';
$date_end = $_POST['date_end'] ?? '';
$is_active = isset($_POST['is_active']) ? 1 : 0;
$redirect = $_POST['redirect'] ?? '/admin/events.php';

$link->query("UPDATE events SET
    title = '$title',
    description = '$description',
    discount = '$discount',
    badge_id = $badge_id,
    date_start = '$date_start',
    date_end = '$date_end',
    is_active = $is_active
    WHERE id = $id");

header('Location: ' . $redirect);
exit;
