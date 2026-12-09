<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

$fields = ['matchId', 'mapNumber', 'radiantTeamId', 'direTeamId', 'winnerTeamId', 'durationSeconds'];
$id   = (int)($_GET['id'] ?? 0);
$data = array_fill_keys($fields, '');
if ($id) {
    $st = db()->prepare('SELECT matchId, mapNumber, radiantTeamId, direTeamId, winnerTeamId, durationSeconds FROM GameMap WHERE id = ?');
    $st->execute([$id]);
    $data = array_map('strval', $st->fetch() ?: not_found());
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input($fields);
    $match = null;
    if (ctype_digit($data['matchId'])) {
        $st = db()->prepare('SELECT team1Id, team2Id, bestOf FROM `Match` WHERE id = ?');
        $st->execute([(int)$data['matchId']]);
        $match = $st->fetch();
    }
    $teams = $match ? [(string)$match['team1Id'], (string)$match['team2Id']] : [];
    if (!$match)                                                     $errors['matchId'] = 'Оберіть існуючий матч.';
    elseif (!int_in($data['mapNumber'], 1, (int)$match['bestOf']))  $errors['mapNumber'] = 'Номер карти: 1–' . $match['bestOf'] . '.';
    if ($match && !in_array($data['radiantTeamId'], $teams, true))  $errors['radiantTeamId'] = 'Має бути команда цього матчу.';
    if ($match && !in_array($data['direTeamId'], $teams, true))     $errors['direTeamId'] = 'Має бути команда цього матчу.';
    elseif ($data['direTeamId'] === $data['radiantTeamId'])         $errors['direTeamId'] = 'Radiant і Dire мають бути різними.';
    if (!in_array($data['winnerTeamId'], [$data['radiantTeamId'], $data['direTeamId']], true) || $data['winnerTeamId'] === '')
        $errors['winnerTeamId'] = 'Переможець — Radiant або Dire.';
    if (!int_in($data['durationSeconds'], 1, 3 * 3600))              $errors['durationSeconds'] = 'Тривалість: 1–10800 секунд.';
    if (!$errors) {
        $p = [(int)$data['matchId'], (int)$data['mapNumber'], (int)$data['radiantTeamId'], (int)$data['direTeamId'],
              (int)$data['winnerTeamId'], (int)$data['durationSeconds']];
        if ($id) db()->prepare('UPDATE GameMap SET matchId=?, mapNumber=?, radiantTeamId=?, direTeamId=?, winnerTeamId=?, durationSeconds=? WHERE id=?')->execute([...$p, $id]);
        else     db()->prepare('INSERT INTO GameMap (matchId, mapNumber, radiantTeamId, direTeamId, winnerTeamId, durationSeconds) VALUES (?,?,?,?,?,?)')->execute($p);
        flash('ok', $id ? 'Карту оновлено.' : 'Карту додано.');
        redirect('index.php');
    }
}
$matches = db()->query('SELECT m.id, CONCAT("#", m.id, " ", t1.tag, " vs ", t2.tag, " (", m.stage, ")") AS name
                          FROM `Match` m JOIN Team t1 ON t1.id = m.team1Id JOIN Team t2 ON t2.id = m.team2Id ORDER BY m.id')->fetchAll();
$teams = teams_list();
$title = $id ? 'Редагування карти' : 'Нова карта';
require __DIR__ . '/../../src/header.php';
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Матч</label><select name="matchId"><option value="">— оберіть —</option><?= options($matches, $data['matchId']) ?></select><?= err($errors, 'matchId') ?>
  <label>Номер карти</label><input name="mapNumber" value="<?= h($data['mapNumber']) ?>"><?= err($errors, 'mapNumber') ?>
  <label>Radiant</label><select name="radiantTeamId"><option value="">— оберіть —</option><?= options($teams, $data['radiantTeamId']) ?></select><?= err($errors, 'radiantTeamId') ?>
  <label>Dire</label><select name="direTeamId"><option value="">— оберіть —</option><?= options($teams, $data['direTeamId']) ?></select><?= err($errors, 'direTeamId') ?>
  <label>Переможець</label><select name="winnerTeamId"><option value="">— оберіть —</option><?= options($teams, $data['winnerTeamId']) ?></select><?= err($errors, 'winnerTeamId') ?>
  <label>Тривалість, с</label><input name="durationSeconds" value="<?= h($data['durationSeconds']) ?>"><?= err($errors, 'durationSeconds') ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
