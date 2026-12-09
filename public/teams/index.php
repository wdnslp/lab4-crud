<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$rows = db()->query('SELECT t.id, t.name, t.tag, t.country, t.logoUrl, c.nickname AS captain,
                            (SELECT COUNT(*) FROM Player p WHERE p.teamId = t.id) AS players
                       FROM Team t LEFT JOIN Player c ON c.id = t.captainId ORDER BY t.name')->fetchAll();
$title = 'Команди';
require __DIR__ . '/../../src/header.php';
?>
<h1>Команди (<?= count($rows) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати команду</a></p>
<table>
  <tr><th>ID</th><th>Назва</th><th>Тег</th><th>Країна</th><th>Капітан</th><th>Гравців</th><th>Логотип</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td><?= h($r['name']) ?></td><td><?= h($r['tag']) ?></td><td><?= h($r['country']) ?></td>
      <td><?= h($r['captain'] ?? '—') ?></td><td><?= (int)$r['players'] ?></td><td><?= h($r['logoUrl'] ? basename($r['logoUrl']) : '—') ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Редагувати</a> <?= delete_button((int)$r['id']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
