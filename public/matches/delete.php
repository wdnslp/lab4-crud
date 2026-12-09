<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

require_post();
csrf_check();

$id  = (int)($_POST['id'] ?? 0);
$pdo = db();
try {
    $pdo->beginTransaction();
    $st = $pdo->prepare('DELETE s FROM PlayerGameStat s JOIN GameMap g ON g.id = s.gameMapId WHERE g.matchId = ?');
    $st->execute([$id]);
    $stats = $st->rowCount();
    $st = $pdo->prepare('DELETE FROM GameMap WHERE matchId = ?');
    $st->execute([$id]);
    $maps = $st->rowCount();
    if (!empty($_POST['simulate_error'])) {
        throw new RuntimeException("імітований збій після видалення $maps карт і $stats рядків статистики");
    }
    $del = $pdo->prepare('DELETE FROM `Match` WHERE id = ?');
    $del->execute([$id]);
    $pdo->commit();
    flash($del->rowCount() ? 'ok' : 'err',
          $del->rowCount() ? "Матч видалено (карт: $maps, рядків статистики: $stats)." : 'Матч не знайдено.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('err', 'Транзакцію відкочено: ' . $e->getMessage() . '. Дані не змінено.');
}
redirect('index.php');
