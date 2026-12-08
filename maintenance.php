<?php
//заявки на ремонт
require_once 'db.php';
require_once 'includes/auth.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    //подача заявки любой кто видит поломку может подать заявку 
    if (isset($_POST['add_request'])) {
        $roomId= (int) ($_POST['room_id'] ?? 0) ?: null;   //поломка не в номере
        $location= trim($_POST['location'] ?? '');
        $title= trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? ''); 
        $priority= $_POST['priority'] ?? 'medium';

        if (!$roomId && $location === '') {
            $errors[] = 'Укажите номер или место (например, «холл 2 этажа»)';
        }
        if ($title === '') {
            $errors[] = 'Опишите, что случилось';
        }
        // сравниваем введенную информацию со списком из бд 
        if (!in_array($priority, ['low', 'medium', 'high'])) {
            $priority = 'medium';
        }
        if (count($errors) === 0) {
            $stmt = $pdo->prepare('INSERT INTO maintenance_requests (room_id, location, title, description, priority, author_id) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$roomId, $location ?: null, $title, $priority, $_SESSION['user_id']]);
            header('Location: maintenance.php');
            exit;
        }
    //назначение техника админом и заявка уходит в работу
    } elseif (isset($_POST['assign_tech'])) {
        requireAdmin();
        $requestId = (int) $_POST['request_id'];
        $techId= (int) $_POST['tech_id'];

        if ($techId > 0) {
            $stmt = $pdo->prepare("UPDATE maintenance_requests SET assignee_id = ?, status = 'in_progress' WHERE id = ? AND status = 'new'");
            $stmt->execute([$techId, $requestId]);
        }
        header('Location: maintenance.php');
        exit;
    // отметка выполнена
    } elseif (isset($_POST['done_request'])) {
        $requestId = (int) $_POST['request_id'];
        $stmt = $pdo->prepare('SELECT assignee_id, status FROM maintenance_requests WHERE id = ?');
        $stmt->execute([$requestId]);
        $req = $stmt->fetch();
        $isAssignee = $req && $req['assignee_id'] === $_SESSION['user_id'];
        if ($req && $req['status'] === 'in_progress'
            && ($isAssignee || $_SESSION['role'] === 'admin')) {
            $pdo->prepare("UPDATE maintenance_requests SET status = 'done' WHERE id = ?")
                ->execute([$requestId]);
        }
        header('Location: maintenance.php');
        exit;
    }
}
// подача заявки с данными 
$requests = $pdo->query('SELECT m.*, r.number AS room_number, a.full_name AS author_name, t.full_name AS tech_name FROM maintenance_requests m LEFT JOIN rooms r ON r.id = m.room_id JOIN users a ON a.id = m.author_id LEFT JOIN users t ON t.id = m.assignee_id ORDER BY FIELD(m.status, "new", "in_progress", "done"), m.created_at DESC'
)->fetchAll();
$rooms = $pdo->query('SELECT id, number FROM rooms ORDER BY number')->fetchAll();
//техники сотрудники техслужбы
$techs = $pdo->query('SELECT id, full_name FROM users WHERE department_id = 3 ORDER BY full_name'
)->fetchAll();
$priorityNames = ['low' => 'низкий', 'medium' => 'средний', 'high' => 'высокий'];
$statusNames= ['new' => 'Новая', 'in_progress' => 'В работе', 'done' => 'Выполнена'];
$pageTitle = 'Ремонт';
require_once 'includes/header.php';
?>

<div class="hero">
    <small>Техслужба</small>
    <h1>Заявки на ремонт</h1>
</div>

<?php foreach ($errors as $error): ?>
    <div class="alert"><?= $error ?></div>
<?php endforeach; ?>

<!-- Подача заявки ее видят все сотрудники -->
<div class="panel">
    <h2>Подать заявку</h2>
    <form method="post" action="maintenance.php">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="grid" style="grid-template-columns:repeat(2,1fr)">
            <div class="form-row">
                <label>Номер (если поломка в номере)</label>
                <select name="room_id" data-testid="req-room">
                    <option value="">— не в номере —</option>
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?= (int) $room['id'] ?>">№ <?= htmlspecialchars($room['number']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Или место</label>
                <input type="text" name="location" placeholder="холл 2 этажа, кухня…">
            </div>
            <div class="form-row">
                <label>Что случилось</label>
                <input type="text" name="title" placeholder="Течёт смеситель в ванной" required>
            </div>
            <div class="form-row">
                <label>Приоритет</label>
                <select name="priority">
                    <option value="low">Низкий</option>
                    <option value="medium" selected>Средний</option>
                    <option value="high">Высокий</option>
                </select>
            </div>
            <div class="form-row" style="grid-column:1/-1">
                <label>Подробности</label>
                <textarea name="description" rows="3" placeholder="Смеситель течёт уже второй день, вода капает на пол"></textarea>
            </div>
        </div>
        <button type="submit" name="add_request" class="btn" data-testid="req-submit">Подать заявку</button>
    </form>
</div>

<?php foreach ($requests as $req):
    $isTech  = $req['assignee_id'] === $_SESSION['user_id'];
    $canDone = $req['status'] === 'in_progress' && ($isTech || $_SESSION['role'] === 'admin');
    // установлние приоритета с помощью цвета
    $blockStyle = $req['status'] === 'done' ? 'background:#b9b2a4'
                : ($req['priority'] === 'high' ? 'background:#8a5a2b' : '');
?>
    <article class="item">
        <div class="item-side-block" <?= $blockStyle ? "style=\"$blockStyle\"" : '' ?>>
            <div class="big"><?= $req['room_number'] ? htmlspecialchars($req['room_number']) : '№ ' . (int) $req['id'] ?></div>
            <div class="lbl"><?= $req['room_number'] ? 'номер' : htmlspecialchars($req['location'] ?? '') ?></div>
        </div>
        <div class="item-mid">
            <h3><?= htmlspecialchars($req['title']) ?></h3>
            <?php if ($req['description'] !== ''): ?>
                <p><?= htmlspecialchars($req['description']) ?></p>
            <?php endif; ?>
            <div class="tagrow">
                <span class="ctag" <?= $req['priority'] === 'high' ? 'style="background:#f3e3e1;color:#a4453a"' : '' ?>>
                    Приоритет: <?= $priorityNames[$req['priority']] ?>
                </span>
                <span> <?= $req['tech_name'] ? htmlspecialchars($req['tech_name']) : 'техник не назначен' ?></span>
            </div>
            <div class="meta">
                Подал(а): <?= htmlspecialchars($req['author_name']) ?> ·
                <?= date('d.m.Y в H:i', strtotime($req['created_at'])) ?>
            </div>
        </div>
        <div class="item-right">
            <div class="min">Статус заявки</div>
            <span class="st <?= $req['status'] ?>"><?= $statusNames[$req['status']] ?></span>

            <?php if ($_SESSION['role'] === 'admin' && $req['status'] === 'new'): ?>
                <form method="post" action="maintenance.php" style="display:flex;gap:8px">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="request_id" value="<?= (int) $req['id'] ?>">
                    <select name="tech_id" data-testid="req-tech" required>
                        <option value="">Техник…</option>
                        <?php foreach ($techs as $tech): ?>
                            <option value="<?= (int) $tech['id'] ?>"><?= htmlspecialchars($tech['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="assign_tech" class="btn btn-sm">ОК</button>
                </form>
            <?php endif; ?>

            <?php if ($canDone): ?>
                <form method="post" action="maintenance.php">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="request_id" value="<?= (int) $req['id'] ?>">
                    <button type="submit" name="done_request" class="btn btn-sm">Выполнена</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>