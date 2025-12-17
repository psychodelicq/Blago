<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$id = (int)$_GET['id'];
$row = $conn->query("SELECT * FROM inventory WHERE id = $id")->fetch_assoc();
if (!$row) die("Ресурс не найден");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['item_name']);
    $unit = $conn->real_escape_string($_POST['unit']);
    $qty = (int)$_POST['current_quantity'];
    $min = (int)$_POST['min_quantity'];
    $type = $conn->real_escape_string($_POST['item_type']);
    $conn->query("UPDATE inventory SET item_name='$name', unit='$unit', current_quantity=$qty, min_quantity=$min, item_type='$type' WHERE id=$id");
    header("Location: inventory.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать ресурс</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Редактировать ресурс</h2>
        <p><a href="inventory.php">← Назад</a></p>
        <form method="post">
            <label>Название:</label>
            <input type="text" name="item_name" value="<?=htmlspecialchars($row['item_name'])?>" required>
            <label>Ед.изм.:</label>
            <input type="text" name="unit" value="<?=htmlspecialchars($row['unit'])?>">
            <label>Количество:</label>
            <input type="number" name="current_quantity" value="<?=$row['current_quantity']?>">
            <label>Мин. количество:</label>
            <input type="number" name="min_quantity" value="<?=$row['min_quantity']?>">
            <label>Тип:</label>
            <select name="item_type">
                <option <?=$row['item_type']=='Материал'?'selected':''?>>Материал</option>
                <option <?=$row['item_type']=='Техника'?'selected':''?>>Техника</option>
            </select>
            <button type="submit  ">Сохранить изменения</button>
        </form>
    </div>
</body>
</html>