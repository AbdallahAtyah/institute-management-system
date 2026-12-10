<?php
/**
 * الملف: schema.php
 * الوظيفة: قاموس البيانات: كل جدول وأعمدته ومفاتيحه الأساسية والخارجية.
 * الجداول: information_schema (بنية القاعدة، بدون بيانات).
 */
page_start('قاموس البيانات', 'schema', ['قاموس البيانات' => null], 'كل جدول وأعمدته ومفاتيحه، مرتبة حسب المجموعة');

$tableCount = (int)val("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE'");
$fkCount = (int)val("SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL");
$colCount = (int)val("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()");

echo '<div class="kpis">';
foreach ([
    ['الجداول', $tableCount, 'bi-table', 'primary'],
    ['الأعمدة', $colCount, 'bi-list-columns', 'success'],
    ['العلاقات (مفاتيح خارجية)', $fkCount, 'bi-diagram-3', 'warning'],
    ['المجموعات', count($GROUPS), 'bi-grid-3x3-gap', 'info'],
] as $k) {
    echo '<div class="small-box tile-' . $k[3] . '"><div class="num">' . num($k[1]) . '</div><div class="lbl">' . e($k[0]) . '</div>';
    echo '<i class="icon bi ' . $k[2] . '"></i></div>';
}
echo '</div>';

foreach ($GROUPS as $gk => $g) {
    echo '<div class="card mb-3"><div class="card-header"><h2 class="card-title"><i class="bi ' . e($g['icon']) . '"></i> ' . e($g['title']) . '</h2>';
    echo '<a class="btn btn-sm btn-outline-primary" href="index.php?p=group&g=' . e(urlencode($gk)) . '">لوحة المجموعة</a></div>';
    echo '<div class="card-body"><div class="dd">';
    foreach ($g['tables'] as $t) {
        $cols = [];
        $fks = [];
        $rows = 0;
        try {
            $cols = all("SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, COLUMN_DEFAULT FROM information_schema.COLUMNS
                         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION", [$t]);
            $fks = all("SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE
                        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL", [$t]);
            $rows = (int)val('SELECT COUNT(*) FROM `' . $t . '`');
        } catch (Throwable $ex) { }
        $fkmap = [];
        foreach ($fks as $f) { $fkmap[$f['COLUMN_NAME']] = $f['REFERENCED_TABLE_NAME'] . '.' . $f['REFERENCED_COLUMN_NAME']; }
        echo '<h3 style="font-size:1rem;color:var(--ink);margin:1rem 0 .4rem">' . e($t);
        echo ' <span class="badge-soft">' . num($rows) . ' سجل</span> ';
        echo '<a class="badge-soft mut" href="index.php?p=table&t=' . e(urlencode($t)) . '">فتح</a></h3>';
        echo '<table><thead><tr><th>العمود</th><th>النوع</th><th>إجباري</th><th>المفتاح</th><th>العلاقة</th></tr></thead><tbody>';
        foreach ($cols as $c) {
            $key = '';
            if ($c['COLUMN_KEY'] === 'PRI') { $key = '<code class="pk">PK</code>'; }
            elseif ($c['COLUMN_KEY'] === 'UNI') { $key = '<code class="pk">UNIQUE</code>'; }
            elseif ($c['COLUMN_KEY'] === 'MUL') { $key = '<code class="pk">INDEX</code>'; }
            $rel = isset($fkmap[$c['COLUMN_NAME']]) ? '<code class="fk">' . e($fkmap[$c['COLUMN_NAME']]) . '</code>' : '';
            echo '<tr><td><strong>' . e($c['COLUMN_NAME']) . '</strong></td><td>' . e($c['COLUMN_TYPE']) . '</td>';
            echo '<td>' . ($c['IS_NULLABLE'] === 'NO' ? 'نعم' : 'لا') . '</td><td>' . $key . '</td><td>' . $rel . '</td></tr>';
        }
        echo '</tbody></table>';
    }
    echo '</div></div></div>';
}
page_end();
