
<h2>Пропуска</h2>
<form method="get" action="<?= app()->route->getUrl('/cards') ?>" class="search">
    <input type="text" name="search" value="<?= $search ?? '' ?>" placeholder="Поиск по фамилии">
    <button>Найти</button>
</form>
<?php if (app()->auth::user()->role === 'администратор'): ?>
    <a href="<?= app()->route->getUrl('/cards/create') ?>">Добавить пропуск</a>
<?php endif; ?>
<table border="1">
    <tr>
        <th>Фото</th>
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
            <td>
                <?php if ($card->photo): ?>
                    <img src="<?= app()->route->getUrl('/public/uploads/' . $card->photo) ?>" width="60" alt="Фото">
                <?php endif; ?>
            </td>
            <td><?= $card->user->surname ?> <?= $card->user->name ?></td>
            <td><?= $card->type ?></td>
            <td><?= $card->status ?></td>
            <td><a href="<?= app()->route->getUrl('/events/card') ?>?id_card=<?= $card->id_card ?>">События</a></td>
            <?php if (app()->auth::user()->role === 'администратор'): ?>
                <td>
                    <a href="<?= app()->route->getUrl('/cards/edit') ?>?id_card=<?= $card->id_card ?>">Редактировать</a>
                    <form method="post" action="<?= app()->route->getUrl('/cards/delete') ?>">
                        <input name="csrf_token" type="hidden" value="<?= app()->auth::generateCSRF() ?>"/>
                        <input type="hidden" name="id_card" value="<?= $card->id_card ?>">
                        <button>Удалить</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>
