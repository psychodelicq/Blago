<?php
session_start();
if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) { 
    header("Location: login.php"); 
    exit; 
}
include 'db_connect.php';

$stats = [
    'clients' => $conn->query("SELECT COUNT(*) FROM clients")->fetch_row()[0],
    'services' => $conn->query("SELECT COUNT(*) FROM services")->fetch_row()[0],
    'inventory' => $conn->query("SELECT COUNT(*) FROM inventory")->fetch_row()[0],
    'employees' => $conn->query("SELECT COUNT(*) FROM employees")->fetch_row()[0],
    'orders' => $conn->query("SELECT COUNT(*) FROM work_orders")->fetch_row()[0],
    'low_stock' => $conn->query("SELECT COUNT(*) FROM inventory WHERE current_quantity <= min_quantity")->fetch_row()[0]
];

// Последние заказы
$recent_orders = $conn->query("
    SELECT wo.*, c.full_name as client_name 
    FROM work_orders wo 
    LEFT JOIN clients c ON wo.client_id = c.id 
    ORDER BY order_date DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Главная панель - Система управления</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-header">
            <div class="user-greeting">
                <h1><i class="fas fa-user-circle"></i> Добро пожаловать, <span class="user-name">Карпов К.А.!</span></h1>
                <p class="welcome-text">Управляйте вашим бизнесом эффективно с помощью нашей системы</p>
            </div>
            <div class="user-status">
                <div class="status-indicator online">
                    <i class="fas fa-circle"></i> Онлайн
                </div>
                <div class="last-login">
                    <i class="far fa-clock"></i> Последний вход: <?= date('d.m.Y H:i') ?>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['clients'] ?></h3>
                    <p>Клиенты</p>
                </div>
                <a href="clients.php" class="stat-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['services'] ?></h3>
                    <p>Услуги</p>
                </div>
                <a href="services.php" class="stat-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['inventory'] ?></h3>
                    <p>Ресурсы</p>
                </div>
                <a href="inventory.php" class="stat-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['employees'] ?></h3>
                    <p>Сотрудники</p>
                </div>
                <a href="employees.php" class="stat-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="stat-card stat-info">
                <div class="stat-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['orders'] ?></h3>
                    <p>Заказы</p>
                </div>
                <a href="work_orders.php" class="stat-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="stat-card stat-alert">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['low_stock'] ?></h3>
                    <p>Низкий запас</p>
                </div>
                <a href="inventory.php" class="stat-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card recent-orders">
                <div class="card-header">
                    <h2><i class="fas fa-history"></i> Последние заказы</h2>
                    <a href="work_orders.php" class="btn btn-sm">Все заказы</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_orders)): ?>
                        <div class="order-list">
                            <?php foreach ($recent_orders as $order): ?>
                                <div class="order-item">
                                    <div class="order-info">
                                        <div class="order-id">Заказ #<?= $order['id'] ?></div>
                                        <div class="order-client"><?= htmlspecialchars($order['client_name']) ?></div>
                                    </div>
                                    <div class="order-status">
                                        <span class="status-badge status-<?= strtolower($order['status']) ?>">
                                            <?= $order['status'] ?>
                                        </span>
                                    </div>
                                    <div class="order-date">
                                        <i class="far fa-calendar"></i>
                                        <?= date('d.m.Y', strtotime($order['order_date'])) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state-sm">
                            <i class="fas fa-clipboard fa-2x"></i>
                            <p>Заказов пока нет</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card quick-actions">
                <div class="card-header">
                    <h2><i class="fas fa-bolt"></i> Быстрые действия</h2>
                </div>
                <div class="card-body">
                    <div class="actions-grid">
                        <a href="add_client.php" class="action-card">
                            <div class="action-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="action-text">
                                <h4>Добавить клиента</h4>
                                <p>Создать новую запись клиента</p>
                            </div>
                        </a>

                        <a href="add_work_order.php" class="action-card">
                            <div class="action-icon">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div class="action-text">
                                <h4>Создать заказ</h4>
                                <p>Оформить новый заказ на услугу</p>
                            </div>
                        </a>

                        <a href="add_inventory.php" class="action-card">
                            <div class="action-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="action-text">
                                <h4>Добавить ресурс</h4>
                                <p>Внести новый материал на склад</p>
                            </div>
                        </a>

                        <a href="reports.php" class="action-card">
                            <div class="action-icon">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <div class="action-text">
                                <h4>Отчеты</h4>
                                <p>Просмотр аналитики и отчетов</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="modules-section">
            <h2><i class="fas fa-th-large"></i> Модули системы</h2>
            <div class="modules-grid">
                <a href="clients.php" class="module-card">
                    <div class="module-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="module-content">
                        <h3>Клиенты</h3>
                        <p>Управление клиентской базой</p>
                        <span class="module-count"><?= $stats['clients'] ?> записей</span>
                    </div>
                </a>

                <a href="services.php" class="module-card">
                    <div class="module-icon">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <div class="module-content">
                        <h3>Услуги</h3>
                        <p>Каталог услуг и прайс-лист</p>
                        <span class="module-count"><?= $stats['services'] ?> услуг</span>
                    </div>
                </a>

                <a href="inventory.php" class="module-card">
                    <div class="module-icon">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <div class="module-content">
                        <h3>Ресурсы</h3>
                        <p>Управление складом и запасами</p>
                        <span class="module-count"><?= $stats['inventory'] ?> позиций</span>
                    </div>
                </a>

                <a href="employees.php" class="module-card">
                    <div class="module-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="module-content">
                        <h3>Сотрудники</h3>
                        <p>Управление персоналом</p>
                        <span class="module-count"><?= $stats['employees'] ?> сотрудников</span>
                    </div>
                </a>

                <a href="work_orders.php" class="module-card">
                    <div class="module-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="module-content">
                        <h3>Заказы</h3>
                        <p>Оформление и отслеживание заказов</p>
                        <span class="module-count"><?= $stats['orders'] ?> заказов</span>
                    </div>
                </a>

                <a href="logout.php" class="module-card module-logout">
                    <div class="module-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="module-content">
                        <h3>Выход</h3>
                        <p>Завершение работы с системой</p>
                    </div>
                </a>
            </div>
        </div>

        <footer class="dashboard-footer">
            <p>© <?= date('Y') ?> Система управления. Все права защищены.</p>
            <p class="system-info">
                <i class="fas fa-server"></i> Версия 2.0.1 | 
                <i class="fas fa-database"></i> <?= date('d.m.Y H:i') ?>
            </p>
        </footer>
    </div>
</body>
</html>