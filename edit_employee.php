<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$id = (int)$_GET['id'];
$row = $conn->query("SELECT * FROM employees WHERE id = $id")->fetch_assoc();
if (!$row) die("Сотрудник не найден");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['full_name']);
    $position = $conn->real_escape_string($_POST['position']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $conn->query("UPDATE employees SET full_name='$name', position='$position', phone='$phone' WHERE id=$id");
    header("Location: employees.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать сотрудника</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Редактировать сотрудника</h2>
        <p><a href="employees.php">← Назад</a></p>
        <form method="post">
            <label>ФИО:</label>
            <input type="text" name="full_name" value="<?=htmlspecialchars($row['full_name'])?>" required>
            <label>Должность:</label>
            <input type="text" name="position" value="<?=htmlspecialchars($row['position'])?>">
            <label>Телефон:</label>
            <input type="text" name="phone" value="<?=htmlspecialchars($row['phone'])?>">
            <button type="submit">Сохранить изменения</button>
        </form>
    </div>
</body>
</html>