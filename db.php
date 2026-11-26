<?php
// db.php — подключение к базе данных через PDO
// --- Параметры подключения ---
$host = 'localhost';        
$db   = 'hotel_intranet';   // имя базы
$user = 'root';             // пользователь
$pass = '';                 // пароль 
$charset = 'utf8mb4';       // кодировка, чтобы русский текст не превращался в непонятный

// DSN адрес базы в формате PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    // обработка ошибок через исключения
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    // возвращает ассоциативный массив
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    // защита от SQL инъекций
    PDO::ATTR_EMULATE_PREPARES=>false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // сообщение об ошибке для пользователя
    die('Ошибка подключения к базе данных. Попробуйте позже.');
}