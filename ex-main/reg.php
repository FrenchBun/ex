<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Конференции.РФ</title>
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
            <a href="login.php">Вход</a>
        </div>
    </div>

    <div class="card">
        <h2>Регистрация</h2>
        
        <?php
        if ($_POST) {
            $fio = $_POST['fio'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $login = $_POST['login'];
            $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
            
            $check = $db->query("SELECT id FROM users WHERE login='{$_POST['login']}'");
            if ($check->num_rows > 0) {
                echo '<div class="alert alert-error">Логин уже существует!</div>';
            } else {
                $db->query("INSERT INTO users (fio, phone, email, login, pass) 
                            VALUES ('$fio','$phone','$email','{$_POST['login']}','$pass')");
                echo '<div class="alert alert-success">Регистрация успешна! <a href="login.php">Войти</a></div>';
            }
        }
        ?>
        
        <form method="POST">
            <div class="form-group">
                <label>ФИО</label>
                <input type="text" name="fio" required>
            </div>
            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Логин (мин 6 символов, латиница)</label>
                <input type="text" name="login" pattern="[A-Za-z0-9]{6,}" required>
            </div>
            <div class="form-group">
                <label>Пароль (мин 8 символов)</label>
                <input type="password" name="pass" minlength="8" required>
            </div>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <p style="margin-top: 15px; text-align: center;">
            Уже есть аккаунт? <a href="login.php">Войти</a>
        </p>
    </div>
</div>
</body>
</html>