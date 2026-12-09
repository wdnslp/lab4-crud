<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';
delete_or_forbid('GameMap', 'Карту', 'записи статистики гравців (PlayerGameStat)');
