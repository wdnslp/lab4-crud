<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

const T_STATUSES = ['Upcoming', 'Ongoing', 'Finished'];
const T_FORMATS  = ['Single Elimination', 'Double Elimination', 'Group Stage', 'Round Robin'];
$fields = ['title', 'prizePool', 'format', 'startDate', 'endDate', 'status'];

$id   = (int)($_GET['id'] ?? 0);
$data = array_fill_keys($fields, '');
if ($id) {
    $st = db()->prepare('SELECT title, prizePool, format, startDate, endDate, status FROM Tournament WHERE id = ?');
    $st->execute([$id]);
    $data = array_map('strval', $st->fetch() ?: not_found());
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = input($fields);
    if ($data['title'] === '' || mb_strlen($data['title']) > 100)          $errors['title'] = 'Вкажіть назву (до 100 символів).';
    if (!is_numeric($data['prizePool']) || $data['prizePool'] < 0 || $data['prizePool'] >= 1e10) $errors['prizePool'] = 'Призовий фонд — число ≥ 0.';
    if (!in_array($data['format'], T_FORMATS, true))                        $errors['format'] = 'Оберіть формат.';
    if (!valid_date($data['startDate']))                                    $errors['startDate'] = 'Некоректна дата.';
    if (!valid_date($data['endDate']) || $data['endDate'] < $data['startDate']) $errors['endDate'] = 'Дата закінчення не раніше початку.';
    if (!in_array($data['status'], T_STATUSES, true))                       $errors['status'] = 'Оберіть статус.';

    if (!$errors) {
        $p = [':title' => $data['title'], ':prize' => $data['prizePool'], ':format' => $data['format'],
              ':start' => $data['startDate'], ':end' => $data['endDate'], ':status' => $data['status']];
        if ($id) {
            db()->prepare('UPDATE Tournament SET title=:title, prizePool=:prize, format=:format, startDate=:start,
                           endDate=:end, status=:status WHERE id=:id')->execute($p + [':id' => $id]);
        } else {
            db()->prepare('INSERT INTO Tournament (title, prizePool, format, startDate, endDate, status)
                           VALUES (:title, :prize, :format, :start, :end, :status)')->execute($p);
        }
        flash('ok', $id ? 'Турнір оновлено.' : 'Турнір додано.');
        redirect('index.php');
    }
}
$title = $id ? 'Редагування турніру' : 'Новий турнір';
require __DIR__ . '/../../src/header.php';
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label>Назва</label><input name="title" value="<?= h($data['title']) ?>"><?= err($errors, 'title') ?>
  <label>Призовий фонд, $</label><input name="prizePool" value="<?= h($data['prizePool']) ?>"><?= err($errors, 'prizePool') ?>
  <label>Формат</label><select name="format"><option value="">— оберіть —</option>
    <?php foreach (T_FORMATS as $f): ?><option<?= $f === $data['format'] ? ' selected' : '' ?>><?= $f ?></option><?php endforeach; ?></select><?= err($errors, 'format') ?>
  <label>Початок</label><input type="date" name="startDate" value="<?= h($data['startDate']) ?>"><?= err($errors, 'startDate') ?>
  <label>Кінець</label><input type="date" name="endDate" value="<?= h($data['endDate']) ?>"><?= err($errors, 'endDate') ?>
  <label>Статус</label><select name="status"><option value="">— оберіть —</option>
    <?php foreach (T_STATUSES as $s): ?><option<?= $s === $data['status'] ? ' selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><?= err($errors, 'status') ?>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
