<?php
// includes/auth.php — защита страниц

session_start();// начало сессии

// Если в сессии нет пользователя отправляем на страницу входа
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Функция только для админа
function requireAdmin(): void {
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);            // Доступ запрещён
        die('Доступ запрещён: нужны права администратора.');
    }
}
//         Защита от CSRF 
// у каждой формы есть секретный токен
// Чужой сайт не сможет отправить форму от имени вошедшего пользователя.

// ыдаёт токен для вставки в форму 
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32)); // случайная строка
    }
    return $_SESSION['csrf'];
}

// Проверяет токен из присланной формы
function checkCsrf(): void {
    // hash_equals сравненивает строки защищённо от тайминг-атак
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        die('Ошибка безопасности: недействительный токен формы. Обновите страницу.');
    }
}