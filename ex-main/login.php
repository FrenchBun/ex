<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - Конференции.РФ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo-block">
            <img src="logo.png" alt="Логотип" class="logo-img" onerror="this.style.display='none'">
            <div class="logo-text">
                Конференции.<span>РФ</span>
            </div>
        </div>
        <div class="nav">
            <a href="index.php">Главная</a>
            <a href="reg.php">Регистрация</a>
        </div>
    </div>

    <div class="card">
        <h2>Вход</h2>
        
        <?php
        if ($_POST) {
            $login = $_POST['login'];
            $pass = $_POST['pass'];
            
            if ($login == 'Admin26' && $pass == 'Demo20') {
                $_SESSION['admin'] = 1;
                header('Location: admin.php');
                exit;
            }
            
            $result = $db->query("SELECT * FROM users WHERE login='$login'");
            if ($user = $result->fetch_assoc()) {
                if (password_verify($pass, $user['pass'])) {
                    $_SESSION['user'] = $user['id'];
                    $_SESSION['fio'] = $user['fio'];
                    header('Location: profile.php');
                    exit;
                }
            }
            echo '<div class="alert alert-error">Неверный логин или пароль</div>';
        }
        ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="pass" required>
            </div>
            <button type="submit">Войти</button>
        </form>
        <p style="margin-top: 15px; text-align: center;">
            Нет аккаунта? <a href="reg.php">Зарегистрироваться</a>
        </p>
    </div>
</div>
</body>
</html>