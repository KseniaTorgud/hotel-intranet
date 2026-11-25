<?php
// index.php главная страница портала 
require_once 'db.php';
require_once 'includes/auth.php';   // закрытая страница если пользователь не заходил и не логинился его перенаправляет на login

$pageTitle = 'Главная';
require_once 'includes/header.php';
?>

<h1 class="h3 mb-4">Добро пожаловать, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h1>

<section class="row g-3">
    <?php
    // быстрый переход по порталу
    $sections = [
        ['rooms.php',       'Номерной фонд',     'Статусы номеров: свободен, занят, уборка, ремонт'],
        ['bookings.php',    'Бронирования',      'Кто заезжает и выезжает, оформление брони'],
        ['cleaning.php',    'Уборка',            'Задания для службы номерного фонда'],
        ['maintenance.php', 'Заявки на ремонт',  'Поломки и работа техслужбы'],
        ['documents.php',   'Документы',         'Внутренние приказы и инструкции'],
    ];
    foreach ($sections as [$href, $title, $text]):
    ?>
        <div class="col-md-6 col-lg-4">
            <article class="card section-card h-100">
                <div class="card-body">
                    <h2 class="h5 card-title"><?= $title ?></h2>
                    <p class="card-text text-muted"><?= $text ?></p>
                    <a href="<?= $href ?>" class="btn btn-outline-primary btn-sm">Открыть</a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</section>

<?php require_once 'includes/footer.php'; ?>