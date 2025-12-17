<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['item_name']);
    $unit = $conn->real_escape_string($_POST['unit']);
    $qty = (int)$_POST['current_quantity'];
    $min = (int)$_POST['min_quantity'];
    $type = $conn->real_escape_string($_POST['item_type']);
    $conn->query("INSERT INTO inventory (item_name, unit, current_quantity, min_quantity, item_type) VALUES ('$name', '$unit', $qty, $min, '$type')");
    $message = "Ресурс добавлен";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Добавить ресурс</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Добавить ресурс</h2>
        <p><a href="inventory.php">← Назад</a></p>
        <?php if ($message): ?>
            <p class="message-success"><?=$message?></p>
        <?php endif; ?>
        <form method="post">
            <label>Название:</label>
            <input type="text" name="item_name" required>
            <label>Ед.изм.:</label>
            <input type="text" name="unit">
            <label>Количество:</label>
            <input type="number" name="current_quantity" value="0">
            <label>Мин. количество:</label>
            <input type="number" name="min_quantity" value="10">
            <label>Тип:</label>
            <select name="item_type">
                <option>Материал</option>
                <option>Техника</option>
            </select>
            <button type="submit">Сохранить</button>
        </form>
    </div>
</body>
</html>