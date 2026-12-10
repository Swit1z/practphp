<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Проходная</title>
    <link rel="stylesheet" href="<?= app()->route->getUrl('/public/css/style.css') ?>">
</head>
<body>
<header>
    <nav>
        <a href="<?= app()->route->getUrl('/hello') ?>">Главная</a>
        <?php
        if (!app()->auth::check()):
            ?>
            <a href="<?= app()->route->getUrl('/login') ?>">Вход</a>
            <a href="<?= app()->route->getUrl('/signup') ?>">Регистрация</a>
        <?php
        else:
            ?>
            <?php if (in_array(app()->auth::user()->role, ['администратор', 'служба безопасности'])): ?>
                <a href="<?= app()->route->getUrl('/cards') ?>">Пропуска</a>
                <a href="<?= app()->route->getUrl('/events') ?>">Проходы</a>
            <?php endif; ?>
            <?php if (app()->auth::user()->role === 'администратор'): ?>
                <a href="<?= app()->route->getUrl('/users/create') ?>">Добавить пользователя</a>
            <?php endif; ?>
            <a href="<?= app()->route->getUrl('/logout') ?>">Выход (<?= app()->auth::user()->name ?>)</a>
        <?php
        endif;
        ?>
    </nav>
</header>
<main>
    <?= $content ?? '' ?>
</main>

</body>
</html>