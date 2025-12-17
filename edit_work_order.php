<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';
$id = (int)$_GET['id'];
$row = $conn->query("SELECT * FROM work_orders WHERE id = $id")->fetch_assoc();
if (!$row) die("Заказ не найден");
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
    $conn->query("UPDATE work_orders SET client_id=$client, service_id=$service, employee_id=$emp, order_date='$date', status='$status', total_cost='$cost' WHERE id=$id");
    header("Location: work_orders.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать заказ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Редактировать заказ</h2>
        <p><a href="work_orders.php">← Назад</a></p>
        <form method="post">
            <label>Клиент:</label>
            <select name="client_id">
                <option value="0">—</option>
                <?php while($r = $clients->fetch_assoc()) echo "<option value='".$r['id']."' ".($r['id']==$row['client_id']?'selected':'').">".$r['full_name']."</option>"; ?>
            </select>
            <label>Услуга:</label>
            <select name="service_id">
                <option value="0">—</option>
                <?php mysqli_data_seek($services, 0); while($r = $services->fetch_assoc()) echo "<option value='".$r['id']."' ".($r['id']==$row['service_id']?'selected':'').">".$r['title']."</option>"; ?>
            </select>
            <label>Сотрудник:</label>
            <select name="employee_id">
                <option value="0">—</option>
                <?php mysqli_data_seek($employees, 0); while($r = $employees->fetch_assoc()) echo "<option value='".$r['id']."' ".($r['id']==$row['employee_id']?'selected':'').">".$r['full_name']."</option>"; ?>
            </select>
            <label>Дата заказа:</label>
            <input type="date" name="order_date" value="<?=$row['order_date']?>" required>
            <label>Статус:</label>
            <select name="status">
                <option <?=$row['status']=='Новый'?'selected':''?>>Новый</option>
                <option <?=$row['status']=='В работе'?'selected':''?>>В работе</option>
                <option <?=$row['status']=='Выполнен'?'selected':''?>>Выполнен</option>
                <option <?=$row['status']=='Отменен'?'selected':''?>>Отменен</option>
            </select>
            <label>Стоимость:</label>
            <input type="text" name="total_cost" value="<?=$row['total_cost']?>">
            <button type="submit">Сохранить изменения</button>
        </form>
    </div>
</body>
</html>