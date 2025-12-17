<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$id = (int)$_GET['id'];
$row = $conn->query("SELECT * FROM clients WHERE id = $id")->fetch_assoc();
if (!$row) die("Клиент не найден");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $conn->query("UPDATE clients SET full_name='$name', phone='$phone', address='$address' WHERE id=$id");
    header("Location: clients.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать клиента</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Редактировать клиента</h2>
        <p><a href="clients.php">← Назад</a></p>
        <form method="post">
            <label>ФИО:</label>
            <input type="text" name="full_name" value="<?=htmlspecialchars($row['full_name'])?>" required>
            <label>Телефон:</label>
            <input type="text" name="phone" value="<?=htmlspecialchars($row['phone'])?>">
            <label>Адрес:</label>
            <textarea name="address"><?=htmlspecialchars($row['address'])?></textarea>
            <button type="submit">Сохранить изменения</button>
        </form>
    </div>
</body>
</html>