<?php
// список номеров фильтры смена статуса
require_once 'db.php';
require_once 'includes/auth.php';

$errors = [];

// обработка действий админа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdmin();
    checkCsrf();

    if (isset($_POST['change_status'])) {
        // смена статуса номера с провеками введенного
        $allowed= ['free', 'occupied', 'cleaning', 'repair'];
        $status= $_POST['status'] ?? '';
        $roomId= (int) ($_POST['room_id'] ?? 0);

        if (in_array($status, $allowed) && $roomId > 0) {
            $stmt= $pdo->prepare('UPDATE rooms SET status = ? WHERE id = ?');
            $stmt->execute([$status, $roomId]);
        }

    } elseif (isset($_POST['add_room'])) {
        // Добавление номера в фонд
        $number= trim($_POST['number'] ?? '');
        $floor= (int) ($_POST['floor'] ?? 0);
        $category = $_POST['category'] ?? '';
        $price= (float) ($_POST['price'] ?? 0);

        if ($number === '' || $floor < 1 || $price <= 0) {
            $errors[] = 'Заполните номер, этаж и цену';
        } elseif (!in_array($category, ['standard', 'comfort', 'lux'])) {
            $errors[] = 'Неизвестная категория номера';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO rooms (number, floor, category, price) VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([$number, $floor, $category, $price]);
            } catch (PDOException $e) {
                // если такой номер уже есть в базе код сообщит об этом
                $errors[] = 'Номер ' . htmlspecialchars($number) . ' уже существует';
            }
        }
    }

    if (count($errors) === 0) {
        header('Location: rooms.php');
        exit;
    }
}

// фильтры начинаем с 1=1 для удобства
$where= '1=1';
$params= [];

if (!empty($_GET['floor'])) {
    $where .= ' AND floor = ?';
    $params[]= (int) $_GET['floor'];
}
if (!empty($_GET['category'])) {
    $where .= ' AND category = ?';
    $params[]= $_GET['category'];
}
if (!empty($_GET['status'])) {
    $where .= ' AND status = ?';
    $params[] = $_GET['status'];
}

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE $where ORDER BY number");
$stmt->execute($params);
$rooms = $stmt->fetchAll();

// Подписи для вывода 
$categoryNames = ['standard' => 'Стандарт', 'comfort' => 'Комфорт', 'lux' => 'Люкс'];
$statusNames= ['free' => 'Свободен', 'occupied' => 'Занят',
                  'cleaning' => 'Уборка', 'repair' => 'Ремонт'];

$pageTitle = 'Номера';
require_once 'includes/header.php';
?>

<div class="hero">
    <small>Справочник</small>
    <h1>Номерной фонд</h1>
</div>

<?php foreach ($errors as $error): ?>
    <div class="alert"><?= $error ?></div>
<?php endforeach; ?>

<!-- Фильтр выбранные значения возвращаем в поля -->
<form method="get" action="rooms.php" class="pill">
    <div class="cell">
        <select name="floor">
            <option value="">Этаж: все</option>
            <?php for ($f = 1; $f <= 3; $f++): ?>
                <option value="<?= $f ?>" <?= (($_GET['floor'] ?? '') == $f) ? 'selected' : '' ?>>
                    <?= $f ?> этаж
                </option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="cell">
        <select name="category">
            <option value="">Категория: все</option>
            <?php foreach ($categoryNames as $key => $name): ?>
                <option value="<?= $key ?>" <?= (($_GET['category'] ?? '') === $key) ? 'selected' : '' ?>>
                    <?= $name ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="cell">
        <select name="status">
            <option value="">Статус: все</option>
            <?php foreach ($statusNames as $key => $name): ?>
                <option value="<?= $key ?>" <?= (($_GET['status'] ?? '') === $key) ? 'selected' : '' ?>>
                    <?= $name ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn">Найти</button>
</form>

<?php if ($_SESSION['role'] === 'admin'): ?>
    <!-- Добавление номера доступно только админу  -->
    <form method="post" action="rooms.php" class="pill">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="cell"><input type="text" name="number" placeholder="Номер (напр. 106)" data-testid="room-number" required></div>
        <div class="cell"><input type="number" name="floor" placeholder="Этаж" min="1" required></div>
        <div class="cell">
            <select name="category">
                <option value="standard">Стандарт</option>
                <option value="comfort">Комфорт</option>
                <option value="lux">Люкс</option>
            </select>
        </div>
        <div class="cell"><input type="number" name="price" placeholder="Цена ₽" min="1" required></div>
        <button type="submit" name="add_room" class="btn">Добавить</button>
    </form>
<?php endif; ?>

<?php if (count($rooms) === 0): ?>
    <div class="panel">По этому фильтру номеров не найдено.</div>
<?php endif; ?>

<?php foreach ($rooms as $room): ?>
    <article class="item">
        <!--  блок с номером -->
        <div class="item-side-block">
            <div class="big"><?= htmlspecialchars($room['number']) ?></div>
            <div class="lbl"><?= (int) $room['floor'] ?> этаж</div>
        </div>
        <div class="item-mid">
            <h3>Номер <?= htmlspecialchars($room['number']) ?> · <?= $categoryNames[$room['category']] ?></h3>
            <div class="tagrow">
                <span class="ctag"><?= $categoryNames[$room['category']] ?></span>
                <span><?= number_format($room['price'], 0, '.', ' ') ?> ₽ / сутки</span>
            </div>
        </div>
        <div class="item-right">
            <div class="min">Статус</div>
            <span class="st <?= $room['status'] ?>"><?= $statusNames[$room['status']] ?></span>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <!--  маленькая форма смены статуса в каждой карточке -->
                <form method="post" action="rooms.php" style="display:flex;gap:8px">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="room_id" value="<?= (int) $room['id'] ?>">
                    <select name="status" data-testid="room-status">
                        <?php foreach ($statusNames as $key => $name): ?>
                            <option value="<?= $key ?>" <?= $room['status'] === $key ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="change_status" class="btn btn-sm">ОК</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>