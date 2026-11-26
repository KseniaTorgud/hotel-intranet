<?php
// documents.php справочник внутренних документов 
require_once 'db.php';
require_once 'includes/auth.php';

$errors = [];

// Обработка форм 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    if (isset($_POST['add_doc'])) {
        requireAdmin();   // добавлять и удалять документы может только админ

        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $filename    = null;   // если файл не прикрепили в базе будет NULL

        if ($title === '') {
            $errors[] = 'Введите название документа';
        }

        //  Загрузка файла 
        if (!empty($_FILES['docfile']['name'])) {
            // Белый список расширений чтобы избежать появления вредоносногго скрипта
            $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'];
            $ext = strtolower(pathinfo($_FILES['docfile']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                $errors[] = 'Разрешены только файлы: ' . implode(', ', $allowed);
            } else {
                // Имя файла генерируем сами так же для безопасности
                $filename = uniqid('doc_') . '.' . $ext;
                move_uploaded_file($_FILES['docfile']['tmp_name'], 'uploads/' . $filename);
            }
        }

        if (count($errors) === 0) {
            $stmt = $pdo->prepare(
                'INSERT INTO documents (title, description, filename, uploaded_by) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$title, $description ?: null, $filename, $_SESSION['user_id']]);
            header('Location: documents.php'); 
            exit;
        }

    } elseif (isset($_POST['delete_doc'])) {
        requireAdmin();
        // удаляем файл с диска и запись в данных
        $stmt = $pdo->prepare('SELECT filename FROM documents WHERE id = ?');
        $stmt->execute([(int) $_POST['doc_id']]);
        $doc = $stmt->fetch();
        if ($doc && $doc['filename'] && file_exists('uploads/' . $doc['filename'])) {
            unlink('uploads/' . $doc['filename']);   // удаляем файл с диска
        }
        $pdo->prepare('DELETE FROM documents WHERE id = ?')->execute([(int) $_POST['doc_id']]);
        header('Location: documents.php');
        exit;
    }
}

// Список документов
$docs = $pdo->query(
    'SELECT d.id, d.title, d.description, d.filename, d.created_at, u.full_name AS author
     FROM documents d
     JOIN users u ON u.id = d.uploaded_by
     ORDER BY d.created_at DESC'
)->fetchAll();

$pageTitle = 'Документы';
require_once 'includes/header.php';
?>

<div class="hero">
    <small>Справочник</small>
    <h1>Документы</h1>
</div>

<?php foreach ($errors as $error): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<?php if ($_SESSION['role'] === 'admin'): ?>
    <!-- enctype="multipart/form-data" атрибут для загрузки файла, без него файл не уйдет и не рпикрепится к бд -->
    <form method="post" action="documents.php" class="pill" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="cell">
            <input type="text" name="title" placeholder="Название документа…"
                   data-testid="doc-title" required>
        </div>
        <div class="cell">
            <input type="text" name="description" placeholder="Короткое описание…">
        </div>
        <div class="cell">
            <input type="file" name="docfile" data-testid="doc-file">
        </div>
        <button type="submit" name="add_doc" class="btn" data-testid="doc-submit">Добавить</button>
    </form>
<?php endif; ?>

<?php if (count($docs) === 0): ?>
    <div class="panel">Документов пока нет.</div>
<?php endif; ?>

<?php foreach ($docs as $doc): ?>
    <article class="item">
        <div class="item-side-block">
            <div class="big">📄</div>
            <div class="lbl">Документ</div>
        </div>
        <div class="item-mid">
            <h3><?= htmlspecialchars($doc['title']) ?></h3>
            <?php if ($doc['description']): ?>
                <p><?= nl2br(htmlspecialchars($doc['description'])) ?></p>
            <?php endif; ?>
            <div class="meta">
                Загрузил: <?= htmlspecialchars($doc['author']) ?> ·
                <?= date('d.m.Y', strtotime($doc['created_at'])) ?>
            </div>
        </div>
        <div class="item-right">
            <?php if ($doc['filename']): ?>
                <div class="min">Файл прикреплён</div>
                <a class="btn btn-sm" href="uploads/<?= htmlspecialchars($doc['filename']) ?>"
                   target="_blank">Скачать</a>
            <?php else: ?>
                <div class="min">Без файла — только описание</div>
            <?php endif; ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <form method="post" action="documents.php"
                      onsubmit="return confirm('Удалить документ?')">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="doc_id" value="<?= (int) $doc['id'] ?>">
                    <button type="submit" name="delete_doc" class="btn btn-danger btn-sm">Удалить</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>