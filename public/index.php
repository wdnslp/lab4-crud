<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$sections = ['Tournament' => ['/tournaments/', 'Турніри'], 'Team' => ['/teams/', 'Команди'], 'Player' => ['/players/', 'Гравці'],
             'Match' => ['/matches/', 'Матчі'], 'GameMap' => ['/maps/', 'Карти'], 'PlayerGameStat' => ['/stats/', 'Статистика'],
             'Hero' => ['/heroes/', 'Герої'], 'User' => ['/users/', 'Користувачі'], 'Role' => ['/roles/', 'Ролі']];
$title = 'Головна';
require __DIR__ . '/../src/header.php';
?>
<h1>Веб-портал чемпіонату з Dota 2 — CRUD</h1>
<div class="cards">
<?php foreach ($sections as $table => [$url, $label]): ?>
  <a class="card" href="<?= $url ?>" style="text-decoration:none;color:inherit">
    <b><?= (int)db()->query("SELECT COUNT(*) FROM `$table`")->fetchColumn() ?></b><?= h($label) ?> <small>(<?= $table ?>)</small></a>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/../src/footer.php'; ?>
