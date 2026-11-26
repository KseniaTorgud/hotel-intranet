<?php
// index.php главная лента новостей карточки разделов
require_once 'db.php';
require_once 'includes/auth.php';

// Обработка форм добавление и удаление новостей может делать только админ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdmin();   // проверка роли на сервере: форму можно подделать, сессию — нет
    checkCsrf();      // проверка CSRF-токена

    if (isset($_POST['add_news'])) {
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        if ($title !== '' && $content !== '') {
            $stmt = $pdo->prepare('INSERT INTO news (title, content, author_id) VALUES (?, ?, ?)');
            $stmt->execute([$title, $content, $_SESSION['user_id']]);
        }
    } elseif (isset($_POST['delete_news'])) {
        $stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
        $stmt->execute([(int) $_POST['news_id']]);
    }

    header('Location: index.php');  // после POST редирект, для избежания дубликации
    exit;
}

// Лента новостей с именем автора
$news = $pdo->query(
    'SELECT n.id, n.title, n.content, n.created_at, u.full_name AS author
     FROM news n
     JOIN users u ON u.id = n.author_id
     ORDER BY n.created_at DESC'
)->fetchAll();

// работа с месяцаме чтобы аозвращалось импенно название месяца
$months = [1=>'Января','Февраля','Марта','Апреля','Мая','Июня',
           'Июля','Августа','Сентября','Октября','Ноября','Декабря'];

$pageTitle = 'Главная';
require_once 'includes/header.php';
?>

<div class="hero">
    <small>Главная</small>
    <h1>Лента новостей</h1>
</div>

<?php if ($_SESSION['role'] === 'admin'): ?>
    <!--  публикация новости видна только админу -->
    <form method="post" action="index.php" class="pill">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="cell">
            <input type="text" name="title" placeholder="Заголовок новости…"
                   data-testid="news-title" required>
        </div>
        <div class="cell">
            <input type="text" name="content" placeholder="Текст новости…"
                   data-testid="news-content" required>
        </div>
        <button type="submit" name="add_news" class="btn" data-testid="news-submit">Опубликовать</button>
    </form>
<?php endif; ?>

<?php foreach ($news as $item): ?>
    <article class="item">
        <!-- Зелёный блок с датой -->
        <div class="item-side-block">
            <div class="big"><?= date('d', strtotime($item['created_at'])) ?></div>
            <div class="lbl"><?= $months[(int) date('n', strtotime($item['created_at']))] ?></div>
        </div>
        <div class="item-mid">
            <h3><?= htmlspecialchars($item['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($item['content'])) ?></p>
            <div class="meta">Опубликовано в <?= date('H:i', strtotime($item['created_at'])) ?></div>
        </div>
        <div class="item-right">
            <div class="min">Автор</div>
            <div><?= htmlspecialchars($item['author']) ?></div>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <form method="post" action="index.php" onsubmit="return confirm('Удалить новость?')">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="news_id" value="<?= (int) $item['id'] ?>">
                    <button type="submit" name="delete_news" class="btn btn-danger btn-sm">Удалить</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>

<div class="hero" style="margin-top:44px">
    <small>Портал</small>
    <h1 style="font-size:30px">Разделы</h1>
</div>

<div class="grid">
    <?php
    $sections = [
        ['rooms.php',       'Номерной фонд',    'Статусы номеров: свободен, занят, уборка, ремонт'],
        ['bookings.php',    'Бронирования',     'Кто заезжает и выезжает, оформление брони'],
        ['cleaning.php',    'Уборка',           'Задания для службы номерного фонда'],
        ['maintenance.php', 'Заявки на ремонт', 'Поломки и работа техслужбы'],
        ['documents.php',   'Документы',        'Внутренние приказы и инструкции'],
        ['profile.php',     'Профиль',          'Ваши данные и отдел'],
    ];
    foreach ($sections as [$href, $title, $text]):
    ?>
        <div class="tile">
            <h4><?= $title ?></h4>
            <p><?= $text ?></p>
            <a href="<?= $href ?>">Открыть →</a>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>