<?php
// login.php — страница входа в систему
require_once 'db.php';
session_start();

// Если пользователь УЖЕ вошёл — нечего ему тут делать, отправляем на главную
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];   // сюда складываем ошибки валидации
$login  = '';   // сюда — введённый логин, чтобы вернуть его в поле после ошибки

// Обрабатываем форму только если она ОТПРАВЛЕНА (метод POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');    // trim — убираем случайные пробелы по краям
    $password = $_POST['password'] ?? '';       // пароль НЕ трогаем trim'ом — пробел может быть частью пароля

    // --- Валидация на стороне сервера (обязательное требование п. 2.1 ТЗ) ---
    if ($login === '') {
        $errors[] = 'Введите логин';
    }
    if ($password === '') {
        $errors[] = 'Введите пароль';
    }

    // Идём в базу, только если поля заполнены
    if (count($errors) === 0) {
        // Prepared statement: логин подставляется ПАРАМЕТРОМ, а не склейкой строки
        // — это и есть защита от SQL-инъекций
        $stmt = $pdo->prepare(
            'SELECT u.id, u.login, u.password_hash, u.full_name, r.name AS role
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.login = ?'
        );
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        // password_verify() сама достаёт соль из хэша и сравнивает — вручную ничего считать не надо
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);          // защита от атаки «фиксация сессии»
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];   // 'admin' или 'employee' — пригодится requireAdmin()
            header('Location: index.php');
            exit;
        }

        // ВАЖНО: одно общее сообщение! Нельзя писать «логин верный, а пароль нет» —
        // так злоумышленник понял бы, что такой логин существует, и стал бы подбирать пароль
        $errors[] = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход — Интранет гостиницы «Аврора»</title>
    <!-- Bootstrap из CDN — корпоративный стиль из коробки (п. 2.3 ТЗ) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
<main class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5 col-lg-4">
            <section class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 text-center mb-4">Гостиница «Аврора»<br><small class="text-muted">Вход в интранет</small></h1>

                    <?php if (count($errors) > 0): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="login.php">
                        <div class="mb-3">
                            <label for="login" class="form-label">Логин</label>
                            <input type="text" class="form-control" id="login" name="login"
                                   value="<?= htmlspecialchars($login) ?>"
                                   data-testid="login-login" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   data-testid="login-password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" data-testid="login-submit">Войти</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</main>
</body>
</html>