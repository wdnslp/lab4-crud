<?php /** @var array $data @var array $errors @var array $teams */ ?>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <label for="nickname">Нікнейм</label>
  <input id="nickname" name="nickname" value="<?= h($data['nickname']) ?>"><?= err($errors, 'nickname') ?>
  <label for="realName">Справжнє ім'я</label>
  <input id="realName" name="realName" value="<?= h($data['realName']) ?>"><?= err($errors, 'realName') ?>
  <label for="teamId">Команда</label>
  <select id="teamId" name="teamId"><option value="">— оберіть —</option><?= options($teams, $data['teamId']) ?></select><?= err($errors, 'teamId') ?>
  <label for="dotaRole">Позиція</label>
  <select id="dotaRole" name="dotaRole"><option value="">— оберіть —</option>
    <?php foreach (DOTA_ROLES as $r): ?><option<?= $r === $data['dotaRole'] ? ' selected' : '' ?>><?= $r ?></option><?php endforeach; ?>
  </select><?= err($errors, 'dotaRole') ?>
  <label for="mmr">MMR</label>
  <input id="mmr" name="mmr" value="<?= h($data['mmr']) ?>"><?= err($errors, 'mmr') ?>
  <label for="steamId">Steam ID (унікальний)</label>
  <input id="steamId" name="steamId" value="<?= h($data['steamId']) ?>"><?= err($errors, 'steamId') ?>
  <p style="margin-top:18px"><button class="btn" type="submit">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
