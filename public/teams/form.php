<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$fields = ['name', 'tag', 'logoUrl', 'country', 'captainId'];
$id   = (int)($_GET['id'] ?? 0);
$data = array_fill_keys($fields, '');
if ($id) {
    $st = db()->prepare('SELECT name, tag, logoUrl, country, captainId FROM Team WHERE id = ?');
    $st->execute([$id]);
    $data = array_map('strval', $st->fetch() ?: not_found());
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input($fields);
    if ($data['name'] === '' || mb_strlen($data['name']) > 100)   $errors['name'] = 'Вкажіть назву (до 100 символів).';
    if ($data['tag'] === '' || mb_strlen($data['tag']) > 10)      $errors['tag'] = 'Тег — 1–10 символів.';
    if ($data['logoUrl'] !== '' && (mb_strlen($data['logoUrl']) > 100 || !filter_var($data['logoUrl'], FILTER_VALIDATE_URL)))
        $errors['logoUrl'] = 'Некоректний URL (до 100 символів).';
    if ($data['country'] === '' || mb_strlen($data['country']) > 30) $errors['country'] = 'Вкажіть країну.';
    if ($data['captainId'] !== '') {
        $st = db()->prepare('SELECT COUNT(*) FROM Player WHERE id = ? AND teamId = ?');
        $st->execute([(int)$data['captainId'], $id]);
        if (!ctype_digit($data['captainId']) || !$st->fetchColumn()) $errors['captainId'] = 'Капітан має бути гравцем цієї команди.';
    }
    if (!$errors) {
        $p = [':name' => $data['name'], ':tag' => $data['tag'], ':logo' => $data['logoUrl'] ?: null,
              ':country' => $data['country'], ':cap' => $data['captainId'] === '' ? null : (int)$data['captainId']];
        if ($id) {
            db()->prepare('UPDATE Team SET name=:name, tag=:tag, logoUrl=:logo, country=:country, captainId=:cap WHERE id=:id')
                ->execute($p + [':id' => $id]);
        } else {
            db()->prepare('INSERT INTO Team (name, tag, logoUrl, country, captainId) VALUES (:name, :tag, :logo, :country, :cap)')
                ->execute($p);
        }
        flash('ok', $id ? 'Команду оновлено.' : 'Команду додано.');
        redirect('index.php');
    }
}
$st = db()->prepare('SELECT id, nickname FROM Player WHERE teamId = ? ORDER BY nickname');
$st->execute([$id]);
$players = $st->fetchAll();
$title = $id ? 'Редагування команди' : 'Нова команда';
require __DIR__ . '/../../src/header.php';
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Назва</label><input name="name" value="<?= h($data['name']) ?>"><?= err($errors, 'name') ?>
  <label>Тег</label><input name="tag" value="<?= h($data['tag']) ?>"><?= err($errors, 'tag') ?>
  <label>Країна</label><input name="country" value="<?= h($data['country']) ?>"><?= err($errors, 'country') ?>
  <label>URL логотипу</label><input name="logoUrl" value="<?= h($data['logoUrl']) ?>"><?= err($errors, 'logoUrl') ?>
  <label>Капітан</label><select name="captainId"><option value="">— не призначено —</option><?= options($players, $data['captainId'], 'nickname') ?></select><?= err($errors, 'captainId') ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
