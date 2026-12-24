<?php
date_default_timezone_set('Europe/Moscow');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа № 2</title>
</head>
<body>
    <h1>Динамическая страница</h1>
    <p>Дата и время в Москве: <?= date('d.m.Y H:i:s') ?></p>

    <form action="handler.php" method="post">
        <p>
            <label>Имя<br>
                <input type="text" name="name" maxlength="100" required>
            </label>
        </p>
        <p>
            <label>E-mail<br>
                <input type="email" name="email" maxlength="100" required>
            </label>
        </p>
        <p>
            <label>Сообщение<br>
                <textarea name="message" rows="5" cols="30" required></textarea>
            </label>
        </p>
        <button type="submit">Отправить</button>
    </form>
</body>
</html>
