<?php
require_once 'config.php';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (!validateLogin($login)) {
        $errors[] = 'Логин должен содержать только латиницу и цифры, минимум 6 символов';
    }
    if (!validatePassword($password)) {
        $errors[] = 'Пароль должен быть минимум 8 символов';
    }
    if (!validateFullName($full_name)) {
        $errors[] = 'ФИО должно содержать только кириллицу и пробелы';
    }
    if (!validatePhone($phone)) {
        $errors[] = 'Телефон должен быть в формате 8(XXX)XXX-XX-XX';
    }
    if (!validateEmail($email)) {
        $errors[] = 'Некорректный email';
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $errors[] = 'Логин уже занят';
        }
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$login, $hashed_password, $full_name, $phone, $email])) {
            $success = 'Регистрация успешна! Теперь вы можете войти.';
        } else {
            $errors[] = 'Ошибка при регистрации';
        }
    }
}
$pageTitle = 'Регистрация';
require_once 'header.php';
?>
<div class="container">
    <h1>Регистрация</h1>
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $err): ?>
                <p><?= htmlspecialchars($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>
    <form method="post" class="form">
        <div class="form-group">
            <label for="login">Логин (латиница и цифры, не менее 6 символов)</label>
            <input type="text" id="login" name="login" value="<?= isset($login) ? htmlspecialchars($login) : '' ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль (минимум 8 символов)</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="full_name">ФИО (кириллица и пробелы)</label>
            <input type="text" id="full_name" name="full_name" value="<?= isset($full_name) ? htmlspecialchars($full_name) : '' ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Телефон (формат: 8(XXX)XXX-XX-XX)</label>
            <input type="tel" id="phone" name="phone" placeholder="8(999)999-99-99" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
        </div>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>
<?php require_once 'footer.php'; ?>