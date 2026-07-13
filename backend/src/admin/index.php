<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Административная панель</title>
    <link rel="stylesheet" href="/public/css/admin.css">
</head>

<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <!-- <h1><?= APP_NAME ?></h1> -->
            <h2>Административная панель</h2>

            <!-- <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?> -->

            <!-- <?php if ($usersCount == 0): ?>
                <div class="alert alert-info">
                    <h3>Первоначальная настройка</h3>
                    <p>Пользователей пока нет. Создайте администратора.</p>
                    <a href="/admin/setup.php" class="btn btn-primary">Создать администратора</a>
                </div>
            <?php endif; ?> -->

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="Введите ваш email">
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required placeholder="Введите пароль">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Войти</button>
            </form>

            <!-- <div class="login-footer">
                <p>Версия <?= APP_VERSION ?></p>
            </div> -->
        </div>
    </div>
</body>
<script type="module" src="/public/js/request.js" ></script>

</html>