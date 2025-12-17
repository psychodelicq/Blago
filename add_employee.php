<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['full_name']);
    $position = $conn->real_escape_string($_POST['position']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $conn->query("INSERT INTO employees (full_name, position, phone) VALUES ('$name', '$position', '$phone')");
    $message = "Сотрудник добавлен";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Добавить сотрудника</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Добавить сотрудника</h2>
        <p><a href="employees.php">← Назад</a></p>
        <?php if ($message): ?>
            <p class="message-success"><?=$message?></p>
        <?php endif; ?>
        <form method="post">
            <label>ФИО:</label>
            <input type="text" name="full_name" required>
            <label>Должность:</label>
            <input type="text" name="position">
            <label>Телефон:</label>
            <input type="text" name="phone">
            <button type="submit">Сохранить</button>
        </form>
    </div>
</body>
</html>