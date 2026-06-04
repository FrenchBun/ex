<?php
require 'config.php';
if (!isset($_SESSION['user'])) {
    die('<div class="container"><div class="alert alert-error">Доступ запрещен. <a href="login.php">Войти</a></div></div>');
}

if ($_POST) {
    $room = $_POST['room'];
    $date_arr = explode('.', $_POST['date']);
    $date_sql = "{$date_arr[2]}-{$date_arr[1]}-{$date_arr[0]}";
    $pay = $_POST['pay'];
    
    $db->query("INSERT INTO orders (user_id, room, date, pay, status) 
                VALUES ('{$_SESSION['user']}', '$room', '$date_sql', '$pay', 'Новая')");
    echo '<script>alert("Заявка отправлена!"); window.location.href="profile.php";</script>';
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Бронирование - Конференции.РФ</title>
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
            <a href="profile.php">Профиль</a>
            <a href="logout.php">Выйти</a>
        </div>
    </div>

    <div class="card">
        <h2>Бронирование помещения</h2>
        
        <form method="POST">
            <div class="form-group">
                <label>Тип помещения</label>
                <select name="room" required>
                    <option value="Аудитория">Аудитория</option>
                    <option value="Коворкинг">Коворкинг</option>
                    <option value="Кинозал">Кинозал</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Дата конференции (ДД.ММ.ГГГГ)</label>
                <input type="text" name="date" placeholder="01.01.2025" pattern="\d{2}\.\d{2}\.\d{4}" required>
            </div>
            
            <div class="form-group">
                <label>Способ оплаты</label>
                <select name="pay" required>
                    <option value="QR-код">QR-код</option>
                    <option value="Карта МИР">Карта МИР</option>
                    <option value="Постоплата в офисе">Постоплата в офисе</option>
                </select>
            </div>
            
            <button type="submit">Отправить заявку</button>
        </form>
    </div>
</div>
</body>
</html>