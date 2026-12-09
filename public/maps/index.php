<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$rows = db()->query(
    'SELECT g.id, g.matchId, g.mapNumber, r.name AS radiant, d.name AS dire, w.name AS winner, g.durationSeconds,
            tr.title AS tournament, m.stage
       FROM GameMap g
       JOIN `Match` m ON m.id = g.matchId
       JOIN Tournament tr ON tr.id = m.tournamentId
       JOIN Team r ON r.id = g.radiantTeamId
       JOIN Team d ON d.id = g.direTeamId
       JOIN Team w ON w.id = g.winnerTeamId
      ORDER BY g.matchId, g.mapNumber'
)->fetchAll();
$title = 'Карти';
require __DIR__ . '/../../src/header.php';
?>
<h1>Ігрові карти (<?= count($rows) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати карту</a></p>
<table>
  <tr><th>ID</th><th>Матч</th><th>№ карти</th><th>Radiant</th><th>Dire</th><th>Переможець</th><th>Тривалість</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td>#<?= (int)$r['matchId'] ?> <?= h($r['tournament'] . ', ' . $r['stage']) ?></td><td><?= (int)$r['mapNumber'] ?></td>
      <td><?= h($r['radiant']) ?></td><td><?= h($r['dire']) ?></td><td><?= h($r['winner']) ?></td>
      <td><?= gmdate('H:i:s', (int)$r['durationSeconds']) ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Редагувати</a> <?= delete_button((int)$r['id']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
