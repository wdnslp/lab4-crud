<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$rows = db()->query('SELECT id, name, localizedName, primaryAttr FROM Hero ORDER BY localizedName')->fetchAll();
$title = 'Герої';
require __DIR__ . '/../../src/header.php';
?>
<h1>Герої (<?= count($rows) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати героя</a></p>
<table>
  <tr><th>ID</th><th>Назва</th><th>Системне ім'я</th><th>Атрибут</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td><?= h($r['localizedName']) ?></td><td><?= h($r['name']) ?></td><td><?= h($r['primaryAttr']) ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Редагувати</a> <?= delete_button((int)$r['id']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
