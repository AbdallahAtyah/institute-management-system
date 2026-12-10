<?php
/**
 * الملف: ui.php
 * الوظيفة: هيكل الصفحة: السايدبار والهيدر والفوتر، وكروت الأرقام والبطاقات والجداول وروابط سريعة.
 * الجداول: Financial_Transaction (عدّاد الجرس فقط).
 */
$GLOBALS['charts'] = [];

function project_screens(): array {
    return [
        'financial' => ['title' => 'المدفوعات', 'icon' => 'bi-cash-coin'],
        'library'   => ['title' => 'المكتبة والكافيتريا', 'icon' => 'bi-book'],
        'employees' => ['title' => 'هيئة التدريس', 'icon' => 'bi-person-video3'],
    ];
}

function group_screen(string $group): ?string {
    $map = ['finance' => 'financial', 'library' => 'library', 'cafeteria' => 'library', 'staff' => 'employees'];
    return $map[$group] ?? null;
}

/** عناصر القائمة الجانبية بنفس ترتيب ملفات المشروع */
function nav_items(): array {
    return [
        ['dashboard',        'لوحة التحكم',            'bi-speedometer2',           'index.php'],
        ['group:students',   'الطلاب',                  'bi-people',                 'index.php?p=group&g=students'],
        ['screen:employees', 'هيئة التدريس',            'bi-person-video3',          'index.php?p=screen&s=employees'],
        ['group:academics',  'المواد الدراسية',         'bi-journal-bookmark',       'index.php?p=group&g=academics'],
        ['group:exams',      'الامتحانات',              'bi-clipboard-check',        'index.php?p=group&g=exams'],
        ['screen:financial', 'المدفوعات',               'bi-cash-coin',              'index.php?p=screen&s=financial'],
        ['screen:library',   'المكتبة والكافيتريا',     'bi-book',                   'index.php?p=screen&s=library'],
        ['group:staff',      'الإدارات والمكاتب',       'bi-building',               'index.php?p=group&g=staff'],
        ['group:facilities', 'المعاهد والمباني',        'bi-bank',                   'index.php?p=group&g=facilities'],
        ['group:training',   'التدريب والشهادات',       'bi-mortarboard',            'index.php?p=group&g=training'],
        ['group:users',      'المستخدمين والصلاحيات',   'bi-shield-lock',            'index.php?p=group&g=users'],
        ['reports',          'التقارير',                'bi-file-earmark-bar-graph', 'index.php?p=reports'],
        ['schema',           'قاموس البيانات',          'bi-diagram-3',              'index.php?p=schema'],
    ];
}

function current_key(): string {
    $p = (string)($_GET['p'] ?? '');
    if ($p === '' || $p === 'dashboard') { return 'dashboard'; }
    if ($p === 'group')  { return 'group:' . (string)($_GET['g'] ?? ''); }
    if ($p === 'screen') { return 'screen:' . (string)($_GET['s'] ?? ''); }
    if ($p === 'table')  { return 'table'; }
    return $p;
}

