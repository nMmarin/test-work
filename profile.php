<?php
session_start();

// Проверяем авторизацию
if (empty($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header('Location: login.php');
    exit;
}

$file = 'users/1.txt';
$content = file_exists($file) ? file_get_contents($file) : '(файл не найден)';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль</title>
</head>
<body>
    <h2>Привет, студент!</h2>
    <p>Содержимое файла users/1.txt:</p>
    <pre><?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?></pre>
    <a href="login.php">← Назад</a>
</body>
</html>
