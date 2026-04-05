<?php
require_once '../../components/core.php';

unset($_SESSION['user']);
session_destroy();

header('Location: /index.php');
exit;
