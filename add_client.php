<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $conn->query("INSERT INTO clients (full_name, phone, address) VALUES ('$name', '$phone', '$address')");
    $message = "Клиент добавлен";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Добавить клиента</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Добавить клиента</h2>
        <p><a href="clients.php">← Назад</a></p>
        <?php if ($message): ?>
            <p class="message-success"><?=$message?></p>
        <?php endif; ?>
        <form method="post">
            <label>ФИО:</label>
            <input type="text" name="full_name" required>
            <label>Телефон:</label>
            <input type="text" name="phone">
            <label>Адрес:</label>
            <textarea name="address"></textarea>
            <button type="submit">Сохранить</button>
        </form>
    </div>
</body>
</html>