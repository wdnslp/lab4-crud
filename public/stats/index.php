<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$mapId = (int)($_GET['map'] ?? 0);
$sql = 'SELECT s.id, s.gameMapId, g.matchId, g.mapNumber, p.nickname, h.localizedName AS hero,
               s.kills, s.deaths, s.assists, s.netWorth, s.gpm, s.xpm
          FROM PlayerGameStat s
          JOIN GameMap g ON g.id = s.gameMapId
          JOIN Player p ON p.id = s.playerId
          JOIN Hero h ON h.id = s.heroId
         WHERE (:map1 = 0 OR s.gameMapId = :map2)
         ORDER BY s.gameMapId, s.id';
$st = db()->prepare($sql);
$st->bindValue(':map1', $mapId, PDO::PARAM_INT);
$st->bindValue(':map2', $mapId, PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();
$maps = db()->query('SELECT id, CONCAT("Карта #", id, " (матч #", matchId, ", гра ", mapNumber, ")") AS name FROM GameMap ORDER BY id')->fetchAll();
$title = 'Статистика';
require __DIR__ . '/../../src/header.php';
?>
<h1>Статистика гравців на картах (<?= count($rows) ?>)</h1>
<form method="get">
  <select name="map" style="width:280px"><option value="0">— усі карти —</option><?= options($maps, (string)$mapId) ?></select>
  <button class="btn">Показати</button> <a class="btn light" href="form.php">+ Додати запис</a>
</form>
<table>
  <tr><th>ID</th><th>Карта</th><th>Гравець</th><th>Герой</th><th>K</th><th>D</th><th>A</th><th>Net worth</th><th>GPM</th><th>XPM</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td>#<?= (int)$r['gameMapId'] ?> (м. <?= (int)$r['matchId'] ?>, гра <?= (int)$r['mapNumber'] ?>)</td>
      <td><?= h($r['nickname']) ?></td><td><?= h($r['hero']) ?></td><td><?= (int)$r['kills'] ?></td><td><?= (int)$r['deaths'] ?></td>
      <td><?= (int)$r['assists'] ?></td><td><?= (int)$r['netWorth'] ?></td><td><?= (int)$r['gpm'] ?></td><td><?= (int)$r['xpm'] ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Ред.</a> <?= delete_button((int)$r['id']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
