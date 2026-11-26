<?php
// includes/header.php шапка
$currentPage = basename($_SERVER['PHP_SELF']); // для подсветки активного пункта меню
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Интранет «Аврора»') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="promo">Внутренний портал сотрудников · Гостиница «Аврора»</div>

<header>
    <div class="hrow container">
        <!-- Кнопка-бургер видна только на мобильных -->
        <button class="burger" id="burger" aria-label="Меню">☰</button>
        <a class="logo" href="index.php">Аврора</a>
        <div class="hicons">
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <span class="badge-admin">admin</span>
            <?php endif; ?>
            <span><?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <a class="logout" href="logout.php" title="Выйти">⏻</a>
        </div>
    </div>

    <!-- Волнистые линии под шапкой -->
    <svg class="waves" viewBox="0 0 1440 60" preserveAspectRatio="none">
        <path d="M0,40 C240,10 480,60 720,35 C960,10 1200,55 1440,30"
              fill="none" stroke="#12362c" stroke-width="1.2" opacity=".55"/>
        <path d="M0,50 C260,18 500,66 740,42 C980,18 1220,60 1440,38"
              fill="none" stroke="#12362c" stroke-width="1" opacity=".35"/>
    </svg>

    <nav class="mainnav" id="mainnav">
        <ul class="container">
            <?php
            // Меню массив
            $menu = [
                'index.php'       => 'Главная',
                'rooms.php'       => 'Номера',
                'bookings.php'    => 'Бронирования',
                'cleaning.php'    => 'Уборка',
                'maintenance.php' => 'Ремонт',
                'documents.php'   => 'Документы',
                'profile.php'     => 'Профиль',
            ];
            foreach ($menu as $file => $title):
                $active = ($currentPage === $file) ? 'active' : '';
            ?>
                <li><a class="<?= $active ?>" href="<?= $file ?>"><?= $title ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

<main class="page container">