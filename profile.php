<?php
// profile.php профиль текущего сотрудника 
require_once 'db.php';
require_once 'includes/auth.php';

// Данные пользователя роли и отдела
// left join для отдела чтобы если отдел не назначен пользователь не потерялся и вывелся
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

<div class="hero">
    <small>Личный кабинет</small>
    <h1>Мой профиль</h1>
</div>

<div class="panel" style="max-width:640px;margin:0 auto">
    <h2><?= htmlspecialchars($user['full_name']) ?></h2>
    <p class="meta" style="margin:0 0 16px">
        <?= $user['role'] === 'admin' ? 'Администратор' : 'Сотрудник' ?>
        <?php if ($user['department']): ?>
            · отдел «<?= htmlspecialchars($user['department']) ?>»
        <?php endif; ?>
    </p>
    <table class="tbl">
        <tr><th>Логин</th><td><?= htmlspecialchars($user['login']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($user['email']) ?></td></tr>
        <tr><th>Телефон</th><td><?= htmlspecialchars($user['phone'] ?? '—') ?></td></tr>
        <tr><th>В системе с</th><td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td></tr>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>