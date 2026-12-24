<?php
header('Content-Type: text/html; charset=utf-8');

function getField($key)
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

$name = getField('name');
$email = getField('email');
$message = getField('message');

if ($name === '' || $email === '' || $message === '') {
    http_response_code(400);
    exit('Ошибка: все поля должны быть заполнены!');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Ошибка: укажите корректный e-mail.');
}

$name = htmlspecialchars($name);
$email = htmlspecialchars($email);
$message = htmlspecialchars($message);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обратная связь</title>
</head>
<body>
    <h1>Спасибо, <?= $name ?>!</h1>
    <p>Ваш e-mail: <?= $email ?></p>
    <p>Ваше сообщение: <?= $message ?></p>
    <a href="index.php">Назад к форме</a>
</body>
</html>
