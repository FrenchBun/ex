<?php
require 'config.php';
if (!isset($_SESSION['user'])) {
    die('<div class="container"><div class="alert alert-error">Доступ запрещен. <a href="login.php">Войти</a></div></div>');
}

if ($_POST && isset($_POST['review'])) {
    $order_id = $_POST['order_id'];
    $review = $_POST['review'];
    $db->query("UPDATE orders SET review='$review' WHERE id='$order_id' AND user_id='{$_SESSION['user']}'");
    echo '<script>alert("Отзыв сохранен!"); window.location.href="profile.php";</script>';
    exit;
}

$my = $db->query("SELECT * FROM orders WHERE user_id='{$_SESSION['user']}' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль - Конференции.РФ</title>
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
            <a href="order.php">Забронировать</a>
            <a href="logout.php">Выйти</a>
        </div>
    </div>

    <div class="card">
        <h2>Здравствуйте, <?php echo $_SESSION['fio']; ?>!</h2>
        <p>Ваши бронирования помещений</p>
    </div>

    <h3>Мои заявки</h3>

    <?php if ($my->num_rows == 0): ?>
        <div class="card" style="text-align: center;">
            <p>У вас пока нет заявок</p>
            <a href="order.php" class="btn">Забронировать помещение</a>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Помещение</th>
                        <th>Дата</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Отзыв</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($o = $my->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $o['room']; ?></td>
                        <td><?php echo date('d.m.Y', strtotime($o['date'])); ?></td>
                        <td><?php echo $o['pay']; ?></td>
                        <td>
                            <span class="
                                <?php 
                                    if($o['status'] == 'Новая') echo 'status-new';
                                    elseif($o['status'] == 'Мероприятие назначено') echo 'status-assigned';
                                    else echo 'status-done';
                                ?>
                            "><?php echo $o['status']; ?></span>
                        </td>
                        <td>
                            <?php if($o['status'] == 'Мероприятие завершено' && empty($o['review'])): ?>
                                <form method="POST" style="display: flex; gap: 5px;">
                                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                    <input type="text" name="review" placeholder="Ваш отзыв" required style="flex: 1;">
                                    <button type="submit">Оставить</button>
                                </form>
                            <?php else: ?>
                                <?php echo $o['review'] ?: '—'; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>