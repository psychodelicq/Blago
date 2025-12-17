<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$id = (int)$_GET['id'];
$row = $conn->query("SELECT * FROM services WHERE id = $id")->fetch_assoc();
if (!$row) die("Услуга не найдена");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = $conn->real_escape_string($_POST['unit_price']);
    $cat = $conn->real_escape_string($_POST['category']);
    $conn->query("UPDATE services SET title='$title', description='$desc', unit_price='$price', category='$cat' WHERE id=$id");
    header("Location: services.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать услугу</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Редактировать услугу</h2>
        <p><a href="services.php">← Назад</a></p>
        <form method="post">
            <label>Название:</label>
            <input type="text" name="title" value="<?=htmlspecialchars($row['title'])?>" required>
            <label>Описание:</label>
            <textarea name="description"><?=htmlspecialchars($row['description'])?></textarea>
            <label>Цена:</label>
            <input type="text" name="unit_price" value="<?=$row['unit_price']?>" required>
            <label>Категория:</label>
            <input type="text" name="category" value="<?=htmlspecialchars($row['category'])?>">
            <button type="submit">Сохранить изменения</button>
        </form>
    </div>
</body>
</html>