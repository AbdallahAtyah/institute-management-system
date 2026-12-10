<?php
/**
 * الملف: group.php
 * الوظيفة: لوحة تحكم أي مجموعة جداول: مؤشراتها ومخططاتها وجداولها وأحدث سجلاتها.
 * الجداول: جداول المجموعة المطلوبة (أسماؤها في includes/groups.php).
 */
global $GROUPS;
$gk = $_GET['g'] ?? '';
if (!isset($GROUPS[$gk])) {
    http_response_code(404);
    page_start('مجموعة غير معروفة', '', ['غير موجود' => null]);
    echo '<div class="card"><div class="card-body">المجموعة المطلوبة غير موجودة. <a href="index.php">العودة</a></div></div>';
    page_end();
    return;
}
$g = $GROUPS[$gk];
page_start($g['title'], $gk, [$g['title'] => null], $g['desc']);

kpi_grid($g['kpis']);

$scKey = group_screen($gk);
if ($scKey !== null) {
    $sc = project_screens()[$scKey];
    echo '<div class="alert alert-info d-flex align-items-center gap-2">';
    echo '<i class="bi ' . e($sc['icon']) . '"></i><span>نفس البيانات لها شاشة جاهزة بنفس تصميم ملفاتك:</span>';
    echo '<a class="btn btn-sm btn-primary" href="index.php?p=screen&s=' . e(urlencode($scKey)) . '">' . e($sc['title']) . '</a></div>';
}

$charts = $g['charts'] ?? [];
$n = count($charts);
if ($n > 0) {
    $width = ($n === 1) ? 12 : (($n === 2) ? 6 : 4);
    echo '<div class="row g-3">';
    foreach ($charts as $i => $c) {
        $id = 'gc-' . $i;
        echo '<div class="col-lg-' . $width . '">';
        chart_card($id, $c['title'], $c['type'], '', 'chart-sm');
        $rows = [];
        try { $rows = all($c['sql']); } catch (Throwable $ex) { }
        add_chart($id, $c['type'], $rows, $g['color']);
        echo '</div>';
    }
    echo '</div>';
}

// جداول المجموعة
echo '<div class="row g-3 mt-1"><div class="col-lg-5"><div class="card h-100">';
echo '<div class="card-header"><h2 class="card-title"><i class="bi bi-database"></i> جداول المجموعة</h2><span class="hint">' . num(count($g['tables'])) . ' جدول</span></div>';
echo '<div class="card-body p-0"><div class="tbl-wrap sm"><table class="tbl"><thead><tr><th>الجدول</th><th>عدد السجلات</th><th></th></tr></thead><tbody>';
foreach ($g['tables'] as $t) {
    $cnt = '—';
    try { $cnt = num(val('SELECT COUNT(*) FROM `' . $t . '`')); } catch (Throwable $ex) { }
    echo '<tr><td><strong>' . e($t) . '</strong></td><td class="num">' . e($cnt) . '</td>';
    echo '<td class="acts"><a class="btn btn-sm btn-outline-primary" href="index.php?p=table&t=' . urlencode($t) . '">عرض</a>';
    echo '<a class="btn btn-sm btn-primary" href="index.php?p=table&t=' . urlencode($t) . '&action=new">إضافة</a></td></tr>';
}
echo '</tbody></table></div></div></div></div>';

// أحدث البيانات
$recent = $g['recent'] ?? null;
if ($recent) {
    echo '<div class="col-lg-7">';
    $rows = [];
    try { $rows = all($recent['sql']); } catch (Throwable $ex) { }
    data_card($recent['title'], $rows, $recent['cols'], 'bi-clock-history', $recent['table']);
    echo '</div>';
}
echo '</div>';

// روابط الجداول
$links = [];
foreach ($g['tables'] as $t) {
    $cnt = '—';
    try { $cnt = num(val('SELECT COUNT(*) FROM `' . $t . '`')); } catch (Throwable $ex) { }
    $links[$t . ' (' . $cnt . ')'] = ['bi-table', 'index.php?p=table&t=' . urlencode($t)];
}
echo '<div class="row g-3 mt-1"><div class="col-lg-6">';
qlink_card('جداول المجموعة', $links, 'bi-database', num(count($g['tables'])) . ' جدول في المجموعة.');
echo '</div><div class="col-lg-6">';
qlink_card('شاشات جاهزة', [
    'شاشة المدفوعات'      => ['bi-cash-coin', 'index.php?p=screen&s=financial'],
    'هيئة التدريس'        => ['bi-person-video3', 'index.php?p=screen&s=employees'],
    'المكتبة والكافيتريا' => ['bi-book', 'index.php?p=screen&s=library'],
    'قاموس البيانات'      => ['bi-diagram-3', 'index.php?p=schema'],
    'التقارير'            => ['bi-file-earmark-bar-graph', 'index.php?p=reports'],
], 'bi-window', 'كل شاشة بتقرأ من نفس الجداول.');
echo '</div></div>';

page_end();
