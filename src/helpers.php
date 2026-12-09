<?php
declare(strict_types=1);

session_start();

/** Екранування виводу (XSS). */
function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function not_found(string $msg = 'Запис не знайдено.'): never
{
    http_response_code(404);
    exit($msg);
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Метод не дозволений.');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    $own  = $_SESSION['csrf'] ?? '';
    if (!is_string($sent) || $own === '' || !hash_equals($own, $sent)) {
        header($_SERVER['SERVER_PROTOCOL'] . ' 419 Page Expired', true, 419);
        exit('Недійсний CSRF-токен. Оновіть сторінку й повторіть дію.');
    }
}

function flash(string $type, string $text): void
{
    $_SESSION['flash'][] = ['type' => $type, 'text' => $text];
}

function take_flash(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/** Читає поля з $_POST (trim). */
function input(array $fields): array
{
    $d = [];
    foreach ($fields as $f) {
        $d[$f] = trim((string)($_POST[$f] ?? ''));
    }
    return $d;
}

function err(array $errors, string $field): string
{
    return isset($errors[$field]) ? '<div class="err-text">' . h($errors[$field]) . '</div>' : '';
}

/** Чи існує запис з таким id (перевірка FK). */
function exists(string $table, string $id): bool
{
    if (!ctype_digit($id)) {
        return false;
    }
    $st = db()->prepare("SELECT COUNT(*) FROM `$table` WHERE id = ?");   // $table — лише з коду, не з вводу
    $st->execute([(int)$id]);
    return (int)$st->fetchColumn() > 0;
}

function valid_date(string $v, string $fmt = 'Y-m-d'): bool
{
    $dt = DateTime::createFromFormat($fmt, $v);
    return $dt && $dt->format($fmt) === $v;
}

function int_in(string $v, int $min, int $max): bool
{
    return preg_match('/^-?\d+$/', $v) === 1 && (int)$v >= $min && (int)$v <= $max;
}

/** <option> для випадаючого списку. */
function options(array $rows, string $selected, string $label = 'name'): string
{
    $html = '';
    foreach ($rows as $r) {
        $sel = (string)$r['id'] === $selected ? ' selected' : '';
        $html .= '<option value="' . (int)$r['id'] . '"' . $sel . '>' . h($r[$label]) . '</option>';
    }
    return $html;
}

function delete_button(int $id, string $confirm = 'Видалити запис?'): string
{
    return '<form class="inline" method="post" action="delete.php" onsubmit="return confirm(\'' . h($confirm) . '\')">'
        . csrf_field() . '<input type="hidden" name="id" value="' . $id . '">'
        . '<button class="btn danger" type="submit">Видалити</button></form>';
}

/** Видалення з обробкою 1451 (на запис посилаються інші таблиці). */
function delete_or_forbid(string $table, string $what, string $dependents): void
{
    require_post();
    csrf_check();
    try {
        $st = db()->prepare("DELETE FROM `$table` WHERE id = ?");
        $st->execute([(int)($_POST['id'] ?? 0)]);
        flash($st->rowCount() ? 'ok' : 'err', $st->rowCount() ? "$what видалено." : "$what не знайдено.");
    } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) !== 1451) {
            throw $e;
        }
        flash('err', "Не можна видалити: на запис посилаються $dependents.");
    }
    redirect('index.php');
}

function teams_list(): array
{
    return db()->query('SELECT id, name FROM Team ORDER BY name')->fetchAll();
}
