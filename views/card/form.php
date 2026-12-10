
<h2><?= isset($card) ? 'Редактирование пропуска' : 'Добавление пропуска' ?></h2>
<h3><?= $message ?? ''; ?></h3>
<form method="post">
    <?php if (isset($card)): ?>
        <input type="hidden" name="id_card" value="<?= $card->id_card ?>">
    <?php endif; ?>
    <label>Владелец
        <select name="id_user">
            <?php foreach ($users as $user): ?>
                <option value="<?= $user->id_user ?>" <?= isset($card) && $card->id_user === $user->id_user ? 'selected' : '' ?>><?= $user->surname ?> <?= $user->name ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Тип <input type="text" name="type" value="<?= isset($card) ? $card->type : '' ?>"></label>
    <label>Статус
        <select name="status">
            <option value="активен" <?= isset($card) && $card->status === 'активен' ? 'selected' : '' ?>>активен</option>
            <option value="заблокирован" <?= isset($card) && $card->status === 'заблокирован' ? 'selected' : '' ?>>заблокирован</option>
        </select>
    </label>
    <button>Сохранить</button>
</form>
