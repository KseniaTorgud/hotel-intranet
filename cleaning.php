<?php
// задания на уборку номеров 
require_once 'db.php';
require_once 'includes/auth.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    //Назначение задания может делать только админ
    if (isset($_POST['assign_task'])) {
        requireAdmin();

        $roomId= (int) ($_POST['room_id'] ?? 0);
        $assigneeId= (int) ($_POST['assignee_id'] ?? 0);
        $taskDate= $_POST['task_date'] ?? '';
        $note= trim($_POST['note'] ?? '');
        // Серверная валидация
        if ($roomId === 0)     $errors[] = 'Выберите номер';
        if ($assigneeId === 0) $errors[] = 'Выберите исполнителя';
        if (!strtotime($taskDate)) $errors[] = 'Укажите корректную дату';

        if (count($errors) === 0) {
            $stmt = $pdo->prepare('INSERT INTO cleaning_tasks (room_id, assignee_id, task_date, note, created_by) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$roomId, $assigneeId, $taskDate, $note ?: null, $_SESSION['user_id']]);
            header('Location: cleaning.php');
            exit;
        }

    //Отметка Выполнено
    } elseif (isset($_POST['done_task'])) {
        $taskId = (int) $_POST['task_id'];
        // проверяем чье это задание отметить выполненным может исполнитель или админ
        // разграничение прав по владению
        $stmt = $pdo->prepare('SELECT room_id, assignee_id, status FROM cleaning_tasks WHERE id = ?');
        $stmt->execute([$taskId]);
        $task = $stmt->fetch();

        $isAssignee = $task && $task['assignee_id'] === $_SESSION['user_id'];
        $isAdmin= $_SESSION['role'] === 'admin';

        if ($task && $task['status'] === 'new' && ($isAssignee || $isAdmin)) {
            // если задание выполняется то номер становится автоматически свобоным  и готовым к заселению
            $pdo->beginTransaction();
            try {
                $pdo->prepare("UPDATE cleaning_tasks SET status = 'done' WHERE id = ?")
                    ->execute([$taskId]);
                // номер возвращаем в продажу, только если он был на уборке
                $pdo->prepare("UPDATE rooms SET status = 'free' WHERE id = ? AND status = 'cleaning'")
                    ->execute([$task['room_id']]);
                $pdo->commit();
            } catch (PDOException $e) {
                $pdo->rollBack();
            }
        }
        header('Location: cleaning.php');
        exit;
    }
}

//номер комнаты, исполнитель и кто назначил 
$tasks = $pdo->query( 'SELECT t.*, r.number, r.category, a.full_name AS assignee_name, c.full_name AS creator_name FROM cleaning_tasks t JOIN rooms r  ON r.id = t.room_id JOIN users a  ON a.id = t.assignee_id JOIN users c  ON c.id = t.created_by ORDER BY t.status ASC, t.task_date DESC'   // сначала новые, потом выполненные
)->fetchAll();

//все номера и все сотрудники для формы заполнения
$rooms = $pdo->query('SELECT id, number FROM rooms ORDER BY number')->fetchAll();
$staff = $pdo->query('SELECT id, full_name FROM users WHERE department_id = 2 ORDER BY full_name')->fetchAll();
$categoryNames = ['standard' => 'Стандарт', 'comfort' => 'Комфорт', 'lux' => 'Люкс'];

$pageTitle = 'Уборка';
require_once 'includes/header.php';
?>
<div class="hero">
    <small>Служба номерного фонда</small>
    <h1>Задания на уборку</h1>
</div>
<?php foreach ($errors as $error): ?>
    <div class="alert"><?= $error ?></div>
<?php endforeach; ?>

<?php if ($_SESSION['role'] === 'admin'): ?>
    <!-- Назначение задания только для админа -->
    <form method="post" action="cleaning.php" class="pill">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="cell">
            <select name="room_id" data-testid="clean-room" required>
                <option value="">Номер…</option>
                <?php foreach ($rooms as $room): ?>
                    <option value="<?= (int) $room['id'] ?>">№ <?= htmlspecialchars($room['number']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="cell">
            <select name="assignee_id" data-testid="clean-assignee" required>
                <option value="">Исполнитель…</option>
                <?php foreach ($staff as $person): ?>
                    <option value="<?= (int) $person['id'] ?>"><?= htmlspecialchars($person['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="cell"><input type="date" name="task_date" required></div>
        <div class="cell"><input type="text" name="note" placeholder="Комментарий (напр. «после выезда»)"></div>
        <button type="submit" name="assign_task" class="btn" data-testid="clean-submit">Назначить</button>
    </form>
<?php endif; ?>

<?php if (count($tasks) === 0): ?>
    <div class="panel">Заданий пока нет.</div>
<?php endif; ?>

<?php foreach ($tasks as $task):
    // Подсвечиваем задания назначенные текущему пользователю
    $isMine = $task['assignee_id'] === $_SESSION['user_id'];
    // Кнопка выполнено доступна исполнителю и админу для новых заданий
    $canDone = $task['status'] === 'new' && ($isMine || $_SESSION['role'] === 'admin');
?>
    <article class="item" <?= $isMine ? 'style="outline:2px solid var(--gold)"' : '' ?>>
        <div class="item-side-block" <?= $task['status'] === 'done' ? 'style="background:#b9b2a4"' : '' ?>>
            <div class="big"><?= htmlspecialchars($task['number']) ?></div>
            <div class="lbl"><?= $categoryNames[$task['category']] ?></div>
        </div>
        <div class="item-mid">
            <h3>Уборка номера <?= htmlspecialchars($task['number']) ?></h3>
            <div class="tagrow">
                <span class="ctag"><?= date('d.m.Y', strtotime($task['task_date'])) ?></span>
                <span>👤 <?= htmlspecialchars($task['assignee_name']) ?></span>
                <?php if ($isMine): ?><span class="ctag">Ваше задание</span><?php endif; ?>
            </div>
            <?php if ($task['note']): ?>
                <p><?= htmlspecialchars($task['note']) ?></p>
            <?php endif; ?>
            <div class="meta">Назначил(а): <?= htmlspecialchars($task['creator_name']) ?></div>
        </div>
        <div class="item-right">
            <div class="min">Статус задания</div>
            <span class="st <?= $task['status'] ?>"><?= $task['status'] === 'new' ? 'Новое' : 'Выполнено' ?></span>
            <?php if ($canDone): ?>
                <form method="post" action="cleaning.php">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="task_id" value="<?= (int) $task['id'] ?>">
                    <button type="submit" name="done_task" class="btn btn-sm">Выполнено</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>