<?php
// includes/auth.php — защита страниц
// Подключаем на каждой ЗАКРЫТОЙ странице после db.php

session_start();

// Если в сессии нет пользователя — отправляем на страницу входа
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Функция-привратник для страниц «только для админа»
function requireAdmin(): void {
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);            // «Доступ запрещён»
        die('Доступ запрещён: нужны права администратора.');
    }
}