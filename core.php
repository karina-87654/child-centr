<?php
    session_start();
    $link = new mysqli('localhost', 'root', '', 'diploms_child-centr');

    function isAdmin() {
        if (!isset($_SESSION['user'])) {
            header('Location: /admin/login.php');
            exit;
        }
    }
?>