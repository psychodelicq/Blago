<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';

if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM inventory WHERE id = $id");
    $_SESSION['message'] = ['type' => 'success', 'text' => 'Ресурс успешно удален'];
    header("Location: inventory.php");
    exit;
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where = $search ? "WHERE item_name LIKE '%$search%'" : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;
$total = $conn->query("SELECT COUNT(*) FROM inventory $where")->fetch_row()[0];
$pages = ceil($total / $per_page);
$result = $conn->query("SELECT * FROM inventory $where ORDER BY id DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ресурсы - Управление складом</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-boxes"></i> Ресурсы</h1>
            <div class="breadcrumb">
                <a href="dashboard.php"><i class="fas fa-home"></i> Главная</a> 
                <span class="separator">/</span>
                <span class="current">Ресурсы</span>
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
                    <h2><i class="fas fa-warehouse"></i> Управление ресурсами</h2>
                </div>
                <div class="card-actions">
                    <a href="add_inventory.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Добавить ресурс
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="search-container">
                    <form method="get" class="search-form">
                        <div class="search-group">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" value="<?=htmlspecialchars($search)?>" 
                                   placeholder="Поиск по названию ресурса...">
                            <button type="submit" class="btn btn-search">Найти</button>
                            <?php if ($search): ?>
                                <a href="inventory.php" class="btn btn-secondary">Сбросить</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-tag"></i> Название</th>
                                <th><i class="fas fa-ruler"></i> Ед.изм.</th>
                                <th><i class="fas fa-box"></i> Кол-во</th>
                                <th><i class="fas fa-exclamation-triangle"></i> Мин.кол-во</th>
                                <th><i class="fas fa-list-alt"></i> Тип</th>
                                <th><i class="fas fa-cogs"></i> Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): 
                                    $lowStock = $row['current_quantity'] <= $row['min_quantity'];
                                    $stockClass = $lowStock ? 'low-stock' : 'normal-stock';
                                ?>
                                <tr class="<?= $stockClass ?>">
                                    <td><span class="badge badge-id"><?=$row['id']?></span></td>
                                    <td>
                                        <div class="resource-name">
                                            <i class="fas fa-box"></i>
                                            <strong><?=htmlspecialchars($row['item_name'])?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="unit-badge"><?=htmlspecialchars($row['unit'])?></span>
                                    </td>
                                    <td>
                                        <div class="quantity-display">
                                            <span class="quantity-value <?= $lowStock ? 'text-danger' : 'text-success' ?>">
                                                <?=$row['current_quantity']?>
                                            </span>
                                            <?php if ($lowStock): ?>
                                                <span class="stock-alert" title="Низкий запас!">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="min-quantity"><?=$row['min_quantity']?></span>
                                    </td>
                                    <td>
                                        <span class="type-badge type-<?= strtolower($row['item_type']) ?>">
                                            <?=$row['item_type']?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_inventory.php?id=<?=$row['id']?>" class="btn-action btn-edit" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="post" class="inline-form" onsubmit="return confirm('Вы уверены, что хотите удалить этот ресурс?');">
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
                                    <td colspan="7" class="text-center">
                                        <div class="empty-state">
                                            <i class="fas fa-box-open fa-3x"></i>
                                            <h3>Ресурсы не найдены</h3>
                                            <p>Добавьте первый ресурс или измените параметры поиска</p>
                                            <a href="add_inventory.php" class="btn btn-primary">
                                                <i class="fas fa-plus"></i> Добавить ресурс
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
                    <div class="stock-summary">
                        <span class="summary-item">
                            <i class="fas fa-box text-success"></i>
                            Норма: <strong><?= $conn->query("SELECT COUNT(*) FROM inventory WHERE current_quantity > min_quantity")->fetch_row()[0] ?></strong>
                        </span>
                        <span class="summary-item">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                            Низкий запас: <strong><?= $conn->query("SELECT COUNT(*) FROM inventory WHERE current_quantity <= min_quantity")->fetch_row()[0] ?></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Подсветка строк с низким запасом
        document.addEventListener('DOMContentLoaded', function() {
            const lowStockRows = document.querySelectorAll('.low-stock');
            lowStockRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.boxShadow = '0 0 0 2px rgba(247, 37, 133, 0.3)';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.boxShadow = '';
                });
            });
        });
    </script>
</body>
</html>