<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

function slugify(string $text): string {
    $text = trim($text);
    $text = preg_replace('/[^\p{L}\p{Nd}]+/u', '-', $text) ?? '';
    $text = trim($text, '-');
    $text = mb_strtolower($text, 'UTF-8');
    return $text === '' ? 'post-'.time() : $text;
}

function unique_slug(PDO $pdo, string $table, string $slug, ?int $ignoreId=null): string {
    if (!in_array($table, ['posts','categories','tags'], true)) throw new InvalidArgumentException('Bad table');
    $base = $slug; $i = 1;
    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = ?";
        $p = [$slug];
        if ($ignoreId !== null) { $sql .= " AND id <> ?"; $p[] = $ignoreId; }
        $st = $pdo->prepare($sql); $st->execute($p);
        if ($st->fetchColumn() === false) return $slug;
        $slug = $base.'-'.$i++;
    }
}

function get_setting(string $key, ?string $default=null): ?string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT setting_key,setting_value FROM settings')->fetchAll() as $r)
            $cache[$r['setting_key']] = $r['setting_value'];
    }
    return $cache[$key] ?? $default;
}

function format_date(?string $dt, string $fmt='j M Y'): string {
    if (!$dt) return '';
    $ts = strtotime($dt); return $ts ? date($fmt, $ts) : '';
}

function excerpt_of(string $html, int $len=180): string {
    $t = trim(strip_tags($html));
    return mb_strlen($t) <= $len ? $t : mb_substr($t,0,$len-1).'…';
}

function is_logged_in(): bool { return !empty($_SESSION['admin_id']); }

function require_admin(): void {
    if (!is_logged_in()) { header('Location: '.SITE_URL.'admin/login.php'); exit; }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function csrf_check(): void {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'],$t)) {
        http_response_code(419); exit('CSRF validation failed.');
    }
}
function redirect(string $u): never { header('Location: '.$u); exit; }
