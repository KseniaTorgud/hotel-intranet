<?php
// includes/header.php — шапка и меню

$currentPage = basename($_SERVER['PHP_SELF']); // имя текущего файла 
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Интранет «Аврора»') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Аврора · Hotel</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <?php
                    // Массив пунктов меню, можно добавлять пункты при необходимости
                    $menu = [
                        'index.php'       => 'Главная',
                        'rooms.php'       => 'Номера',
                        'bookings.php'    => 'Бронирования',
                        'cleaning.php'    => 'Уборка',
                        'maintenance.php' => 'Заявки на ремонт',
                        'documents.php'   => 'Документы',
                        'profile.php'     => 'Профиль',
                    ];
                    foreach ($menu as $file => $title):
                        $active = ($currentPage === $file) ? 'active' : '';  // подсветка текущего раздела
                    ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $active ?>" href="<?= $file ?>"><?= $title ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <span class="navbar-text text-white me-3">
                    <?= htmlspecialchars($_SESSION['full_name']) ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <span class="badge bg-warning text-dark">admin</span>
                    <?php endif; ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Выйти</a>
            </div>
        </div>
    </nav>
</header>
<main class="container py-4 flex-grow-1">