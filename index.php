<?php
// index.php лента новостей + карточки разделов
require_once 'db.php';
require_once 'includes/auth.php';

// добавление и удаление новостей только для админа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdmin();      //форму видит только адмиn
    checkCsrf();

    if (isset($_POST['add_news'])) {
        // Добавление новости
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        // Серверная валидация 
        if ($title !== '' && $content !== '') {
            $stmt = $pdo->prepare('INSERT INTO news (title, content, author_id) VALUES (?, ?, ?)');
            $stmt->execute([$title, $content, $_SESSION['user_id']]);
        }
    } elseif (isset($_POST['delete_news'])) {
        // Удаление id приходит числом int отсекает всё лишнее
        $stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
        $stmt->execute([(int) $_POST['news_id']]);
    }

    header('Location: index.php');  // PRG-паттерн после POST — редирект,
    exit;                           // чтобы F5 не отправлял форму повторно
}

//  Загрузка новостей с именем автора 
$news = $pdo->query(
    'SELECT n.id, n.title, n.content, n.created_at, u.full_name AS author
     FROM news n
     JOIN users u ON u.id = n.author_id
     ORDER BY n.created_at DESC'
)->fetchAll();

$pageTitle = 'Главная';
require_once 'includes/header.php';
?>

<h1 class="h3 mb-4">Добро пожаловать, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h1>

<section class="mb-5">
    <h2 class="h4 mb-3">Лента новостей</h2>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <!-- Форму добавления видит только админ -->
        <form method="post" action="index.php" class="card mb-4">
            <div class="card-body">
                <h3 class="h6 card-title">Опубликовать новость</h3>
                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                <div class="mb-2">
                    <input type="text" class="form-control" name="title"
                           placeholder="Заголовок" data-testid="news-title" required>
                </div>
                <div class="mb-2">
                    <textarea class="form-control" name="content" rows="2"
                              placeholder="Текст новости" data-testid="news-content" required></textarea>
                </div>
                <button type="submit" name="add_news" class="btn btn-primary btn-sm"
                        data-testid="news-submit">Опубликовать</button>
            </div>
        </form>
    <?php endif; ?>

    <?php foreach ($news as $item): ?>
        <article class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h3 class="h5 card-title"><?= htmlspecialchars($item['title']) ?></h3>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <form method="post" action="index.php"
                              onsubmit="return confirm('Удалить новость?')">
                            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                            <input type="hidden" name="news_id" value="<?= (int) $item['id'] ?>">
                            <button type="submit" name="delete_news"
                                    class="btn btn-outline-danger btn-sm">Удалить</button>
                        </form>
                    <?php endif; ?>
                </div>
                <!-- nl2br: переносы строк из текста превращаем в <br> -->
                <p class="card-text"><?= nl2br(htmlspecialchars($item['content'])) ?></p>
                <footer class="text-muted small">
                    <?= htmlspecialchars($item['author']) ?> ·
                    <?= date('d.m.Y H:i', strtotime($item['created_at'])) ?>
                </footer>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<section class="row g-3">
    <?php
    // Карточки разделов 
    $sections = [
        ['rooms.php',       'Номерной фонд',    'Статусы номеров: свободен, занят, уборка, ремонт'],
        ['bookings.php',    'Бронирования',     'Кто заезжает и выезжает, оформление брони'],
        ['cleaning.php',    'Уборка',           'Задания для службы номерного фонда'],
        ['maintenance.php', 'Заявки на ремонт', 'Поломки и работа техслужбы'],
        ['documents.php',   'Документы',        'Внутренние приказы и инструкции'],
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