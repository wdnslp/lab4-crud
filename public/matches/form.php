<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

const M_STATUSES = ['Scheduled', 'Live', 'Finished'];
const M_STAGES   = ['Group Stage', 'Quarterfinal', 'Semifinal', 'Final'];
$fields = ['tournamentId', 'team1Id', 'team2Id', 'winnerTeamId', 'bestOf', 'stage', 'status', 'scheduledAt'];

$id   = (int)($_GET['id'] ?? 0);
$data = array_fill_keys($fields, '');
if ($id) {
    $st = db()->prepare('SELECT tournamentId, team1Id, team2Id, winnerTeamId, bestOf, stage, status,
                                DATE_FORMAT(scheduledAt, "%Y-%m-%dT%H:%i") AS scheduledAt FROM `Match` WHERE id = ?');
    $st->execute([$id]);
    $data = array_map('strval', $st->fetch() ?: not_found());
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input($fields);
    if (!exists('Tournament', $data['tournamentId']))   $errors['tournamentId'] = 'Оберіть існуючий турнір.';
    if (!exists('Team', $data['team1Id']))              $errors['team1Id'] = 'Оберіть команду.';
    if (!exists('Team', $data['team2Id']))              $errors['team2Id'] = 'Оберіть команду.';
    elseif ($data['team1Id'] === $data['team2Id'])      $errors['team2Id'] = 'Команда не може грати сама з собою.';
    if ($data['winnerTeamId'] !== '' && !in_array($data['winnerTeamId'], [$data['team1Id'], $data['team2Id']], true))
        $errors['winnerTeamId'] = 'Переможець — одна з команд матчу.';
    if (!in_array($data['bestOf'], ['1', '3', '5'], true)) $errors['bestOf'] = 'BO: 1, 3 або 5.';
    if (!in_array($data['stage'], M_STAGES, true))      $errors['stage'] = 'Оберіть стадію.';
    if (!in_array($data['status'], M_STATUSES, true))   $errors['status'] = 'Оберіть статус.';
    if (!valid_date($data['scheduledAt'], 'Y-m-d\TH:i')) $errors['scheduledAt'] = 'Некоректні дата й час.';

    if (!$errors) {
        $p = [':t' => (int)$data['tournamentId'], ':a' => (int)$data['team1Id'], ':b' => (int)$data['team2Id'],
              ':w' => $data['winnerTeamId'] === '' ? null : (int)$data['winnerTeamId'], ':bo' => (int)$data['bestOf'],
              ':stage' => $data['stage'], ':status' => $data['status'], ':at' => str_replace('T', ' ', $data['scheduledAt']) . ':00'];
        if ($id) {
            db()->prepare('UPDATE `Match` SET tournamentId=:t, team1Id=:a, team2Id=:b, winnerTeamId=:w, bestOf=:bo,
                           stage=:stage, status=:status, scheduledAt=:at WHERE id=:id')->execute($p + [':id' => $id]);
        } else {
            db()->prepare('INSERT INTO `Match` (tournamentId, team1Id, team2Id, winnerTeamId, bestOf, stage, status, scheduledAt)
                           VALUES (:t, :a, :b, :w, :bo, :stage, :status, :at)')->execute($p);
        }
        flash('ok', $id ? 'Матч оновлено.' : 'Матч додано.');
        redirect('index.php');
    }
}
$tournaments = db()->query('SELECT id, title FROM Tournament ORDER BY startDate')->fetchAll();
$teams = teams_list();
$title = $id ? "Редагування матчу #$id" : 'Новий матч';
require __DIR__ . '/../../src/header.php';
$sel = fn(array $list, string $v) => implode('', array_map(fn($x) => '<option' . ($x === $v ? ' selected' : '') . '>' . $x . '</option>', $list));
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Турнір</label><select name="tournamentId"><option value="">— оберіть —</option><?= options($tournaments, $data['tournamentId'], 'title') ?></select><?= err($errors, 'tournamentId') ?>
  <label>Команда 1</label><select name="team1Id"><option value="">— оберіть —</option><?= options($teams, $data['team1Id']) ?></select><?= err($errors, 'team1Id') ?>
  <label>Команда 2</label><select name="team2Id"><option value="">— оберіть —</option><?= options($teams, $data['team2Id']) ?></select><?= err($errors, 'team2Id') ?>
  <label>Переможець</label><select name="winnerTeamId"><option value="">— ще не визначено —</option><?= options($teams, $data['winnerTeamId']) ?></select><?= err($errors, 'winnerTeamId') ?>
  <label>Формат серії (Best of)</label><select name="bestOf"><option value="">—</option><?= $sel(['1', '3', '5'], $data['bestOf']) ?></select><?= err($errors, 'bestOf') ?>
  <label>Стадія</label><select name="stage"><option value="">— оберіть —</option><?= $sel(M_STAGES, $data['stage']) ?></select><?= err($errors, 'stage') ?>
  <label>Статус</label><select name="status"><option value="">— оберіть —</option><?= $sel(M_STATUSES, $data['status']) ?></select><?= err($errors, 'status') ?>
  <label>Дата й час</label><input type="datetime-local" name="scheduledAt" value="<?= h($data['scheduledAt']) ?>"><?= err($errors, 'scheduledAt') ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php if ($id): ?>
<h2>Перевірка транзакції</h2>
<form method="post" action="delete.php" onsubmit="return confirm('Імітувати збій під час видалення?')">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="simulate_error" value="1">
  <button class="btn danger">Видалити зі збоєм (перевірка rollBack)</button>
</form>
<?php endif; ?>
<?php require __DIR__ . '/../../src/footer.php'; ?>
