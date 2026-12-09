<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

require_post();
csrf_check();

$id  = (int)($_POST['id'] ?? 0);
$pdo = db();
try {
    $pdo->beginTransaction();
    $pdo->prepare('UPDATE Team SET captainId = NULL WHERE captainId = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM PlayerGameStat WHERE playerId = ?')->execute([$id]);
    $del = $pdo->prepare('DELETE FROM Player WHERE id = ?');
    $del->execute([$id]);
    $pdo->commit();
    flash($del->rowCount() ? 'ok' : 'err', $del->rowCount() ? 'Гравця та його статистику видалено.' : 'Гравця не знайдено.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('err', 'Не вдалося видалити: ' . $e->getMessage());
}
redirect('index.php');
