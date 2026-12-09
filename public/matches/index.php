<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$rows = db()->query(
    'SELECT m.id, tr.title AS tournament, t1.name AS team1, t2.name AS team2, w.name AS winner,
            m.bestOf, m.stage, m.status, m.scheduledAt,
            (SELECT COUNT(*) FROM GameMap g WHERE g.matchId = m.id) AS maps
       FROM `Match` m
       JOIN Tournament tr ON tr.id = m.tournamentId
       JOIN Team t1 ON t1.id = m.team1Id
       JOIN Team t2 ON t2.id = m.team2Id
       LEFT JOIN Team w ON w.id = m.winnerTeamId
      ORDER BY m.scheduledAt'
)->fetchAll();
$title = 'Матчі';
require __DIR__ . '/../../src/header.php';
?>
<h1>Матчі (<?= count($rows) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати матч</a></p>
<table>
  <tr><th>ID</th><th>Турнір</th><th>Команда 1</th><th>Команда 2</th><th>Переможець</th><th>BO</th><th>Стадія</th><th>Статус</th><th>Час</th><th>Карт</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td><?= h($r['tournament']) ?></td><td><?= h($r['team1']) ?></td><td><?= h($r['team2']) ?></td>
      <td><?= h($r['winner'] ?? '—') ?></td><td><?= (int)$r['bestOf'] ?></td><td><?= h($r['stage']) ?></td><td><?= h($r['status']) ?></td>
      <td><?= h(substr($r['scheduledAt'], 0, 16)) ?></td><td><?= (int)$r['maps'] ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Редагувати</a>
          <?= delete_button((int)$r['id'], 'Видалити матч разом з картами та статистикою?') ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
