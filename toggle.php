<?php
require_once '../../components/core.php';
isAdmin();

$id = ($_POST['id'] ?? 0);
$redirect = $_POST['redirect'] ?? '/admin/promo-codes.php';

if ($id > 0) {
    $link->query("UPDATE promo_codes SET is_active = NOT is_active WHERE id = $id");
}

header("Location: $redirect");
exit;
