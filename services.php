<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';

if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM services WHERE id = $id");
    $_SESSION['message'] = ['type' => 'success', 'text' => 'Услуга успешно удалена'];
    header("Location: services.php");
    exit;
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where = $search ? "WHERE title LIKE '%$search%'" : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;
$total = $conn->query("SELECT COUNT(*) FROM services $where")->fetch_row()[0];
$pages = ceil($total / $per_page);
$result = $conn->query("SELECT * FROM services $where ORDER BY id DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Услуги - Каталог услуг</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-concierge-bell"></i> Услуги</h1>
            <div class="breadcrumb">
                <a href="dashboard.php"><i class="fas fa-home"></i> Главная</a> 
                <span class="separator">/</span>
                <span class="current">Услуги</span>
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
                    <h2><i class="fas fa-list"></i> Каталог услуг</h2>
                </div>
                <div class="card-actions">
                    <a href="add_service.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Добавить услугу
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="search-container">
                    <form method="get" class="search-form">
                        <div class="search-group">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" value="<?=htmlspecialchars($search)?>" 
                                   placeholder="Поиск по названию услуги...">
                            <button type="submit" class="btn btn-search">Найти</button>
                            <?php if ($search): ?>
                                <a href="services.php" class="btn btn-secondary">Сбросить</a>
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
                                <th><i class="fas fa-align-left"></i> Описание</th>
                                <th><i class="fas fa-ruble-sign"></i> Цена</th>
                                <th><i class="fas fa-folder"></i> Категория</th>
                                <th><i class="fas fa-cogs"></i> Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="badge badge-id"><?=$row['id']?></span></td>
                                    <td>
                                        <div class="service-name">
                                            <i class="fas fa-bell"></i>
                                            <strong><?=htmlspecialchars($row['title'])?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="description-truncate" title="<?=htmlspecialchars($row['description'])?>">
                                            <?=mb_strlen($row['description']) > 50 ? mb_substr($row['description'], 0, 50).'...' : htmlspecialchars($row['description'])?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price-badge">
                                            <i class="fas fa-ruble-sign"></i> <?=number_format($row['unit_price'], 2)?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="category-badge"><?=htmlspecialchars($row['category'])?></span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_service.php?id=<?=$row['id']?>" class="btn-action btn-edit" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="post" class="inline-form" onsubmit="return confirm('Вы уверены, что хотите удалить эту услугу?');">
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
                                    <td colspan="6" class="text-center">
                                        <div class="empty-state">
                                            <i class="fas fa-bell-slash fa-3x"></i>
                                            <h3>Услуги не найдены</h3>
                                            <p>Добавьте первую услугу или измените параметры поиска</p>
                                            <a href="add_service.php" class="btn btn-primary">
                                                <i class="fas fa-plus"></i> Добавить услугу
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
                    <p><i class="fas fa-chart-pie"></i> Всего услуг: <?=$total?> | Средняя цена: 
                        <?php 
                        $avg_price = $conn->query("SELECT AVG(unit_price) FROM services")->fetch_row()[0];
                        echo number_format($avg_price, 2);
                        ?> руб.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Показать полное описание при клике
        document.querySelectorAll('.description-truncate').forEach(item => {
            item.addEventListener('click', function() {
                const fullText = this.getAttribute('title');
                if (fullText && fullText.length > 50) {
                    const currentText = this.textContent;
                    if (currentText.endsWith('...')) {
                        this.textContent = fullText;
                    } else {
                        this.textContent = fullText.substring(0, 50) + '...';
                    }
                }
            });
        });
    </script>
</body>
</html>