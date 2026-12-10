<?php
/**
 * الملف: dashboard.php
 * الوظيفة: لوحة التحكم الرئيسية: كروت الأرقام، المدفوعات الشهرية، توزيع الطلاب على الأقسام، آخر العمليات.
 * الجداول: Student, Doctor, Course, Exam, Financial_Transaction, Employee, Department.
 */
page_start('لوحة التحكم', 'dashboard', ['لوحة التحكم' => null], 'نظرة سريعة على أرقام المعهد وآخر العمليات المالية');

$kpis = [
    ['label' => 'الطلاب',          'sql' => 'SELECT COUNT(*) FROM Student', 'icon' => 'bi-people-fill',            'tile' => 'primary', 'href' => 'index.php?p=group&g=students'],
    ['label' => 'هيئة التدريس',    'sql' => 'SELECT COUNT(*) FROM Doctor',  'icon' => 'bi-person-video3',          'tile' => 'success', 'href' => 'index.php?p=screen&s=employees'],
    ['label' => 'المواد الدراسية', 'sql' => 'SELECT COUNT(*) FROM Course',  'icon' => 'bi-journal-bookmark-fill',  'tile' => 'warning', 'href' => 'index.php?p=group&g=academics'],
    ['label' => 'الامتحانات',      'sql' => 'SELECT COUNT(*) FROM Exam',    'icon' => 'bi-clipboard-check-fill',   'tile' => 'info',    'href' => 'index.php?p=group&g=exams'],
];
kpi_grid($kpis);

$months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
$fees = array_fill(0, 12, 0.0);
$fines = array_fill(0, 12, 0.0);
$rows = [];
try {
    $rows = all("SELECT MONTH(txn_date) AS m, `type` AS t, SUM(amount) AS s FROM Financial_Transaction
                 WHERE `type` IN ('رسوم', 'غرامة') GROUP BY m, t");
} catch (Throwable $ex) { }
foreach ($rows as $r) {
    $i = ((int)$r['m']) - 1;
    if ($i < 0 || $i > 11) { continue; }
    if ($r['t'] === 'رسوم') { $fees[$i] = (float)$r['s']; } else { $fines[$i] = (float)$r['s']; }
}
add_chart_series('chart-monthly', $months, [
    ['label' => 'رسوم',  'data' => $fees,  'color' => '#0ea5e9'],
    ['label' => 'غرامات', 'data' => $fines, 'color' => '#f59e0b'],
]);
$GLOBALS['charts'][count($GLOBALS['charts']) - 1]['money'] = true;

$byDept = [];
try {
    $byDept = all('SELECT d.name AS label, COUNT(s.student_id) AS v FROM Department d
                   LEFT JOIN Student s ON s.dept_id = d.dept_id GROUP BY d.dept_id, d.name ORDER BY v DESC');
} catch (Throwable $ex) { }
add_chart('chart-departments', 'doughnut', $byDept, '#0ea5e9');
$GLOBALS['charts'][count($GLOBALS['charts']) - 1]['unit'] = 'طالب';
?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header">
        <h2 class="card-title"><i class="bi bi-graph-up-arrow"></i> المدفوعات الشهرية</h2>
        <span class="hint">من Financial_Transaction</span>
      </div>
      <div class="card-body"><div class="chart"><canvas id="chart-monthly" role="img" aria-label="المدفوعات الشهرية"></canvas></div></div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">
        <h2 class="card-title"><i class="bi bi-pie-chart"></i> توزيع الطلاب على الأقسام</h2>
        <span class="hint">Student</span>
      </div>
      <div class="card-body"><div class="chart"><canvas id="chart-departments" role="img" aria-label="توزيع الطلاب على الأقسام"></canvas></div></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <?php
    $recent = [];
    try {
        $recent = all("SELECT t.description, t.type, COALESCE(e.name, '—') AS emp, t.amount, t.txn_date
                       FROM Financial_Transaction t LEFT JOIN Employee e ON e.employee_id = t.employee_id
                       ORDER BY t.txn_date DESC, t.txn_id DESC LIMIT 7");
    } catch (Throwable $ex) { }
    data_card('آخر العمليات', $recent, [
        'description' => 'البيان', 'type' => 'النوع', 'emp' => 'الموظف', 'amount' => 'المبلغ', 'txn_date' => 'التاريخ',
    ], 'bi-receipt', '', 'عرض الكل', ['type' => ['رسوم' => 'tag-fees', 'غرامة' => 'tag-fine', 'مرتجع' => 'tag-refund']]);
    ?>
  </div>
  <div class="col-lg-4">
    <?php
    qlink_card('روابط سريعة', [
        'شاشة المدفوعات'      => ['bi-cash-coin', 'index.php?p=screen&s=financial'],
        'الطلاب'              => ['bi-people', 'index.php?p=group&g=students'],
        'هيئة التدريس'        => ['bi-person-video3', 'index.php?p=screen&s=employees'],
        'المواد الدراسية'     => ['bi-journal-bookmark', 'index.php?p=group&g=academics'],
        'الامتحانات'          => ['bi-clipboard-check', 'index.php?p=group&g=exams'],
        'المكتبة والكافيتريا' => ['bi-book', 'index.php?p=screen&s=library'],
        'الإدارات والمكاتب'   => ['bi-building', 'index.php?p=group&g=staff'],
        'المعاهد والمباني'    => ['bi-bank', 'index.php?p=group&g=facilities'],
        'التقارير'            => ['bi-file-earmark-bar-graph', 'index.php?p=reports'],
        'قاموس البيانات'      => ['bi-diagram-3', 'index.php?p=schema'],
    ], 'bi-grid-3x3-gap', 'كل الروابط دي شغالة على نفس قاعدة البيانات.');
    ?>
  </div>
</div>
<?php page_end();
