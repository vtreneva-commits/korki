<?php
require_once 'config.php';
if (!isLoggedIn() || isAdmin()) {
    redirect('login.php');
}
$user_id = $_SESSION['user_id'];

// Обработка добавления отзыва
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text'], $_POST['app_id'])) {
    $app_id = (int)$_POST['app_id'];
    $review_text = trim($_POST['review_text']);
    $stmt = $pdo->prepare("SELECT id FROM applications WHERE id = ? AND user_id = ? AND status = 'completed' AND review_text IS NULL");
    $stmt->execute([$app_id, $user_id]);
    if ($stmt->fetch()) {
        $update = $pdo->prepare("UPDATE applications SET review_text = ?, review_created_at = NOW() WHERE id = ?");
        $update->execute([$review_text, $app_id]);
    }
    redirect('dashboard.php');
}

// Получение заявок пользователя
$stmt = $pdo->prepare("SELECT a.*, c.name as course_name FROM applications a JOIN courses c ON a.course_id = c.id WHERE a.user_id = ? ORDER BY a.created_at DESC");
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Мои заявки';
require_once 'header.php';
?>
<div class="container">
    <h1>Мои заявки на обучение</h1>
    <a href="create_application.php" class="btn">Новая заявка</a>
    <?php if (empty($applications)): ?>
        <p>У вас пока нет заявок.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Курс</th>
                    <th>Желаемая дата начала</th>
                    <th>Способ оплаты</th>
                    <th>Статус</th>
                    <th>Отзыв</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['course_name']) ?></td>
                    <td><?= date('d.m.Y', strtotime($app['desired_start_date'])) ?></td>
                    <td><?= $app['payment_method'] == 'cash' ? 'Наличными' : 'Перевод по номеру телефона' ?></td>
                    <td>
                        <?php
                        $statuses = ['new' => 'Новая', 'in_progress' => 'Идет обучение', 'completed' => 'Обучение завершено'];
                        echo $statuses[$app['status']];
                        ?>
                    </td>
                    <td>
                        <?php if ($app['status'] == 'completed' && empty($app['review_text'])): ?>
                            <form method="post" class="review-form">
                                <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                <textarea name="review_text" placeholder="Оставьте отзыв" required></textarea>
                                <button type="submit">Отправить</button>
                            </form>
                        <?php elseif (!empty($app['review_text'])): ?>
                            <div class="review"><?= nl2br(htmlspecialchars($app['review_text'])) ?></div>
                            <small><?= $app['review_created_at'] ?></small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require_once 'footer.php'; ?>