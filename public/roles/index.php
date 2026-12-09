<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$rows = db()->query('SELECT r.id, r.name, COUNT(u.id) AS users FROM Role r LEFT JOIN `User` u ON u.roleId = r.id
                      GROUP BY r.id, r.name ORDER BY r.id')->fetchAll();
$title = 'Ролі';
require __DIR__ . '/../../src/header.php';
?>
<h1>Ролі (<?= count($rows) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати роль</a></p>
<table>
  <tr><th>ID</th><th>Назва</th><th>Користувачів</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td><?= h($r['name']) ?></td><td><?= (int)$r['users'] ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Редагувати</a> <?= delete_button((int)$r['id']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
