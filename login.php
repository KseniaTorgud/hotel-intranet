<?php
// login.php страница входа
require_once 'db.php';
session_start();

// если уже был совершен вход перенаправляение на  главную
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$login  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';   

    // серверная валидация
    if ($login === '')    $errors[] = 'Введите логин';
    if ($password === '') $errors[] = 'Введите пароль';

    if (count($errors) === 0) {
        $stmt = $pdo->prepare(
            'SELECT u.id, u.login, u.password_hash, u.full_name, r.name AS role
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.login = ?'
        );
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);              // защита от фиксации сессии
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];
            header('Location: index.php');
            exit;
        }
        // сообщение при неверном пароле ли логине
        $errors[] = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход — Интранет «Аврора»</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="promo">Внутренний портал сотрудников · Гостиница «Аврора»</div>

<main class="login-wrap">
    <form class="login-card" method="post" action="login.php">
        <h1>Аврора</h1>
        <div class="sub">Вход в интранет</div>

        <?php if (count($errors) > 0): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="form-row">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login"
                   value="<?= htmlspecialchars($login) ?>"
                   data-testid="login-login" required>
        </div>
        <div class="form-row">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password"
                   data-testid="login-password" required>
        </div>
        <button type="submit" class="btn" style="width:100%" data-testid="login-submit">Войти</button>
    </form>
</main>

</body>
</html>