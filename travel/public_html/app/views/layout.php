<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Дневник путешествий' ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="/">Главная</a>
            <a href="/trips">Лента</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/trips/create">Добавить запись</a>
                <a href="/profile">Профиль</a>
                <a href="/logout">Выход</a>
            <?php else: ?>
                <a href="/login">Вход</a>
                <a href="/register">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
    <footer>
        <p>&copy; <?= date('Y') ?> Дневник путешествий</p>
    </footer>
    <link rel="stylesheet" href="/public/css/style.css">
    <script src="/public/js/main.js"></script>
</body>
</html>