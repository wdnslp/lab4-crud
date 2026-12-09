<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';
delete_or_forbid('Team', 'Команду', 'гравці, матчі або карти (Player / Match / GameMap)');
