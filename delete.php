<?php
require_once '../../components/core.php';
isAdmin();

$id = $_POST['id'] ?? 0;
$redirect = $_POST['redirect'] ?? '/admin/events.php';

$link->query("DELETE FROM events WHERE id = $id");

header('Location: ' . $redirect);
exit;
