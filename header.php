<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Портал Корочки.есть - онлайн курсы дополнительного профессионального образования">
    <meta name="keywords" content="курсы, образование, профессиональное обучение, запись на курсы">
    <title><?php echo $pageTitle ?? 'Корочки.есть'; ?></title>
    <link rel="stylesheet" href="style.css">
    <!-- Микроразметка (JSON-LD) для организации -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Корочки.есть",
        "url": "http://yourdomain.com",
        "logo": "http://yourdomain.com/images/image05.jpg",
        "description": "Портал для записи на онлайн курсы дополнительного профессионального образования"
    }
    </script>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="index.php">
                    <img src="images/image05.jpg" alt="Корочки.есть">
                </a>
            </div>
            <nav class="main-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="admin.php">Панель администратора</a>
                    <?php else: ?>
                        <a href="dashboard.php">Мои заявки</a>
                        <a href="create_application.php">Новая заявка</a>
                    <?php endif; ?>
                    <a href="logout.php" class="logout-btn">Выйти</a>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main>