function page_start(string $title, string $active = '', array $crumbs = [], string $sub = ''): void {
    $app  = cfg()['app'];
    $base = 'index.php';
    $cur  = current_key();
    echo '<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"/>';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1"/>';
    echo '<title>' . e($title) . ' | ' . e($app['title']) . '</title>';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"/>';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"/>';
    echo '<link rel="stylesheet" href="assets/css/app.css?v=1.0"/></head><body><div class="layout">';

    echo '<div class="scrim" onclick="document.body.classList.remove(\'sidebar-open\')"></div>';
    echo '<aside class="sidebar" id="sidebar">';
    echo '<a class="brand" href="' . $base . '"><span class="logo"><i class="bi bi-mortarboard-fill"></i></span><span>' . e($app['title']) . '</span></a>';
    echo '<button class="side-close" type="button" aria-label="إغلاق القائمة" onclick="document.body.classList.remove(\'sidebar-open\')"><i class="bi bi-x-lg"></i></button>';
    echo '<nav class="side-nav" aria-label="القائمة الرئيسية">';
    foreach (nav_items() as $it) {
        $on = ($cur === $it[0] || ($it[0] === 'group:students' && $cur === 'table')) ? ' class="active"' : '';
        echo '<a href="' . e($it[3]) . '"' . $on . '><i class="bi ' . e($it[2]) . '"></i><span>' . e($it[1]) . '</span></a>';
    }
    echo '</nav></aside>';

    echo '<div class="main"><header class="topbar">';
    echo '<button class="nav-link border-0 bg-transparent" type="button" aria-label="القائمة" onclick="document.body.classList.toggle(\'sidebar-open\')"><i class="bi bi-list fs-5"></i></button>';
    echo '<a class="nav-link d-none d-lg-inline-flex" href="' . $base . '">الرئيسية</a>';
    echo '<a class="nav-link d-none d-lg-inline-flex" href="' . $base . '?p=screen&s=financial">المالية</a>';
    echo '<div class="ms-auto d-flex align-items-center gap-1">';
    $cnt = 0;
    try { $cnt = (int)val("SELECT COUNT(*) FROM Financial_Transaction WHERE MONTH(txn_date) = MONTH(CURDATE()) AND YEAR(txn_date) = YEAR(CURDATE())"); } catch (Throwable $ex) { }
    echo '<a class="nav-link bell" href="' . $base . '?p=screen&s=financial" aria-label="عمليات الشهر">';
    echo '<i class="bi bi-bell"></i>' . ($cnt > 0 ? '<span class="dot">' . e((string)$cnt) . '</span>' : '') . '</a>';
    echo '<span class="nav-link"><i class="bi bi-person-circle fs-5"></i><span class="d-none d-md-inline">مدير النظام</span></span>';
    echo '</div></header><div class="content">';

    echo '<div class="page-head"><div><h1>' . e($title) . '</h1>';
    if ($sub !== '') { echo '<p>' . e($sub) . '</p>'; }
    echo '</div><div class="crumbs"><a href="' . $base . '">الرئيسية</a>';
    foreach ($crumbs as $label => $href) {
        echo ' / ';
        echo $href ? '<a href="' . e($href) . '">' . e($label) . '</a>' : '<span>' . e($label) . '</span>';
    }
    echo '</div></div>';

    $f = flash();
    if ($f) {
        $cls = ($f['t'] === 'err') ? 'alert-err' : (($f['t'] === 'info') ? 'alert-info' : 'alert-ok');
        echo '<div class="alert ' . $cls . '">' . e($f['m']) . '</div>';
    }
}

function page_end(): void {
    $charts = $GLOBALS['charts'];
    echo '</div><footer class="foot"><span>مشروع المعهد — لوحة تحكم عربية</span>';
    echo '<span>' . e(cfg()['app']['name']) . ' &copy; ' . date('Y') . '</span></footer></div></div>';
    echo '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>';
    echo '<script src="assets/js/app.js?v=1.0"></script>';
    if ($charts) {
        echo '<script>window.__charts = ' . json_encode($charts, JSON_UNESCAPED_UNICODE) . ';</script>';
        echo '<script>renderCharts(window.__charts);</script>';
    }
    echo '</body></html>';
}

/** كروت الأرقام بنفس شكل small-box في ملفات المشروع */
function kpi_grid(array $kpis): void {
    echo '<div class="kpis">';
    foreach ($kpis as $k) {
        $tile = $k['tile'] ?? 'primary';
        $v = '—';
        try {
            $raw = val($k['sql']);
            $v = (($k['fmt'] ?? '') === 'money') ? num(round((float)$raw)) . ' ج.م' : num($raw);
        } catch (Throwable $ex) { $v = '—'; }
        $href = $k['href'] ?? (isset($k['link']) ? 'index.php?p=table&t=' . urlencode($k['link']) : '#');
        echo '<div class="small-box tile-' . e($tile) . '">';
        echo '<div class="num">' . $v . '</div><div class="lbl">' . e($k['label']) . '</div>';
        echo '<i class="icon bi ' . e($k['icon'] ?? 'bi-graph-up') . '"></i>';
        echo '<a class="foot" href="' . e($href) . '">تفاصيل <i class="bi bi-link-45deg"></i></a>';
        echo '</div>';
    }
    echo '</div>';
}

