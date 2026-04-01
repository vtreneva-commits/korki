<?php
require_once 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] === 'admin') {
            redirect('admin.php');
        } else {
            redirect('dashboard.php');
        }
    } else {
        $error = 'Неверный логин или пароль';
    }
}
$pageTitle = 'Авторизация';
require_once 'header.php';
?>
<div class="container">
    <h1 style="text-align: center;">Вход на портал</h1>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" class="form" style="width: 40%; margin: 0 auto;">
        <div class="form-group">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        <center>
           <button type="submit">Войти</button> 
        </center>
        <br>
        <p style="text-align: center;">Еще не зарегистрированы? <a href="register.php">Регистрация</a></p>
    </form>
    
    
    <!-- Слайдер -->
    <div class="slider">
        <div class="slides">
            <img src="images/image06.jpg" alt="Слайд 1">
            <img src="images/image08.webp" alt="Слайд 2">
            <img src="images/image12.webp" alt="Слайд 3">
            <img src="images/image07.jpg" alt="Слайд 4">
        </div>
        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>
    </div>
</div>
<script src="script.js"></script>
<?php require_once 'footer.php'; ?>