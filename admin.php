<?php
require_once 'config.php';
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $app_id = (int)$_POST['app_id'];
    $status = $_POST['status'];
    if (in_array($status, ['new','in_progress','completed'])) {
        $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $stmt->execute([$status, $app_id]);
        $_SESSION['message'] = 'Статус обновлён';
    }
    redirect('admin.php');
}

// Фильтр по статусу
$filter_status = $_GET['status'] ?? '';
$sql = "SELECT a.*, u.login, u.full_name, c.name as course_name FROM applications a 
        JOIN users u ON a.user_id = u.id 
        JOIN courses c ON a.course_id = c.id";
$params = [];
if ($filter_status) {
    $sql .= " WHERE a.status = ?";
    $params[] = $filter_status;
}
$sql .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$pageTitle = 'Панель администратора';
require_once 'header.php';
?>
<div class="container">
    <h1>Панель администратора</h1>
    <?php if ($message): ?>
        <div class="success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <div class="filters">
        <form method="get">
            <label for="status">Фильтр по статусу:</label>
            <select name="status" id="status">
                <option value="">Все</option>
                <option value="new" <?= $filter_status == 'new' ? 'selected' : '' ?>>Новая</option>
                <option value="in_progress" <?= $filter_status == 'in_progress' ? 'selected' : '' ?>>Идет обучение</option>
                <option value="completed" <?= $filter_status == 'completed' ? 'selected' : '' ?>>Обучение завершено</option>
            </select>
            <button type="submit">Применить</button>
        </form>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Курс</th>
                <th>Желаемая дата</th>
                <th>Способ оплаты</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($applications as $app): ?>
            <tr>
                <td><?= $app['id'] ?></td>
                <td><?= htmlspecialchars($app['full_name']) ?> (<?= htmlspecialchars($app['login']) ?>)</td>
                <td><?= htmlspecialchars($app['course_name']) ?></td>
                <td><?= date('d.m.Y', strtotime($app['desired_start_date'])) ?></td>
                <td><?= $app['payment_method'] == 'cash' ? 'Наличными' : 'Перевод' ?></td>
                <td>
                    <?php
                    $statuses = ['new' => 'Новая', 'in_progress' => 'Идет обучение', 'completed' => 'Обучение завершено'];
                    echo $statuses[$app['status']];
                    ?>
                </td>
                <td>
                    <form method="post" class="status-form">
                        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                        <select name="status">
                            <option value="new" <?= $app['status'] == 'new' ? 'selected' : '' ?>>Новая</option>
                            <option value="in_progress" <?= $app['status'] == 'in_progress' ? 'selected' : '' ?>>Идет обучение</option>
                            <option value="completed" <?= $app['status'] == 'completed' ? 'selected' : '' ?>>Обучение завершено</option>
                        </select>
                        <button type="submit">Обновить</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once 'footer.php'; ?>