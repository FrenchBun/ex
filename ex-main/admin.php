<?php
require 'config.php';
if (!isset($_SESSION['admin'])) die('<div class="container"><div class="alert alert-error">Доступ запрещен</div></div>');

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$filter = isset($_GET['status']) ? $_GET['status'] : '';
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'o.id';
$order_dir = isset($_GET['order_dir']) && $_GET['order_dir'] == 'ASC' ? 'ASC' : 'DESC';

$where = $filter ? "WHERE status='$filter'" : "";
$count_res = $db->query("SELECT COUNT(*) as cnt FROM orders $where");
$total = $count_res->fetch_assoc()['cnt'];
$pages = ceil($total / $limit);

$orders = $db->query("SELECT o.*, u.fio FROM orders o 
                      LEFT JOIN users u ON o.user_id=u.id 
                      $where ORDER BY $order_by $order_dir LIMIT $offset, $limit");

if ($_POST && isset($_POST['update'])) {
    $db->query("UPDATE orders SET status='{$_POST['status']}' WHERE id='{$_POST['id']}'");
    echo '<script>alert("Статус обновлен!"); window.location.href="admin.php";</script>';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo-block">
            <img src="logo.png" alt="Логотип" class="logo-img" onerror="this.style.display='none'">
            <div class="logo-text">
                Админ.<span>РФ</span>
            </div>
        </div>
        <div class="nav">
            <a href="logout.php">Выйти</a>
        </div>
    </div>

    <div class="filters">
        <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <div class="form-group">
                <select name="status">
                    <option value="">Все статусы</option>
                    <option <?php if($filter=='Новая') echo 'selected'; ?>>Новая</option>
                    <option <?php if($filter=='Мероприятие назначено') echo 'selected'; ?>>Мероприятие назначено</option>
                    <option <?php if($filter=='Мероприятие завершено') echo 'selected'; ?>>Мероприятие завершено</option>
                </select>
            </div>
            <div class="form-group">
                <select name="order_by">
                    <option value="o.id" <?php if($order_by=='o.id') echo 'selected'; ?>>По ID</option>
                    <option value="o.date" <?php if($order_by=='o.date') echo 'selected'; ?>>По дате</option>
                    <option value="status" <?php if($order_by=='status') echo 'selected'; ?>>По статусу</option>
                </select>
            </div>
            <div class="form-group">
                <select name="order_dir">
                    <option value="DESC" <?php if($order_dir=='DESC') echo 'selected'; ?>>По убыванию</option>
                    <option value="ASC" <?php if($order_dir=='ASC') echo 'selected'; ?>>По возрастанию</option>
                </select>
            </div>
            <button type="submit">Применить</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Клиент</th>
                    <th>Помещение</th>
                    <th>Дата</th>
                    <th>Оплата</th>
                    <th>Статус</th>
                    <th>Отзыв</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php while($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $o['fio']; ?></td>
                    <td><?php echo $o['room']; ?></td>
                    <td><?php echo date('d.m.Y', strtotime($o['date'])); ?></td>
                    <td><?php echo $o['pay']; ?></td>
                    <td>
                        <span class="
                            <?php 
                                if($o['status']=='Новая') echo 'status-new';
                                elseif($o['status']=='Мероприятие назначено') echo 'status-assigned';
                                else echo 'status-done';
                            ?>
                        "><?php echo $o['status']; ?></span>
                    </td>
                    <td><?php echo $o['review'] ?: '—'; ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $o['id']; ?>">
                            <select name="status">
                                <option <?php if($o['status']=='Новая') echo 'selected'; ?>>Новая</option>
                                <option <?php if($o['status']=='Мероприятие назначено') echo 'selected'; ?>>Мероприятие назначено</option>
                                <option <?php if($o['status']=='Мероприятие завершено') echo 'selected'; ?>>Мероприятие завершено</option>
                            </select>
                            <button type="submit" name="update" style="margin-top: 5px;">Изменить</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php if($pages > 1): ?>
    <div class="pagination">
        <?php for($i=1; $i<=$pages; $i++): ?>
            <a href="?page=<?=$i?>&status=<?=$filter?>&order_by=<?=$order_by?>&order_dir=<?=$order_dir?>">
                <button class="<?php echo ($i==$page) ? 'btn' : 'btn-gray'; ?>"><?=$i?></button>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>