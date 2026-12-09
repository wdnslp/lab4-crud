<?php /** @var string $title */
$nav = ['/tournaments/' => 'Турніри', '/teams/' => 'Команди', '/players/' => 'Гравці', '/matches/' => 'Матчі',
        '/maps/' => 'Карти', '/stats/' => 'Статистика', '/heroes/' => 'Герої', '/users/' => 'Користувачі', '/roles/' => 'Ролі'];
$cur = '/' . explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'))[0] . '/';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title) ?> — Dota 2 Championship CRUD</title>
  <style>
    body{font-family:"Segoe UI",Arial,sans-serif;margin:0;color:#1a1a1a;background:#fff}
    header{background:#7a1010;color:#fff;padding:12px 24px}
    header .brand{color:#fff;text-decoration:none;font-weight:700;font-size:18px;margin-right:18px}
    nav{display:inline}
    nav a{color:#f3d7d7;text-decoration:none;margin-right:12px}
    nav a.active,nav a:hover{color:#fff;text-decoration:underline}
    main{max-width:1100px;margin:22px auto;padding:0 20px}
    h1{color:#7a1010;border-left:5px solid #c9a227;padding-left:12px;font-size:24px}
    table{width:100%;border-collapse:collapse;margin:14px 0}
    th,td{border:1px solid #d6d6d6;padding:6px 9px;text-align:left;font-size:14px}
    th{background:#2b2b2b;color:#fff}
    tr:nth-child(even) td{background:#f6f4f0}
    .btn{display:inline-block;background:#1f5f99;color:#fff;border:0;border-radius:6px;padding:6px 12px;text-decoration:none;cursor:pointer;font-size:14px}
    .btn.danger{background:#b3261e}.btn.light{background:#f4f4f4;color:#333;border:1px solid #ccc}
    label{display:block;margin:10px 0 4px;font-weight:700}
    input,select{padding:7px;width:100%;max-width:420px;border:1px solid #999;border-radius:6px;font-size:14px;box-sizing:border-box}
    .flash{padding:10px 14px;border-radius:6px;margin:12px 0}
    .flash.ok{background:#ddefe3;color:#1e7a44}.flash.err{background:#fbe3e1;color:#8c1d18}
    .err-text{color:#b3261e;font-size:13px}
    form.inline{display:inline}
    .pager a,.pager strong{margin-right:8px}
    .cards{display:flex;flex-wrap:wrap;gap:12px}.card{border:1px solid #ddd;border-radius:8px;padding:12px 18px;min-width:150px}
    .card b{font-size:24px;color:#7a1010;display:block}
  </style>
</head>
<body>
<header>
  <a class="brand" href="/">Dota 2 Championship</a>
  <nav><?php foreach ($nav as $url => $label): ?><a href="<?= $url ?>"<?= $cur === $url ? ' class="active"' : '' ?>><?= $label ?></a><?php endforeach; ?></nav>
</header>
<main>
<?php foreach (take_flash() as $f): ?>
  <div class="flash <?= $f['type'] === 'ok' ? 'ok' : 'err' ?>"><?= h($f['text']) ?></div>
<?php endforeach; ?>
