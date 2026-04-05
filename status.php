<?php
require_once '../../components/core.php';
isAdmin();

$id = $_POST['id'] ?? 0;
$status_id = $_POST['status_id'] ?? 1;
$redirect = $_POST['redirect'] ?? '/admin/birthdays.php';

$link->query("UPDATE birthdays SET status_id = $status_id WHERE id = $id");

header('Location: ' . $redirect);
exit;
