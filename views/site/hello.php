<h2>Проходная</h2>
<h3><?= $message ?? ''; ?></h3>

<?php if (app()->auth::check()): ?>
    <!-- Этот блок видят только авторизованные -->
    <h2>Привет, <?= app()->auth::user()->surname ?> <?= app()->auth::user()->name ?></h2>
    <p>Ваша роль: <?= app()->auth::user()->role ?></p>
    <?php if (in_array(app()->auth::user()->role, ['администратор', 'служба безопасности'])): ?>
        <p><a href="<?= app()->route->getUrl('/cards') ?>">Пропуска</a></p>
        <p><a href="<?= app()->route->getUrl('/events') ?>">Мониторинг проходов</a></p>
    <?php endif; ?>
    <a href="/logout">Выйти из аккаунта</a>
<?php else: ?>
    <!-- Этот блок видят гости -->
    <h2>Привет, Гость</h2>
    <p>Пожалуйста, войдите в систему.</p>
<?php endif; ?>