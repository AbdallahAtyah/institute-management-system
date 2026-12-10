<?php
/**
 * الملف: index.php
 * الوظيفة: نقطة الدخول وموجّه الصفحات — كل الطلبات تمر من هنا وتُحمَّل الصفحة المطلوبة.
 * الجداول: لا يتعامل مع جداول مباشرة (يستدعي الصفحات التي تتعامل معها).
 */
declare(strict_types=1);
session_start();
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/groups.php';
require __DIR__ . '/includes/ui.php';

$p = $_GET['p'] ?? 'dashboard';

try {
    if (!installed()) {
        http_response_code(500);
        echo '<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>قاعدة البيانات</title></head><body style="font-family:Tahoma;padding:2rem">';
        echo '<h3>قاعدة البيانات مش جاهزة</h3><p>الجداول مش موجودة في قاعدة البيانات الحالية.</p></body></html>';
        exit;
    }
} catch (Throwable $ex) {
    http_response_code(500);
    echo '<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>خطأ في الاتصال</title>';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"></head><body class="p-4">';
    echo '<div class="alert alert-danger"><h4>تعذّر الاتصال بقاعدة البيانات</h4><p>' . e($ex->getMessage()) . '</p>';
    echo '<p class="mb-0">تأكد من بيانات قاعدة البيانات في ملف <code>config.php</code>، ثم أعد تحميل الصفحة.</p></div>';
    echo '</body></html>';
    exit;
}

try {
    switch ($p) {
        case 'dashboard': require __DIR__ . '/pages/dashboard.php'; break;
        case 'group':     require __DIR__ . '/pages/group.php';     break;
        case 'table':     require __DIR__ . '/pages/table.php';     break;
        case 'reports':   require __DIR__ . '/pages/reports.php';   break;
        case 'schema':    require __DIR__ . '/pages/schema.php';    break;
        case 'screen':    require __DIR__ . '/pages/screen.php';    break;
        default:
            http_response_code(404);
            page_start('الصفحة غير موجودة', '', ['غير موجود' => null]);
            echo '<div class="card"><div class="card-body"><p class="mb-0">الرابط الذي طلبته غير موجود. <a href="index.php">العودة إلى لوحة التحكم</a></p></div></div>';
            page_end();
    }
} catch (Throwable $ex) {
    http_response_code(500);
    page_start('خطأ', '', ['خطأ' => null]);
    echo '<div class="card"><div class="card-body"><h4>حدث خطأ</h4><p class="mb-1">' . e($ex->getMessage()) . '</p>';
    echo '<p class="mb-0 text-muted" style="font-size:.85rem">الملف: ' . e($ex->getFile()) . ' — السطر: ' . e((string)$ex->getLine()) . '</p></div></div>';
    page_end();
}
