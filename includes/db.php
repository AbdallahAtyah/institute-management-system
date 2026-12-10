<?php
/**
 * الملف: db.php
 * الوظيفة: الاتصال بقاعدة البيانات ودوال مساعدة (استعلام، صف واحد، قيمة واحدة، تنسيق أرقام وتواريخ).
 * الجداول: لا يخصّ جدولاً بعينه — يُستخدم من كل الصفحات.
 */
function cfg(): array {
    static $c = null;
    if ($c === null) {
        $file = dirname(__DIR__) . '/config.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo '<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><title>الإعدادات ناقصة</title>';
            echo '<div style="font-family:Tahoma;padding:2rem;line-height:1.9">';
            echo '<h3>ملف الإعدادات غير موجود</h3>';
            echo '<p>انسخ الملف <code>config.sample.php</code> إلى <code>config.php</code> وعدّل بيانات قاعدة البيانات.</p>';
            echo '</div></html>';
            exit;
        }
        $c = require $file;
    }
    return $c;
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) { return $pdo; }
    $c = cfg()['db'];
    $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4";
    $pdo = new PDO($dsn, $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}

function q(string $sql, array $p = []): PDOStatement {
    $s = db()->prepare($sql);
    $s->execute($p);
    return $s;
}
function all(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function one(string $sql, array $p = []) { $r = q($sql, $p)->fetch(); return $r === false ? null : $r; }
function val(string $sql, array $p = []) {
    $r = q($sql, $p)->fetch(PDO::FETCH_NUM);
    return $r === false ? null : $r[0];
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function num($v): string { return number_format((float)$v, 0, '.', ','); }
function money($v): string { return number_format((float)$v, 2, '.', ',') . ' ج.م'; }
function dt($v): string {
    if (!$v || $v === '0000-00-00') { return '—'; }
    $t = strtotime((string)$v);
    return $t ? date('Y-m-d', $t) : (string)$v;
}
function table_exists(string $t): bool {
    $n = val("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?", [$t]);
    return (int)$n > 0;
}
function installed(): bool {
    try { return table_exists('Student') && table_exists('User_Account'); }
    catch (Throwable $e) { return false; }
}
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = ['m' => $msg, 't' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
