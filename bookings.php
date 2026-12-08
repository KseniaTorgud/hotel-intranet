<?php
//бронирования номеров 
require_once 'db.php';
require_once 'includes/auth.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    //Оформление брони 
    if (isset($_POST['add_booking'])) {
        $roomId= (int) ($_POST['room_id'] ?? 0);
        $guestName= trim($_POST['guest_name'] ?? '');
        $guestPhone= trim($_POST['guest_phone'] ?? '');
        $checkIn= $_POST['check_in'] ?? '';
        $checkOut= $_POST['check_out'] ?? '';

        // Серверная валидация 
        if ($guestName === '') {
            $errors[] = 'Введите ФИО гостя';
        }
        // тут проверяется дата 
        $d1 = strtotime($checkIn);
        $d2 = strtotime($checkOut);
        if (!$d1 || !$d2 || $d2 <= $d1) {
            $errors[] = 'Дата выезда должна быть позже даты заезда';
        }

        // Проверяем номер существует и свободен 
        if (count($errors) === 0) {
            $stmt = $pdo->prepare('SELECT status FROM rooms WHERE id = ?');
            $stmt->execute([$roomId]);
            $room = $stmt->fetch();
            if (!$room) {
                $errors[] = 'Номер не найден';
            } elseif ($room['status'] !== 'free') {
                $errors[] = 'Этот номер сейчас недоступен для бронирования';
            }
            // нет ли активных броней на пересекающиеся даты
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM bookings
                WHERE room_id = ? AND status = "active"
                AND check_in < ? AND check_out > ?'
            );
            $stmt->execute([$roomId, $checkOut, $checkIn]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = 'На эти даты номер уже забронирован';
            }
        }

        if (count($errors) === 0) {
            //  проверка транзакций, чтоыб обе были включены так как может произойти сбой и будет бронь а номер не занят 
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO bookings (room_id, guest_name, guest_phone, check_in, check_out, created_by)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$roomId, $guestName, $guestPhone ?: null,
                                $checkIn, $checkOut, $_SESSION['user_id']]);

                // Номер сразу помечаем занятым
                $pdo->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?")
                    ->execute([$roomId]);

                $pdo->commit();
            } catch (PDOException $e) {
                $pdo->rollBack();   //отменяем оба изменения при ошибке
                $errors[] = 'Не удалось оформить бронь. Попробуйте ещё раз.';
            }
        }

    // Выезд гостя бронь завершена, номер уходит на уборку
    } elseif (isset($_POST['complete_booking'])) {
        requireAdmin();
        $bookingId = (int) $_POST['booking_id'];
        $roomId= (int) $_POST['room_id'];

        $pdo->beginTransaction();
        try {
            $pdo->prepare("UPDATE bookings SET status = 'completed' WHERE id = ?")
                ->execute([$bookingId]);
            // После выезда номер не свободен происходит уборка и только потом номер особождается
            $pdo->prepare("UPDATE rooms SET status = 'cleaning' WHERE id = ?")
                ->execute([$roomId]);
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
        }
        header('Location: bookings.php');
        exit;

    //Отмена брони только для админа поэтому проверка
    } elseif (isset($_POST['cancel_booking'])) {
        requireAdmin();
        $bookingId = (int) $_POST['booking_id'];
        $roomId= (int) $_POST['room_id'];

        $pdo->beginTransaction();
        try {
            $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?")
                ->execute([$bookingId]);
            $pdo->prepare("UPDATE rooms SET status = 'free' WHERE id = ?")
                ->execute([$roomId]);
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
        }
        header('Location: bookings.php');
        exit;
    }

    if (count($errors) === 0) {
        header('Location: bookings.php');
        exit;
    }
}

// Данные для страницы 
// Список броней,номер комнаты, цена, кто оформил
$bookings = $pdo->query('SELECT b.*, r.number, r.category, r.price, u.full_name AS manager FROM bookings b JOIN rooms r ON r.id = b.room_id JOIN users u ON u.id = b.created_by ORDER BY b.check_in DESC')->fetchAll();