function chart_card(string $id, string $title, string $type, string $hint = '', string $size = 'chart', string $icon = 'bi-graph-up-arrow'): void {
    echo '<div class="card h-100"><div class="card-header"><h2 class="card-title"><i class="bi ' . e($icon) . '"></i> ' . e($title) . '</h2>';
    if ($hint !== '') { echo '<span class="hint">' . e($hint) . '</span>'; }
    echo '</div><div class="card-body"><div class="' . e($size) . '"><canvas id="' . e($id) . '" role="img" aria-label="' . e($title) . '"></canvas></div></div></div>';
}

function add_chart(string $id, string $type, array $rows, string $color = '#0ea5e9'): void {
    $labels = []; $data = [];
    foreach ($rows as $r) { $labels[] = (string)($r['label'] ?? ''); $data[] = (float)($r['v'] ?? 0); }
    $GLOBALS['charts'][] = ['id' => $id, 'type' => $type, 'labels' => $labels, 'data' => $data, 'color' => $color];
}

/** مخطط بخطين (رسوم / غرامات) زي ملف home.html */
function add_chart_series(string $id, array $labels, array $series): void {
    $GLOBALS['charts'][] = ['id' => $id, 'type' => 'line2', 'labels' => $labels, 'series' => $series];
}

function data_card(string $title, array $rows, array $cols, string $icon = 'bi-table', string $linkTable = '', string $linkLabel = 'عرض الكل', array $tags = []): void {
    echo '<div class="card h-100"><div class="card-header"><h2 class="card-title"><i class="bi ' . e($icon) . '"></i> ' . e($title) . '</h2>';
    if ($linkTable !== '') {
        echo '<a href="index.php?p=table&t=' . urlencode($linkTable) . '" class="btn btn-sm btn-outline-primary">' . e($linkLabel) . '</a>';
    }
    echo '</div><div class="card-body p-0"><div class="tbl-wrap">';
    if (!$rows) {
        echo '<div class="empty">مفيش بيانات لسه</div>';
    } else {
        echo '<table class="tbl"><thead><tr>';
        foreach ($cols as $lab) { echo '<th>' . e($lab) . '</th>'; }
        echo '</tr></thead><tbody>';
        foreach ($rows as $r) {
            echo '<tr>';
            foreach (array_keys($cols) as $key) {
                $v = $r[$key] ?? '';
                if (isset($tags[$key])) {
                    $cls = $tags[$key][(string)$v] ?? 'tag-none';
                    echo '<td><span class="tag ' . e($cls) . '">' . e((string)$v === '' ? '—' : (string)$v) . '</span></td>';
                    continue;
                }
                $isMoney = (bool)preg_match('/amount|salary|price|fees|total|cost/i', (string)$key);
                if ($isMoney && is_numeric($v)) { echo '<td class="num">' . e(money($v)) . '</td>'; continue; }
                $isDate = (bool)preg_match('/date|_at|time/i', (string)$key);
                if ($isDate) { echo '<td class="date">' . e(dt($v)) . '</td>'; continue; }
                echo '<td>' . e($v === null || $v === '' ? '—' : (string)$v) . '</td>';
            }
            echo '</tr>';
        }
        echo '</tbody></table>';
    }
    echo '</div></div></div>';
}

/** قائمة روابط سريعة بنفس شكل qlinks في ملفاته */
function qlink_card(string $title, array $items, string $icon = 'bi-grid-3x3-gap', string $note = ''): void {
    echo '<div class="card h-100"><div class="card-header"><h2 class="card-title"><i class="bi ' . e($icon) . '"></i> ' . e($title) . '</h2></div>';
    echo '<div class="card-body"><div class="qlinks">';
    foreach ($items as $label => $it) {
        echo '<a class="qlink" href="' . e($it[1]) . '"><i class="bi ' . e($it[0]) . '"></i> ' . e($label) . '</a>';
    }
    echo '</div>';
    if ($note !== '') { echo '<p class="hint" style="margin-top:.6rem">' . e($note) . '</p>'; }
    echo '</div></div>';
}
