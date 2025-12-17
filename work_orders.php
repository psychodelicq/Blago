<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';

if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM work_orders WHERE id = $id");
    $_SESSION['message'] = ['type' => 'success', 'text' => 'Заказ успешно удален'];
    header("Location: work_orders.php");
    exit;
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where = $search ? "WHERE status LIKE '%$search%' OR order_date LIKE '%$search%'" : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;
$total = $conn->query("SELECT COUNT(*) FROM work_orders $where")->fetch_row()[0];
$pages = ceil($total / $per_page);
$result = $conn->query("
    SELECT wo.*, c.full_name as client_name, s.title as service_name, e.full_name as emp_name 
    FROM work_orders wo 
    LEFT JOIN clients c ON wo.client_id = c.id 
    LEFT JOIN services s ON wo.service_id = s.id 
    LEFT JOIN employees e ON wo.employee_id = e.id 
    $where 
    ORDER BY wo.id DESC 
    LIMIT $per_page OFFSET $offset
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Заказы - Управление заказами</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-clipboard-list"></i> Заказы</h1>
            <div class="breadcrumb">
                <a href="dashboard.php"><i class="fas fa-home"></i> Главная</a> 
                <span class="separator">/</span>
                <span class="current">Заказы</span>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="message message-<?= $_SESSION['message']['type'] ?>">
                <?= $_SESSION['message']['text'] ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <h2><i class="fas fa-file-invoice-dollar"></i> Управление заказами</h2>
                </div>
                <div class="card-actions">
                    <a href="add_work_order.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Создать заказ
                    </a>
                    <a href="reports.php?type=orders" class="btn btn-secondary">
                        <i class="fas fa-chart-bar"></i> Отчеты
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="search-container">
                    <form method="get" class="search-form">
                        <div class="search-group">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" value="<?=htmlspecialchars($search)?>" 
                                   placeholder="Поиск по статусу или дате...">
                            <button type="submit" class="btn btn-search">Найти</button>
                            <?php if ($search): ?>
                                <a href="work_orders.php" class="btn btn-secondary">Сбросить</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="orders-summary">
                    <?php 
                    $status_counts = $conn->query("
                        SELECT status, COUNT(*) as count 
                        FROM work_orders 
                        GROUP BY status
                    ");
                    while ($status = $status_counts->fetch_assoc()): ?>
                        <div class="summary-item status-<?= strtolower($status['status']) ?>">
                            <span class="summary-label"><?= $status['status'] ?></span>
                            <span class="summary-count"><?= $status['count'] ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-calendar"></i> Дата</th>
                                <th><i class="fas fa-user"></i> Клиент</th>
                                <th><i class="fas fa-bell"></i> Услуга</th>
                                <th><i class="fas fa-user-tie"></i> Исполнитель</th>
                                <th><i class="fas fa-tasks"></i> Статус</th>
                                <th><i class="fas fa-ruble-sign"></i> Сумма</th>
                                <th><i class="fas fa-cogs"></i> Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <span class="order-id">
                                            #<?=$row['id']?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="date-badge">
                                            <i class="far fa-calendar"></i> 
                                            <?=date('d.m.Y', strtotime($row['order_date']))?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="client-info">
                                            <i class="fas fa-user"></i>
                                            <span title="<?=htmlspecialchars($row['client_name'] ?? '—')?>">
                                                <?=mb_strlen($row['client_name'] ?? '—') > 15 ? 
                                                    mb_substr($row['client_name'] ?? '—', 0, 15).'...' : 
                                                    htmlspecialchars($row['client_name'] ?? '—')?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="service-info">
                                            <i class="fas fa-bell"></i>
                                            <span title="<?=htmlspecialchars($row['service_name'] ?? '—')?>">
                                                <?=mb_strlen($row['service_name'] ?? '—') > 20 ? 
                                                    mb_substr($row['service_name'] ?? '—', 0, 20).'...' : 
                                                    htmlspecialchars($row['service_name'] ?? '—')?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="employee-info">
                                            <i class="fas fa-user-tie"></i>
                                            <span><?=htmlspecialchars($row['emp_name'] ?? '—')?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower($row['status']) ?>">
                                            <i class="fas fa-circle"></i> <?=$row['status']?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="price-display">
                                            <i class="fas fa-ruble-sign"></i> 
                                            <?=number_format($row['total_cost'], 2)?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_work_order.php?id=<?=$row['id']?>" class="btn-action btn-edit" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="order_details.php?id=<?=$row['id']?>" class="btn-action btn-view" title="Просмотр">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="#" class="btn-action btn-print" title="Печать" onclick="window.print()">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <form method="post" class="inline-form" onsubmit="return confirm('Вы уверены, что хотите удалить этот заказ?');">
                                                <input type="hidden" name="id" value="<?=$row['id']?>">
                                                <button type="submit" name="delete" class="btn-action btn-delete" title="Удалить">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="empty-state">
                                            <i class="fas fa-clipboard fa-3x"></i>
                                            <h3>Заказы не найдены</h3>
                                            <p>Создайте первый заказ или измените параметры поиска</p>
                                            <a href="add_work_order.php" class="btn btn-primary">
                                                <i class="fas fa-plus"></i> Создать заказ
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?=$page-1?>&search=<?=urlencode($search)?>" class="page-link prev">
                            <i class="fas fa-chevron-left"></i> Назад
                        </a>
                    <?php endif; ?>
                    
                    <div class="page-numbers">
                        <?php 
                        $start = max(1, $page - 2);
                        $end = min($pages, $page + 2);
                        
                        if ($start > 1) echo '<span class="page-dots">...</span>';
                        
                        for ($i = $start; $i <= $end; $i++): ?>
                            <a href="?page=<?=$i?>&search=<?=urlencode($search)?>" 
                               class="page-link <?= $i == $page ? 'active' : '' ?>">
                                <?=$i?>
                            </a>
                        <?php endfor; ?>
                        
                        if ($end < $pages) echo '<span class="page-dots">...</span>';
                        ?>
                    </div>
                    
                    <?php if ($page < $pages): ?>
                        <a href="?page=<?=$page+1?>&search=<?=urlencode($search)?>" class="page-link next">
                            Вперед <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <div class="stats-footer">
                    <?php 
                    $total_revenue = $conn->query("SELECT SUM(total_cost) FROM work_orders WHERE status = 'Выполнен'")->fetch_row()[0];
                    $avg_order = $conn->query("SELECT AVG(total_cost) FROM work_orders")->fetch_row()[0];
                    ?>
                    <div class="financial-summary">
                        <span class="summary-item">
                            <i class="fas fa-money-bill-wave"></i>
                            Общая выручка: <strong><?=number_format($total_revenue, 2)?> руб.</strong>
                        </span>
                        <span class="summary-item">
                            <i class="fas fa-chart-line"></i>
                            Средний чек: <strong><?=number_format($avg_order, 2)?> руб.</strong>
                        </span>
                        <span class="summary-item">
                            <i class="fas fa-shopping-cart"></i>
                            Всего заказов: <strong><?=$total?></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Анимация изменения статуса
        document.querySelectorAll('.status-badge').forEach(badge => {
            badge.addEventListener('click', function() {
                const orderId = this.closest('tr').querySelector('.order-id').textContent.replace('#', '');
                const currentStatus = this.textContent.trim();
                const newStatus = prompt('Введите новый статус для заказа #' + orderId + ':', currentStatus);
                
                if (newStatus && newStatus !== currentStatus) {
                    fetch('update_order_status.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'id=' + orderId + '&status=' + encodeURIComponent(newStatus)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.textContent = newStatus;
                            this.className = 'status-badge status-' + newStatus.toLowerCase();
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>