<?php
// db.php — подключение к базе данных через PDO
// Этот файл подключается в начале КАЖДОЙ страницы: require_once 'db.php';

// --- Параметры подключения ---
$host = 'localhost';        // где живёт MySQL
$db   = 'hotel_intranet';   // имя нашей базы
$user = 'root';             // пользователь MySQL (на локалке обычно root)
$pass = '';                 // пароль (на локалке часто пустой)
$charset = 'utf8mb4';       // кодировка, чтобы русский текст не превращался в «????»

// DSN (Data Source Name) — «адрес» базы в формате PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Настройки PDO — ВАЖНО понимать каждую:
$options = [
    // Ошибки базы бросают исключения — мы их ловим, а не получаем «белый экран»
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // fetch() по умолчанию возвращает ассоциативный массив: $row['title'], а не $row[2]
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // НАСТОЯЩИЕ prepared statements — защита от SQL-инъекций (п. 2.1 ТЗ)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Пользователю — вежливое сообщение, детали ошибки ему НЕ показываем
    // (в сообщении об ошибке может быть пароль от базы!)
    die('Ошибка подключения к базе данных. Попробуйте позже.');
}