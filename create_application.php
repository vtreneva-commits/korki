<?php
require_once 'config.php';

// Проверка авторизации
if (!isLoggedIn() || isAdmin()) {
    redirect('login.php');
}

// Дополнительная проверка: существует ли пользователь с таким ID в БД
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
if (!$stmt->fetch()) {
    // Пользователь не найден — очищаем сессию и отправляем на логин
    session_destroy();
    redirect('login.php');
}

$courses = $pdo->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = (int)$_POST['course_id'];
    $desired_start_date = $_POST['desired_start_date'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    if (!$course_id || !$desired_start_date || !in_array($payment_method, ['cash','transfer'])) {
        $error = 'Все поля обязательны';
    } else {
        // Преобразование даты из ДД.ММ.ГГГГ в ГГГГ-ММ-ДД
        $dateParts = explode('.', $desired_start_date);
        if (count($dateParts) === 3 && checkdate((int)$dateParts[1], (int)$dateParts[0], (int)$dateParts[2])) {
            $formatted_date = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
        } else {
            $error = 'Неверный формат даты. Используйте ДД.ММ.ГГГГ';
        }
        
        if (empty($error)) {
            $stmt = $pdo->prepare("INSERT INTO applications (user_id, course_id, desired_start_date, payment_method) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $course_id, $formatted_date, $payment_method])) {
                $success = 'Заявка успешно отправлена!';
            } else {
                $error = 'Ошибка при создании заявки';
            }
        }
    }
}

$pageTitle = 'Новая заявка';
include 'header.php';
?>
<div class="container">
    <h1>Новая заявка на обучение</h1>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>
    <form method="post" class="form">
        <div class="form-group">
            <label for="course_id">Курс</label>
            <select name="course_id" id="course_id" required>
                <option value="">Выберите курс</option>
                <?php foreach ($courses as $course): ?>
                <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="desired_start_date">Желаемая дата начала (ДД.ММ.ГГГГ)</label>
            <input type="text" id="desired_start_date" name="desired_start_date" placeholder="01.01.2026" required>
        </div>
        <div class="form-group">
            <label>Способ оплаты</label>
            <div>
                <input type="radio" id="cash" name="payment_method" value="cash" checked>
                <label for="cash">Наличными</label>
            </div>
            <div>
                <input type="radio" id="transfer" name="payment_method" value="transfer">
                <label for="transfer">Перевод по номеру телефона</label>
            </div>
        </div>
        <button type="submit">Отправить заявку</button>
    </form>
</div>
<?php require_once 'footer.php'; ?>