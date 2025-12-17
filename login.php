<?php
session_start();
if (isset($_SESSION['auth']) && $_SESSION['auth'] === true) {
    header("Location: dashboard.php"); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    if ($user === 'admin' && $pass === 'karpov2025') {
        $_SESSION['auth'] = true;
        header("Location: dashboard.php"); exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Вход в систему</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>ООО «БЛАГОУСТРОЙСТВО» — Вход в систему</h2>
        <?php if ($error): ?>
            <p class="message-error"><?=$error?></p>
        <?php endif; ?>
        <form method="post">
            <label>Логин:</label>
            <input type="text" name="username" required>
            <label>Пароль:</label>
            <input type="password" name="password" required>
            <button type="submit">Войти</button>
        </form>
        <p><small>Подсказка: admin / karpov2025</small></p>
    </div>
</body>
</html>