<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$fields = ['gameMapId', 'playerId', 'heroId', 'kills', 'deaths', 'assists', 'netWorth', 'gpm', 'xpm'];
$id   = (int)($_GET['id'] ?? 0);
$data = array_fill_keys($fields, '');
if ($id) {
    $st = db()->prepare('SELECT gameMapId, playerId, heroId, kills, deaths, assists, netWorth, gpm, xpm FROM PlayerGameStat WHERE id = ?');
    $st->execute([$id]);
    $data = array_map('strval', $st->fetch() ?: not_found());
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input($fields);
    if (!exists('GameMap', $data['gameMapId'])) $errors['gameMapId'] = 'Оберіть існуючу карту.';
    if (!exists('Player', $data['playerId']))   $errors['playerId'] = 'Оберіть існуючого гравця.';
    if (!exists('Hero', $data['heroId']))       $errors['heroId'] = 'Оберіть існуючого героя.';
    foreach (['kills', 'deaths', 'assists', 'gpm', 'xpm'] as $f) {
        if (!int_in($data[$f], 0, 5000)) $errors[$f] = 'Ціле число 0–5000.';
    }
    if (!int_in($data['netWorth'], 0, 200000)) $errors['netWorth'] = 'Ціле число 0–200000.';
    if (!$errors) {
        $dup = db()->prepare('SELECT COUNT(*) FROM PlayerGameStat WHERE gameMapId = ? AND playerId = ? AND id <> ?');
        $dup->execute([(int)$data['gameMapId'], (int)$data['playerId'], $id]);
        if ($dup->fetchColumn()) $errors['playerId'] = 'Для цього гравця на цій карті статистика вже є.';
    }
    if (!$errors) {
        $p = array_map('intval', array_values($data));
        if ($id) db()->prepare('UPDATE PlayerGameStat SET gameMapId=?, playerId=?, heroId=?, kills=?, deaths=?, assists=?, netWorth=?, gpm=?, xpm=? WHERE id=?')->execute([...$p, $id]);
        else     db()->prepare('INSERT INTO PlayerGameStat (gameMapId, playerId, heroId, kills, deaths, assists, netWorth, gpm, xpm) VALUES (?,?,?,?,?,?,?,?,?)')->execute($p);
        flash('ok', $id ? 'Запис оновлено.' : 'Запис додано.');
        redirect('index.php');
    }
}
$maps    = db()->query('SELECT id, CONCAT("Карта #", id, " (матч #", matchId, ", гра ", mapNumber, ")") AS name FROM GameMap ORDER BY id')->fetchAll();
$players = db()->query('SELECT p.id, CONCAT(p.nickname, " (", t.tag, ")") AS name FROM Player p JOIN Team t ON t.id = p.teamId ORDER BY p.nickname')->fetchAll();
$heroes  = db()->query('SELECT id, localizedName AS name FROM Hero ORDER BY localizedName')->fetchAll();
$title = $id ? 'Редагування статистики' : 'Новий запис статистики';
require __DIR__ . '/../../src/header.php';
$labels = ['kills' => 'Вбивства', 'deaths' => 'Смерті', 'assists' => 'Допомоги', 'netWorth' => 'Net worth', 'gpm' => 'GPM', 'xpm' => 'XPM'];
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Карта</label><select name="gameMapId"><option value="">— оберіть —</option><?= options($maps, $data['gameMapId']) ?></select><?= err($errors, 'gameMapId') ?>
  <label>Гравець</label><select name="playerId"><option value="">— оберіть —</option><?= options($players, $data['playerId']) ?></select><?= err($errors, 'playerId') ?>
  <label>Герой</label><select name="heroId"><option value="">— оберіть —</option><?= options($heroes, $data['heroId']) ?></select><?= err($errors, 'heroId') ?>
  <?php foreach ($labels as $f => $l): ?>
    <label><?= $l ?></label><input name="<?= $f ?>" value="<?= h($data[$f]) ?>"><?= err($errors, $f) ?>
  <?php endforeach; ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
