<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = $conn->real_escape_string($_POST['unit_price']);
    $cat = $conn->real_escape_string($_POST['category']);
    $conn->query("INSERT INTO services (title, description, unit_price, category) VALUES ('$title', '$desc', '$price', '$cat')");
    $message = "Услуга добавлена";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Добавить услугу</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Добавить услугу</h2>
        <p><a href="services.php">← Назад</a></p>
        <?php if ($message): ?>
            <p class="message-success"><?=$message?></p>
        <?php endif; ?>
        <form method="post">
            <label>Название:</label>
            <input type="text" name="title" required>
            <label>Описание:</label>
            <textarea name="description"></textarea>
            <label>Цена:</label>
            <input type="text" name="unit_price" required>
            <label>Категория:</label>
            <input type="text" name="category">
            <button type="submit">Сохранить</button>
        </form>
    </div>
</body>
</html>