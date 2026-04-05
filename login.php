<?php 
    require_once '../components/core.php'; 
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — Админ-панель Фанки Манки</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">

    <div class="login-page">
        <div class="login-card">
            <div class="login-logo"></div>
            <h1>Фанки Манки</h1>
            <p class="login-subtitle">Панель управления</p>

            <?php if (isset($_GET['error'])): ?>
            <div class="login-error show">
                 Неверный логин или пароль
            </div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="../controllers/users/login.php">
                <div class="form-group">
                    <label for="loginUsername">Логин</label>
                    <input type="text" id="loginUsername" name="login" placeholder="Введите логин" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Пароль</label>
                    <input type="password" id="loginPassword" name="password" placeholder="Введите пароль" required>
                </div>
                <button type="submit" class="login-btn">Войти</button>
            </form>
        </div>
    </div>

</body>
</html>