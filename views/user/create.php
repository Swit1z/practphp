
<h2>Добавление пользователя</h2>
<?php if (!empty($message)): ?>
    <pre><?= $message ?></pre>
<?php endif; ?>
<form method="post">
    <input name="csrf_token" type="hidden" value="<?= app()->auth::generateCSRF() ?>"/>
    <label>Фамилия <input type="text" name="surname"></label>
    <label>Имя <input type="text" name="name"></label>
    <label>Отчество <input type="text" name="middlename"></label>
    <label>Логин <input type="text" name="login"></label>
    <label>Пароль <input type="password" name="password"></label>
    <label>Роль
        <select name="role">
            <option value="администратор">администратор</option>
            <option value="служба безопасности">служба безопасности</option>
        </select>
    </label>
    <button>Добавить</button>
</form>
