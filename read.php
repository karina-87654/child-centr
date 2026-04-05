<?php
require_once '../../components/core.php';
isAdmin();

$id = $_POST['id'] ?? 0;

$link->query("UPDATE messages SET status = 'read' WHERE id = $id");
