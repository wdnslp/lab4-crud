<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$rows = db()->query('SELECT u.id, u.username, u.email, r.name AS role FROM `User` u JOIN Role r ON r.id = u.roleId ORDER BY u.id')->fetchAll();
$title = 'Користувачі';
require __DIR__ . '/../../src/header.php';
?>
<h1>Користувачі (<?= count($rows) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати користувача</a></p>
<table>
  <tr><th>ID</th><th>Логін</th><th>Email</th><th>Роль</th><th>Дії</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= (int)$r['id'] ?></td><td><?= h($r['username']) ?></td><td><?= h($r['email']) ?></td><td><?= h($r['role']) ?></td>
      <td><a class="btn light" href="form.php?id=<?= (int)$r['id'] ?>">Редагувати</a> <?= delete_button((int)$r['id']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