//только свободные номера появляются в форме
$freeRooms = $pdo->query("SELECT id, number, category, price FROM rooms WHERE status = 'free' ORDER BY number")->fetchAll();
$categoryNames = ['standard' => 'Стандарт', 'comfort' => 'Комфорт', 'lux' => 'Люкс'];
$statusNames= ['active' => 'Активна', 'completed' => 'Завершена', 'cancelled' => 'Отменена'];
$pageTitle = 'Бронирования';
require_once 'includes/header.php';
?>

<div class="hero">
    <small>Ресепшн</small>
    <h1>Бронирования</h1>
</div>

<?php foreach ($errors as $error): ?>
    <div class="alert"><?= $error ?></div>
<?php endforeach; ?>

<!-- Форма оформления брони -->
<div class="panel">
    <h2>Оформить бронь</h2>
    <form method="post" action="bookings.php">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="grid" style="grid-template-columns:repeat(2,1fr)">
            <div class="form-row">
                <label>Номер</label>
                <select name="room_id" data-testid="book-room" required>
                    <?php foreach ($freeRooms as $room): ?>
                        <option value="<?= (int) $room['id'] ?>">
                            № <?= htmlspecialchars($room['number']) ?> ·
                            <?= $categoryNames[$room['category']] ?> ·
                            <?= number_format($room['price'], 0, '.', ' ') ?> ₽
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>ФИО гостя</label>
                <input type="text" name="guest_name" placeholder="Иванова Анна Сергеевна"
                       data-testid="booking-guest" required>
            </div>
            <div class="form-row">
                <label>Телефон гостя</label>
                <input type="text" name="guest_phone" placeholder="+7 900 000-00-00">
            </div>
            <div class="form-row" style="display:flex;gap:12px">
                <div style="flex:1">
                    <label>Заезд</label>
                    <input type="date" name="check_in" data-testid="book-checkin" required>
                </div>
                <div style="flex:1">
                    <label>Выезд</label>
                    <input type="date" name="check_out" data-testid="book-checkout" required>
                </div>
            </div>
        </div>
        <button type="submit" name="add_booking" class="btn" data-testid="book-submit">Оформить</button>
    </form>
</div>

<?php foreach ($bookings as $b):
    // Считаем ночи и итоговую сумму
    $nights = (int) round((strtotime($b['check_out']) - strtotime($b['check_in'])) / 86400);
    $total  = $nights * $b['price'];
?>
    <article class="item">
        <div class="item-side-block">
            <div class="big"><?= htmlspecialchars($b['number']) ?></div>
            <div class="lbl"><?= $categoryNames[$b['category']] ?></div>
        </div>
        <div class="item-mid">
            <h3><?= htmlspecialchars($b['guest_name']) ?></h3>
            <div class="tagrow">
                <span class="ctag">Номер <?= htmlspecialchars($b['number']) ?> · <?= $categoryNames[$b['category']] ?></span> <br>
                <?php if ($b['guest_phone']): ?>
                    <span> <?= htmlspecialchars($b['guest_phone']) ?></span>
                <?php endif; ?>
            </div>
            <p>
                Заезд: <?= date('d.m.Y', strtotime($b['check_in'])) ?> ·
                Выезд: <?= date('d.m.Y', strtotime($b['check_out'])) ?> ·
                <?= $nights ?> ноч.
            </p>
            <div class="meta">Оформил(а): <?= htmlspecialchars($b['manager']) ?></div>
        </div>
        <div class="item-right">
            <div class="min"><?= $nights ?> ноч. · итого</div>
            <div class="price"><?= number_format($total, 0, '.', ' ') ?> ₽</div>
            <span class="st <?= $b['status'] ?>"><?= $statusNames[$b['status']] ?></span>
            <?php if ($_SESSION['role'] === 'admin' && $b['status'] === 'active'): ?>
                <!-- Действия возможны только с активной бронью -->
                <form method="post" action="bookings.php" style="display:flex;gap:8px">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                    <input type="hidden" name="room_id" value="<?= (int) $b['room_id'] ?>">
                    <button type="submit" name="complete_booking" class="btn btn-sm">Выезд</button>
                    <button type="submit" name="cancel_booking" class="btn btn-danger btn-sm"
                            onclick="return confirm('Отменить бронь?')">Отмена</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>