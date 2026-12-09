<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$id   = (int)($_GET['id'] ?? 0);
$data = ['username' => '', 'email' => '', 'roleId' => '', 'password' => ''];
if ($id) {
    $st = db()->prepare('SELECT username, email, roleId FROM `User` WHERE id = ?');
    $st->execute([$id]);
    $data = array_map('strval', $st->fetch() ?: not_found()) + ['password' => ''];
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input(['username', 'email', 'roleId', 'password']);
    if (!preg_match('/^[\w.-]{3,100}$/u', $data['username']))                    $errors['username'] = 'Логін: 3–100 символів (літери, цифри, _ . -).';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 100) $errors['email'] = 'Некоректний email.';
    if (!exists('Role', $data['roleId']))                                        $errors['roleId'] = 'Оберіть існуючу роль.';
    if ((!$id || $data['password'] !== '') && mb_strlen($data['password']) < 8)   $errors['password'] = 'Пароль — щонайменше 8 символів.';
    $dup = db()->prepare('SELECT COUNT(*) FROM `User` WHERE (username = ? OR email = ?) AND id <> ?');
    $dup->execute([$data['username'], $data['email'], $id]);
    if (!$errors && $dup->fetchColumn())                                         $errors['username'] = 'Такий логін або email уже зайнятий.';
    if (!$errors) {
        $p = [':u' => $data['username'], ':e' => $data['email'], ':r' => (int)$data['roleId']];
        if ($id) {
            db()->prepare('UPDATE `User` SET username=:u, email=:e, roleId=:r WHERE id=:id')->execute($p + [':id' => $id]);
            if ($data['password'] !== '') {
                db()->prepare('UPDATE `User` SET passwordHash = ? WHERE id = ?')->execute([password_hash($data['password'], PASSWORD_DEFAULT), $id]);
            }
        } else {
            db()->prepare('INSERT INTO `User` (username, email, passwordHash, roleId) VALUES (:u, :e, :ph, :r)')
                ->execute($p + [':ph' => password_hash($data['password'], PASSWORD_DEFAULT)]);
        }
        flash('ok', $id ? 'Користувача оновлено.' : 'Користувача додано.');
        redirect('index.php');
    }
}
$roles = db()->query('SELECT id, name FROM Role ORDER BY id')->fetchAll();
$title = $id ? 'Редагування користувача' : 'Новий користувач';
require __DIR__ . '/../../src/header.php';
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Логін</label><input name="username" value="<?= h($data['username']) ?>"><?= err($errors, 'username') ?>
  <label>Email</label><input name="email" value="<?= h($data['email']) ?>"><?= err($errors, 'email') ?>
  <label>Роль</label><select name="roleId"><option value="">— оберіть —</option><?= options($roles, $data['roleId']) ?></select><?= err($errors, 'roleId') ?>
  <label>Пароль<?= $id ? ' (порожньо — не змінювати)' : '' ?></label><input type="password" name="password" value=""><?= err($errors, 'password') ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
