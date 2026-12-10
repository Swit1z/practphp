
<h2>Пропуска</h2>
<?php if (app()->auth::user()->role === 'администратор'): ?>
    <a href="<?= app()->route->getUrl('/cards/create') ?>">Добавить пропуск</a>
<?php endif; ?>
<table border="1">
    <tr>
        <th>Владелец</th>
        <th>Тип</th>
        <th>Статус</th>
        <th>Проходы</th>
        <?php if (app()->auth::user()->role === 'администратор'): ?>
            <th>Действия</th>
        <?php endif; ?>
    </tr>
    <?php foreach ($cards as $card): ?>
        <tr>
            <td><?= $card->user->surname ?> <?= $card->user->name ?></td>
            <td><?= $card->type ?></td>
            <td><?= $card->status ?></td>
            <td><a href="<?= app()->route->getUrl('/events/card') ?>?id_card=<?= $card->id_card ?>">События</a></td>
            <?php if (app()->auth::user()->role === 'администратор'): ?>
                <td>
                    <a href="<?= app()->route->getUrl('/cards/edit') ?>?id_card=<?= $card->id_card ?>">Редактировать</a>
                    <a href="<?= app()->route->getUrl('/cards/delete') ?>?id_card=<?= $card->id_card ?>">Удалить</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>
