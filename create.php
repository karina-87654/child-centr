<?php
require_once '../../components/core.php';

$parent_name = $_POST['parent_name'] ?? '';
$phone = $_POST['phone'] ?? '';
$child_name = $_POST['child_name'] ?? '';
$child_age = $_POST['child_age'] ?? '';
$guests_count = $_POST['guests_count'] ?? 0;
$visit_date = $_POST['visit_date'] ?? '';
$package = $_POST['package'] ?? '';
$wishes = $_POST['wishes'] ?? '';

$link->query("INSERT INTO birthdays (parent_name, phone, child_name, child_age, guests_count, visit_date, package, wishes)
    VALUES ('$parent_name', '$phone', '$child_name', '$child_age', $guests_count, '$visit_date', '$package', '$wishes')");

header('Location: /birthday.php?success=1');
exit;
