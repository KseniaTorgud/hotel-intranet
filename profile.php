<?php
// profile.php — профиль текущего сотрудника (базовый функционал из ТЗ)
require_once 'db.php';
require_once 'includes/auth.php';

// Достаём данные пользователя с названиями роли и отдела
$stmt = $pdo->prepare(
    'SELECT u.full_name, u.login, u.email, u.phone, u.created_at,
            r.name AS role, d.name AS department
     FROM users u
     JOIN roles r ON r.id = u.role_id
     LEFT JOIN departments d ON d.id = u.department_id
     WHERE u.id = ?'
);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$pageTitle = 'Профиль';
require_once 'includes/header.php';
?>

<h1 class="h3 mb-4">Мой профиль</h1>

<section class="card" style="max-width: 600px;">
    <div class="card-body">
        <h2 class="h4 card-title"><?= htmlspecialchars($user['full_name']) ?></h2>
        <p class="text-muted">
            <?= $user['role'] === 'admin' ? 'Администратор' : 'Сотрудник' ?>
            <?php if ($user['department']): ?>
                · отдел «<?= htmlspecialchars($user['department']) ?>»
            <?php endif; ?>
        </p>
        <table class="table">
            <tr><th>Логин</th>           <td><?= htmlspecialchars($user['login']) ?></td></tr>
            <tr><th>Email</th>           <td><?= htmlspecialchars($user['email']) ?></td></tr>
            <tr><th>Телефон</th>         <td><?= htmlspecialchars($user['phone'] ?? '—') ?></td></tr>
            <tr><th>В системе с</th>     <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td></tr>
        </table>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>