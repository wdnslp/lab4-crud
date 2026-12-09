<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

const ATTRS = ['strength', 'agility', 'intelligence', 'universal'];
$id   = (int)($_GET['id'] ?? 0);
$data = ['name' => '', 'localizedName' => '', 'primaryAttr' => ''];
if ($id) {
    $st = db()->prepare('SELECT name, localizedName, primaryAttr FROM Hero WHERE id = ?');
    $st->execute([$id]);
    $data = $st->fetch() ?: not_found();
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input(['name', 'localizedName', 'primaryAttr']);
    if (!preg_match('/^[a-z0-9_]{1,30}$/', $data['name']))                        $errors['name'] = 'Лише a-z, 0-9, _ (до 30 символів).';
    if ($data['localizedName'] === '' || mb_strlen($data['localizedName']) > 30)   $errors['localizedName'] = 'Вкажіть назву (до 30 символів).';
    if (!in_array($data['primaryAttr'], ATTRS, true))                             $errors['primaryAttr'] = 'Оберіть атрибут.';
    if (!$errors) {
        $p = [$data['name'], $data['localizedName'], $data['primaryAttr']];
        if ($id) db()->prepare('UPDATE Hero SET name=?, localizedName=?, primaryAttr=? WHERE id=?')->execute([...$p, $id]);
        else     db()->prepare('INSERT INTO Hero (name, localizedName, primaryAttr) VALUES (?,?,?)')->execute($p);
        flash('ok', $id ? 'Героя оновлено.' : 'Героя додано.');
        redirect('index.php');
    }
}
$title = $id ? 'Редагування героя' : 'Новий герой';
require __DIR__ . '/../../src/header.php';
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Назва</label><input name="localizedName" value="<?= h($data['localizedName']) ?>"><?= err($errors, 'localizedName') ?>
  <label>Системне ім'я (npc_dota_hero_…)</label><input name="name" value="<?= h($data['name']) ?>"><?= err($errors, 'name') ?>
  <label>Основний атрибут</label><select name="primaryAttr"><option value="">— оберіть —</option>
    <?php foreach (ATTRS as $a): ?><option<?= $a === $data['primaryAttr'] ? ' selected' : '' ?>><?= $a ?></option><?php endforeach; ?></select><?= err($errors, 'primaryAttr') ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
