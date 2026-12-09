<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/players.php';

$id   = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT teamId, nickname, realName, steamId, dotaRole, mmr FROM Player WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch() ?: not_found('Гравця не знайдено.');
$data   = array_map('strval', $row);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data   = player_input();
    $errors = player_validate($data);
    if (!$errors) {
        try {
            $stmt = db()->prepare(
                'UPDATE Player SET teamId = :teamId, nickname = :nickname, realName = :realName,
                        steamId = :steamId, dotaRole = :dotaRole, mmr = :mmr
                  WHERE id = :id'
            );
            $stmt->execute(player_params($data) + [':id' => $id]);
            flash('ok', 'Зміни збережено.');
            redirect('index.php');
        } catch (PDOException $e) {
            if ((int)$e->errorInfo[1] !== 1062) throw $e;
            $errors['steamId'] = 'Гравець з таким Steam ID уже існує.';
        }
    }
}

$teams = teams_list();
$title = 'Редагування гравця';
require __DIR__ . '/../../src/header.php';
echo '<h1>Редагування: ' . h($row['nickname']) . '</h1>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../src/footer.php';
