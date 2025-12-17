<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit; }
include 'db_connect.php';

if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM employees WHERE id = $id");
    $_SESSION['message'] = ['type' => 'success', 'text' => 'Сотрудник успешно удален'];
    header("Location: employees.php");
    exit;
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where = $search ? "WHERE full_name LIKE '%$search%'" : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;
$total = $conn->query("SELECT COUNT(*) FROM employees $where")->fetch_row()[0];
$pages = ceil($total / $per_page);
$result = $conn->query("SELECT * FROM employees $where ORDER BY id DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Сотрудники - Управление персоналом</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-user-tie"></i> Сотрудники</h1>
            <div class="breadcrumb">
                <a href="dashboard.php"><i class="fas fa-home"></i> Главная</a> 
                <span class="separator">/</span>
                <span class="current">Сотрудники</span>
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
                    <h2><i class="fas fa-users-cog"></i> Сотрудники компании</h2>
                </div>
                <div class="card-actions">
                    <a href="add_employee.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Добавить сотрудника
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="search-container">
                    <form method="get" class="search-form">
                        <div class="search-group">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" value="<?=htmlspecialchars($search)?>" 
                                   placeholder="Поиск по ФИО сотрудника...">
                            <button type="submit" class="btn btn-search">Найти</button>
                            <?php if ($search): ?>
                                <a href="employees.php" class="btn btn-secondary">Сбросить</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-user"></i> ФИО</th>
                                <th><i class="fas fa-briefcase"></i> Должность</th>
                                <th><i class="fas fa-phone"></i> Телефон</th>
                                <th><i class="fas fa-cogs"></i> Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="badge badge-id"><?=$row['id']?></span></td>
                                    <td>
                                        <div class="employee-info">
                                            <div class="employee-avatar">
                                                <i class="fas fa-user-circle"></i>
                                            </div>
                                            <div class="employee-details">
                                                <strong><?=htmlspecialchars($row['full_name'])?></strong>
                                                <small class="employee-id">ID: <?=$row['id']?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="position-badge <?= strtolower(str_replace(' ', '-', $row['position'])) ?>">
                                            <i class="fas fa-briefcase"></i> <?=htmlspecialchars($row['position'])?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="tel:<?=htmlspecialchars($row['phone'])?>" class="phone-link">
                                            <i class="fas fa-phone"></i> <?=htmlspecialchars($row['phone'])?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_employee.php?id=<?=$row['id']?>" class="btn-action btn-edit" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="#" class="btn-action btn-profile" title="Профиль">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form method="post" class="inline-form" onsubmit="return confirm('Вы уверены, что хотите удалить этого сотрудника?');">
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
                                    <td colspan="5" class="text-center">
                                        <div class="empty-state">
                                            <i class="fas fa-user-slash fa-3x"></i>
                                            <h3>Сотрудники не найдены</h3>
                                            <p>Добавьте первого сотрудника или измените параметры поиска</p>
                                            <a href="add_employee.php" class="btn btn-primary">
                                                <i class="fas fa-user-plus"></i> Добавить сотрудника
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
                    <div class="position-summary">
                        <?php 
                        $positions = $conn->query("SELECT position, COUNT(*) as count FROM employees GROUP BY position");
                        while ($pos = $positions->fetch_assoc()): ?>
                            <span class="summary-item">
                                <?= htmlspecialchars($pos['position']) ?>: <strong><?= $pos['count'] ?></strong>
                            </span>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>