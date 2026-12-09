<?php
declare(strict_types=1);

const DOTA_ROLES = ['Carry', 'Mid', 'Offlane', 'Support'];

function player_input(): array
{
    return input(['teamId', 'nickname', 'realName', 'steamId', 'dotaRole', 'mmr']);
}

function player_validate(array $d): array
{
    $e = [];
    if (!exists('Team', $d['teamId']))                                   $e['teamId']   = 'Оберіть існуючу команду.';
    if ($d['nickname'] === '' || mb_strlen($d['nickname']) > 100)        $e['nickname'] = 'Вкажіть нікнейм (до 100 символів).';
    if ($d['realName'] === '' || mb_strlen($d['realName']) > 100)        $e['realName'] = 'Вкажіть ім\'я (до 100 символів).';
    if (!preg_match('/^\d{17}$/', $d['steamId']))                        $e['steamId']  = 'Steam ID — 17 цифр.';
    if (!in_array($d['dotaRole'], DOTA_ROLES, true))                     $e['dotaRole'] = 'Оберіть позицію.';
    if (!int_in($d['mmr'], 0, 15000))                                    $e['mmr']      = 'MMR — ціле число 0–15000.';
    return $e;
}

function player_params(array $d): array
{
    return [':teamId' => (int)$d['teamId'], ':nickname' => $d['nickname'], ':realName' => $d['realName'],
            ':steamId' => $d['steamId'], ':dotaRole' => $d['dotaRole'], ':mmr' => (int)$d['mmr']];
}
