<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$message = '';
$clients = $conn->query("SELECT id, full_name FROM clients");
$services = $conn->query("SELECT id, title FROM services");
$employees = $conn->query("SELECT id, full_name FROM employees");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client = (int)$_POST['client_id'];
    $service = (int)$_POST['service_id'];
    $emp = (int)$_POST['employee_id'];
    $date = $conn->real_escape_string($_POST['order_date']);
    $status = $conn->real_escape_string($_POST['status']);
    $cost = $conn->real_escape_string($_POST['total_cost']);
    $conn->query("INSERT INTO work_orders (client_id, service_id, employee_id, order_date, status, total_cost) VALUES ($client, $service, $emp, '$date', '$status', '$cost')");
    $message = "Заказ добавлен";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Добавить заказ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Добавить заказ</h2>
        <p><a href="work_orders.php">← Назад</a></p>
        <?php if ($message): ?>
            <p class="message-success"><?=$message?></p>
        <?php endif; ?>
        <form method="post">
            <label>Клиент:</label>
            <select name="client_id">
                <option value="0">—</option>
                <?php while($r = $clients->fetch_assoc()) echo "<option value='".$r['id']."'>".$r['full_name']."</option>"; ?>
            </select>
            <label>Услуга:</label>
            <select name="service_id">
                <option value="0">—</option>
                <?php mysqli_data_seek($services, 0); while($r = $services->fetch_assoc()) echo "<option value='".$r['id']."'>".$r['title']."</option>"; ?>
            </select>
            <label>Сотрудник:</label>
            <select name="employee_id">
                <option value="0">—</option>
                <?php mysqli_data_seek($employees, 0); while($r = $employees->fetch_assoc()) echo "<option value='".$r['id']."'>".$r['full_name']."</option>"; ?>
            </select>
            <label>Дата заказа:</label>
            <input type="date" name="order_date" required>
            <label>Статус:</label>
            <select name="status">
                <option>Новый</option>
                <option>В работе</option>
                <option>Выполнен</option>
                <option>Отменен</option>
            </select>
            <label>Стоимость:</label>
            <input type="text" name="total_cost" value="0">
            <button type="submit">Сохранить</button>
        </form>
    </div>
</body>
</html>