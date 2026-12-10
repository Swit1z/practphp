
<h2>Журнал проходов</h2>
<table border="1">
    <tr>
        <th>Дата и время</th>
        <th>Владелец пропуска</th>
        <th>Турникет</th>
        <th>Направление</th>
        <th>Допуск</th>
    </tr>
    <?php foreach ($events as $event): ?>
        <tr>
            <td><?= $event->date_time ?></td>
            <td><?= $event->card->user->surname ?> <?= $event->card->user->name ?></td>
            <td><?= $event->turnstile->name ?></td>
            <td><?= $event->direction ?></td>
            <td><?= $event->admission ?></td>
        </tr>
    <?php endforeach; ?>
</table>
