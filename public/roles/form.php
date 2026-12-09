<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$id   = (int)($_GET['id'] ?? 0);
$data = ['name' => ''];
if ($id) {
    $st = db()->prepare('SELECT name FROM Role WHERE id = ?');
    $st->execute([$id]);
    $data = $st->fetch() ?: not_found();
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input(['name']);
    if ($data['name'] === '' || mb_strlen($data['name']) > 100) $errors['name'] = 'Вкажіть назву (до 100 символів).';
    if (!$errors) {
        if ($id) db()->prepare('UPDATE Role SET name = ? WHERE id = ?')->execute([$data['name'], $id]);
        else     db()->prepare('INSERT INTO Role (name) VALUES (?)')->execute([$data['name']]);
        flash('ok', $id ? 'Роль оновлено.' : 'Роль додано.');
        redirect('index.php');
    }
}
$title = $id ? 'Редагування ролі' : 'Нова роль';
require __DIR__ . '/../../src/header.php';
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Назва</label><input name="name" value="<?= h($data['name']) ?>"><?= err($errors, 'name') ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
