<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$q       = trim((string)($_GET['q'] ?? ''));
$like    = '%' . $q . '%';

$stmt = db()->prepare('SELECT COUNT(*) FROM Player p WHERE p.nickname LIKE :q1 OR p.realName LIKE :q2');
$stmt->execute([':q1' => $like, ':q2' => $like]);
$total = (int)$stmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page  = min($page, $pages);

$stmt = db()->prepare(
    'SELECT p.id, p.nickname, p.realName, p.steamId, p.dotaRole, p.mmr, t.name AS team
       FROM Player p
       JOIN Team t ON t.id = p.teamId
      WHERE p.nickname LIKE :q1 OR p.realName LIKE :q2
      ORDER BY p.nickname
      LIMIT :limit OFFSET :offset'
);
$stmt->bindValue(':q1', $like);
$stmt->bindValue(':q2', $like);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$title = 'Гравці';
require __DIR__ . '/../../src/header.php';
?>
<h1>Гравці (<?= $total ?>)</h1>
<form method="get">
  <input name="q" value="<?= h($q) ?>" placeholder="Пошук за нікнеймом або ім'ям…" style="width:280px">
  <button class="btn" type="submit">Знайти</button>
  <a class="btn light" href="create.php">+ Додати гравця</a>
</form>
<table>
  <tr><th>ID</th><th>Нікнейм</th><th>Ім'я</th><th>Команда</th><th>Позиція</th><th>MMR</th><th>Steam ID</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= (int)$r['id'] ?></td><td><?= h($r['nickname']) ?></td><td><?= h($r['realName']) ?></td>
    <td><?= h($r['team']) ?></td><td><?= h($r['dotaRole']) ?></td><td><?= (int)$r['mmr'] ?></td><td><?= h($r['steamId']) ?></td>
    <td><a class="btn light" href="edit.php?id=<?= (int)$r['id'] ?>">Редагувати</a>
        <?= delete_button((int)$r['id'], 'Видалити гравця разом з його статистикою?') ?></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8">Нічого не знайдено.</td></tr><?php endif; ?>
</table>
<p class="pager">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <?php if ($i === $page): ?><strong>[<?= $i ?>]</strong>
    <?php else: ?><a href="?page=<?= $i ?>&amp;q=<?= urlencode($q) ?>"><?= $i ?></a><?php endif; ?>
  <?php endfor; ?>
</p>
<?php require __DIR__ . '/../../src/footer.php'; ?>
