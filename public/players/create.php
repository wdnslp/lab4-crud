<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/players.php';

$data   = array_fill_keys(['teamId', 'nickname', 'realName', 'steamId', 'dotaRole', 'mmr'], '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data   = player_input();
    $errors = player_validate($data);
    if (!$errors) {
        try {
            $stmt = db()->prepare(
                'INSERT INTO Player (teamId, nickname, realName, steamId, dotaRole, mmr)
                 VALUES (:teamId, :nickname, :realName, :steamId, :dotaRole, :mmr)'
            );
            $stmt->execute(player_params($data));
            flash('ok', 'Гравця додано (ID ' . db()->lastInsertId() . ').');
            redirect('index.php');
        } catch (PDOException $e) {
            if ((int)$e->errorInfo[1] !== 1062) throw $e;
            $errors['steamId'] = 'Гравець з таким Steam ID уже існує.';
        }
    }
}

$teams = teams_list();
$title = 'Новий гравець';
require __DIR__ . '/../../src/header.php';
echo '<h1>Новий гравець</h1>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../src/footer.php';
