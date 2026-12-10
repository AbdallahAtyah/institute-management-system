<?php
/**
 * الملف: reports.php
 * الوظيفة: تقارير مجمّعة من الجداول مع إمكانية التصدير.
 * الجداول: Financial_Transaction, Student, Attendance, Course, Book_Loan, Employee.
 */
page_start('التقارير', 'reports', ['التقارير' => null], 'تقارير مجمّعة من كل مجموعات الجداول');

$reports = [
    [
        'title' => 'التحصيل المالي الشهري (2026)',
        'icon'  => 'bi-graph-up-arrow',
        'table' => 'Financial_Transaction',
        'sql'   => "SELECT DATE_FORMAT(txn_date,'%Y-%m') AS `الشهر`, COUNT(*) AS `عدد العمليات`,
                           SUM(CASE WHEN type='رسوم' THEN amount ELSE 0 END) AS `رسوم`,
                           SUM(CASE WHEN type='غرامة' THEN amount ELSE 0 END) AS `غرامات`,
                           SUM(CASE WHEN type='مرتجع' THEN amount ELSE 0 END) AS `مرتجعات`,
                           SUM(CASE WHEN type='مرتجع' THEN -amount ELSE amount END) AS `الصافي`
                    FROM Financial_Transaction GROUP BY `الشهر` ORDER BY `الشهر`",
    ],
    [
        'title' => 'أعلى الطلاب حضوراً',
        'icon'  => 'bi-person-check',
        'table' => 'Attendance',
        'sql'   => "SELECT s.student_code AS `الكود`, s.name AS `الطالب`,
                           SUM(a.`status`='Present') AS `حضور`, SUM(a.`status`='Late') AS `تأخير`,
                           SUM(a.`status`='Absent') AS `غياب`, COUNT(*) AS `إجمالي السجلات`
                    FROM Attendance a JOIN Student s ON s.student_id = a.student_id
                    GROUP BY s.student_id, s.student_code, s.name ORDER BY `حضور` DESC LIMIT 10",
    ],
    [
        'title' => 'طلاب غير مسجلين في أي مادة',
        'icon'  => 'bi-person-dash',
        'table' => 'Enrolls_in_Course',
        'sql'   => "SELECT s.student_code AS `الكود`, s.name AS `الطالب`, d.name AS `القسم`, s.phone AS `الهاتف`
                    FROM Student s LEFT JOIN Department d ON d.dept_id = s.dept_id
                    WHERE NOT EXISTS (SELECT 1 FROM Enrolls_in_Course e WHERE e.student_id = s.student_id)
                    ORDER BY s.student_code",
    ],
    [
        'title' => 'الرواتب حسب القسم',
        'icon'  => 'bi-cash-coin',
        'table' => 'Academic',
        'sql'   => "SELECT d.name AS `القسم`, COUNT(e.employee_id) AS `عدد الأعضاء`,
                           MIN(e.salary) AS `أقل راتب`, MAX(e.salary) AS `أعلى راتب`,
                           ROUND(AVG(e.salary),2) AS `المتوسط`, SUM(e.salary) AS `الإجمالي`
                    FROM Academic a JOIN Employee e ON e.employee_id = a.academic_id
                    JOIN Department d ON d.dept_id = a.dept_id
                    GROUP BY d.dept_id, d.name ORDER BY `الإجمالي` DESC",
    ],
    [
        'title' => 'الكتب المستعارة حالياً',
        'icon'  => 'bi-book',
        'table' => 'Book_Loan',
        'sql'   => "SELECT b.title AS `الكتاب`, s.name AS `الطالب`, l.loaned_at AS `تاريخ الإعارة`,
                           l.due_at AS `تاريخ الاستحقاق`, DATEDIFF(CURDATE(), l.due_at) AS `أيام التأخير`
                    FROM Book_Loan l JOIN Book b ON b.book_id = l.book_id
                    LEFT JOIN Student s ON s.student_id = l.student_id
                    WHERE l.returned_at IS NULL ORDER BY l.due_at",
    ],
    [
        'title' => 'الامتحانات القادمة وطلباتها',
        'icon'  => 'bi-clipboard-check',
        'table' => 'Exam',
        'sql'   => "SELECT e.exam_type AS `النوع`, e.exam_date AS `التاريخ`, e.start_time AS `البداية`,
                           e.duration AS `المدة (دقيقة)`, c.name AS `المادة`,
                           (SELECT COUNT(*) FROM Exam_Request r WHERE r.exam_id = e.exam_id) AS `عدد الطلبات`
                    FROM Exam e LEFT JOIN Course c ON c.course_id = e.course_id ORDER BY e.exam_date",
    ],
    [
        'title' => 'نسبة الطلاب في كل قسم',
        'icon'  => 'bi-pie-chart',
        'table' => 'Student',
        'sql'   => "SELECT d.name AS `القسم`, COUNT(s.student_id) AS `عدد الطلاب`,
                           CONCAT(ROUND(100 * COUNT(s.student_id) / (SELECT COUNT(*) FROM Student), 1), '%') AS `النسبة`
                    FROM Department d LEFT JOIN Student s ON s.dept_id = d.dept_id
                    GROUP BY d.dept_id, d.name ORDER BY `عدد الطلاب` DESC",
    ],
    [
        'title' => 'أكبر الجداول في قاعدة البيانات',
        'icon'  => 'bi-database',
        'table' => '',
        'sql'   => "SELECT TABLE_NAME AS `الجدول`, TABLE_ROWS AS `عدد السجلات التقديري`,
                           ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024, 1) AS `الحجم (KB)`
                    FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE'
                    ORDER BY TABLE_ROWS DESC LIMIT 12",
    ],
];

foreach ($reports as $r) {
    $rows = [];
    $err = '';
    try { $rows = all($r['sql']); } catch (Throwable $ex) { $err = $ex->getMessage(); }
    echo '<div class="card mb-3"><div class="card-header"><h2 class="card-title"><i class="bi ' . e($r['icon']) . '"></i> ' . e($r['title']) . '</h2>';
    if ($r['table'] !== '') { echo '<a class="btn btn-sm btn-outline-primary" href="index.php?p=table&t=' . e(urlencode($r['table'])) . '">الجدول</a>'; }
    echo '</div><div class="card-body p-0">';
    if ($err !== '') {
        echo '<div class="alert alert-err m-3">' . e($err) . '</div>';
    } elseif (!$rows) {
        echo '<div class="empty">لا توجد بيانات</div>';
    } else {
        echo '<div class="tbl-wrap sm"><table class="tbl"><thead><tr>';
        foreach (array_keys($rows[0]) as $h) { echo '<th>' . e($h) . '</th>'; }
        echo '</tr></thead><tbody>';
        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($row as $v) { echo '<td>' . e($v === null ? '—' : (string)$v) . '</td>'; }
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    }
    echo '</div></div>';
}
page_end();
