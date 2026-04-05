<?php
require_once '../../components/core.php';

header('Content-Type: application/json');

$code = strtoupper(trim($_POST['code'] ?? ''));

if ($code === '') {
    echo json_encode(['valid' => false, 'message' => 'Введите промокод']);
    exit;
}

$code = $link->real_escape_string($code);
$result = $link->query("SELECT discount FROM promo_codes WHERE code = '$code' AND is_active = 1");
$row = $result->fetch_assoc();

if ($row) {
    echo json_encode(['valid' => true, 'discount' => (int)$row['discount']]);
} else {
    echo json_encode(['valid' => false, 'message' => 'Промокод не найден или неактивен']);
}
