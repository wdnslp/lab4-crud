<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$rows = db()->query('SELECT t.*, (SELECT COUNT(*) FROM `Match` m WHERE m.tournamentId = t.id) AS matches
                       FROM Tournament t ORDER BY t.startDate')->fetchAll();
$title = 'Турніри';
require __DIR__ . '/../../src/header.php';
?>
<h1>Турніри (<?= count($rows) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати турнір</a></p>
<table>
  <tr><th>ID</th><th>Назва</th><th>Призовий фонд</th><th>Формат</th><th>Початок</th><th>Кінець</th><th>Статус</th><th>Матчів</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td><?= h($r['title']) ?></td><td><?= h(number_format((float)$r['prizePool'], 2, '.', ' ')) ?></td>
      <td><?= h($r['format']) ?></td><td><?= h($r['startDate']) ?></td><td><?= h($r['endDate']) ?></td><td><?= h($r['status']) ?></td>
      <td><?= (int)$r['matches'] ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Редагувати</a> <?= delete_button((int)$r['id']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
