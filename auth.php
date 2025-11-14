<?php
session_start();

// Проверка CSRF токена
if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die('Ошибка: неверный CSRF токен.');
}

// Проверка логина и пароля
$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

if (!preg_match('/^[A-Za-z0-9]{3,20}$/', $login)) {
    die('Ошибка: логин должен содержать только латиницу и цифры (3–20 символов).');
}

// Проверяем учетные данные
if ($login === 'student' && $password === 'php2025') {
    $_SESSION['user_id'] = 1;

    // Создаём папку users, если нет
    if (!is_dir('users')) {
        mkdir('users', 0777, true);
    }

    // Записываем файл users/1.txt
    file_put_contents('users/1.txt', "logged_in=1\n");

    // Удалим токен 
    unset($_SESSION['csrf_token']);

    header('Location: profile.php');
    exit;
} else {
    echo 'Неверный логин или пароль.';
}
