<?php
// logout.php — выход из системы
session_start();
session_unset();      // очищаем все переменные сессии
session_destroy();    // уничтожаем саму сессию
header('Location: login.php');
exit;